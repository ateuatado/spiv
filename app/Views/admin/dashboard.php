<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Cabeçalho -->
    <div class="mb-4">
        <h1 class="h3">Painel Administrativo</h1>
        <p class="text-muted">Visão consolidada da carteira de clientes.</p>
    </div>

    <!-- KPIs principais -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title text-muted">Total de Clientes</h5>
                    <h2 class="card-text text-primary"><?= $total_clientes ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title text-muted">Sem Atribuição</h5>
                    <h2 class="card-text text-warning"><?= $clientes_sem_atribuicao ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title text-muted">Redistribuídos</h5>
                    <h2 class="card-text text-info"><?= $clientes_redistribuidos ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title text-muted">Responsáveis</h5>
                    <h2 class="card-text text-success"><?= count($clientes_por_vendedor) ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Seção de métricas -->
    <div class="row">
        <!-- Clientes por responsável -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Clientes por Responsável</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($clientes_por_vendedor)): ?>
                        <p class="text-muted">Nenhum cliente atribuído.</p>
                    <?php else: ?>
                        <table class="table table-sm table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nome</th>
                                    <th>Tipo</th>
                                    <th class="text-end">Qtd.</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($clientes_por_vendedor as $vendor): ?>
                                    <tr>
                                        <td><?= esc($vendor['nome']) ?></td>
                                        <td>
                                            <span class="badge bg-light text-dark">
                                                <?= esc($vendor['tipo_acom'] ?? 'GC') ?>
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <strong><?= $vendor['total_clientes'] ?></strong>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Clientes por status -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Clientes por Status</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($clientes_por_status)): ?>
                        <p class="text-muted">Nenhum cliente cadastrado.</p>
                    <?php else: ?>
                        <table class="table table-sm table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Status</th>
                                    <th class="text-end">Qtd.</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($clientes_por_status as $status): ?>
                                    <tr>
                                        <td>
                                            <?php
                                                $statusLabel = ucfirst(str_replace('_', ' ', $status['status_operacional']));
                                                $statusClass = match ($status['status_operacional']) {
                                                    'novo' => 'badge bg-secondary',
                                                    'em_acompanhamento' => 'badge bg-primary',
                                                    'convertido' => 'badge bg-success',
                                                    'sem_contato' => 'badge bg-warning text-dark',
                                                    'bloqueado' => 'badge bg-danger',
                                                    'inativo' => 'badge bg-dark',
                                                    default => 'badge bg-light text-dark',
                                                };
                                            ?>
                                            <span class="<?= $statusClass ?>"><?= $statusLabel ?></span>
                                        </td>
                                        <td class="text-end">
                                            <strong><?= $status['total'] ?></strong>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Capacidade por vendedor -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Capacidade por Responsável (Capital Social)</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($capacidade_por_vendedor)): ?>
                        <p class="text-muted">Nenhum vendedor com clientes.</p>
                    <?php else: ?>
                        <table class="table table-sm table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nome</th>
                                    <th class="text-end">Clientes</th>
                                    <th class="text-end">Capital Social</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($capacidade_por_vendedor as $vendor): ?>
                                    <tr>
                                        <td><?= esc($vendor['nome']) ?></td>
                                        <td class="text-end"><?= $vendor['qtd_clientes'] ?></td>
                                        <td class="text-end">
                                            <strong>
                                                R$ <?= number_format((float) ($vendor['capital_acumulado'] ?? 0), 2, ',', '.') ?>
                                            </strong>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Histórico recente de movimentações -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Histórico Recente (20 últimas)</h5>
                    <a href="<?= url_to('admin_historical') ?>" class="btn btn-sm btn-outline-primary">Ver tudo</a>
                </div>
                <div class="card-body">
                    <?php if (empty($historico_recente)): ?>
                        <p class="text-muted">Nenhuma movimentação registrada.</p>
                    <?php else: ?>
                        <table class="table table-sm table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>CNPJ</th>
                                    <th>De</th>
                                    <th>Para</th>
                                    <th>Data</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($historico_recente as $mov): ?>
                                    <tr>
                                        <td><code><?= esc($mov['cnpj']) ?></code></td>
                                        <td>
                                            <small class="text-muted">
                                                <?= $mov['vendor_anterior'] ? esc($mov['vendor_anterior']) : '—' ?>
                                            </small>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <?= $mov['vendor_novo'] ? esc($mov['vendor_novo']) : '—' ?>
                                            </small>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <?= date('d/m/Y H:i', strtotime($mov['created_at'])) ?>
                                            </small>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
