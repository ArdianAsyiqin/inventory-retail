<?php
namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\SupplierModel;
use App\Models\ProductModel;
use App\Models\LocationModel;

class Dashboard extends Controller
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        return view('dashboard', [
            'title'          => 'Dashboard',
            'total_supplier' => (new SupplierModel())->where('is_active', 1)->countAllResults(),
            'total_product'  => (new ProductModel())->where('is_active', 1)->countAllResults(),
            'total_location' => (new LocationModel())->where('is_active', 1)->countAllResults(),
        ]);
    }
}