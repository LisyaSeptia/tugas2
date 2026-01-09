<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class AgeController extends Controller
{
    public function index()
    {
        return view('hitung-umur', [
            'tanggal_lahir' => null,
            'tanggal_acuan' => Carbon::now()->toDateString(),
            'umur' => null
        ]);
    }

    public function hitungUmur(Request $request)
    {
        $request->validate([
            'tanggal_lahir' => 'required|date',
            'tanggal_acuan' => 'required|date'
        ]);

        $lahir = Carbon::parse($request->tanggal_lahir);
        $acuan = Carbon::parse($request->tanggal_acuan);

        $umur = $lahir->diff($acuan);

        return view('hitung-umur', [
            'tanggal_lahir' => $request->tanggal_lahir,
            'tanggal_acuan' => $request->tanggal_acuan,
            'umur' => $umur
        ]);
    }
}
