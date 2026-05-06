<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\StudentModel;

class StudentController extends BaseController
{
    protected $studentModel;

    public function __construct() {
        $this->studentModel = new StudentModel();
    }

    public function index() {
        $data = [
            'title' => 'Daftar Mahasiswa',
            'students' => $this->studentModel->findAll()
        ];
        return view('students/index', $data);
    }

    public function create() {
        return view('students/create', ['title' => 'Tambah Mahasiswa']);
    }

    public function save() {
        $this->studentModel->save([
            'nim'     => $this->request->getPost('nim'),
            'name'    => $this->request->getPost('name'),
            'gender'  => $this->request->getPost('gender'),
            'pob'     => $this->request->getPost('pob'),
            'dob'     => $this->request->getPost('dob'),
            'address' => $this->request->getPost('address'),
        ]);
        return redirect()->to('/students');
    }

    public function edit($id) {
        $data = [
            'title' => 'Edit Mahasiswa',
            'student' => $this->studentModel->find($id)
        ];
        return view('students/edit', $data);
    }

    public function update($id) {
        $this->studentModel->update($id, [
            'nim'     => $this->request->getPost('nim'),
            'name'    => $this->request->getPost('name'),
            'gender'  => $this->request->getPost('gender'),
            'pob'     => $this->request->getPost('pob'),
            'dob'     => $this->request->getPost('dob'),
            'address' => $this->request->getPost('address'),
        ]);
        return redirect()->to('/students');
    }

    public function delete($id) {
        $this->studentModel->delete($id);
        return redirect()->to('/students');
    }
}