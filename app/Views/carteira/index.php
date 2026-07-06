<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <h1 class="h3 mb-1">Minha Carteira</h1>
    <p class="text-muted">Bem-vindo, <?= esc($username) ?>. Em construção — a listagem de clientes será implementada na Trilha D.</p>
</div>

<?= $this->endSection() ?>
