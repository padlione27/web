<?php

namespace App\Http\Controllers;

use App\Models\Pendapatan;
use Illuminate\Http\Request;

class PendapatanController extends Controller
{
    /**
     * Menampilkan daftar pendapatan beserta fitur pencarian.
     */
    public function index(Request $request)
    {
        $keyword = $request->get('keyword');
        
        // Jika ada pencarian berdasarkan keterangan
        if ($keyword) {
            $data = Pendapatan::where('keterangan', 'LIKE', "%$keyword%")->get();
        } else {
            $data = Pendapatan::all();
        }

        // Mengirim data ke halaman HTML pendapatan
        return view('pendapatan.index', compact('data', 'keyword'));
    }

    /**
     * Menyimpan data pendapatan baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi data input dari form HTML
        $request->validate([
            'tanggal'     => 'required',
            'keterangan'  => 'required|string|max:255',
            'harga_beli'  => 'required|numeric',
            'harga_jual'  => 'required|numeric',
        ]);

        // Menyimpan ke database dengan kolom baru
        Pendapatan::create([
            'tanggal'     => $request->tanggal,
            'keterangan'  => $request->keterangan,
            'harga_beli'  => $request->harga_beli,
            'harga_jual'  => $request->harga_jual,
        ]);

        return redirect('/pendapatan')->with('success', 'Data pendapatan berhasil disimpan!');
    }

    /**
     * Menampilkan halaman edit untuk data tertentu.
     */
    public function edit($id)
    {
        $item = Pendapatan::findOrFail($id);
        return view('pendapatan.edit', compact('item'));
    }

    /**
     * Memperbarui data pendapatan di database.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal'     => 'required',
            'keterangan'  => 'required|string|max:255',
            'harga_beli'  => 'required|numeric',
            'harga_jual'  => 'required|numeric',
        ]);

        $pendapatan = Pendapatan::findOrFail($id);
        $pendapatan->update([
            'tanggal'     => $request->tanggal,
            'keterangan'  => $request->keterangan,
            'harga_beli'  => $request->harga_beli,
            'harga_jual'  => $request->harga_jual,
        ]);

        return redirect('/pendapatan')->with('success', 'Data pendapatan berhasil diperbarui!');
    }

    /**
     * Menghapus data pendapatan dari database.
     */
    public function destroy($id)
    {
        $pendapatan = Pendapatan::findOrFail($id);
        $pendapatan->delete();

        return redirect('/pendapatan')->with('success', 'Data pendapatan berhasil dihapus!');
    }
}