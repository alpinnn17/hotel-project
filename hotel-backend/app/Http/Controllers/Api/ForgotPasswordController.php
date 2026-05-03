<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ForgotPasswordController extends Controller
{
    private $targetEmail = 'alfinhusein12@gmail.com';

    public function sendResetCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'role' => 'required|in:admin,resepsionis,tamu',
        ]);

        $user = User::where('email', $request->email)
                    ->where('role', $request->role)
                    ->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau role tidak ditemukan'
            ], 404);
        }

        // Hapus kode lama
        DB::table('password_resets')
            ->where('email', $request->email)
            ->where('role', $request->role)
            ->delete();

        // Generate kode
        $kode = rand(100000, 999999);
        
        // Simpan kode ke database
        DB::table('password_resets')->insert([
            'email' => $request->email,
            'role' => $request->role,
            'kode' => $kode,
            'expires_at' => now()->addMinutes(15),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Kirim email
        try {
            $akunEmail = $request->email;
            $akunRole = $request->role;
            $akunNama = $user->nama_user;
            
            $emailBody = "==========================\n";
            $emailBody .= "RESET PASSWORD HOTEL\n";
            $emailBody .= "==========================\n\n";
            $emailBody .= "Berikut adalah kode verifikasi untuk mereset password akun:\n\n";
            $emailBody .= "📋 Detail Akun:\n";
            $emailBody .= "• Nama: {$akunNama}\n";
            $emailBody .= "• Email: {$akunEmail}\n";
            $emailBody .= "• Role: {$akunRole}\n\n";
            $emailBody .= "🔑 KODE VERIFIKASI: {$kode}\n\n";
            $emailBody .= "⏰ Kode berlaku selama 15 menit.\n\n";
            $emailBody .= "Jika Anda tidak merasa melakukan permintaan ini, abaikan email ini.\n\n";
            $emailBody .= "==========================\n";
            $emailBody .= "Hotel Management System\n";
            $emailBody .= "==========================\n";
            
            Mail::raw($emailBody, function ($message) {
                $message->to($this->targetEmail)
                        ->subject('Reset Password - Hotel Management System');
            });
            
            return response()->json([
                'success' => true,
                'message' => 'Kode reset password telah dikirim ke email ' . $this->targetEmail
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim email: ' . $e->getMessage()
            ], 500);
        }
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'role' => 'required|in:admin,resepsionis,tamu',
            'kode' => 'required|numeric|digits:6',
            'password' => 'required|min:6|confirmed',
        ]);

        $reset = DB::table('password_resets')
            ->where('email', $request->email)
            ->where('role', $request->role)
            ->where('kode', $request->kode)
            ->where('expires_at', '>', now())
            ->first();

        if (!$reset) {
            return response()->json([
                'success' => false,
                'message' => 'Kode tidak valid atau sudah kadaluarsa'
            ], 400);
        }

        $user = User::where('email', $request->email)
                    ->where('role', $request->role)
                    ->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        $user->password = $request->password;
        $user->save();

        DB::table('password_resets')
            ->where('email', $request->email)
            ->where('role', $request->role)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil direset'
        ]);
    }
}