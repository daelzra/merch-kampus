<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class PesananController extends Controller
{
    private string $baseUrl =
        'https://emsifa.github.io/api-wilayah-indonesia/api';

    public function create()
    {
        try {
            $res = Http::timeout(5)->get("{$this->baseUrl}/provinces.json");
            $provinsi = $res->successful() ? $res->json() : [];
        } catch (\Throwable $e) {
            $provinsi = [];
        }

        return view('pesan', compact('provinsi'));
    }

    public function kota($idProvinsi)
    {
        try {
            $res = Http::timeout(5)
                ->get("{$this->baseUrl}/regencies/{$idProvinsi}.json");
            $data = $res->successful() ? $res->json() : [];
        } catch (\Throwable $e) {
            $data = [];
        }

        return response()->json($data);
    }
}