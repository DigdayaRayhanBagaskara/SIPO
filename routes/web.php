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

Route::get('/', function () {
    return view('auth.login');
});
Route::get('/home', function () {
    return redirect('/admin');
});

Auth::routes();

Route::prefix('admin')
    ->namespace('admin')
    ->middleware(['admin','auth'])
    ->group(function(){

        //Dashboard
        Route::get('/', 'DashboardController@index');
        
        //Data Akun
        Route::resource('/data_akun', 'DataAkunController');

        //Master Data
            //Data Kategori Konsumen
            Route::resource('/data_k_konsumen', 'DataKKonsumenController');
            
            //Data Kategori Pemasok
            Route::resource('/data_k_pemasok', 'DataKPemasokController');
            
            //Data Kategori Obat
            Route::resource('/data_k_obat', 'DataKObatController');
            
            //Data Obat
            Route::resource('/data_obat', 'DataObatController');
        
        //Data Persediaan Obat
        Route::resource('/data_persediaan_obat', 'DataPersediaanObatController');
        
        //Data Permintaan Obat
        Route::resource('/data_permintaan_obat', 'DataPermintaanObatController');

        //Data Obat Masuk 
        Route::resource('/data_obat_masuk', 'DataObatMasukController');
        Route::get('/data_obat_masuk/{id}/tambahkan', 'DataObatMasukController@tambahkan');
        Route::post('/data_obat_masuk/terapkan', 'DataObatMasukController@terapkan');
        Route::post('/data_obat_masuk/cetak', 'DataObatMasukController@show');
        
        //Data Obat Keluar 
        //Data Penjualan Obat 
            Route::resource('/data_penjualan_obat', 'DataPenjualanObatController');
            Route::post('/data_penjualan_obat/terapkan', 'DataPenjualanObatController@terapkan');
            Route::post('/data_penjualan_obat/cetak', 'DataPenjualanObatController@show');
            
            //Data Obat Expired
            Route::resource('/data_obat_expired', 'DataObatExpiredController');
            Route::get('/data_obat_expired/{id}/show', 'DataObatExpiredController@show');

        //Data Notifikasi Apotek 
        Route::resource('/data_notifikasi_apotek', 'DataNotifikasiApotekController');


    });

Route::prefix('apoteker')
    ->namespace('apoteker')
    ->middleware(['apoteker','auth'])
    ->group(function(){

        //Dashboard
        Route::get('/', 'DashboardController@index');
        
        //Data Akun
        Route::get('/data_akun', 'DataAkunController@edit');
        Route::patch('/data_akun/{id}', 'DataAkunController@update');

        
        //Data Persediaan Obat
        Route::get('/data_persediaan_obat', 'DataPersediaanObatController@index');
        Route::get('/data_persediaan_obat/cetak', 'DataPersediaanObatController@show');
        
        //Data Permintaan Obat
        // Route::resource('/data_permintaan_obat', 'DataPermintaanObatController');
        Route::get('/data_permintaan_obat', 'DataPermintaanObatController@create');
        Route::post('/data_permintaan_obat', 'DataPermintaanObatController@store');

        //Data Obat Keluar 
        //Data Penjualan Obat 
            Route::resource('/data_penjualan_obat', 'DataPenjualanObatController');
            Route::post('/data_penjualan_obat/terapkan', 'DataPenjualanObatController@terapkan');
            Route::post('/data_penjualan_obat/cetak', 'DataPenjualanObatController@show');
            
        //Data Notifikasi Apotek 
        Route::resource('/data_notifikasi_apotek', 'DataNotifikasiApotekController');


    });