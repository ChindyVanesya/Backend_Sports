<?php

namespace App\Http\Controllers;

use App\Models\lapangan;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class AuthLapangan extends Controller
{
       public function index()
    {
    //    $lapangans = Lapangan::with('kategori')->get();
    // return response()->json($lapangans);
      return lapangan::orderBy('id', 'asc')->get();
    }

    public function AddLapangan (Request $request){
        $request->validate([
        'nama_lapangan' => 'required|string',
        'kategori_id' => 'required|exists:kategori_lapangans,id',
        'lokasi' => 'required|string',
        'fasilitas' => 'required|string',
        'harga_perjam' => 'required|numeric',
        'hari_buka' => 'required|string',
        'jam_buka' => 'required',
        'jam_tutup' => 'required',
        'gambar.*' => 'image|mimes:jpg,jpeg,png|max:2048'
        ]);


        $gambarPath = [];


      if ($request->hasFile('gambar')) {
    foreach ($request->file('gambar') as $gambar) {
        $path = $gambar->store('gambar_lapangan', 'public');
        $gambarPath[] = $path;
    }
}


        $lapangan = lapangan::create([
        'nama_lapangan' => $request->nama_lapangan,
        'kategori_id' => $request->kategori_id,
        'lokasi' => $request->lokasi,
        'fasilitas' => $request->fasilitas,
        'harga_perjam' => $request->harga_perjam,
        'gambar' => $gambarPath,
        'hari_buka' => $request->hari_buka,
        'jam_buka' => $request->jam_buka,
        'jam_tutup' => $request->jam_tutup,
        ]);

        return response()->json([
            'message'=> 'Lapangan Berhasil Ditembahkan',
            'data'=>$lapangan
        ], 200);
    }




    public function update (Request $request, $id){
        $lapangan = lapangan::findOrFail($id);


         $request->validate([
        'nama_lapangan' => 'required|string',
        'kategori_id' => 'required|exists:kategori_lapangans,id',
        'lokasi' => 'required|string',
        'fasilitas' => 'required|string',
        'harga_perjam' => 'required|numeric',
        'hari_buka' => 'required|string',
        'jam_buka' => 'required',
        'jam_tutup' => 'required',
        'gambar.*' => 'image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $gambarBaru = [];

    if($request->hasFile('gambar')){
        if($lapangan->gambar){
            foreach ($lapangan->gambar as $gambarLama){
                if(Storage::disk('public')->exists($gambarLama)){
                    Storage::disk('public')->delete($gambarLama);
                }
            }
        }

        foreach($request->file('gambar')as $gambar){
            $gambarBaru[] =$gambar->store('gambar_lapangan', 'public');
        }
    }else {
        $gambarBaru = $lapangan->gambar;
    }


     $lapangan->update([
        'nama_lapangan' => $request->nama_lapangan,
        'kategori_id' => $request->kategori_id,
        'lokasi' => $request->lokasi,
        'fasilitas' => $request->fasilitas,
        'harga_perjam' => $request->harga_perjam,
        'gambar' => $gambarBaru,
        'hari_buka' => $request->hari_buka,
        'jam_buka' => $request->jam_buka,
        'jam_tutup' => $request->jam_tutup,
    ]);


     return response()->json([
            'message'=> 'Lapangan Berhasil di edit',
            'data'=>$lapangan
        ], 200);

    }


    public function delete ($id){
        $lapangan = lapangan::findOrFail($id);

        if($lapangan->gambar){
            foreach($lapangan->gambar as $gambar){
                if(Storage::disk('public')->exists($gambar)){
                    Storage::disk('public')->delete($gambar);
                }
            }
        }

        $lapangan->delete();
        
    return response()->json([
        'message' => 'Lapangan berhasil dihapus'
    ]);
        
        }


        public function show($id)
{
    $lapangan = Lapangan::find($id);
    if (!$lapangan) {
        return response()->json(['message' => 'Lapangan tidak ditemukan'], 404);
    }
    return response()->json($lapangan);
}
}