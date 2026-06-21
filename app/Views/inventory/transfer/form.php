<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header bg-white py-3">
        <span class="fw-semibold"><?= esc($title) ?></span>
    </div>
    <div class="card-body p-4">
        <form action="/inventory/transfer/store" method="post">
            <?= csrf_field() ?>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tanggal Request <span class="text-danger">*</span></label>
                    <input type="date" name="request_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Catatan</label>
                    <input type="text" name="notes" class="form-control" placeholder="Keterangan transfer...">
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-semibold">Item Transfer</span>
                <button type="button" class="btn btn-outline-primary btn-sm" id="btnAddRow">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Baris
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th style="width:120px">Qty</th>
                            <th>Dari Lokasi (Gudang)</th>
                            <th>Ke Lokasi (Rak)</th>
                            <th style="width:50px"></th>
                        </tr>
                    </thead>
                    <tbody id="itemRows">
                        <tr class="item-row">
                            <td>
                                <select name="product_id[]" class="form-select form-select-sm">
                                    <option value="">— Pilih Produk —</option>
                                    <?php foreach ($products as $p): ?>
                                        <option value="<?= $p['id'] ?>"><?= esc($p['name']) ?> (<?= esc($p['unit']) ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <input type="number" name="qty_requested[]" class="form-control form-control-sm" min="1" value="1">
                            </td>
                            <td>
                                <select name="from_location_id[]" class="form-select form-select-sm">
                                    <option value="">— Pilih Lokasi —</option>
                                    <?php foreach ($warehouses as $l): ?>
                                        <option value="<?= $l['id'] ?>"><?= esc($l['code']) ?> — <?= esc($l['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <select name="to_location_id[]" class="form-select form-select-sm">
                                    <option value="">— Pilih Lokasi —</option>
                                    <?php foreach ($shelves as $l): ?>
                                        <option value="<?= $l['id'] ?>"><?= esc($l['code']) ?> — <?= esc($l['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-danger btn-remove">
                                    <i class="bi bi-x"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Request</button>
                <a href="/inventory/transfer" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('btnAddRow').addEventListener('click', () => {
    const tbody  = document.getElementById('itemRows');
    const newRow = document.querySelector('.item-row').cloneNode(true);
    newRow.querySelectorAll('select').forEach(s => s.selectedIndex = 0);
    newRow.querySelector('input').value = 1;
    newRow.querySelector('.btn-remove').addEventListener('click', () => newRow.remove());
    tbody.appendChild(newRow);
});

document.querySelectorAll('.btn-remove').forEach(btn => {
    btn.addEventListener('click', () => btn.closest('tr').remove());
});
</script>

<?= $this->endSection() ?>