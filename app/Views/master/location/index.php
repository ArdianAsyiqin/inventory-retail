<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <span class="fw-semibold">Daftar Lokasi</span>
        <a href="/master/location/create" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Lokasi
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Tipe</th>
                    <th>Parent</th>
                    <th>Min Stok</th>
                    <th>Max Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($locations)): ?>
                <tr><td colspan="9" class="text-center text-muted py-4">Belum ada data lokasi.</td></tr>
            <?php else: ?>
                <?php
                $typeColors = [
                    'RECEIVING' => 'bg-info bg-opacity-10 text-info',
                    'WAREHOUSE' => 'bg-warning bg-opacity-10 text-warning',
                    'SHELF'     => 'bg-success bg-opacity-10 text-success',
                    'BIN'       => 'bg-secondary bg-opacity-10 text-secondary',
                ];
                foreach ($locations as $i => $l): ?>
                <tr>
                    <td class="text-muted"><?= $i + 1 ?></td>
                    <td><code><?= esc($l['code']) ?></code></td>
                    <td><?= esc($l['name'] ?? '—') ?></td>
                    <td>
                        <span class="badge <?= $typeColors[$l['location_type']] ?? '' ?>">
                            <?= esc($l['location_type']) ?>
                        </span>
                    </td>
                    <td><?= esc($l['parent_name'] ?? '—') ?></td>
                    <td><?= $l['min_stock'] ?></td>
                    <td><?= $l['max_stock'] ?? '—' ?></td>
                    <td>
                        <span class="badge <?= $l['is_active'] ? 'badge-active' : 'badge-inactive' ?>">
                            <?= $l['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                        </span>
                    </td>
                    <td>
                        <a href="/master/location/edit/<?= $l['id'] ?>" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="/master/location/delete/<?= $l['id'] ?>"
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Hapus lokasi ini?')">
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

<?= $this->endSection() ?>