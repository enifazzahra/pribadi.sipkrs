@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Input Nilai - {{ $matkul->nama_mk }}</h3>

    @if(session('success'))
        <div style="color: green">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('dosen.nilai.simpan') }}">
        @csrf

        <table border="1" cellpadding="10" width="100%">
            <tr>
                <th>No</th>
                <th>Nama Mahasiswa</th>
                <th>Email</th>
                <th>Nilai</th>
            </tr>

            @foreach($mahasiswas as $i => $mhs)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $mhs->mahasiswa->name }}</td>
                <td>{{ $mhs->mahasiswa->email }}</td>
                <td>
                    <input type="text" 
                        name="nilai[{{ $mhs->id }}]" 
                        value="{{ $mhs->nilai }}"
                        placeholder="A / B / 80">
                </td>
            </tr>
            @endforeach
        </table>

        <br>
        <button type="submit">Simpan Nilai</button>
    </form>
</div>
@endsection