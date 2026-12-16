<div class="<?= user() ? '' : 'container d-flex align-items-center justify-content-center min-vh-100' ?>">
    <div class="card mx-auto" style="max-width: 560px">
        <div class="card-body text-center p-5">
            <div class="display-5 fw-bold text-primary mb-2"><?= e($code) ?></div>
            <h1 class="h4"><?= e($title) ?></h1>
            <p class="text-muted"><?= e($message) ?></p>
            <a class="btn btn-primary" href="<?= e(url(user() ? 'dashboard' : 'login')) ?>"><i class="bi bi-house"></i> Kembali ke beranda</a>
        </div>
    </div>
</div>
