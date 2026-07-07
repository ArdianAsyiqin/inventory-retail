<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header bg-white py-3">
        <ul class="nav nav-tabs card-header-tabs">
            <li class="nav-item">
                <a class="nav-link" href="/inventory/stok">
                    <i class="bi bi-table me-1"></i>Semua Stok
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" href="/inventory/stok/per-produk">
                    <i class="bi bi-box me-1"></i>Per Produk
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/inventory/stok/per-lokasi">
                    <i class="bi bi-geo-alt me-1"></i>Per Lokasi
                </a>
            </li>
        </ul>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>SKU</th>
                        <th>Nama Produk</th>
                        <th>Satuan</th>
                        <th>Total On Hand</th>
                        <th>Total Allocated</th>
                        <th>Total Tersedia</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($data)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data stok.</td></tr>
                <?php else: ?>
                    <?php foreach ($data as $i => $d): ?>
                    <tr>
                        <td class="text-muted"><?= $i + 1 ?></td>
                        <td><code><?= esc($d['sku']) ?></code></td>
                        <td><?= esc($d['product_name']) ?></td>
                        <td><?= esc($d['unit']) ?></td>
                        <td><?= number_format($d['total_on_hand'], 0) ?></td>
                        <td class="text-muted"><?= number_format($d['total_allocated'], 0) ?></td>
                        <td class="fw-bold <?= $d['total_available'] <= 0 ? 'text-danger' : 'text-success' ?>">
                            <?= number_format($d['total_available'], 0) ?>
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