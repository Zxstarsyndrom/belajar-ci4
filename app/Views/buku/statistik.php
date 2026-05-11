<?php
/**
 * @var string $title
 * @var array $statistik
 */
?>
<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class='d-flex justify-content-between align-items-center mb-4'>
    <div>
        <h2><i class='bi bi-bar-chart'></i> Statistik Buku</h2>
        <p class='text-muted mb-0'>Ringkasan data koleksi perpustakaan</p>
    </div>
    <a href='<?= base_url('buku') ?>' class='btn btn-outline-secondary'>
        <i class='bi bi-arrow-left'></i> Kembali ke Daftar
    </a>
</div>

<!-- Row 1: KPI Cards -->
<div class='row mb-4'>
    <div class='col-md-4'>
        <div class='card text-bg-primary shadow-sm h-100'>
            <div class='card-body text-center'>
                <h5 class='card-title'>Total Buku</h5>
                <h1 class='display-4 fw-bold'><?= $statistik['total'] ?></h1>
                <p class='card-text'>Judul Tersedia</p>
            </div>
        </div>
    </div>
    <div class='col-md-4'>
        <div class='card text-bg-success shadow-sm h-100'>
            <div class='card-body text-center'>
                <h5 class='card-title'>Total Stok</h5>
                <h1 class='display-4 fw-bold'><?= $statistik['total_stok'] ?></h1>
                <p class='card-text'>Eksemplar Buku</p>
            </div>
        </div>
    </div>
    <div class='col-md-4'>
        <div class='card text-bg-info text-white shadow-sm h-100'>
            <div class='card-body text-center'>
                <h5 class='card-title'>Rata-rata Stok</h5>
                <h1 class='display-4 fw-bold'>
                    <?= $statistik['total'] > 0 ? number_format($statistik['total_stok'] / $statistik['total'], 1) : 0 ?>
                </h1>
                <p class='card-text'>Eksemplar per Judul</p>
            </div>
        </div>
    </div>
</div>

<!-- Row 2: Tabel Kategori & Top 5 -->
<div class='row mb-4'>
    <div class='col-md-7'>
        <div class='card shadow-sm h-100'>
            <div class='card-header bg-dark text-white'>
                <h5 class='mb-0'>Distribusi Buku per Kategori</h5>
            </div>
            <div class='card-body'>
                <div class='table-responsive'>
                    <table class='table table-hover align-middle'>
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th class='text-center'>Jumlah Judul</th>
                                <th class='text-center'>Total Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($statistik['per_kategori'] as $kat): ?>
                            <tr>
                                <td><?= esc($kat['nama'] ?: 'Tanpa Kategori') ?></td>
                                <td class='text-center'><span class='badge bg-primary'><?= $kat['jumlah'] ?></span></td>
                                <td class='text-center'><span class='badge bg-success'><?= $kat['total_stok'] ?: 0 ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class='col-md-5'>
        <div class='card shadow-sm h-100'>
            <div class='card-header bg-warning'>
                <h5 class='mb-0'><i class='bi bi-star-fill'></i> 5 Buku Stok Terbanyak</h5>
            </div>
            <div class='card-body p-0'>
                <ul class='list-group list-group-flush'>
                    <?php foreach ($statistik['stok_terbanyak'] as $buku): ?>
                    <li class='list-group-item d-flex justify-content-between align-items-center'>
                        <div>
                            <strong><?= esc($buku['judul']) ?></strong><br>
                            <small class='text-muted'><?= esc($buku['kode_buku']) ?></small>
                        </div>
                        <span class='badge bg-success rounded-pill px-3 py-2'><?= $buku['stok'] ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Row 3: Stok Habis -->
<div class='row'>
    <div class='col-12'>
        <div class='card shadow-sm'>
            <div class='card-header bg-danger text-white d-flex justify-content-between align-items-center'>
                <h5 class='mb-0'><i class='bi bi-exclamation-triangle-fill'></i> Buku Perlu Restock (Stok 0)</h5>
                <span class='badge bg-light text-danger'><?= count($statistik['stok_habis']) ?> Buku</span>
            </div>
            <div class='card-body'>
                <?php if (empty($statistik['stok_habis'])): ?>
                    <p class='text-muted mb-0 text-center py-3'>Tidak ada buku yang kehabisan stok saat ini.</p>
                <?php else: ?>
                    <div class='table-responsive'>
                        <table class='table table-hover align-middle mb-0'>
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Judul</th>
                                    <th>Penulis</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($statistik['stok_habis'] as $buku): ?>
                                <tr>
                                    <td><code><?= esc($buku['kode_buku']) ?></code></td>
                                    <td><strong><?= esc($buku['judul']) ?></strong></td>
                                    <td><?= esc($buku['penulis']) ?></td>
                                    <td>
                                        <a href='<?= base_url('buku/edit/' . $buku['id']) ?>' class='btn btn-sm btn-outline-primary'>
                                            Update Stok
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
