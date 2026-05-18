<?php
/**
 * @var int $total_buku
 * @var int $total_stok
 * @var int $total_user
 * @var int $buku_habis
 * @var array $per_kategori
 * @var array $user_terbaru
 * @var array $semua_pengguna
 * @var string $active_tab
 */
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class='d-flex justify-content-between align-items-center mb-4'>
    <h2><i class='bi bi-speedometer2'></i> Dashboard Admin</h2>
    <span class='text-muted'>Halo, <?= esc(session()->get('nama')) ?>!</span>
</div>

<ul class="nav nav-pills mb-4 gap-2" id="adminTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link rounded-pill <?= $active_tab == 'ringkasan' ? 'active' : '' ?>" id="ringkasan-tab" data-bs-toggle="pill" data-bs-target="#ringkasan" type="button" role="tab" aria-controls="ringkasan" aria-selected="true">
            <i class="bi bi-bar-chart-fill me-2"></i> Ringkasan Sistem
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link rounded-pill <?= $active_tab == 'pengguna' ? 'active' : '' ?>" id="pengguna-tab" data-bs-toggle="pill" data-bs-target="#pengguna" type="button" role="tab" aria-controls="pengguna" aria-selected="false">
            <i class="bi bi-people-fill me-2"></i> Manajemen Pengguna
        </button>
    </li>
</ul>

