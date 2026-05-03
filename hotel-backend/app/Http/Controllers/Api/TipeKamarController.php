<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TipeKamar;
use App\Models\Kamar;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TipeKamarController extends Controller
{
    public function index()
    {
        try {
            // Auto bersihkan kamar yang sudah lewat 5 menit
            $batasWaktu = Carbon::now()->subMinutes(5);
            
            Kamar::where('status_kamar', 'kotor')
                ->where('waktu_mulai_kotor', '<=', $batasWaktu)
                ->update([
                    'status_kamar' => 'tersedia',
                    'waktu_mulai_kotor' => null
                ]);
            
            // Ambil semua tipe kamar
            $tipeKamar = TipeKamar::all();
            
            $result = [];
            foreach ($tipeKamar as $item) {
                // Hitung jumlah kamar yang tersedia untuk tipe ini
                $stok = Kamar::where('id_tipe_kamar', $item->id_tipe_kamar)
                            ->where('status_kamar', 'tersedia')
                            ->count();
                
                $result[] = [
                    'id_tipe_kamar' => $item->id_tipe_kamar,
                    'nama_tipe_kamar' => $item->nama_tipe_kamar,
                    'harga' => $item->harga,
                    'deskripsi' => $item->deskripsi,
                    'foto' => $item->foto,
                    'fasilitas_tipe' => $item->fasilitas_tipe,
                    'stok' => $stok,
                ];
            }
            
            return response()->json($result);
            
        } catch (\Exception $e) {
            \Log::error('TipeKamar index error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Gagal mengambil data kamar',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function show($id)
    {
        try {
            $tipeKamar = TipeKamar::find($id);
            if (!$tipeKamar) {
                return response()->json(['message' => 'Tipe kamar not found'], 404);
            }
            
            $stok = Kamar::where('id_tipe_kamar', $id)
                        ->where('status_kamar', 'tersedia')
                        ->count();
            
            return response()->json([
                'id_tipe_kamar' => $tipeKamar->id_tipe_kamar,
                'nama_tipe_kamar' => $tipeKamar->nama_tipe_kamar,
                'harga' => $tipeKamar->harga,
                'deskripsi' => $tipeKamar->deskripsi,
                'foto' => $tipeKamar->foto,
                'fasilitas_tipe' => $tipeKamar->fasilitas_tipe,
                'stok' => $stok,
            ]);
            
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nama_tipe_kamar' => 'required|string|max:100|unique:tipe_kamar,nama_tipe_kamar',
            'harga' => 'required|integer',
            'deskripsi' => 'nullable|string',
            'fasilitas_tipe' => 'nullable|string',
        ]);
        
        $data = $request->all();
        
        $tipeKamar = TipeKamar::create($data);
        return response()->json($tipeKamar, 201);
    }
    
    public function update(Request $request, $id)
    {
        $tipeKamar = TipeKamar::find($id);
        if (!$tipeKamar) {
            return response()->json(['message' => 'Tipe kamar not found'], 404);
        }
        
        $request->validate([
            'nama_tipe_kamar' => 'required|string|max:100|unique:tipe_kamar,nama_tipe_kamar,' . $id . ',id_tipe_kamar',
            'harga' => 'required|integer',
            'deskripsi' => 'nullable|string',
            'fasilitas_tipe' => 'nullable|string',
        ]);
        
        $tipeKamar->update($request->all());
        return response()->json($tipeKamar);
    }
    
    public function destroy($id)
    {
        $tipeKamar = TipeKamar::find($id);
        if (!$tipeKamar) {
            return response()->json(['message' => 'Tipe kamar not found'], 404);
        }
        $tipeKamar->delete();
        return response()->json(['message' => 'Tipe kamar deleted']);
    }
    
    public function uploadFoto(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'id_tipe_kamar' => 'required|exists:tipe_kamar,id_tipe_kamar'
        ]);
        
        $tipeKamar = TipeKamar::find($request->id_tipe_kamar);
        
        if ($request->hasFile('foto')) {
            if ($tipeKamar->foto && file_exists(public_path($tipeKamar->foto))) {
                unlink(public_path($tipeKamar->foto));
            }
            
            $file = $request->file('foto');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/tipe-kamar'), $filename);
            $tipeKamar->foto = 'uploads/tipe-kamar/' . $filename;
            $tipeKamar->save();
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Foto berhasil diupload',
            'foto' => $tipeKamar->foto,
        ]);
    }
}