<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JenisBarang;
use App\Models\DetailBarang;
use App\Models\ListBarang;

class HomeController extends Controller
{
    public function index()
    {
        return view('user.home');
    }

    public function jenisBarang(Request $request)
    {
        $kategori = $request->get('kategori');
        $status = $request->get('status'); // 'tersedia' atau 'habis'

        $query = JenisBarang::with([
            'listBarang' => function ($q) {
                $q->with('tipeBarang'); // pastikan tipe dimuat
            }
        ]);

        if ($kategori) {
            $query->where('kategori', $kategori);
        }

        $jenisBarang = $query->get();

        // Filter jenis berdasarkan status tipe-nya
        if ($status === 'tersedia') {
            $jenisBarang = $jenisBarang->filter(function ($jenis) {
                return $jenis->listBarang->contains(function ($list) {
                    return $list->quantity > 0; // minimal 1 tipe tersedia
                });
            });
        } elseif ($status === 'habis') {
            $jenisBarang = $jenisBarang->filter(function ($jenis) {
                return $jenis->listBarang->contains(function ($list) {
                    return $list->quantity <= 0; // minimal 1 tipe habis
                });
            });
        }

        return view('user.jenisbarang', compact('jenisBarang', 'kategori', 'status'));
    }

    public function jenisBarangDetail($id, Request $request)
    {
        $statusFilter = $request->get('status');

        // Ambil semua ListBarang (tipe unik) untuk jenis ini
        $listBarangs = ListBarang::with(['tipeBarang', 'jenisBarang'])
            ->where('jenis_id', $id)
            ->get();

        $tipes = [];

        foreach ($listBarangs as $list) {
            $status = $list->quantity > 0 ? 'Tersedia' : 'Habis';

            // Filter berdasarkan status jika ada
            if ($statusFilter === 'tersedia' && $status !== 'Tersedia')
                continue;
            if ($statusFilter === 'habis' && $status !== 'Habis')
                continue;

            $tipes[] = [
                'nama_tipe' => $list->tipeBarang?->nama ?? '-',
                'kategori' => $list->kategori,
                'status' => $status,
            ];
        }

        return view('user.partials.jenis-detail', compact('tipes'));
    }

}