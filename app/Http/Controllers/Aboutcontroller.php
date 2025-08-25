<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Aboutcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $kami =[
        'nama' => 'PT Onlycars',
        'alamat' => 'Alamat:Jl. Raya Mobil No. 123, Bogor',
        'telepon' => 'Telepon:021-12345678',
        'kenapa baherindo' => 'Kami adalah perusahaan motor mantap se bekasi, dengan kualitas sebiji kami akan membantu anda menjual beli mobil impian anda',
        'visi' => 'Visi:Menjadi perusahaan mobil terkemuka di Indonesia dengan pelayanan terbaik',
        'misi' => 'Misi:Memberikan produk berkualitas tinggi, pelayanan yang ramah, dan harga yang kompetitif'
      ];

        return view('about', compact('kami'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
