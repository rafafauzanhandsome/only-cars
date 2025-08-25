<?php

namespace App\Http\Controllers;

use App\Models\galery;
use Illuminate\Http\Request;

class GaleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
           $galery = galery::all();
        return view('galery', compact('galery'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('galery.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          $validateData = $request->validate([
            "nama_mobil" => "required|string",
            "gambar_mobil" => "required|image|mimes:jpg,jpeg,png"
        ]);

        if ($request->hasFile('gambar_mobil')) {
            $path = $request->file('gambar_mobil')->store('galery','public');
            $validateData['gambar_mobil'] = $path;
        }

        galery::create($validateData);

        return redirect()->route('galery.index')->with('success', 'Mobil berhasil ditambahkan ke galeri');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
          $galery = galery::findOrFail($id);
        return view('galery.show', compact('galery'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
           $galery = galery::findOrFail($id);
        return view('galery.edit', compact('galery'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
  {
         $galery = galery::findOrFail($id);

           $validateData = $request->validate([
            "nama_mobil" => "required|string",
            "gambar_mobil" => "nullable|image|mimes:jpg,jpeg,png"
        ]);

        if ($request->hasFile('gambar_mobil')) {
            $path = $request->file('gambar_mobil')->store('galery','public');
            $validateData['gambar_mobil'] = $path;
        }

        $galery->update($validateData);

        return redirect('/galery')->with('success', 'galeri berhasil diperbarui');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
