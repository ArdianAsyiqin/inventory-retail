<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card">
    <div class="card-header bg-white py-3">
        <span class="fw-semibold"><?= esc($title) ?></span>
    </div>
    <div class="card-body p-4">
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                <?php foreach (session()->getFlashdata('errors') as $e): ?>
                    <li><?= esc($e) ?></li>
                <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php $action = $location ? "/master/location/update/{$location['id']}" : '/master/location/store'; ?>
        <form action="<?= $action ?>" method="post">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Kode Lokasi <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control" placeholder="GUD-A-01"
                           value="<?= old('code', $location['code'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Lokasi</label>
                    <input type="text" name="name" class="form-control"
                           value="<?= old('name', $location['name'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tipe Lokasi <span class="text-danger">*</span></label>
                    <select name="location_type" class="form-select" required>
                        <?php foreach (['RECEIVING','WAREHOUSE','SHELF','BIN'] as $t): ?>
                            <option value="<?= $t ?>"
                                <?= old('location_type', $location['location_type'] ?? '') === $t ? 'selected' : '' ?>>
                                <?= $t ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Parent Lokasi</label>
                    <select name="parent_id" class="form-select">
                        <option value="">— Tidak ada —</option>
                        <?php foreach ($locations as $l): ?>
                            <option value="<?= $l['id'] ?>"
                                <?= old('parent_id', $location['parent_id'] ?? '') == $l['id'] ? 'selected' : '' ?>>
                                <?= esc($l['code']) ?> — <?= esc($l['name'] ?? '') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kapasitas</label>
                    <input type="number" name="capacity" class="form-control" min="0"
                           value="<?= old('capacity', $location['capacity'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Min Stok</label>
                    <input type="number" name="min_stock" class="form-control" min="0"
                           value="<?= old('min_stock', $location['min_stock'] ?? 0) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Max Stok</label>
                    <input type="number" name="max_stock" class="form-control" min="0"
                           value="<?= old('max_stock', $location['max_stock'] ?? '') ?>">
                </div>
                <?php if ($location): ?>
                <div class="col-12">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1" <?= ($location['is_active'] ?? 1) == 1 ? 'selected' : '' ?>>Aktif</option>
                        <option value="0" <?= ($location['is_active'] ?? 1) == 0 ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                </div>
                <?php endif; ?>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Simpan
                </button>
                <a href="/master/location" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>

<?= $this->endSection() ?>