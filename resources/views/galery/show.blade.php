@extends('layouts.main')

@section('title', 'Welcome to Baherindo')

@section('content')
<div class="max-w-2xl mx-auto text-center p-4">

    <div class="grid mt-10">
        <div class="bg-white rounded-2xl p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-6">
              {{$galery->nama_mobil}}
            </h2>

            <img src="{{ asset('storage/'.$galery->gambar_mobil) }}" 
                 alt="{{$galery['nama_mobil'] }}" 
                 class="w-full h-100 object-cover rounded-lg mb-6">


            <div class="flex flex-col sm:flex-row gap-3 justify-center mt-8">
                <a href="https://wa.me/6281234567890"
                   target="_blank"
                   class="inline-flex items-center justify-center px-5 py-3 bg-green-500 text-white rounded-lg shadow hover:bg-green-600 transition duration-300">
                    💬 WhatsApp
                </a>

                <form action="{{ route('galery.destroy',$galery->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-6 py-3 bg-red-600 text-white rounded-lg shadow hover:bg-red-700 transition duration-300">
                        Hapus
                    </button>
                </form> 

                <a href="{{ route('galery.edit', $galery->id) }}" 
                   class="px-6 py-3 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition duration-300">
                    Edit
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
