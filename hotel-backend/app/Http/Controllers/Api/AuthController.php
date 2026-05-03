<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    // Register
    public function register(Request $request)
    {
        try {
            Log::info('Register request:', $request->all());
            
            $request->validate([
                'nama_user' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:user,email',
                'password' => 'required|string|min:4',
                'role' => 'nullable|in:admin,resepsionis,tamu',
                'no_telepon' => 'nullable|string|max:20',
            ]);

            $user = User::create([
                'nama_user' => $request->nama_user,
                'email' => $request->email,
                'password' => $request->password, // LANGSUNG, TIDAK DI-HASH
                'role' => $request->role ?? 'tamu',
                'no_telepon' => $request->no_telepon ?? null,
                'foto' => $request->foto ?? null,
            ]);

            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'success' => true,
                'user' => [
                    'id_user' => $user->id_user,
                    'nama_user' => $user->nama_user,
                    'email' => $user->email,
                    'role' => $user->role,
                    'foto' => $user->foto,
                    'no_telepon' => $user->no_telepon,
                ],
                'token' => $token,
            ]);
        } catch (\Exception $e) {
            Log::error('Register error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // Login
    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);

            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak ditemukan'
                ], 401);
            }

            // LANGSUNG BANDINGKAN PASSWORD (TIDAK DI-HASH)
            if ($request->password !== $user->password) {
                return response()->json([
                    'success' => false,
                    'message' => 'Password salah'
                ], 401);
            }

            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'success' => true,
                'user' => [
                    'id_user' => $user->id_user,
                    'nama_user' => $user->nama_user,
                    'email' => $user->email,
                    'no_telepon' => $user->no_telepon,
                    'role' => $user->role,
                    'foto' => $user->foto,
                ],
                'token' => $token,
            ]);
        } catch (\Exception $e) {
            Log::error('Login error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    // Logout
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil'
        ]);
    }

    // Get user profile
    public function me(Request $request)
    {
        $user = $request->user();
        return response()->json([
            'user' => [
                'id_user' => $user->id_user,
                'nama_user' => $user->nama_user,
                'email' => $user->email,
                'role' => $user->role,
                'foto' => $user->foto,
                'no_telepon' => $user->no_telepon,
            ]
        ]);
    }
}