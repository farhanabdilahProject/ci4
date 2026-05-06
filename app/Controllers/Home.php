<?php

namespace App\Controllers;

use App\Models\StudentModel;
use App\Models\MajorModel;

class Home extends BaseController
{
    public function index()
    {
        $mhsModel = new StudentModel();
        $jurusanModel = new MajorModel();

        $data = [
            'title' => 'Dashboard',
            'total_mhs' => $mhsModel->countAll(),
            'total_jurusan' => $jurusanModel->countAll()
        ];

        return view('dashboard', $data);
    }
}