<div class="tab-content" id="adminTabsContent">
    <!-- TAB 1: Ringkasan Sistem -->
    <div class="tab-pane fade <?= $active_tab == 'ringkasan' ? 'show active' : '' ?>" id="ringkasan" role="tabpanel" aria-labelledby="ringkasan-tab">
        <!-- Kartu Statistik -->
        <div class='row g-3 mb-4'>
            <div class='col-md-3'>
                <div class='card text-white bg-primary text-center shadow-sm border-0'>
                    <div class='card-body'>
                        <i class='bi bi-journals fs-2 mb-2'></i>
                        <h3 class='my-0 fw-bold'><?= $total_buku ?></h3>
                        <div class="text-white-50 small text-uppercase fw-bold mt-1">Judul Buku</div>
                    </div>
                </div>
            </div>
            <div class='col-md-3'>
                <div class='card text-white bg-success text-center shadow-sm border-0'>
                    <div class='card-body'>
                        <i class='bi bi-archive fs-2 mb-2'></i>
                        <h3 class='my-0 fw-bold'><?= $total_stok ?></h3>
                        <div class="text-white-50 small text-uppercase fw-bold mt-1">Stok Buku</div>
                    </div>
                </div>
            </div>
            <div class='col-md-3'>
                <div class='card text-white bg-info text-center shadow-sm border-0'>
                    <div class='card-body'>
                        <i class='bi bi-people fs-2 mb-2'></i>
                        <h3 class='my-0 fw-bold'><?= $total_user ?></h3>
                        <div class="text-white-50 small text-uppercase fw-bold mt-1">Pengguna</div>
                    </div>
                </div>
            </div>
            <div class='col-md-3'>
                <div class='card text-white bg-danger text-center shadow-sm border-0'>
                    <div class='card-body'>
                        <i class='bi bi-exclamation-triangle fs-2 mb-2'></i>
                        <h3 class='my-0 fw-bold'><?= $buku_habis ?></h3>
                        <div class="text-white-50 small text-uppercase fw-bold mt-1">Stok Habis</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Distribusi per Kategori & Pengguna Terbaru -->
        <div class='row'>
            <div class='col-md-6'>
                <div class='card mb-4 shadow-sm border-0'>
                    <div class='card-header bg-white pt-3 pb-2'>
                        <h6 class="fw-bold mb-0 text-muted"><i class="bi bi-pie-chart-fill me-2 text-primary"></i>Distribusi Kategori</h6>
                    </div>
                    <div class='card-body p-0'>
                        <table class='table table-hover mb-0'>
                            <thead class='table-light'>
                                <tr>
                                    <th class="ps-3">Kategori</th>
                                    <th>Judul</th>
                                    <th>Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($per_kategori as $k): ?>
                                <tr>
                                    <td class="ps-3"><?= esc($k['nama'] ?? 'Tanpa Kategori') ?></td>
                                    <td><?= $k['jumlah'] ?></td>
                                    <td><?= $k['total_stok'] ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class='col-md-6'>
                <div class='card mb-4 shadow-sm border-0'>
                    <div class='card-header bg-white pt-3 pb-2'>
                        <h6 class="fw-bold mb-0 text-muted"><i class="bi bi-person-plus-fill me-2 text-primary"></i>Pengguna Terbaru</h6>
                    </div>
                    <div class='card-body p-0'>
                        <table class='table table-hover mb-0'>
                            <thead class='table-light'>
                                <tr>
                                    <th class="ps-3">Nama</th>
                                    <th>Role</th>
                                    <th>Bergabung</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($user_terbaru as $u): ?>
                                <tr>
                                    <td class="ps-3"><?= esc($u['nama_lengkap']) ?></td>
                                    <td>
                                        <?php
                                        $badge = 'bg-secondary';
                                        if ($u['role'] === 'admin') $badge = 'bg-danger';
                                        if ($u['role'] === 'petugas') $badge = 'bg-warning text-dark';
                                        ?>
                                        <span class="badge <?= $badge ?>"><?= esc($u['role']) ?></span>
                                    </td>
                                    <td><?= format_tanggal($u['created_at']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- TAB 2: Manajemen Pengguna -->
    <div class="tab-pane fade <?= $active_tab == 'pengguna' ? 'show active' : '' ?>" id="pengguna" role="tabpanel" aria-labelledby="pengguna-tab">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white pt-3 pb-2 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-muted"><i class="bi bi-people-fill me-2 text-primary"></i>Daftar Seluruh Pengguna</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle border-top-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" width="50">No</th>
                                <th>Nama Lengkap</th>
                                <th>Username / Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Terakhir Login</th>
                                <th class="text-center" width="180">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($semua_pengguna)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">Tidak ada data pengguna.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($semua_pengguna as $i => $u): ?>
                                    <?php $isSelf = ($u['id'] == session()->get('user_id')); ?>
                                    <tr>
                                        <td class="text-center"><?= $i + 1 ?></td>
                                        <td>
                                            <div class="fw-bold"><?= esc($u['nama_lengkap']) ?></div>
                                            <?php if ($isSelf): ?>
                                                <span class="badge bg-primary mt-1">Anda</span>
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
                                            <small class="text-muted"><?= $u['last_login'] ? date('d M Y H:i', strtotime($u['last_login'])) : '-' ?></small>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center gap-1">
                                                <!-- Form Ubah Role -->
                                                <form action="<?= base_url('admin/ubah-role/' . $u['id']) ?>" method="post" class="d-flex gap-1 mb-0">
                                                    <?= csrf_field() ?>
                                                    <select name="role" class="form-select form-select-sm" style="width: 100px;" <?= $isSelf ? 'disabled' : '' ?>>
                                                        <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                                        <option value="petugas" <?= $u['role'] === 'petugas' ? 'selected' : '' ?>>Petugas</option>
                                                        <option value="anggota" <?= $u['role'] === 'anggota' ? 'selected' : '' ?>>Anggota</option>
                                                    </select>
                                                    <button type="submit" class="btn btn-sm btn-outline-primary" <?= $isSelf ? 'disabled' : '' ?> title="Simpan Role">
                                                        <i class="bi bi-save"></i>
                                                    </button>
                                                </form>

                                                <!-- Form Toggle Aktif -->
                                                <form action="<?= base_url('admin/toggle-aktif/' . $u['id']) ?>" method="post" class="mb-0">
                                                    <?= csrf_field() ?>
                                                    <?php if ($u['aktif']): ?>
                                                        <button type="submit" class="btn btn-sm btn-danger" <?= $isSelf ? 'disabled' : '' ?> title="Nonaktifkan Akun" onclick="return confirm('Yakin ingin menonaktifkan akun ini?')">
                                                            <i class="bi bi-power"></i>
                                                        </button>
                                                    <?php else: ?>
                                                        <button type="submit" class="btn btn-sm btn-success" <?= $isSelf ? 'disabled' : '' ?> title="Aktifkan Akun">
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
    </div>
</div>

<?= $this->endSection() ?>
