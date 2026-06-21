<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header bg-white py-3">
        <span class="fw-semibold"><?= esc($title) ?></span>
    </div>
    <div class="card-body p-4">
        <form action="/purchasing/po/store" method="post" id="formPO">
            <?= csrf_field() ?>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Supplier <span class="text-danger">*</span></label>
                    <select name="supplier_id" class="form-select" required>
                        <option value="">— Pilih Supplier —</option>
                        <?php foreach ($suppliers as $s): ?>
                            <option value="<?= $s['id'] ?>"><?= esc($s['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tanggal Order <span class="text-danger">*</span></label>
                    <input type="date" name="order_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Estimasi Tiba</label>
                    <input type="date" name="expected_date" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Catatan</label>
                    <textarea name="notes" class="form-control" rows="2"></textarea>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-semibold">Item Produk</span>
                <button type="button" class="btn btn-outline-primary btn-sm" id="btnAddRow">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Baris
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered" id="tableItems">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th style="width:130px">Qty Order</th>
                            <th style="width:160px">Harga Satuan</th>
                            <th style="width:160px">Total</th>
                            <th style="width:50px"></th>
                        </tr>
                    </thead>
                    <tbody id="itemRows">
                        <tr class="item-row">
                            <td>
                                <select name="product_id[]" class="form-select form-select-sm product-select">
                                    <option value="">— Pilih Produk —</option>
                                    <?php foreach ($products as $p): ?>
                                        <option value="<?= $p['id'] ?>" data-price="<?= $p['price_cost'] ?>">
                                            <?= esc($p['name']) ?> (<?= esc($p['unit']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td><input type="number" name="qty_order[]" class="form-control form-control-sm qty" min="1" value="1"></td>
                            <td><input type="number" name="unit_price[]" class="form-control form-control-sm price" min="0" value="0"></td>
                            <td><input type="text" class="form-control form-control-sm total" readonly value="0"></td>
                            <td><button type="button" class="btn btn-sm btn-outline-danger btn-remove"><i class="bi bi-x"></i></button></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan PO</button>
                <a href="/purchasing/po" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
const productOptions = `<?php foreach ($products as $p): ?><option value="<?= $p['id'] ?>" data-price="<?= $p['price_cost'] ?>"><?= esc($p['name']) ?> (<?= esc($p['unit']) ?>)</option><?php endforeach; ?>`;

function calcRow(row) {
    const qty   = parseFloat(row.querySelector('.qty').value) || 0;
    const price = parseFloat(row.querySelector('.price').value) || 0;
    row.querySelector('.total').value = (qty * price).toLocaleString('id-ID');
}

document.getElementById('btnAddRow').addEventListener('click', () => {
    const tbody = document.getElementById('itemRows');
    const newRow = document.createElement('tr');
    newRow.className = 'item-row';
    newRow.innerHTML = `
        <td><select name="product_id[]" class="form-select form-select-sm product-select">
            <option value="">— Pilih Produk —</option>${productOptions}
        </select></td>
        <td><input type="number" name="qty_order[]" class="form-control form-control-sm qty" min="1" value="1"></td>
        <td><input type="number" name="unit_price[]" class="form-control form-control-sm price" min="0" value="0"></td>
        <td><input type="text" class="form-control form-control-sm total" readonly value="0"></td>
        <td><button type="button" class="btn btn-sm btn-outline-danger btn-remove"><i class="bi bi-x"></i></button></td>`;
    tbody.appendChild(newRow);
    bindRow(newRow);
});

function bindRow(row) {
    row.querySelector('.product-select').addEventListener('change', function() {
        const price = this.selectedOptions[0]?.dataset.price || 0;
        row.querySelector('.price').value = price;
        calcRow(row);
    });
    row.querySelector('.qty').addEventListener('input',   () => calcRow(row));
    row.querySelector('.price').addEventListener('input', () => calcRow(row));
    row.querySelector('.btn-remove').addEventListener('click', () => row.remove());
}

document.querySelectorAll('.item-row').forEach(bindRow);
</script>

<?= $this->endSection() ?>