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
                <a class="nav-link" href="/inventory/stok/per-produk">
                    <i class="bi bi-box me-1"></i>Per Produk
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" href="/inventory/stok/per-lokasi">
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
                        <th>Kode Lokasi</th>
                        <th>Nama Lokasi</th>
                        <th>Tipe</th>
                        <th>Jumlah Produk</th>
                        <th>Total Stok</th>
                        <th>Min Stok</th>
                        <th>Max Stok</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($data)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data.</td></tr>
                <?php else: ?>
                    <?php
                    $tipeColor = [
                        'WAREHOUSE' => 'bg-warning bg-opacity-10 text-warning',
                        'SHELF'     => 'bg-success bg-opacity-10 text-success',
                        'RECEIVING' => 'bg-info bg-opacity-10 text-info',
                        'BIN'       => 'bg-secondary bg-opacity-10 text-secondary',
                    ];
                    foreach ($data as $i => $d): ?>
                    <tr>
                        <td class="text-muted"><?= $i + 1 ?></td>
                        <td><code><?= esc($d['location_code']) ?></code></td>
                        <td><?= esc($d['location_name'] ?? '—') ?></td>
                        <td>
                            <span class="badge <?= $tipeColor[$d['location_type']] ?? '' ?>">
                                <?= $d['location_type'] ?>
                            </span>
                        </td>
                        <td><?= $d['jumlah_produk'] ?></td>
                        <td class="fw-bold"><?= number_format($d['total_on_hand'], 0) ?></td>
                        <td><?= $d['min_stock'] ?: '—' ?></td>
                        <td><?= $d['max_stock'] ?: '—' ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>