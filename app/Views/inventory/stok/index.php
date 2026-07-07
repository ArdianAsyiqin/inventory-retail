<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- Ringkasan -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 p-3 rounded">
                    <i class="bi bi-box text-primary fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Produk</div>
                    <div class="fw-bold fs-5"><?= $summary['total_produk'] ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-success bg-opacity-10 p-3 rounded">
                    <i class="bi bi-check-circle text-success fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Normal</div>
                    <div class="fw-bold fs-5"><?= $summary['normal'] ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-warning bg-opacity-10 p-3 rounded">
                    <i class="bi bi-exclamation-triangle text-warning fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Low Stock</div>
                    <div class="fw-bold fs-5"><?= $summary['low'] ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-danger bg-opacity-10 p-3 rounded">
                    <i class="bi bi-x-circle text-danger fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Out of Stock</div>
                    <div class="fw-bold fs-5"><?= $summary['out'] ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tab navigasi -->
<div class="card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <ul class="nav nav-tabs card-header-tabs">
            <li class="nav-item">
                <a class="nav-link active" href="/inventory/stok">
                    <i class="bi bi-table me-1"></i>Semua Stok
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/inventory/stok/per-produk">
                    <i class="bi bi-box me-1"></i>Per Produk
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/inventory/stok/per-lokasi">
                    <i class="bi bi-geo-alt me-1"></i>Per Lokasi
                </a>
            </li>
        </ul>

        <!-- Filter -->
        <div class="d-flex gap-2">
            <select id="filterStatus" class="form-select form-select-sm" style="width:150px">
                <option value="">Semua Status</option>
                <option value="NORMAL">Normal</option>
                <option value="LOW">Low Stock</option>
                <option value="OUT">Out of Stock</option>
            </select>
            <select id="filterTipe" class="form-select form-select-sm" style="width:150px">
                <option value="">Semua Lokasi</option>
                <option value="WAREHOUSE">Gudang</option>
                <option value="SHELF">Rak</option>
                <option value="RECEIVING">Penerimaan</option>
                <option value="BIN">Bin</option>
            </select>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="tabelStok">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>SKU</th>
                        <th>Nama Produk</th>
                        <th>Satuan</th>
                        <th>Lokasi</th>
                        <th>Tipe</th>
                        <th>Qty On Hand</th>
                        <th>Qty Allocated</th>
                        <th>Qty Tersedia</th>
                        <th>Min Stok</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($stok)): ?>
                    <tr>
                        <td colspan="11" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-2 opacity-25"></i>
                            Belum ada data stok. Mulai dengan melakukan penerimaan barang.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($stok as $i => $s): ?>
                    <tr data-status="<?= $s['status'] ?>" data-tipe="<?= $s['location_type'] ?>">
                        <td class="text-muted"><?= $i + 1 ?></td>
                        <td><code><?= esc($s['sku']) ?></code></td>
                        <td><?= esc($s['product_name']) ?></td>
                        <td><?= esc($s['unit']) ?></td>
                        <td>
                            <code><?= esc($s['location_code']) ?></code>
                            <small class="text-muted d-block"><?= esc($s['location_name'] ?? '') ?></small>
                        </td>
                        <td>
                            <?php
                            $tipeColor = [
                                'WAREHOUSE' => 'bg-warning bg-opacity-10 text-warning',
                                'SHELF'     => 'bg-success bg-opacity-10 text-success',
                                'RECEIVING' => 'bg-info bg-opacity-10 text-info',
                                'BIN'       => 'bg-secondary bg-opacity-10 text-secondary',
                            ];
                            ?>
                            <span class="badge <?= $tipeColor[$s['location_type']] ?? '' ?>">
                                <?= $s['location_type'] ?>
                            </span>
                        </td>
                        <td class="fw-semibold"><?= number_format($s['qty_on_hand'], 0) ?></td>
                        <td class="text-muted"><?= number_format($s['qty_allocated'], 0) ?></td>
                        <td class="fw-bold <?= $s['qty_available'] <= 0 ? 'text-danger' : '' ?>">
                            <?= number_format($s['qty_available'], 0) ?>
                        </td>
                        <td><?= $s['min_stock'] ?: '—' ?></td>
                        <td>
                            <?php if ($s['status'] === 'NORMAL'): ?>
                                <span class="badge badge-active">Normal</span>
                            <?php elseif ($s['status'] === 'LOW'): ?>
                                <span class="badge bg-warning text-dark">Low Stock</span>
                            <?php else: ?>
                                <span class="badge badge-inactive">Out of Stock</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
// Filter tabel
document.getElementById('filterStatus').addEventListener('change', filterTabel);
document.getElementById('filterTipe').addEventListener('change', filterTabel);

function filterTabel() {
    const status = document.getElementById('filterStatus').value;
    const tipe   = document.getElementById('filterTipe').value;

    document.querySelectorAll('#tabelStok tbody tr').forEach(row => {
        const matchStatus = !status || row.dataset.status === status;
        const matchTipe   = !tipe   || row.dataset.tipe   === tipe;
        row.style.display = (matchStatus && matchTipe) ? '' : 'none';
    });
}
</script>

<?= $this->endSection() ?>