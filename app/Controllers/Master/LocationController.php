<?php
namespace App\Controllers\Master;
use App\Controllers\BaseController;
use App\Models\LocationModel;

class LocationController extends BaseController
{
    protected $model;

    public function __construct() { $this->model = new LocationModel(); }

    public function index()
    {
        return view('master/location/index', [
            'title'     => 'Data Lokasi',
            'locations' => $this->model->getAllWithParent(),
        ]);
    }

    public function create()
    {
        return view('master/location/form', [
            'title'     => 'Tambah Lokasi',
            'location'  => null,
            'locations' => $this->model->findAll(),
        ]);
    }

    public function store()
    {
        if (!$this->model->validate($this->request->getPost())) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }
        $this->model->insert([
            'store_id'      => 1,
            'code'          => $this->request->getPost('code'),
            'name'          => $this->request->getPost('name'),
            'location_type' => $this->request->getPost('location_type'),
            'parent_id'     => $this->request->getPost('parent_id') ?: null,
            'capacity'      => $this->request->getPost('capacity') ?: null,
            'min_stock'     => $this->request->getPost('min_stock') ?: 0,
            'max_stock'     => $this->request->getPost('max_stock') ?: null,
            'is_active'     => 1,
        ]);
        return redirect()->to('/master/location')->with('success', 'Lokasi berhasil ditambahkan.');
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
        $rules['code'] = "required|max_length[50]|is_unique[location.code,id,{$id}]";
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->model->update($id, [
            'code'          => $this->request->getPost('code'),
            'name'          => $this->request->getPost('name'),
            'location_type' => $this->request->getPost('location_type'),
            'parent_id'     => $this->request->getPost('parent_id') ?: null,
            'capacity'      => $this->request->getPost('capacity') ?: null,
            'min_stock'     => $this->request->getPost('min_stock') ?: 0,
            'max_stock'     => $this->request->getPost('max_stock') ?: null,
            'is_active'     => $this->request->getPost('is_active') ?? 1,
        ]);
        return redirect()->to('/master/location')->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return redirect()->to('/master/location')->with('success', 'Lokasi berhasil dihapus.');
    }
}