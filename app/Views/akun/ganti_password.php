<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-key"></i> Ganti Password</h5>
            </div>
            <div class="card-body p-4">
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>

                <?php $errors = session()->getFlashdata('errors'); ?>

                <form action="<?= base_url('akun/proses-ganti-password') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="password_lama" class="form-label">Password Lama</label>
                        <input type="password" class="form-control <?= isset($errors['password_lama']) ? 'is-invalid' : '' ?>" id="password_lama" name="password_lama" required>
                        <?php if (isset($errors['password_lama'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['password_lama']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="password_baru" class="form-label">Password Baru</label>
                        <input type="password" class="form-control <?= isset($errors['password_baru']) ? 'is-invalid' : '' ?>" id="password_baru" name="password_baru" required>
                        <?php if (isset($errors['password_baru'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['password_baru']) ?></div>
                        <?php endif; ?>
                        <div class="form-text">Minimal 8 karakter.</div>
                    </div>

                    <div class="mb-4">
                        <label for="konfirmasi_password" class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" class="form-control <?= isset($errors['konfirmasi_password']) ? 'is-invalid' : '' ?>" id="konfirmasi_password" name="konfirmasi_password" required>
                        <?php if (isset($errors['konfirmasi_password'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['konfirmasi_password']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Password</button>
                        <a href="<?= base_url('/') ?>" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
