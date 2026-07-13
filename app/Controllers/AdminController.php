<?php

namespace App\Controllers;

/**
 * Controller: Admin
 * Dashboard administrativo com métricas consolidadas.
 *
 * Todas as queries complexas usam $db->query() com SQL puro para garantir
 * compatibilidade com PostgreSQL — o QueryBuilder do CI4 escapa identificadores
 * de formas inesperadas em aggregates, aliases e HAVING com o driver Postgre.
 */
class AdminController extends BaseController
{
    public function dashboard(): string
    {
        $db = db_connect();

        $se = $this->getAdminSE();

        // Cláusulas WHERE base para a filtragem por SE
        $seConditionWallet = $se ? "WHERE vendor_id IN (SELECT id FROM vendors WHERE estado_se = " . $db->escape($se) . ")" : "";
        $seConditionVendor = $se ? "WHERE estado_se = " . $db->escape($se) : "";
        $seConditionMovement = $se ? "WHERE vendor_id_novo IN (SELECT id FROM vendors WHERE estado_se = " . $db->escape($se) . ") OR vendor_id_anterior IN (SELECT id FROM vendors WHERE estado_se = " . $db->escape($se) . ")" : "";

        // 1. Total de clientes na carteira (usado para calcular os sem atribuição em PHP de forma instantânea)
        // Se for admin regional, só conta os clientes da sua SE (todos que têm vendor na SE).
        $totalClientes = $db->query("
            SELECT COUNT(id) AS total FROM client_wallets {$seConditionWallet}
        ")->getRow()->total ?? 0;

        // 2. Total de clientes por vendedor
        $whereVendorId = $se ? "WHERE v.estado_se = " . $db->escape($se) : "";
        $clientesPorVendedor = $db->query("
            SELECT
                v.id,
                v.nome,
                v.matricula,
                v.tipo_acom,
                COUNT(cw.id) AS total_clientes
            FROM client_wallets cw
            INNER JOIN vendors v ON v.id = cw.vendor_id
            {$whereVendorId}
            GROUP BY v.id, v.nome, v.matricula, v.tipo_acom
            ORDER BY total_clientes DESC
        ")->getResultArray();

        // 3. Clientes sem atribuição (calculado em PHP de forma ultra-rápida, evitando o Seq Scan de 2.6s)
        $semAtribuicao = $totalClientes - array_sum(array_column($clientesPorVendedor, 'total_clientes'));

        // 4. Clientes redistribuídos (movimentados mais de uma vez)
        $redistribuidos = $db->query("
            SELECT COUNT(*) AS total FROM (
                SELECT cnpj
                FROM wallet_movements
                {$seConditionMovement}
                GROUP BY cnpj
                HAVING COUNT(id) > 1
            ) subq
        ")->getRow()->total ?? 0;

        // 5. Clientes por status (Seq Scan inevitável mas rápido - ~1s)
        $porStatus = $db->query("
            SELECT status_operacional, COUNT(id) AS total
            FROM client_wallets
            {$seConditionWallet}
            GROUP BY status_operacional
            ORDER BY total DESC
        ")->getResultArray();

        // 6. Capacidade por vendedor — Top 50 por volume de clientes
        // Nota: capital_social removido aqui pois com 6.500+ vendors a subquery
        // correlacionada + SUBSTRING na receita.empresas excede o timeout do PHP.
        // Fix definitivo: adicionar coluna cnpj_basico indexada na client_wallets (migration abaixo).
        $whereVendorList = $se ? "WHERE v.estado_se = " . $db->escape($se) : "";
        $capacidadePorVendedor = $db->query("
            SELECT
                v.id,
                v.nome,
                v.tipo_acom,
                v.estado_se,
                COUNT(cw.id) AS qtd_clientes,
                NULL::NUMERIC AS capital_acumulado
            FROM vendors v
            LEFT JOIN client_wallets cw ON cw.vendor_id = v.id
            {$whereVendorList}
            GROUP BY v.id, v.nome, v.tipo_acom, v.estado_se
            ORDER BY qtd_clientes DESC NULLS LAST
            LIMIT 50
        ")->getResultArray();

        // 7. Histórico recente de movimentações (20 últimas)
        $historicoRecente = $db->query("
            SELECT
                wm.id,
                wm.cnpj,
                wm.vendor_id_anterior,
                wm.vendor_id_novo,
                wm.tipo_movimento,
                wm.realizado_por,
                wm.created_at,
                v_ant.nome AS vendor_anterior,
                v_novo.nome AS vendor_novo
            FROM wallet_movements wm
            LEFT JOIN vendors v_ant ON v_ant.id = wm.vendor_id_anterior
            LEFT JOIN vendors v_novo ON v_novo.id = wm.vendor_id_novo
            {$seConditionMovement}
            ORDER BY wm.created_at DESC
            LIMIT 20
        ")->getResultArray();

        return view('admin/dashboard', [
            'page_title'              => 'Dashboard Administrativo',
            'total_clientes'          => $totalClientes,
            'clientes_por_vendedor'   => $clientesPorVendedor,
            'clientes_sem_atribuicao' => $semAtribuicao,
            'clientes_redistribuidos' => $redistribuidos,
            'clientes_por_status'     => $porStatus,
            'capacidade_por_vendedor' => $capacidadePorVendedor,
            'historico_recente'       => $historicoRecente,
        ]);
    }

    /**
     * Exibe o histórico completo de movimentações da carteira com paginação.
     * Nomes reais da migration wallet_movements:
     *   vendor_id_anterior, vendor_id_novo, realizado_por
     */
    public function historicalMovements(): string
    {
        $db      = db_connect();
        $perPage = 50;
        $page    = max(1, (int) $this->request->getGet('page'));
        $offset  = ($page - 1) * $perPage;

        $se = $this->getAdminSE();
        $seConditionMovement = $se ? "WHERE vendor_id_novo IN (SELECT id FROM vendors WHERE estado_se = " . $db->escape($se) . ") OR vendor_id_anterior IN (SELECT id FROM vendors WHERE estado_se = " . $db->escape($se) . ")" : "";

        $total = (int) ($db->query("
            SELECT COUNT(id) AS total FROM wallet_movements
            {$seConditionMovement}
        ")->getRow()->total ?? 0);

        $historico = $db->query("
            SELECT
                wm.id,
                wm.cnpj,
                wm.vendor_id_anterior,
                wm.vendor_id_novo,
                wm.tipo_movimento,
                wm.realizado_por,
                wm.created_at,
                v_ant.nome AS vendor_anterior,
                v_novo.nome AS vendor_novo,
                e.razao_social
            FROM wallet_movements wm
            LEFT JOIN vendors v_ant ON v_ant.id = wm.vendor_id_anterior
            LEFT JOIN vendors v_novo ON v_novo.id = wm.vendor_id_novo
            LEFT JOIN receita.empresas e ON e.cnpj_basico = SUBSTRING(wm.cnpj, 1, 8)
            ORDER BY wm.created_at DESC
            LIMIT {$perPage} OFFSET {$offset}
        ")->getResultArray();

        $totalPages = $total > 0 ? (int) ceil($total / $perPage) : 1;

        return view('admin/historical', [
            'page_title'  => 'Histórico de Movimentações',
            'historico'   => $historico,
            'page'        => $page,
            'total_pages' => $totalPages,
            'total'       => $total,
            'per_page'    => $perPage,
        ]);
    }
}
