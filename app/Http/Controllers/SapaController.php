<?php

namespace App\Http\Controllers;

class SapaController extends Controller
{
    public function index()
    {
        $nama = 'Ahmad Nafi Maulana Hamim';
        return view('pages.sapa', [
            'nama' => $nama,
        ]);
    }
}