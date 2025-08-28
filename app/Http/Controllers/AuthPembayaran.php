<?php

namespace App\Http\Controllers;

use App\Models\pembayaran;
use Illuminate\Http\Request;

class AuthPembayaran extends Controller
{
        public function index()
    {
        $pembayaran = pembayaran::with('penyewaan:id,status')->get();

        $data = $pembayaran->map(function($item){
            return [
                'tanggal_pembayaran' =>$item->tanggal_pembayaran,
                'status' => $item->penyewaan->status,
            ];
        });

        return response()->json($data);
    }

    public function addPembayaran (Request $request){
           $request->validate([
            'penyewaan_id' => 'required|exists:penyewaans,id',
            'tanggal_pembayaran' => 'required|date'
        ]);

         $pembayaran = pembayaran::create([
            'penyewaan_id' => $request->penyewaan_id,
            'tanggal_pembayaran' => $request->tanggal_pembayaran
        ]);

         // Optionally update status sewa
        $penyewaan = $pembayaran->penyewaan;
        $penyewaan->status = 'Terbayar';
        $penyewaan->save();

         return response()->json([
            'message' => 'Pembayaran berhasil dicatat',
            'data' => $pembayaran
        ]);
    }

    
}