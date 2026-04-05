<?php

namespace App\Http\Controllers;

use App\Models\RequestLagu;
use Illuminate\Http\Request;

class RequestController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|max:255',
            'lagu' => 'required|max:255',
            'pesan' => 'required',
        ]);

        RequestLagu::create($validated);

        return back()->with('success', 'Pesanmu sudah terkirim ke meja penyiar!');
    }
}