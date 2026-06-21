<?php
namespace App\Controllers\Master;
use App\Controllers\BaseController;
use App\Models\SupplierModel;

class SupplierController extends BaseController
{
    protected $model;

    public function __construct() { $this->model = new SupplierModel(); }

    public function index()
    {
        return view('master/supplier/index', [
            'title'     => 'Data Supplier',
            'suppliers' => $this->model->orderBy('id')->findAll(),
        ]);
    }

    public function create()
    {
        return view('master/supplier/form', ['title' => 'Tambah Supplier', 'supplier' => null]);
    }

    public function store()
    {
        if (!$this->model->validate($this->request->getPost())) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }
        $this->model->insert([
            'code'           => $this->request->getPost('code'),
            'name'           => $this->request->getPost('name'),
            'contact_person' => $this->request->getPost('contact_person'),
            'phone'          => $this->request->getPost('phone'),
            'address'        => $this->request->getPost('address'),
            'is_active'      => 1,
        ]);
        return redirect()->to('/master/supplier')->with('success', 'Supplier berhasil ditambahkan.');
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
        $rules['code'] = "required|max_length[50]|is_unique[supplier.code,id,{$id}]";
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->model->update($id, [
            'code'           => $this->request->getPost('code'),
            'name'           => $this->request->getPost('name'),
            'contact_person' => $this->request->getPost('contact_person'),
            'phone'          => $this->request->getPost('phone'),
            'address'        => $this->request->getPost('address'),
            'is_active'      => $this->request->getPost('is_active') ?? 1,
        ]);
        return redirect()->to('/master/supplier')->with('success', 'Supplier berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return redirect()->to('/master/supplier')->with('success', 'Supplier berhasil dihapus.');
    }
}