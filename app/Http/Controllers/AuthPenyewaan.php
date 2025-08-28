<?php

namespace App\Http\Controllers;

use App\Models\lapangan;
use App\Models\penyewaan;
use Illuminate\Http\Request;

class AuthPenyewaan extends Controller
{
    public function index (){
        $user = auth()->user();
        $penyewaan = penyewaan::with(['lapangan','metode'])
        ->where('user_id', $user->id)
        ->get();

        return response()->json($penyewaan);
    }

            public function show($id)
{
    $penyewaan = penyewaan::find($id);
    if (!$penyewaan) {
        return response()->json(['message' => 'Lapangan tidak ditemukan'], 404);
    }
    return response()->json($penyewaan);
}

    public function addPenyewaan (Request $request){
        $request->validate([
             'lapangan_id' => 'required|exists:lapangans,id',
            'metode_id' => 'required|exists:kategori_pembayarans,id',
            'tanggal' => 'required|date',
            'jam_sewa' => 'required|array',
            'durasi' => 'required|integer|min:1',
            'status' => 'nullable|in:Terbayar,Belum Bayar',
        ]);

        $lapangan = lapangan::findOrFail($request->lapangan_id);
        $totalHarga = $lapangan->harga_perjam * $request->durasi;

        $penyewaan = penyewaan::create([
            'user_id' => auth()->id(),
            'lapangan_id' => $request->lapangan_id,
            'metode_id' => $request->metode_id,
            'tanggal' => $request->tanggal,
            'jam_sewa' => $request->jam_sewa,
            'durasi' => $request->durasi,
            'total_sewa' => $totalHarga,
            'status' => $request->status ?? 'Belum Bayar',
        ]);

          return response()->json([
            'message' => 'Penyewaan berhasil ditambahkan',
            'data' => $penyewaan
        ]);
    }



    public function update (Request $request, $id){
        
        $penyewaan = penyewaan::findOrFail($id);
        
          $request->validate([
        'lapangan_id' => 'required|exists:lapangans,id',
        'metode_id' => 'required|exists:kategori_pembayarans,id',
        'tanggal' => 'required|date',
        'jam_sewa' => 'required|array',
        'durasi' => 'required|integer|min:1',
        'status' => 'required|in:Terbayar,Belum Bayar',
    ]);


     $totalHarga = $penyewaan->lapangan->harga_perjam * $request->durasi;


      $penyewaan->update([
        'lapangan_id' => $request->lapangan_id,
        'metode_id' => $request->metode_id,
        'tanggal' => $request->tanggal,
        'jam_sewa' => $request->jam_sewa,
        'durasi' => $request->durasi,
        'total_sewa' => $totalHarga,
        'status' => $request->status,
    ]);

    return response()->json([
        'message' => 'Penyewaan berhasil diperbarui',
        'data' => $penyewaan
    ]);

    }


    public function delete($id)
{
    $penyewaan = penyewaan::findOrFail($id);
    $penyewaan->delete();

    return response()->json(['message' => 'Penyewaan berhasil dihapus']);
}
}