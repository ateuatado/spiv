<footer class="spiv-footer">
    <div class="container">
        <div class="row g-4">

            <!-- Coluna Marca -->
            <div class="col-lg-3 col-md-6">
                <div class="footer-brand">
                    <img src="<?= base_url('assets/images/logo.png') ?>" alt="SPIV">
                    <p>SPIV — Gestão de Carteira de Prospecção. Distribua leads, acompanhe visitas e enriqueça sua base de clientes.</p>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <a href="<?= base_url('vendedor/login') ?>" class="btn btn-sm"
                       style="background:rgba(255,204,0,0.15);color:#FFCC00;border:1px solid rgba(255,204,0,0.3);">
                        <i class="bi bi-person-badge-fill me-1"></i>Vendedor
                    </a>
                    <a href="<?= base_url('adm') ?>" class="btn btn-sm"
                       style="background:rgba(255,204,0,0.15);color:#FFCC00;border:1px solid rgba(255,204,0,0.3);">
                        <i class="bi bi-shield-lock-fill me-1"></i>Admin
                    </a>
                </div>
            </div>

            <!-- Coluna Links Rápidos -->
            <div class="col-lg-2 col-md-6">
                <h5>Módulos</h5>
                <ul>
                    <li><a href="<?= base_url('/') ?>"><i class="bi bi-chevron-right me-1"></i>Início</a></li>
                    <li><a href="<?= base_url('ingestao') ?>"><i class="bi bi-chevron-right me-1"></i>Ingestão de CNPJs</a></li>
                    <li><a href="<?= base_url('distribuicao') ?>"><i class="bi bi-chevron-right me-1"></i>Distribuição</a></li>
                    <li><a href="<?= base_url('visitas') ?>"><i class="bi bi-chevron-right me-1"></i>Visitas</a></li>
                    <li><a href="<?= base_url('relatorios') ?>"><i class="bi bi-chevron-right me-1"></i>Relatórios</a></li>
                </ul>
            </div>

            <!-- Coluna Serviços -->
            <div class="col-lg-3 col-md-6">
                <h5>Funcionalidades</h5>
                <ul>
                    <li><a href="#"><i class="bi bi-chevron-right me-1"></i>Ingestão via Receita Federal</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right me-1"></i>Deduplicação de Clientes</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right me-1"></i>Distribuição de Carteiras</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right me-1"></i>Login por Matrícula/Senha</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right me-1"></i>Feedback de Visitas</a></li>
                </ul>
            </div>

            <!-- Coluna Contato -->
            <div class="col-lg-4 col-md-6">
                <h5>Contato</h5>
                <ul>
                    <li>
                        <a href="tel:+5511999990000">
                            <i class="bi bi-telephone-fill me-2"></i>(11) 9999-0000
                        </a>
                    </li>
                    <li>
                        <a href="mailto:contato@spiv.com.br">
                            <i class="bi bi-envelope-fill me-2"></i>contato@spiv.com.br
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="bi bi-geo-alt-fill me-2"></i>São Paulo, SP — Brasil
                        </a>
                    </li>
                </ul>
                <div class="mt-3 p-3 rounded" style="background:rgba(255,204,0,0.08);border:1px solid rgba(255,204,0,0.2);">
                    <p class="mb-1" style="font-size:0.8rem;color:rgba(255,255,255,0.55);">Horário de Atendimento</p>
                    <p class="mb-0" style="font-size:0.85rem;color:rgba(255,255,255,0.8);">
                        <i class="bi bi-clock me-1" style="color:#FFCC00;"></i>
                        Seg–Sex, 08h às 18h
                    </p>
                </div>
            </div>

        </div>

        <!-- Rodapé inferior -->
        <div class="footer-divider">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
                <span>
                    &copy; <?= date('Y') ?> SPIV — Sistema de Vendas. Todos os direitos reservados.
                </span>
                <div class="footer-bottom-links">
                    <a href="#">Política de Privacidade</a>
                    <a href="#">Termos de Uso</a>
                    <a href="#">Suporte</a>
                </div>
            </div>
        </div>
    </div>
</footer>
