<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Inventory Retail') ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f5f6fa; }
        .sidebar {
            width: 240px; min-height: 100vh;
            background: #1e2a3a; color: #cdd5e0;
            position: fixed; top: 0; left: 0;
            overflow-y: auto;
        }
        .sidebar .brand {
            padding: 20px; font-size: 1.1rem;
            font-weight: 700; color: #fff;
            border-bottom: 1px solid #2e3f55;
        }
        .sidebar .nav-label {
            font-size: .7rem; text-transform: uppercase;
            letter-spacing: .08em; color: #5a7290;
            padding: 18px 20px 6px;
        }
        .sidebar a {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 20px; color: #cdd5e0;
            text-decoration: none; font-size: .9rem;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #253549; color: #fff;
        }
        .sidebar a i { width: 18px; }
        .main { margin-left: 240px; padding: 28px; }
        .topbar {
            background: #fff; border-bottom: 1px solid #e2e6ea;
            padding: 14px 28px; margin: -28px -28px 28px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .topbar h5 { margin: 0; font-weight: 600; color: #1e2a3a; }
        .card { border: none; box-shadow: 0 1px 4px rgba(0,0,0,.07); }
        .btn-primary { background: #2563eb; border-color: #2563eb; }
        .btn-primary:hover { background: #1d4ed8; border-color: #1d4ed8; }
        .table th { font-size: .8rem; text-transform: uppercase; letter-spacing: .04em; color: #6b7280; }
        .badge-active   { background: #dcfce7; color: #166534; padding: 4px 10px; border-radius: 20px; }
        .badge-inactive { background: #fee2e2; color: #991b1b; padding: 4px 10px; border-radius: 20px; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand"><i class="bi bi-box-seam me-2"></i>Inventory Retail</div>

    <div class="nav-label">Menu Utama</div>
    <a href="/dashboard" class="<?= uri_string() === 'dashboard' ? 'active' : '' ?>">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <div class="nav-label">Master Data</div>
    <a href="/master/supplier" class="<?= str_contains(uri_string(), 'master/supplier') ? 'active' : '' ?>">
        <i class="bi bi-truck"></i> Supplier
    </a>
    <a href="/master/category" class="<?= str_contains(uri_string(), 'master/category') ? 'active' : '' ?>">
        <i class="bi bi-tags"></i> Kategori
    </a>
    <a href="/master/product" class="<?= str_contains(uri_string(), 'master/product') ? 'active' : '' ?>">
        <i class="bi bi-box"></i> Produk
    </a>
    <a href="/master/location" class="<?= str_contains(uri_string(), 'master/location') ? 'active' : '' ?>">
        <i class="bi bi-geo-alt"></i> Lokasi
    </a>

    <div class="nav-label">Pembelian</div>
    <a href="/purchasing/po" class="<?= str_contains(uri_string(), 'purchasing/po') ? 'active' : '' ?>">
        <i class="bi bi-cart-plus"></i> Purchase Order
    </a>
    <a href="/purchasing/receiving" class="<?= str_contains(uri_string(), 'purchasing/receiving') ? 'active' : '' ?>">
        <i class="bi bi-inbox-fill"></i> Penerimaan
    </a>

    <div class="nav-label">Inventaris</div>
    <a href="/inventory/stok" class="<?= str_contains(uri_string(), 'inventory/stok') ? 'active' : '' ?>">
        <i class="bi bi-stack"></i> Status Stok
    </a>
    <a href="/inventory/transfer" class="<?= str_contains(uri_string(), 'inventory/transfer') ? 'active' : '' ?>">
        <i class="bi bi-arrow-left-right"></i> Transfer Stok
    </a>
    <a href="/inventory/picking" class="<?= str_contains(uri_string(), 'inventory/picking') ? 'active' : '' ?>">
        <i class="bi bi-list-check"></i> Picking List
    </a>

    <div class="nav-label">Transaksi</div>
    <a href="/sales" class="<?= str_contains(uri_string(), 'sales') ? 'active' : '' ?>">
        <i class="bi bi-bag-check"></i> Penjualan
    </a>

    <div class="nav-label">Akun</div>
    <a href="/logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="main">
    <div class="topbar">
        <h5><?= esc($title ?? 'Dashboard') ?></h5>
        <span class="text-muted small">
            <i class="bi bi-person-circle me-1"></i>
            <?= esc(session()->get('user_name')) ?>
            <span class="badge bg-secondary ms-1"><?= esc(session()->get('user_role')) ?></span>
        </span>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
</body>
</html>