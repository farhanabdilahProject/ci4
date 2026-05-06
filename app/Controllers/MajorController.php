<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MajorModel;

class MajorController extends BaseController
{
    protected $majorModel;

    public function __construct()
    {
        $this->majorModel = new MajorModel();
    }

    public function index()
    {
        $data = [
            'title'  => 'Daftar Program Studi',
            'majors' => $this->majorModel->findAll(),
        ];
        return view('major/index', $data);
    }

    public function create()
    {
        return view('major/create', ['title' => 'Tambah Program Studi']);
    }

    public function save()
    {
        $this->majorModel->save(['major_name' => $this->request->getPost('major_name')]);
        return redirect()->to('/major');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Program Studi',
            'major' => $this->majorModel->find($id)
        ];
        return view('major/edit', $data);
    }

    public function update($id)
    {
        $this->majorModel->update($id, ['major_name' => $this->request->getPost('major_name')]);
        return redirect()->to('/major');
    }

    public function delete($id)
    {
        $this->majorModel->delete($id);
        return redirect()->to('/major');
    }
}