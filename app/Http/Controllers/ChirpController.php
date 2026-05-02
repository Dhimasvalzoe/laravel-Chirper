<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChirpController extends Controller
{
    public function index()
    {
        $chirps = [
            "Halo dunia",
            "Ini tugas saya",
            "Laravel berhasil 🚀"
        ];

        return view('welcome', ['chirps' => $chirps]);
    }
}