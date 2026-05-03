<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\User;
use App\Models\TipeKamar;
use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class PemesananController extends Controller
{
    const DENDA_PER_JAM = 50000; // Rp 50.000 per jam

    // Ambil semua pemesanan
   public function index(Request $request)
{
    Log::info('=== INDEX DIPANGGIL ===');
    Log::info('waktu_client dari frontend: ' . $request->waktu_client);

    try {
        $query = Pemesanan::with(['user', 'tipeKamar', 'kamar']);
        
        if ($request->has('id_user') && $request->id_user) {
            $query->where('id_user', $request->id_user);
        }
        
        $pemesanan = $query->orderBy('tgl_pemesanan', 'desc')->get();
        
        foreach ($pemesanan as $item) {
            if ($item->status_pemesanan === 'check_out') {

                // ✅ SKIP jika denda sudah dibayar — tidak akan dihitung ulang
                if ($item->denda_sudah_dibayar) {
                    Log::info('ID ' . $item->id_pemesanan . ': denda sudah dibayar, skip.');
                    continue;
                }

                $now = Carbon::parse($request->waktu_client)->setTimezone(config('app.timezone'));
                
                $batasCheckOut = Carbon::parse($item->tgl_check_out)->setTime(12, 0, 0);
                
                if ($now->gt($batasCheckOut)) {
                    $jamTelat = ceil($batasCheckOut->diffInMinutes($now) / 60);
                    $denda = $jamTelat * self::DENDA_PER_JAM;
                    
                    $item->total_denda = $denda;
                    $item->jam_telat_check_out = $jamTelat;
                    $item->save();
                    
                    Log::info('ID ' . $item->id_pemesanan . ': DENDA Rp' . $denda . ' (telat ' . $jamTelat . ' jam)');
                } else {
                    // Belum lewat batas — reset tapi jangan save agar tidak overwrite data lama
                    $item->total_denda = 0;
                    $item->jam_telat_check_out = 0;
                }
            }
        }
        
        return response()->json($pemesanan);
        
    } catch (\Exception $e) {
        Log::error('Index error: ' . $e->getMessage());
        return response()->json(['message' => 'Gagal mengambil data pemesanan'], 500);
    }
}

    
    // Ambil detail pemesanan
    public function show(Request $request, $id)
    {
        try {
            $pemesanan = Pemesanan::with(['user', 'tipeKamar', 'kamar'])->find($id);
            if (!$pemesanan) {
                return response()->json(['message' => 'Pemesanan not found'], 404);
            }
            
            $tipeKamar = null;
            if ($pemesanan->tipeKamar) {
                $tipeKamar = [
                    'id_tipe_kamar' => $pemesanan->tipeKamar->id_tipe_kamar,
                    'nama_tipe' => $pemesanan->tipeKamar->nama_tipe,
                    'harga' => $pemesanan->tipeKamar->harga,
                    'deskripsi' => $pemesanan->tipeKamar->deskripsi,
                    'foto' => $pemesanan->tipeKamar->foto,
                    'kapasitas' => $pemesanan->tipeKamar->kapasitas,
                    'fasilitas' => $pemesanan->tipeKamar->fasilitas,
                ];
            }
            
            return response()->json([
                'id_pemesanan' => $pemesanan->id_pemesanan,
                'nomor_pemesanan' => $pemesanan->nomor_pemesanan,
                'nama_pemesanan' => $pemesanan->nama_pemesanan,
                'email_pemesanan' => $pemesanan->email_pemesanan,
                'no_telepon_pemesan' => $pemesanan->no_telepon_pemesan,
                'tgl_pemesanan' => $pemesanan->tgl_pemesanan,
                'tgl_check_in' => $pemesanan->tgl_check_in,
                'tgl_check_out' => $pemesanan->tgl_check_out,
                'jumlah_kamar' => $pemesanan->jumlah_kamar,
                'jumlah_malam' => $pemesanan->jumlah_malam,
                'total_harga' => $pemesanan->total_harga,
                'denda_check_in' => 0,
                'denda_check_out' => $pemesanan->denda_check_out ?? 0,
                'total_denda' => $pemesanan->total_denda ?? 0,
                'jam_telat_check_in' => 0,
                'jam_telat_check_out' => $pemesanan->jam_telat_check_out ?? 0,
                'metode_pembayaran' => $pemesanan->metode_pembayaran,
                'status_pembayaran' => $pemesanan->status_pembayaran,
                'bukti_transfer' => $pemesanan->bukti_transfer,
                'status_pemesanan' => $pemesanan->status_pemesanan,
                'id_tipe_kamar' => $pemesanan->id_tipe_kamar,
                'id_kamar' => $pemesanan->id_kamar,
                'nomor_kamar' => $pemesanan->nomor_kamar,
                'tipe_kamar' => $tipeKamar,
                'kamar' => $pemesanan->kamar,
            ]);
            
        } catch (\Exception $e) {
            Log::error('Show error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Gagal mengambil detail pemesanan'
            ], 500);
        }
    }
    
    // Update status pemesanan
    public function update(Request $request, $id)
    {
        try {
            $pemesanan = Pemesanan::find($id);
            if (!$pemesanan) {
                return response()->json(['message' => 'Pemesanan not found'], 404);
            }
            
            // Jika ada id_kamar, assign nomor kamar (CHECK IN)
            if ($request->has('id_kamar')) {
                $kamar = Kamar::find($request->id_kamar);
                if ($kamar) {
                    $pemesanan->id_kamar = $kamar->id_kamar;
                    $pemesanan->nomor_kamar = $kamar->nomor_kamar;
                    $pemesanan->status_pemesanan = 'check_in';
                }
            }
            
            // Update status pemesanan
if ($request->has('status_pemesanan')) {
    $newStatus = $request->status_pemesanan;
    
    if ($newStatus === 'check_out') {
        $waktuCheckOut = $request->has('waktu_client') 
            ? Carbon::parse($request->waktu_client)
            : Carbon::now();
        
        $batasCheckOut = Carbon::parse($pemesanan->tgl_check_out)->setTime(12, 0, 0);
        
        if ($waktuCheckOut->gt($batasCheckOut)) {
            $jamTelat = ceil($batasCheckOut->diffInMinutes($waktuCheckOut) / 60);
            $denda = $jamTelat * self::DENDA_PER_JAM;
            
            $pemesanan->denda_check_out = $denda;
            $pemesanan->total_denda = $denda;
            $pemesanan->jam_telat_check_out = $jamTelat;
            
            Log::info('Denda dihitung saat checkout: ' . $denda . ' (telat ' . $jamTelat . ' jam)');
        }
        
        // Update status kamar menjadi kotor
        if ($pemesanan->id_kamar) {
            $kamar = Kamar::find($pemesanan->id_kamar);
            if ($kamar) {
                $kamar->status_kamar = 'kotor';
                $kamar->waktu_mulai_kotor = Carbon::now();
                $kamar->save();
            }
        }
    }
    
    $pemesanan->status_pemesanan = $newStatus;
}
            
            // Update status pembayaran
            if ($request->has('status_pembayaran')) {
                $pemesanan->status_pembayaran = $request->status_pembayaran;
            }
            
            $pemesanan->save();
            $pemesanan->refresh();
            
            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diupdate',
                'data' => $pemesanan
            ]);
            
        } catch (\Exception $e) {
            Log::error('Update error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    // Hapus pemesanan
    public function destroy($id)
    {
        $pemesanan = Pemesanan::find($id);
        if (!$pemesanan) {
            return response()->json(['message' => 'Pemesanan not found'], 404);
        }
        
        if ($pemesanan->id_kamar) {
            $kamar = Kamar::find($pemesanan->id_kamar);
            if ($kamar) {
                $kamar->status_kamar = 'tersedia';
                $kamar->waktu_mulai_kotor = null;
                $kamar->save();
            }
        }
        
        $pemesanan->delete();
        return response()->json(['message' => 'Pemesanan deleted']);
    }

    // Batalkan pemesanan
    public function batalPemesanan($id)
    {
        try {
            $pemesanan = Pemesanan::find($id);
            if (!$pemesanan) {
                return response()->json(['message' => 'Pemesanan not found'], 404);
            }
            
            $pemesanan->status_pembayaran = 'dibatalkan';
            $pemesanan->status_pemesanan = 'dibatalkan';
            $pemesanan->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Pemesanan dibatalkan',
                'data' => $pemesanan
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // Bayar denda - Reset denda menjadi 0
   public function bayarDenda(Request $request, $id)
{
    try {
        $pemesanan = Pemesanan::find($id);
        if (!$pemesanan) {
            return response()->json(['success' => false, 'message' => 'Pemesanan not found'], 404);
        }
        
        // ✅ Reset denda DAN set flag agar tidak terhitung ulang selamanya
        $pemesanan->denda_check_out      = 0;
        $pemesanan->total_denda          = 0;
        $pemesanan->jam_telat_check_out  = 0;
        $pemesanan->denda_sudah_dibayar  = true; // ← kunci utama
        $pemesanan->save();
        
        Log::info('Bayar denda sukses - ID: ' . $id . ' - flag denda_sudah_dibayar = true');
        
        return response()->json([
            'success' => true,
            'message' => 'Denda berhasil dibayar',
            'data'    => $pemesanan
        ]);
        
    } catch (\Exception $e) {
        Log::error('Bayar denda error: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}
    
    // Cek pesanan berdasarkan nomor dan email
    public function cekPesanan(Request $request)
    {
        try {
            $request->validate([
                'nomor_pemesanan' => 'required|string',
                'email' => 'required|email'
            ]);
            
            $pemesanan = Pemesanan::with('tipeKamar')
                ->where('nomor_pemesanan', $request->nomor_pemesanan)
                ->where('email_pemesanan', $request->email)
                ->first();
            
            if (!$pemesanan) {
                return response()->json(['message' => 'Pesanan tidak ditemukan'], 404);
            }
            
            return response()->json($pemesanan);
            
        } catch (\Exception $e) {
            Log::error('CekPesanan error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Gagal mengecek pesanan'
            ], 500);
        }
    }
    
    // Buat pemesanan baru
    public function store(Request $request)
    {
        try {
            Log::info('Pemesanan request:', $request->all());
            
            $validated = $request->validate([
                'id_user' => 'required|exists:user,id_user',
                'id_tipe_kamar' => 'required|exists:tipe_kamar,id_tipe_kamar',
                'tgl_check_in' => 'required|date',
                'tgl_check_out' => 'required|date|after:tgl_check_in',
                'jumlah_kamar' => 'required|integer|min:1',
                'jumlah_malam' => 'required|integer|min:1',
                'total_harga' => 'required|integer|min:0',
                'metode_pembayaran' => 'required|in:tunai,transfer',
                'status_pembayaran' => 'required|in:pending,menunggu_verifikasi,lunas,dibatalkan',
            ]);
            
            $nomorPemesanan = 'BOOK-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
            
            $user = User::where('id_user', $request->id_user)->first();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak ditemukan'
                ], 404);
            }
            
            $data = [
                'nomor_pemesanan' => $nomorPemesanan,
                'nama_pemesanan' => $user->nama_user,
                'email_pemesanan' => $user->email,
                'no_telepon_pemesan' => $user->no_telepon ?? '',
                'tgl_pemesanan' => now(),
                'tgl_check_in' => $request->tgl_check_in,
                'tgl_check_out' => $request->tgl_check_out,
                'jumlah_kamar' => $request->jumlah_kamar,
                'jumlah_malam' => $request->jumlah_malam,
                'total_harga' => $request->total_harga,
                'denda_check_in' => 0,
                'denda_check_out' => 0,
                'total_denda' => 0,
                'jam_telat_check_in' => 0,
                'jam_telat_check_out' => 0,
                'metode_pembayaran' => $request->metode_pembayaran,
                'status_pembayaran' => $request->status_pembayaran,
                'status_pemesanan' => 'baru',
                'id_user' => $request->id_user,
                'id_tipe_kamar' => $request->id_tipe_kamar,
            ];
            
            if ($request->hasFile('bukti_transfer')) {
                $file = $request->file('bukti_transfer');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/bukti_transfer'), $filename);
                $data['bukti_transfer'] = 'uploads/bukti_transfer/' . $filename;
            }
            
            $pemesanan = Pemesanan::create($data);
            
            return response()->json([
                'success' => true,
                'message' => 'Pemesanan berhasil',
                'id_pemesanan' => $pemesanan->id_pemesanan,
                'data' => $pemesanan
            ], 201);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Pemesanan error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}