@extends('layouts.dosen')

@section('title', 'Detail Kelas')

@section('content')

<h2 class="text-2xl font-bold mb-4">
    {{ $matkul->nama_mk }}
</h2>

<div class="bg-white p-5 rounded-xl shadow">

    <h3 class="font-semibold mb-3">Daftar Mahasiswa</h3>

    @if($mahasiswas->count() > 0)
        <table class="w-full border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 border">No</th>
                    <th class="p-2 border">Nama</th>
                    <th class="p-2 border">Email</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mahasiswas as $index => $krs)
                <tr>
                    <td class="p-2 border">{{ $index+1 }}</td>
                    <td class="p-2 border">{{ $krs->mahasiswa->name }}</td>
                    <td class="p-2 border">{{ $krs->mahasiswa->email }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="text-gray-500">Belum ada mahasiswa</p>
    @endif

</div>

@endsection