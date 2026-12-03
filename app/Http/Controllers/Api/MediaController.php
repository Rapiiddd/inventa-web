<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    /**
     * Menyajikan berkas media publik (profil, alat, ukm, foto_ktm, lampiran)
     * dengan dukungan CORS penuh untuk Flutter Web/Mobile serta fallback apabila
     * symbolic link public/storage belum dibuat.
     */
    public function show(Request $request, string $path)
    {
        $cleanPath = ltrim(str_replace('\\', '/', $path), '/');
        if ($cleanPath === '' || str_contains($cleanPath, '..')) {
            abort(404);
        }

        // Hilangkan prefix storage/ berlebih bila dikirim klien
        if (str_starts_with($cleanPath, 'storage/')) {
            $cleanPath = substr($cleanPath, strlen('storage/'));
        }

        $disk = Storage::disk('public');
        $candidates = [$cleanPath];

        if (str_starts_with($cleanPath, 'profil/')) {
            $candidates[] = substr($cleanPath, strlen('profil/'));
        } else {
            $candidates[] = 'profil/' . $cleanPath;
            $candidates[] = 'alat/' . $cleanPath;
        }

        foreach ($candidates as $candidate) {
            if ($candidate !== '' && $disk->exists($candidate)) {
                $fullPath = $disk->path($candidate);
                return $this->serveFile($fullPath);
            }
        }

        // Fallback untuk foto KTM yang disimpan di public/images/foto_ktm/
        if (str_starts_with($cleanPath, 'foto_ktm/') || str_starts_with($cleanPath, 'images/foto_ktm/')) {
            $ktmFile = public_path('images/foto_ktm/' . basename($cleanPath));
            if (is_file($ktmFile)) {
                return $this->serveFile($ktmFile);
            }
        }

        abort(404);
    }

    private function serveFile(string $fullPath)
    {
        $mime = @mime_content_type($fullPath) ?: 'application/octet-stream';

        return response()->file($fullPath, [
            'Content-Type'                => $mime,
            'Cache-Control'               => 'public, max-age=86400',
            'Access-Control-Allow-Origin' => '*',
            'Connection'                  => 'close',
        ]);
    }
}
