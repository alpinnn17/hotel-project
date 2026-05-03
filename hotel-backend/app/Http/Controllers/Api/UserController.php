<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();

        $users = $users->map(function ($user) {
            return [
                'id_user' => $user->id_user,
                'nama_user' => $user->nama_user,
                'email' => $user->email,
                'no_telepon' => $user->no_telepon,
                'role' => $user->role,
                'foto' => $user->foto ? asset($user->foto) : null,
            ];
        });

        return response()->json($users);
    }

    public function changePassword(Request $request)
    {
        try {
            $request->validate([
                'current_password' => 'required|string',
                'new_password' => 'required|string|min:6',
            ]);
            
            $user = $request->user();
            
            // Cek password lama (tanpa Hash, bandingkan langsung)
            if ($request->current_password !== $user->password) {
                return response()->json([
                    'success' => false,
                    'message' => 'Password saat ini salah'
                ], 400);
            }
            
            // Update password baru (tanpa Hash)
            $user->password = $request->new_password;
            $user->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Password berhasil diubah'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->json([
            'id_user' => $user->id_user,
            'nama_user' => $user->nama_user,
            'email' => $user->email,
            'no_telepon' => $user->no_telepon,
            'role' => $user->role,
            'foto' => $user->foto ? asset($user->foto) : null,
        ]);
    }

    public function update(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $user->nama_user = $request->nama_user ?? $user->nama_user;
        $user->no_telepon = $request->no_telepon ?? $user->no_telepon;
        $user->email = $request->email ?? $user->email;

        if ($request->password) {
            $user->password = $request->password;
        }

        $user->save();

        return response()->json([
            'success' => true,
            'user' => [
                'id_user' => $user->id_user,
                'nama_user' => $user->nama_user,
                'email' => $user->email,
                'no_telepon' => $user->no_telepon,
                'role' => $user->role,
                'foto' => $user->foto ? asset($user->foto) : null,
            ],
            'message' => 'User updated successfully'
        ]);
    }

    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully'
        ]);
    }

    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpg,jpeg,png,jfif|max:2048',
        ]);

        $user = $request->user();

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');

            if (!$file->isValid()) {
                return response()->json([
                    'success' => false,
                    'message' => 'File tidak valid'
                ]);
            }

            $destination = public_path('uploads/users');

            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }

            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move($destination, $filename);

            $user->foto = 'uploads/users/' . $filename;
            $user->save();

            return response()->json([
                'success' => true,
                'user' => [
                    'id_user' => $user->id_user,
                    'nama_user' => $user->nama_user,
                    'email' => $user->email,
                    'no_telepon' => $user->no_telepon,
                    'role' => $user->role,
                    'foto' => asset($user->foto),
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'File tidak ditemukan'
        ]);
    }

    public function uploadPhotoResepsionis(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpg,jpeg,png,jfif|max:2048',
            'user_id' => 'required|exists:user,id_user'
        ]);

        $user = User::find($request->user_id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');

            if (!$file->isValid()) {
                return response()->json([
                    'success' => false,
                    'message' => 'File tidak valid'
                ]);
            }

            $destination = public_path('uploads/users');

            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }

            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move($destination, $filename);

            $user->foto = 'uploads/users/' . $filename;
            $user->save();

            return response()->json([
                'success' => true,
                'foto' => asset($user->foto),
                'user' => [
                    'id_user' => $user->id_user,
                    'nama_user' => $user->nama_user,
                    'email' => $user->email,
                    'no_telepon' => $user->no_telepon,
                    'role' => $user->role,
                    'foto' => asset($user->foto),
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'File tidak ditemukan'
        ]);
    }
}