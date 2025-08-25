<?php

namespace App\Http\Controllers;

use App\Models\onlycars;
use Illuminate\Http\Request;

class mobilcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mobil = onlycars::all();
        return view('welcome', compact('mobil'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mobil.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
           $validateData = $request->validate([
            "nama_mobil" => "required|string",
            "harga_mobil" => "required|numeric",
            "km_mobil" => "required|integer",
            "tahun_mobil" => "required|integer",
            "gambar_mobil" => "required|image|mimes:jpg,jpeg,png"
        ]);

        if ($request->hasFile('gambar_mobil')) {
            $path = $request->file('gambar_mobil')->store('onlycars','public');
            $validateData['gambar_mobil'] = $path;
        }

        onlycars::create($validateData);

        return redirect()->route('welcome')->with('success', 'Mobil berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $mobil = onlycars::findOrFail($id);
        return view('mobil.show', compact('mobil'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $mobil = onlycars::findOrFail($id);
        return view('mobil.edit', compact('mobil'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $mobil = onlycars::findOrFail($id);

           $validateData = $request->validate([
            "nama_mobil" => "required|string",
            "harga_mobil" => "required|numeric",
            "km_mobil" => "required|integer",
            "tahun_mobil" => "required|integer",
            "gambar_mobil" => "nullable|image|mimes:jpg,jpeg,png"
        ]);

        if ($request->hasFile('gambar_mobil')) {
            $path = $request->file('gambar_mobil')->store('onlycars','public');
            $validateData['gambar_mobil'] = $path;
        }

        $mobil->update($validateData);

        return redirect('welcome')->with('success', 'mobil updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $mobil = onlycars::findOrFail($id); // ✅ pakai model
        $mobil->delete();

        return redirect()->route('mobil.index')->with('success', 'Mobil berhasil dihapus!');
    }
}
