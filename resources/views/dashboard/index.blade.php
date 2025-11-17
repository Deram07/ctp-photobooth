@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center">
        <h1>Daftar Pengguna Photobooth Terakhir</h1>
        <a href="{{ route('dashboard.export') }}" class="btn btn-success">
            <i class="bi bi-download me-2"></i>Download Rekap Bulan Ini
        </a>
    </div>

    {{-- Di sini kita akan tambahkan kartu rekap data nanti --}}

    <div class="card mt-4">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Tanggal</th>
                        <th>Foto</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentVisitors as $index => $visitor)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $visitor->name }}</td>
                            <td>{{ $visitor->email }}</td>
                            <td>{{ $visitor->created_at->format('d M Y H:i') }}</td>
                            <td>
                                @if ($visitor->photo_path)
                                    <img src="{{ asset('storage/' . $visitor->photo_path) }}" alt="Foto Pengunjung" style="max-width: 100px; height: auto; display: block; margin: auto;">
                                @else
                                    Tidak ada foto
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada pengguna yang tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
