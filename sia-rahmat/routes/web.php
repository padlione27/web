<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Pendapatan;
use App\Models\Beban;

/*
|--------------------------------------------------------------------------
| 1. DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    // TOTAL PENDAPATAN sekarang dihitung otomatis dari total 'harga_jual'
    $totalPendapatan = Pendapatan::sum('harga_jual');
    $totalBeban = Beban::sum('nominal');
    $labaBersih = $totalPendapatan - $totalBeban;

    return view('dashboard', compact(
        'totalPendapatan',
        'totalBeban',
        'labaBersih'
    ));
});

/*
|--------------------------------------------------------------------------
| 2. PENDAPATAN (Menggunakan Sistem Harga Beli & Harga Jual)
|--------------------------------------------------------------------------
*/

// Halaman utama & Fitur Pencarian
Route::get('/pendapatan', function (Request $request) {

    $keyword = $request->keyword;

    $data = Pendapatan::when($keyword, function ($query) use ($keyword) {
        $query->where('keterangan', 'like', '%' . $keyword . '%');
    })->latest()->get();

    return view('pendapatan.index', compact(
        'data',
        'keyword'
    ));
});

// Proses Simpan Data Baru (Baris 49-59 yang sebelumnya memicu error)
Route::post('/pendapatan', function (Request $request) {

    // Proteksi data agar wajib diisi berupa angka
    $request->validate([
        'tanggal'    => 'required',
        'keterangan' => 'required',
        'harga_beli' => 'required|numeric',
        'harga_jual' => 'required|numeric',
    ]);

    Pendapatan::create([
        'tanggal'    => $request->tanggal,
        'keterangan' => $request->keterangan,
        'harga_beli' => $request->harga_beli, // Kolom Baru
        'harga_jual' => $request->harga_jual, // Kolom Baru
    ]);

    return redirect('/pendapatan')
        ->with('success', 'Data pendapatan berhasil ditambahkan!');
});

// Halaman Edit Data
Route::get('/pendapatan/{id}/edit', function ($id) {

    $pendapatan = Pendapatan::findOrFail($id);

    return view('pendapatan.edit', compact('pendapatan'));
});

// Proses Update/Perubahan Data
Route::put('/pendapatan/{id}', function (Request $request, $id) {

    $pendapatan = Pendapatan::findOrFail($id);

    $request->validate([
        'tanggal'    => 'required',
        'keterangan' => 'required',
        'harga_beli' => 'required|numeric',
        'harga_jual' => 'required|numeric',
    ]);

    $pendapatan->update([
        'tanggal'    => $request->tanggal,
        'keterangan' => $request->keterangan,
        'harga_beli' => $request->harga_beli, // Kolom Baru
        'harga_jual' => $request->harga_jual, // Kolom Baru
    ]);

    return redirect('/pendapatan')
        ->with('success', 'Data pendapatan berhasil diperbarui!');
});

// Proses Hapus Data
Route::delete('/pendapatan/{id}', function ($id) {

    Pendapatan::findOrFail($id)->delete();

    return redirect('/pendapatan')
        ->with('success', 'Data pendapatan berhasil dihapus!');
});

/*
|--------------------------------------------------------------------------
| 3. BEBAN (Tetap Menggunakan Struktur Nominal Asli)
|--------------------------------------------------------------------------
*/

Route::get('/beban', function () {

    $data = Beban::latest()->get();

    return view('beban.index', compact('data'));
});

Route::post('/beban', function (Request $request) {

    Beban::create([
        'tanggal'    => $request->tanggal,
        'keterangan' => $request->keterangan,
        'nominal'    => $request->nominal,
    ]);

    return redirect('/beban')
        ->with('success', 'Data beban berhasil ditambahkan!');
});

Route::get('/beban/{id}/edit', function ($id) {

    $beban = Beban::findOrFail($id);

    return view('beban.edit', compact('beban'));
});

Route::put('/beban/{id}', function (Request $request, $id) {

    $beban = Beban::findOrFail($id);

    $beban->update([
        'tanggal'    => $request->tanggal,
        'keterangan' => $request->keterangan,
        'nominal'    => $request->nominal,
    ]);

    return redirect('/beban')
        ->with('success', 'Data beban berhasil diperbarui!');
});

Route::delete('/beban/{id}', function ($id) {

    Beban::findOrFail($id)->delete();

    return redirect('/beban')
        ->with('success', 'Data beban berhasil dihapus!');
});