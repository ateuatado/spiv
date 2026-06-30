<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- ── Hero Banner ─────────────────────────────────────────── -->
<section class="spiv-hero" id="hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <p class="text-uppercase mb-2" style="color:rgba(255,204,0,0.8);font-size:0.8rem;font-weight:700;letter-spacing:2px;">
                    <i class="bi bi-stars me-1"></i> Sistema Integrado de Vendas
                </p>
                <h1 class="animate-in">
                    Gerencie suas <span>vendas</span><br>
                    com precisão e agilidade
                </h1>
                <p class="lead my-3 animate-in animate-in-delay-1">
                    SPIV reúne tudo o que você precisa para controlar pedidos,
                    estoque e relatórios em um único painel seguro e eficiente.
                </p>
                <div class="d-flex flex-wrap gap-3 animate-in animate-in-delay-2">
                    <a href="<?= base_url('produtos') ?>" class="btn-hero-primary" id="cta-produtos">
                        <i class="bi bi-box-seam"></i> Ver Produtos
                    </a>
                    <a href="<?= base_url('servicos') ?>" class="btn-hero-secondary" id="cta-servicos">
                        <i class="bi bi-play-circle"></i> Saiba Mais
                    </a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-flex justify-content-center">
                <div style="position:relative;">
                    <!-- Ícone decorativo grande -->
                    <div style="background:rgba(255,204,0,0.12);border-radius:50%;width:260px;height:260px;
                                display:flex;align-items:center;justify-content:center;
                                border:2px dashed rgba(255,204,0,0.25);">
                        <i class="bi bi-graph-up-arrow" style="font-size:6rem;color:rgba(255,204,0,0.6);"></i>
                    </div>
                    <!-- Badges flutuantes -->
                    <div style="position:absolute;top:10px;right:-20px;
                                background:#FFCC00;color:#003087;border-radius:10px;
                                padding:8px 14px;font-size:0.8rem;font-weight:700;
                                box-shadow:0 4px 12px rgba(255,204,0,0.4);">
                        <i class="bi bi-arrow-up me-1"></i>+38% Vendas
                    </div>
                    <div style="position:absolute;bottom:20px;left:-25px;
                                background:rgba(255,255,255,0.1);backdrop-filter:blur(10px);
                                border:1px solid rgba(255,255,255,0.2);border-radius:10px;
                                padding:8px 14px;font-size:0.8rem;color:#fff;
                                box-shadow:0 4px 15px rgba(0,0,0,0.2);">
                        <i class="bi bi-check-circle-fill me-1" style="color:#FFCC00;"></i>Dados em tempo real
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── Barra de Estatísticas ───────────────────────────────── -->
<div class="spiv-stats-bar">
    <div class="container">
        <div class="row g-0">
            <div class="col-6 col-md-3 stat-item">
                <div class="stat-number" data-target="1482">1.482</div>
                <div class="stat-label">Pedidos Este Mês</div>
            </div>
            <div class="col-6 col-md-3 stat-item">
                <div class="stat-number" data-target="347">347</div>
                <div class="stat-label">Clientes Ativos</div>
            </div>
            <div class="col-6 col-md-3 stat-item">
                <div class="stat-number" data-target="98">98</div>
                <div class="stat-label">% Entregas no Prazo</div>
            </div>
            <div class="col-6 col-md-3 stat-item">
                <div class="stat-number" data-target="24">24</div>
                <div class="stat-label">Horas de Suporte</div>
            </div>
        </div>
    </div>
</div>

