<?php
namespace App\Controllers\Master;
use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\CategoryModel;

class ProductController extends BaseController
{
    protected $model, $categoryModel;

    public function __construct()
    {
        $this->model         = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        return view('master/product/index', [
            'title'    => 'Data Produk',
            'products' => $this->model->getAllWithCategory(),
        ]);
    }

    public function create()
    {
        return view('master/product/form', [
            'title'      => 'Tambah Produk',
            'product'    => null,
            'categories' => $this->categoryModel->findAll(),
        ]);
    }

    public function store()
    {
        if (!$this->model->validate($this->request->getPost())) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }
        $this->model->insert([
            'sku'         => $this->request->getPost('sku'),
            'barcode'     => $this->request->getPost('barcode') ?: null,
            'name'        => $this->request->getPost('name'),
            'category_id' => $this->request->getPost('category_id') ?: null,
            'unit'        => $this->request->getPost('unit'),
            'price_cost'  => $this->request->getPost('price_cost') ?: 0,
            'price_sell'  => $this->request->getPost('price_sell') ?: 0,
            'is_active'   => 1,
        ]);
        return redirect()->to('/master/product')->with('success', 'Produk berhasil ditambahkan.');
    }

   public function edit($id)
{
    $category = $this->model->find($id);
    if (!$category) {
        return redirect()->to('/master/category')->with('error', 'Kategori tidak ditemukan.');
    }

    return view('master/category/form', [
        'title'      => 'Edit Kategori',
        'category'   => $category,
        'categories' => $this->model->where('id !=', $id)->findAll(),
    ]);
}

    public function update($id)
    {
        $rules = $this->model->getValidationRules();
        $rules['sku'] = "required|max_length[50]|is_unique[product.sku,id,{$id}]";
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->model->update($id, [
            'sku'         => $this->request->getPost('sku'),
            'barcode'     => $this->request->getPost('barcode') ?: null,
            'name'        => $this->request->getPost('name'),
            'category_id' => $this->request->getPost('category_id') ?: null,
            'unit'        => $this->request->getPost('unit'),
            'price_cost'  => $this->request->getPost('price_cost') ?: 0,
            'price_sell'  => $this->request->getPost('price_sell') ?: 0,
            'is_active'   => $this->request->getPost('is_active') ?? 1,
        ]);
        return redirect()->to('/master/product')->with('success', 'Produk berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return redirect()->to('/master/product')->with('success', 'Produk berhasil dihapus.');
    }
}