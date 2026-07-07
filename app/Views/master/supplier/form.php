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

        <?php
            $action = $supplier
                ? "/master/supplier/update/{$supplier['id']}"
                : '/master/supplier/store';
        ?>

        <form action="<?= $action ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kode Supplier <span class="text-danger">*</span></label>
                <input type="text" name="code" class="form-control"
                       value="<?= old('code', $supplier['code'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Supplier <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control"
                       value="<?= old('name', $supplier['name'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Contact Person</label>
                <input type="text" name="contact_person" class="form-control"
                       value="<?= old('contact_person', $supplier['contact_person'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Telepon</label>
                <input type="text" name="phone" class="form-control"
                       value="<?= old('phone', $supplier['phone'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Alamat</label>
                <textarea name="address" class="form-control" rows="3"><?= old('address', $supplier['address'] ?? '') ?></textarea>
            </div>

            <?php if ($supplier): ?>
            <div class="mb-3">
                <label class="form-label fw-semibold">Status</label>
                <select name="is_active" class="form-select">
                    <option value="1" <?= ($supplier['is_active'] ?? 1) == 1 ? 'selected' : '' ?>>Aktif</option>
                    <option value="0" <?= ($supplier['is_active'] ?? 1) == 0 ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>
            <?php endif; ?>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Simpan
                </button>
                <a href="/master/supplier" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>

<?= $this->endSection() ?>