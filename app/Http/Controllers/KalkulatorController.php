<?php

namespace App\Http\Controllers;

use App\Services\KalkulatorService;
use Illuminate\Http\Request;

class KalkulatorController extends Controller
{
    public function index()
    {
        return view('kalkulator');
    }

    public function hitung(Request $request, KalkulatorService $service)
    {
        $a = (float) $request->input('a', 0);
        $b = (float) $request->input('b', 0);
        $operasi = $request->input('operasi', 'tambah');

        $hasil = match ($operasi) {
            'tambah' => $service->tambah($a, $b),
            'kurang' => $service->kurang($a, $b),
            'kali'   => $service->kali($a, $b),
            'bagi'   => $service->bagi($a, $b) ?? 'Error: Pembagian dengan nol!',
            default  => 'Operasi tidak dikenal',
        };

        return view('kalkulator', compact('a', 'b', 'operasi', 'hasil'));
    }
}