<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/', 'Auth::login');
$routes->get('auth', 'Auth::login');
$routes->post('auth/attemptLogin', 'Auth::attemptLogin');
$routes->get('auth/logout', 'Auth::logout');
$routes->get('admin', 'Admin::index');
$routes->get('admin/mahasiswa', 'Admin::mahasiswa');
$routes->post('admin/simpanMahasiswa', 'Admin::simpanMahasiswa');
$routes->get('admin/hapusMahasiswa/(:any)', 'Admin::hapusMahasiswa/$1');
$routes->get('admin/dosen', 'Admin::dosen');
$routes->post('admin/simpanDosen', 'Admin::simpanDosen');
$routes->get('admin/hapusDosen/(:any)', 'Admin::hapusDosen/$1');
$routes->get('admin/mataKuliah', 'Admin::mataKuliah');
$routes->post('admin/simpanMataKuliah', 'Admin::simpanMataKuliah');
$routes->get('admin/hapusMataKuliah/(:any)', 'Admin::hapusMataKuliah/$1');

// Rute Mahasiswa
$routes->get('mahasiswa', 'Mahasiswa::index');
$routes->get('mahasiswa/krs', 'Mahasiswa::krs');
$routes->post('mahasiswa/tambahKrs', 'Mahasiswa::tambahKrs');
$routes->get('mahasiswa/hapusKrs/(:any)', 'Mahasiswa::hapusKrs/$1');
$routes->get('mahasiswa/khs', 'Mahasiswa::khs');

// Rute Dosen
$routes->get('dosen', 'Dosen::index');
$routes->get('dosen/mataKuliah', 'Dosen::mataKuliah');
$routes->get('dosen/inputNilai/(:any)', 'Dosen::inputNilai/$1');
$routes->post('dosen/simpanNilai', 'Dosen::simpanNilai');