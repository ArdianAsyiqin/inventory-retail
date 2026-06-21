<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <span class="fw-semibold">Daftar Produk</span>
        <a href="/master/product/create" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Produk
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>SKU</th>
                        <th>Barcode</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Satuan</th>
                        <th>Harga Pokok</th>
                        <th>Harga Jual</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($products)): ?>
                    <tr><td colspan="10" class="text-center text-muted py-4">Belum ada data produk.</td></tr>
                <?php else: ?>
                    <?php foreach ($products as $i => $p): ?>
                    <tr>
                        <td class="text-muted"><?= $i + 1 ?></td>
                        <td><code><?= esc($p['sku']) ?></code></td>
                        <td><small><?= esc($p['barcode'] ?? '—') ?></small></td>
                        <td><?= esc($p['name']) ?></td>
                        <td><?= esc($p['category_name'] ?? '—') ?></td>
                        <td><?= esc($p['unit']) ?></td>
                        <td>Rp <?= number_format($p['price_cost'], 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($p['price_sell'], 0, ',', '.') ?></td>
                        <td>
                            <span class="badge <?= $p['is_active'] ? 'badge-active' : 'badge-inactive' ?>">
                                <?= $p['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                            </span>
                        </td>
                        <td>
                            <a href="/master/product/edit/<?= $p['id'] ?>" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="/master/product/delete/<?= $p['id'] ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Hapus produk ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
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