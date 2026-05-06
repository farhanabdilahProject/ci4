<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --- AUTHENTICATION (LOGIN/LOGOUT) ---
$routes->get('/login', 'AuthController::index');           // Halaman Form Login
$routes->post('/login/process', 'AuthController::login');  // Proses Verifikasi Login
$routes->get('/logout', 'AuthController::logout');         // Proses Logout

// --- DASHBOARD ---
$routes->get('/', 'Home::index');                          // Halaman Utama/Dashboard

// --- KELOMPOK ROUTES MAHASISWA (STUDENTS) ---
// Pastikan akses di browser menggunakan 'students' (dengan 's')
$routes->group('students', function($routes) {
    $routes->get('/', 'StudentController::index');                // Daftar Mahasiswa
    $routes->get('create', 'StudentController::create');          // Form Tambah Mahasiswa
    $routes->post('save', 'StudentController::save');             // Simpan Mahasiswa Baru
    $routes->get('edit/(:num)', 'StudentController::edit/$1');      // Form Edit Mahasiswa
    $routes->post('update/(:num)', 'StudentController::update/$1');  // Update Data Mahasiswa
    $routes->delete('delete/(:num)', 'StudentController::delete/$1'); // Hapus Data Mahasiswa
});

// --- KELOMPOK ROUTES JURUSAN (MAJOR) ---
$routes->group('major', function($routes) {
    $routes->get('/', 'MajorController::index');                  // Daftar Jurusan
    $routes->get('create', 'MajorController::create');            // Form Tambah Jurusan
    $routes->post('save', 'MajorController::save');               // Simpan Jurusan Baru
    $routes->get('edit/(:num)', 'MajorController::edit/$1');      // Form Edit Jurusan
    $routes->post('update/(:num)', 'MajorController::update/$1');  // Update Data Jurusan
    $routes->delete('delete/(:num)', 'MajorController::delete/$1'); // Hapus Data Jurusan
});