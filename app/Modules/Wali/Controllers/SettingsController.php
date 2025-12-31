<?php

namespace Modules\Wali\Controllers;

use Illuminate\Http\Request;

class SettingsController
{
    // Toggle Notifikasi
    public function updateNotification(Request $request)
    {
        $request->validate([
            'notif_enabled' => 'required|boolean',
        ]);

        $user = $request->user();
        $user->notif_enabled = $request->notif_enabled;
        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'Notifikasi diperbarui',
        ]);
    }

    // Logout
    public function logout(Request $request)
    {
        // Jika pakai token (Sanctum / token manual)
        if ($request->user()->currentAccessToken()) {
            $request->user()->currentAccessToken()->delete();
        }

        return response()->json([
            'status' => true,
            'message' => 'Logout berhasil',
        ]);
    }

    // Hapus Akun
    public function deleteAccount(Request $request)
    {
        $user = $request->user();

        // Hapus semua token
        if (method_exists($user, 'tokens')) {
            $user->tokens()->delete();
        }

        // Soft delete (AMAN)
        $user->delete();

        return response()->json([
            'status' => true,
            'message' => 'Akun dihapus',
        ]);
    }
}
