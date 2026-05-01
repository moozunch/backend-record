<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KeystrokeSession;
use Illuminate\Support\Facades\Log;

class KeystrokeSyncController extends Controller
{
    public function store(Request $request)
    {
        // 1. Tangkap array JSON dari Android
        $data = $request->all();

        // Cek jika kosong
        if (empty($data)) {
            return response()->json(['message' => 'Tidak ada data yang dikirim'], 400);
        }

        try {
            // 2. Loop dan masukkan setiap sesi ke PostgreSQL
            foreach ($data as $session) {
                // Kita pakai updateOrCreate untuk mencegah data duplikat 
                // jika Android tidak sengaja mengirim data yang sama 2x
                KeystrokeSession::updateOrCreate(
                    ['session_id' => $session['sessionId']], // Kunci pencarian
                    [
                        'start_timestamp' => $session['startTimestamp'],
                        'duration_ms' => $session['durationMs'],
                        'time_of_day' => $session['timeOfDay'],
                        'total_keystrokes' => $session['totalKeystrokes'],
                        'typing_speed_cpm' => $session['typingSpeedCpm'],
                        'backspace_rate' => $session['backspaceRate'],
                        'ht_mean' => $session['htMean'],
                        'ht_std_dev' => $session['htStdDev'],
                        'ht_max' => $session['htMax'],
                        'ht_min' => $session['htMin'],
                        'ft_mean' => $session['ftMean'],
                        'ft_std_dev' => $session['ftStdDev'],
                        'pfr_mean' => $session['pfrMean'],
                    ]
                );
            }

            // 3. Beri balasan 201 (Created) ke Android
            // Ini akan memicu SyncWorker Android untuk menghapus data lokalnya
            return response()->json(['message' => 'Sinkronisasi berhasil!'], 201);

        } catch (\Exception $e) {
            // Catat error di file log Laravel jika gagal
            Log::error('Gagal sync data Android: ' . $e->getMessage());
            return response()->json(['message' => 'Terjadi kesalahan di server'], 500);
        }
    }
}
