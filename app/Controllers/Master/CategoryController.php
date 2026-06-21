<?php
namespace App\Controllers\Master;
use App\Controllers\BaseController;
use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    protected $model;

    public function __construct() { $this->model = new CategoryModel(); }

    public function index()
    {
        return view('master/category/index', [
            'title'      => 'Data Kategori',
            'categories' => $this->model->getAllWithParent(),
        ]);
    }

    public function create()
    {
        return view('master/category/form', [
            'title'      => 'Tambah Kategori',
            'category'   => null,
            'categories' => $this->model->findAll(),
        ]);
    }

    public function store()
    {
        if (!$this->model->validate($this->request->getPost())) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }
        $this->model->insert([
            'name'      => $this->request->getPost('name'),
            'parent_id' => $this->request->getPost('parent_id') ?: null,
        ]);
        return redirect()->to('/master/category')->with('success', 'Kategori berhasil ditambahkan.');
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
        if (!$this->validate(['name' => 'required|max_length[100]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->model->update($id, [
            'name'      => $this->request->getPost('name'),
            'parent_id' => $this->request->getPost('parent_id') ?: null,
        ]);
        return redirect()->to('/master/category')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return redirect()->to('/master/category')->with('success', 'Kategori berhasil dihapus.');
    }
}