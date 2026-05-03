<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use Illuminate\Http\Request;
use Carbon\Carbon; // <-- TAMBAHKAN INI

class KamarController extends Controller
{
    public function index()
    {
        $kamar = Kamar::with('tipeKamar')->get();
        return response()->json($kamar);
    }

    public function tersediaByTipe($id_tipe_kamar)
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
            
            // Ambil kamar yang tersedia
            $kamar = Kamar::where('id_tipe_kamar', $id_tipe_kamar)
                          ->where('status_kamar', 'tersedia')
                          ->get();
            
            return response()->json($kamar);
            
        } catch (\Exception $e) {
            \Log::error('tersediaByTipe error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Gagal mengambil data kamar'
            ], 500);
        }
    }
    
    public function show($id)
    {
        $kamar = Kamar::with('tipeKamar')->find($id);
        if (!$kamar) {
            return response()->json(['message' => 'Kamar not found'], 404);
        }
        return response()->json($kamar);
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'id_tipe_kamar' => 'required|exists:tipe_kamar,id_tipe_kamar',
            'nomor_kamar' => 'required|integer|unique:kamar,nomor_kamar',
            'status_kamar' => 'required|in:tersedia,kotor,perbaikan',
        ]);
        
        $kamar = Kamar::create($request->all());
        return response()->json($kamar, 201);
    }
    
    public function update(Request $request, $id)
    {
        $kamar = Kamar::find($id);
        if (!$kamar) {
            return response()->json(['message' => 'Kamar not found'], 404);
        }
        
        $kamar->update($request->all());
        return response()->json($kamar);
    }
    
    public function destroy($id)
    {
        $kamar = Kamar::find($id);
        if (!$kamar) {
            return response()->json(['message' => 'Kamar not found'], 404);
        }
        $kamar->delete();
        return response()->json(['message' => 'Kamar deleted']);
    }
    
    // METHOD BARU: Bersihkan kamar (kotor -> tersedia)
    public function bersihkanKamar($id)
    {
        try {
            $kamar = Kamar::find($id);
            if (!$kamar) {
                return response()->json(['message' => 'Kamar not found'], 404);
            }
            
            // Ubah status menjadi tersedia
            $kamar->status_kamar = 'tersedia';
            $kamar->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Kamar berhasil dibersihkan',
                'data' => $kamar
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}