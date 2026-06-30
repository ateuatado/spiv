<nav class="spiv-navbar navbar navbar-expand-lg" id="spiv-main-nav">
    <div class="container">

        <!-- Logo + Nome da Marca -->
        <a class="navbar-brand" href="<?= base_url('/') ?>">
            <img src="<?= base_url('assets/images/logo.png') ?>" alt="SPIV Logo">
            <div>
                <span class="brand-text">SPIV</span>
                <span class="brand-tagline">Carteira de Prospecção</span>
            </div>
        </a>

        <!-- Botão mobile -->
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarSPIV"
                aria-controls="navbarSPIV"
                aria-expanded="false"
                aria-label="Abrir menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Links de Navegação -->
        <div class="collapse navbar-collapse" id="navbarSPIV">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/') ?>">
                        <i class="bi bi-house-fill me-1"></i>Início
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('ingestao') ?>">
                        <i class="bi bi-cloud-upload-fill me-1"></i>Ingestão
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('distribuicao') ?>">
                        <i class="bi bi-diagram-3-fill me-1"></i>Distribuição
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('visitas') ?>">
                        <i class="bi bi-geo-alt-fill me-1"></i>Visitas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('relatorios') ?>">
                        <i class="bi bi-bar-chart-fill me-1"></i>Relatórios
                    </a>
                </li>
                <li class="nav-item ms-lg-2">
                    <a class="nav-link" href="<?= base_url('vendedor/login') ?>"
                       style="background:rgba(255,204,0,0.15);border:1px solid rgba(255,204,0,0.35);border-radius:6px;padding-left:0.85rem!important;padding-right:0.85rem!important;">
                        <i class="bi bi-person-badge-fill me-1"></i>Área do Vendedor
                    </a>
                </li>
            </ul>
        </div>

    </div>
</nav>
