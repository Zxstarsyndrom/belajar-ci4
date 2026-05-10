<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Galeri</h1>
        <p class="text-muted mb-0">
            <?= empty($kategoriTerpilih) ? 'Semua kategori' : 'Kategori: ' . esc(ucfirst($kategoriTerpilih)) ?>
        </p>
    </div>
</div>

<div class="mb-4">
    <a href="<?= base_url('galeri') ?>" class="btn btn-sm <?= empty($kategoriTerpilih) ? 'btn-primary' : 'btn-outline-primary' ?> me-2 mb-2">Semua</a>
    <?php foreach ($categories as $kategori): ?>
        <a href="<?= base_url('galeri') . '?kategori=' . urlencode($kategori) ?>" class="btn btn-sm <?= $kategoriTerpilih === $kategori ? 'btn-primary' : 'btn-outline-primary' ?> me-2 mb-2">
            <?= esc(ucfirst($kategori)) ?>
        </a>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <?php if (empty($items)): ?>
        <div class="col-12">
            <div class="alert alert-warning">Tidak ada item galeri untuk kategori <?= esc($kategoriTerpilih) ?>.</div>
        </div>
    <?php endif; ?>

    <?php foreach ($items as $item): ?>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <img src="<?= esc($item['url_gambar']) ?>" class="card-img-top" alt="<?= esc($item['judul']) ?>">
                <div class="card-body d-flex flex-column">
                    <div class="mb-2">
                        <span class="badge bg-secondary text-capitalize"><?= esc($item['kategori']) ?></span>
                    </div>
                    <h5 class="card-title"><?= esc($item['judul']) ?></h5>
                    <p class="card-text text-muted mb-3">
                        <?= esc(truncate_text($item['deskripsi'], 120)) ?>
                    </p>
                    <div class="mt-auto">
                        <a href="<?= base_url('galeri') . '?kategori=' . urlencode($item['kategori']) ?>" class="btn btn-sm btn-outline-primary">
                            Lihat kategori <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?= $this->endSection() ?>