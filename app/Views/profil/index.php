<?php

/**
 * @var array{npm:string, nama:string, prodi:string, angkatan:string, ipk:float, matkul:array<string>} $profil
 */
?>
<?php $this->extend('layout/main'); ?>

<?php $this->section('content'); ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-person-circle me-2"></i>
                    Profil Saya
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <img src="<?= esc(avatar_url($profil['nama'])) ?>" alt="Avatar <?= esc($profil['nama']) ?>" class="rounded-circle mb-3" width="140" height="140">
                        <div class="fs-4 fw-bold mb-1"><?= esc(inisial_nama($profil['nama'])) ?></div>
                    </div>
                    <div class="col-md-8">
                        <table class="table table-borderless">
                            <tr>
                                <th width="120">NPM</th>
                                <td>: <?= esc($profil['npm']) ?></td>
                            </tr>
                            <tr>
                                <th>Nama Lengkap</th>
                                <td>: <?= esc($profil['nama']) ?></td>
                            </tr>
                            <tr>
                                <th>Program Studi</th>
                                <td>: <?= esc($profil['prodi']) ?></td>
                            </tr>
                            <tr>
                                <th>Angkatan</th>
                                <td>: <?= esc($profil['angkatan']) ?></td>
                            </tr>
                            <tr>
                                <th>IPK</th>
                                <td>:
                                    <?php
                                    $ipk = $profil['ipk'];
                                    $badgeClass = $ipk >= 3.5 ? 'bg-success' : ($ipk >= 3.0 ? 'bg-warning' : 'bg-danger');
                                    ?>
                                    <span class="badge <?= $badgeClass ?> fs-6">
                                        <?= esc(number_format($ipk, 2)) ?>
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>Mata Kuliah yang Sedang Diambil:</h6>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($profil['matkul'] as $matkul): ?>
                                <li class="list-group-item px-0">
                                    <i class="bi bi-book me-2 text-primary"></i>
                                    <?= esc($matkul) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kartu Pengaturan Akun -->
        <div class="card shadow mt-4 mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-muted"><i class="bi bi-gear me-2"></i> PENGATURAN AKUN</h6>
            </div>
            <div class="list-group list-group-flush">
                <a href="<?= base_url('akun/ganti-password') ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                    <div>
                        <i class="bi bi-key text-secondary me-3 fs-5 align-middle"></i> 
                        <span class="align-middle">Ganti Password</span>
                    </div>
                    <i class="bi bi-chevron-right text-muted"></i>
                </a>
                <a href="<?= base_url('logout') ?>" class="list-group-item list-group-item-action text-danger d-flex justify-content-between align-items-center py-3">
                    <div>
                        <i class="bi bi-box-arrow-right me-3 fs-5 align-middle"></i> 
                        <span class="align-middle">Keluar dari Akun</span>
                    </div>
                </a>
            </div>
        </div>

    </div>
</div>

<?php $this->endSection(); ?>