<?php

namespace App\Http\Controllers;

use App\Models\kategoriPembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AuthMetode extends Controller
{

         public function index(){
         return kategoriPembayaran::orderBy('id', 'asc')->get();
        }

        public function show($id)
{
    $kategoriPembayaran = kategoriPembayaran::find($id);
    if (!$kategoriPembayaran) {
        return response()->json(['message' => 'Metode tidak ditemukan'], 404);
    }
    return response()->json($kategoriPembayaran);
}
        public function addMetode (Request $request){
            $request->validate([
            'nama_metode' => 'required|string|unique:kategori_pembayarans,nama_metode',
            'gambar_qr' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
            ]);


            $path = null;
            if($request->hasFile('gambar_qr')){
                $path =$request->file('gambar_qr')->store('qr_code','public');
            }

            $metode = kategoriPembayaran::create([
                'nama_metode'=> $request->nama_metode,
                'gambar_qr'=> $path
            ]);

               return response()->json([
            'message' => 'Kategori metode pembayaran berhasil ditambahkan',
            'data' => $metode
        ]);
            
        }


    public function update(Request $request, $id){
      $kategoriPembayaran = kategoriPembayaran::findOrFail($id);

      $request->validate([
         'nama_metode' => 'required|string|unique:kategori_pembayarans,nama_metode,' . $kategoriPembayaran->id,
        'gambar_qr' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
      ]);

      if($request->hasFile('gambar_qr')){
        // menghapus gmbar yang lama
        if($kategoriPembayaran->gambar_qr && Storage::disk('public')->exists($kategoriPembayaran->gambar_qr)){
          Storage::disk('public')->delete($kategoriPembayaran->gambar_qr);
        }

        if ($request->has('hapus_gambar') && $kategoriPembayaran->gambar_qr) {
    Storage::delete('public/' . $kategoriPembayaran->gambar_qr);
    $kategoriPembayaran->gambar_qr = null;
}

        // simpan gambar bari
        $path = $request->file('gambar_qr')->store('QrCode','public');
        $kategoriPembayaran->gambar_qr = $path;
      }

      $kategoriPembayaran->nama_metode = $request->nama_metode;
      $kategoriPembayaran->save();

      return response()->json([

        'message' => 'Kategori Berhasil di Edit',
        'data'=>$kategoriPembayaran
      ]);
      }

        public function delete ($id){
            $metode = kategoriPembayaran::find($id);

            if(!$metode){
                return response()->json([
                    'message'=> 'Data Tidak di temukan'
                ], 404);
            }
            if($metode->gambar_qr && Storage::disk('public')->exists($metode->gambar_qr)){
                Storage::disk('public')->delete($metode->gambar_qr);
            }

            $metode->delete();
        return response()->json(['message'=>'Kategori metode pembayaran berhasil di hapus']);
    }

}