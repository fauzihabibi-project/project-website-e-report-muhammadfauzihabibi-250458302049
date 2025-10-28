<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Laporan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class Api1LaporanController extends Controller
{
    public function index()
    {
        $laporan = Laporan::with('user')->get();

        $mapped = $laporan->map(function ($item) {
            return [
                'id' => $item->id,
                'judul' => $item->judul,
                'deskripsi' => $item->deskripsi,
                'tanggal' => $item->tanggal,
                'gambar' => $item->gambar,
                'status' => $item->status,
                'respon' => $item->respon ?? 'belum ada respon',
                'user' => [
                    'name' => $item->user->name,
                    'email' => $item->user->email
                ]
            ];
        });

        return response()->json([
            'message' => 'success',
            'data' => $mapped
        ]);
    }
}
