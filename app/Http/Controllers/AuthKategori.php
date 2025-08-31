<?php

namespace App\Http\Controllers;

use App\Models\kategoriLapangan;
use Illuminate\Contracts\Cache\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AuthKategori extends Controller
{
    public function addKategori(Request $request){

        $request->validate([
        'nama_kategori' => 'required|string',
        'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
       ]);

       $path = null;
       if($request->hasFile('gambar')){
        $path = $request->file('gambar')->store('kategori','public');
       }

       $kategoriLapangan = KategoriLapangan::create([
        'nama_kategori'=>$request->nama_kategori,
        'gambar'=> $path,
       ]);

        return response()->json([
        'message' => 'Kategori berhasil ditambahkan',
        'data' => $kategoriLapangan
    ], 201);
    }


    public function update(Request $request, $id){
      $kategoriLapangan = kategoriLapangan::findOrFail($id);

      $request->validate([
         'nama_kategori' => 'required|string|unique:kategori_lapangans,nama_kategori,' . $kategoriLapangan->id,
        'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
      ]);

      if($request->hasFile('gambar')){
        // menghapus gmbar yang lama
        if($kategoriLapangan->gambar && Storage::disk('public')->exists($kategoriLapangan->gambar)){
          Storage::disk('public')->delete($kategoriLapangan->gambar);
        }

        // simpan gambar bari
        $path = $request->file('gambar')->store('kategori','public');
        $kategoriLapangan->gambar = $path;
      }

      $kategoriLapangan->nama_kategori = $request->nama_kategori;
      $kategoriLapangan->save();

      return response()->json([

        'message' => 'Kategori Berhasil di Edit',
        'data'=>$kategoriLapangan
      ]);
      
    }



       public function index()
    {
        // return response()->json(kategoriLapangan::all(), 200);
        return kategoriLapangan::orderBy('id', 'asc')->get();

    }
      

    public function delete($id){

      $kategoriLapangan = kategoriLapangan::find($id);

      if(!$kategoriLapangan){
        return response()->json([
          'massage'=> 'kategori ditemukan'
        ], 404);
      }   

      // hapus gambar nya
      if($kategoriLapangan->gambar && Storage::disk('public')->exists($kategoriLapangan->gambar)){
        Storage::disk('public')->delete($kategoriLapangan->gambar);
      }

      // hapus data dari database
      $kategoriLapangan->delete();

        return response()->json([
        'message' => 'Kategori berhasil dihapus'
    ]);

    }

}