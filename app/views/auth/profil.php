<div class="page-header">
    <div>
        <h1>Profil &amp; Kata Sandi</h1>
        <p class="subtitle">Informasi akun Anda</p>
    </div>
</div>
<div class="row g-3">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-body">
                <div class="profil-head mb-3">
                    <div class="profil-avatar"><?= e(mb_strtoupper(mb_substr($u['nama'], 0, 1))) ?></div>
                    <div>
                        <div class="fw-semibold fs-5"><?= e($u['nama']) ?></div>
                        <div class="text-muted"><?= e(role_label($u['role'])) ?></div>
                    </div>
                </div>
                <dl class="dl-grid">
                    <dt>Nama pengguna</dt><dd><?= e($u['username']) ?></dd>
                    <?php if ($u['guru_nama']): ?><dt>Data guru</dt><dd><?= e($u['guru_nama']) ?></dd><?php endif; ?>
                    <?php if ($u['siswa_nama']): ?><dt>Data siswa</dt><dd><?= e($u['siswa_nama']) ?></dd><?php endif; ?>
                    <dt>Terakhir masuk</dt><dd><?= e(tgl($u['last_login'], true)) ?></dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">Ganti Kata Sandi</div>
            <div class="card-body">
                <?php if ((int)$u['wajib_ganti_password'] === 1): ?>
                    <div class="alert alert-warning"><i class="bi bi-shield-exclamation"></i> Akun Anda masih memakai kata sandi awal. Ganti kata sandi untuk melanjutkan.</div>
                <?php endif; ?>
                <form method="post" action="<?= e(url('profil')) ?>" style="max-width: 420px">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label" for="pl">Kata sandi lama</label>
                        <input type="password" class="form-control" id="pl" name="password_lama" required autocomplete="current-password">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="pb">Kata sandi baru</label>
                        <input type="password" class="form-control" id="pb" name="password_baru" required minlength="6" autocomplete="new-password">
                        <div class="form-text">Minimal 6 karakter.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="pu">Ulangi kata sandi baru</label>
                        <input type="password" class="form-control" id="pu" name="password_ulang" required minlength="6" autocomplete="new-password">
                    </div>
                    <button class="btn btn-primary"><i class="bi bi-key"></i> Simpan kata sandi</button>
                </form>
            </div>
        </div>
    </div>
</div>
