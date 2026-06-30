<nav class="spiv-navbar navbar navbar-expand-lg" id="spiv-main-nav">
    <div class="container">

        <!-- Logo + Nome da Marca -->
        <a class="navbar-brand" href="<?= base_url('/') ?>">
            <img src="<?= base_url('assets/images/logo.png') ?>" alt="SPIV Logo">
            <div>
                <span class="brand-text">SPIV</span>
                <span class="brand-tagline">Gestão de Vendas</span>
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
                    <a class="nav-link" href="<?= base_url('produtos') ?>">
                        <i class="bi bi-box-seam me-1"></i>Produtos
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('servicos') ?>">
                        <i class="bi bi-tools me-1"></i>Serviços
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('rastreamento') ?>">
                        <i class="bi bi-geo-alt-fill me-1"></i>Rastreamento
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('relatorios') ?>">
                        <i class="bi bi-bar-chart-fill me-1"></i>Relatórios
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('contato') ?>">
                        <i class="bi bi-chat-dots-fill me-1"></i>Contato
                    </a>
                </li>
            </ul>
        </div>

    </div>
</nav>
