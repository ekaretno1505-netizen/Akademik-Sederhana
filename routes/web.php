<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

//dosen
Route::get('/lihat-data-dosen', 'admin\homecontroller@lihat_dosen');
Route::get('/input-data-dosen', 'admin\homecontroller@tambah_dosen');
Route::post('/proses-input-dosen', 'admin\homecontroller@proses_input_dosen');
Route::get('/hapus-data-dosen/{id}', 'admin\homecontroller@hapus_data_dosen');
Route::get('/edit-data-dosen/{id}', 'admin\homecontroller@edit_data_dosen');
Route::post('/proses-edit-dosen', 'admin\homecontroller@proses_edit_dosen');
//user
Route::get('/lihat-data-pengguna', 'admin\homecontroller@lihat_pengguna');
Route::get('/input-data-pengguna', 'admin\homecontroller@tambah_pengguna');
Route::post('/proses-input-pengguna', 'admin\homecontroller@proses_input_pengguna');
Route::get('/hapus-data-pengguna/{id}', 'admin\homecontroller@hapus_data_pengguna');
Route::get('/edit-data-pengguna/{id}', 'admin\homecontroller@edit_data_pengguna');
Route::post('/proses-edit-pengguna', 'admin\homecontroller@proses_edit_pengguna');