<!-- ── Conteúdo Principal — 2 Colunas ────────────────────── -->
<main class="spiv-main" id="conteudo-principal">
    <div class="container">
        <div class="row g-4">

            <!-- ═══ COLUNA 1 — Serviços e Soluções ═══════════════ -->
            <div class="col-lg-8">
                <h2 class="spiv-section-title animate-in">
                    <i class="bi bi-grid-3x3-gap-fill me-2"></i>Nossas Soluções
                </h2>

                <div class="row g-3">

                    <!-- Card: Gestão de Pedidos -->
                    <div class="col-md-6 animate-in animate-in-delay-1">
                        <a href="<?= base_url('pedidos') ?>" class="spiv-card" id="card-pedidos">
                            <div class="card-icon-bar">
                                <div class="icon"><i class="bi bi-receipt"></i></div>
                                <h3 class="card-title-top">Gestão de Pedidos</h3>
                            </div>
                            <div class="card-body-content">
                                <p>Acompanhe todos os pedidos em tempo real, desde a entrada até a entrega final ao cliente.</p>
                                <span class="card-link">Acessar <i class="bi bi-arrow-right"></i></span>
                            </div>
                        </a>
                    </div>

                    <!-- Card: Controle de Estoque -->
                    <div class="col-md-6 animate-in animate-in-delay-2">
                        <a href="<?= base_url('estoque') ?>" class="spiv-card" id="card-estoque">
                            <div class="card-icon-bar">
                                <div class="icon"><i class="bi bi-boxes"></i></div>
                                <h3 class="card-title-top">Controle de Estoque</h3>
                            </div>
                            <div class="card-body-content">
                                <p>Monitore entradas, saídas e saldos de produtos com alertas automáticos de reposição.</p>
                                <span class="card-link">Acessar <i class="bi bi-arrow-right"></i></span>
                            </div>
                        </a>
                    </div>

                    <!-- Card: Rastreamento -->
                    <div class="col-md-6 animate-in animate-in-delay-1">
                        <a href="<?= base_url('rastreamento') ?>" class="spiv-card" id="card-rastreamento">
                            <div class="card-icon-bar">
                                <div class="icon"><i class="bi bi-geo-alt-fill"></i></div>
                                <h3 class="card-title-top">Rastreamento</h3>
                            </div>
                            <div class="card-body-content">
                                <p>Rastreie encomendas e entregas em tempo real com atualização automática de status.</p>
                                <span class="card-link">Acessar <i class="bi bi-arrow-right"></i></span>
                            </div>
                        </a>
                    </div>

                    <!-- Card: Relatórios -->
                    <div class="col-md-6 animate-in animate-in-delay-2">
                        <a href="<?= base_url('relatorios') ?>" class="spiv-card" id="card-relatorios">
                            <div class="card-icon-bar">
                                <div class="icon"><i class="bi bi-bar-chart-line-fill"></i></div>
                                <h3 class="card-title-top">Relatórios e BI</h3>
                            </div>
                            <div class="card-body-content">
                                <p>Dashboards e relatórios gerenciais para tomadas de decisão rápidas e embasadas em dados.</p>
                                <span class="card-link">Acessar <i class="bi bi-arrow-right"></i></span>
                            </div>
                        </a>
                    </div>

                    <!-- Card: Ingestão de Dados -->
                    <div class="col-md-6 animate-in animate-in-delay-1">
                        <a href="<?= base_url('ingestao') ?>" class="spiv-card" id="card-ingestao">
                            <div class="card-icon-bar">
                                <div class="icon"><i class="bi bi-cloud-upload-fill"></i></div>
                                <h3 class="card-title-top">Ingestão de Dados</h3>
                            </div>
                            <div class="card-body-content">
                                <p>Importe planilhas, XMLs e arquivos de parceiros direto no sistema com validação automática.</p>
                                <span class="card-link">Acessar <i class="bi bi-arrow-right"></i></span>
                            </div>
                        </a>
                    </div>

                    <!-- Card: Painel ADM -->
                    <div class="col-md-6 animate-in animate-in-delay-2">
                        <a href="<?= base_url('adm') ?>" class="spiv-card" id="card-adm">
                            <div class="card-icon-bar">
                                <div class="icon"><i class="bi bi-shield-lock-fill"></i></div>
                                <h3 class="card-title-top">Administração</h3>
                            </div>
                            <div class="card-body-content">
                                <p>Gerencie usuários, permissões e configurações do sistema de forma segura e centralizada.</p>
                                <span class="card-link">Acessar <i class="bi bi-arrow-right"></i></span>
                            </div>
                        </a>
                    </div>

                </div><!-- /row cards -->
            </div><!-- /col-lg-8 -->

            <!-- ═══ COLUNA 2 — Acesso Rápido + Avisos ════════════ -->
            <div class="col-lg-4">

                <!-- Acesso Rápido -->
                <h2 class="spiv-section-title animate-in">
                    <i class="bi bi-lightning-charge-fill me-2"></i>Acesso Rápido
                </h2>

                <div class="spiv-access-panel animate-in animate-in-delay-1 mb-4" id="painel-acesso-rapido">
                    <div class="panel-header">
                        <h3><i class="bi bi-bookmark-star-fill me-2"></i>Atalhos do Sistema</h3>
                    </div>
                    <a href="<?= base_url('pedidos/novo') ?>" class="access-btn" id="btn-novo-pedido">
                        <div class="btn-icon"><i class="bi bi-plus-lg"></i></div>
                        <div>
                            <div style="font-weight:600;">Novo Pedido</div>
                            <div style="font-size:0.75rem;color:#888;">Criar pedido manualmente</div>
                        </div>
                    </a>
                    <a href="<?= base_url('clientes') ?>" class="access-btn" id="btn-clientes">
                        <div class="btn-icon"><i class="bi bi-people-fill"></i></div>
                        <div>
                            <div style="font-weight:600;">Clientes</div>
                            <div style="font-size:0.75rem;color:#888;">Consultar cadastros</div>
                        </div>
                    </a>
                    <a href="<?= base_url('produtos') ?>" class="access-btn" id="btn-produtos">
                        <div class="btn-icon"><i class="bi bi-tag-fill"></i></div>
                        <div>
                            <div style="font-weight:600;">Catálogo</div>
                            <div style="font-size:0.75rem;color:#888;">Produtos e preços</div>
                        </div>
                    </a>
                    <a href="<?= base_url('relatorios') ?>" class="access-btn" id="btn-relatorios">
                        <div class="btn-icon"><i class="bi bi-file-earmark-bar-graph-fill"></i></div>
                        <div>
                            <div style="font-weight:600;">Relatórios</div>
                            <div style="font-size:0.75rem;color:#888;">Exportar e analisar</div>
                        </div>
                    </a>
                    <a href="<?= base_url('ingestao') ?>" class="access-btn" id="btn-importar">
                        <div class="btn-icon"><i class="bi bi-cloud-arrow-up-fill"></i></div>
                        <div>
                            <div style="font-weight:600;">Importar Dados</div>
                            <div style="font-size:0.75rem;color:#888;">Upload de arquivos</div>
                        </div>
                    </a>
                    <a href="<?= base_url('adm') ?>" class="access-btn" id="btn-admin">
                        <div class="btn-icon"><i class="bi bi-gear-fill"></i></div>
                        <div>
                            <div style="font-weight:600;">Configurações</div>
                            <div style="font-size:0.75rem;color:#888;">Painel administrativo</div>
                        </div>
                    </a>
                </div>

                <!-- Avisos / Notícias -->
                <h2 class="spiv-section-title animate-in">
                    <i class="bi bi-bell-fill me-2"></i>Avisos e Novidades
                </h2>

                <div class="spiv-news-panel animate-in animate-in-delay-2" id="painel-avisos">
                    <div class="panel-header" style="background:var(--spiv-azul);">
                        <h3 style="color:var(--spiv-amarelo);">
                            <i class="bi bi-newspaper me-2"></i>Últimas Atualizações
                        </h3>
                    </div>

                    <div class="news-item">
                        <span class="news-badge badge-novo">Novo</span>
                        <p class="news-title">SPIV v1.0 lançado com sucesso!</p>
                        <span class="news-date"><i class="bi bi-calendar3 me-1"></i><?= date('d/m/Y') ?></span>
                    </div>

                    <div class="news-item">
                        <span class="news-badge badge-info">Info</span>
                        <p class="news-title">Módulo de ingestão de dados disponível</p>
                        <span class="news-date"><i class="bi bi-calendar3 me-1"></i><?= date('d/m/Y', strtotime('-2 days')) ?></span>
                    </div>

                    <div class="news-item">
                        <span class="news-badge badge-alerta">Manutenção</span>
                        <p class="news-title">Backup automático configurado para 02h</p>
                        <span class="news-date"><i class="bi bi-calendar3 me-1"></i><?= date('d/m/Y', strtotime('-5 days')) ?></span>
                    </div>

                    <div class="news-item">
                        <span class="news-badge badge-info">Info</span>
                        <p class="news-title">Integração com PostgreSQL 15 homologada</p>
                        <span class="news-date"><i class="bi bi-calendar3 me-1"></i><?= date('d/m/Y', strtotime('-7 days')) ?></span>
                    </div>

                    <div class="news-item" style="text-align:center;padding:1rem;">
                        <a href="#" style="font-size:0.82rem;color:var(--spiv-azul);font-weight:600;text-decoration:none;">
                            Ver todos os avisos <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>

            </div><!-- /col-lg-4 -->

        </div><!-- /row principal -->
    </div><!-- /container -->
</main>

<?= $this->endSection() ?>
