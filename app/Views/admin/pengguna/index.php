<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-people"></i> Manajemen Pengguna</h2>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" width="50">No</th>
                        <th>Nama Lengkap</th>
                        <th>Username / Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Terakhir Login</th>
                        <th class="text-center" width="250">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">Tidak ada data pengguna.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $i => $u): ?>
                            <?php $isSelf = ($u['id'] == session()->get('user_id')); ?>
                            <tr>
                                <td class="text-center"><?= $i + 1 ?></td>
                                <td><?= esc($u['nama_lengkap']) ?>
                                    <?php if ($isSelf): ?>
                                        <span class="badge bg-primary ms-1">Anda</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?= esc($u['username']) ?></strong><br>
                                    <small class="text-muted"><?= esc($u['email']) ?></small>
                                </td>
                                <td>
                                    <?php
                                    $badge = 'bg-secondary';
                                    if ($u['role'] === 'admin') $badge = 'bg-danger';
                                    if ($u['role'] === 'petugas') $badge = 'bg-warning text-dark';
                                    ?>
                                    <span class="badge <?= $badge ?>"><?= esc($u['role']) ?></span>
                                </td>
                                <td>
                                    <?php if ($u['aktif']): ?>
                                        <span class="badge bg-success"><i class="bi bi-check-circle"></i> Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><i class="bi bi-x-circle"></i> Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <small><?= $u['last_login'] ? date('d M Y H:i', strtotime($u['last_login'])) : '-' ?></small>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <!-- Form Ubah Role -->
                                        <form action="<?= base_url('admin/pengguna/ubah-role/' . $u['id']) ?>" method="post" class="d-flex gap-1">
                                            <?= csrf_field() ?>
                                            <select name="role" class="form-select form-select-sm" <?= $isSelf ? 'disabled' : '' ?>>
                                                <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                                <option value="petugas" <?= $u['role'] === 'petugas' ? 'selected' : '' ?>>Petugas</option>
                                                <option value="anggota" <?= $u['role'] === 'anggota' ? 'selected' : '' ?>>Anggota</option>
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-outline-primary" <?= $isSelf ? 'disabled' : '' ?> title="Ubah Role">
                                                <i class="bi bi-save"></i>
                                            </button>
                                        </form>

                                        <!-- Form Toggle Aktif -->
                                        <form action="<?= base_url('admin/pengguna/toggle-aktif/' . $u['id']) ?>" method="post">
                                            <?= csrf_field() ?>
                                            <?php if ($u['aktif']): ?>
                                                <button type="submit" class="btn btn-sm btn-danger" <?= $isSelf ? 'disabled' : '' ?> title="Nonaktifkan" onclick="return confirm('Yakin ingin menonaktifkan akun ini?')">
                                                    <i class="bi bi-power"></i>
                                                </button>
                                            <?php else: ?>
                                                <button type="submit" class="btn btn-sm btn-success" <?= $isSelf ? 'disabled' : '' ?> title="Aktifkan">
                                                    <i class="bi bi-check-circle"></i>
                                                </button>
                                            <?php endif; ?>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>