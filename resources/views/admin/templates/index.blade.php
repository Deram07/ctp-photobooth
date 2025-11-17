@extends('layouts.app')
{{-- Ganti 'layouts.app' dengan layout utama admin Anda jika berbeda --}}

@section('content')
<div class="container mt-5">
    <h2>Manajemen Template Photobooth</h2>
    <hr>

    {{-- Notifikasi Sukses/Error --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Tombol Tambah Template --}}
    <div class="d-flex justify-content-end mb-3">
        <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTemplateModal">
            + Tambah Template Baru
        </a>
    </div>

    {{-- ✅ Tambahan kecil: jika ada validasi error --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tabel Daftar Template --}}
    <div class="card">
        <div class="card-header">
            Daftar Semua Template (Total: {{ $templates->count() }})
        </div>
        <div class="card-body">
            <table class="table table-striped table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nama Template</th>
                        <th>Tipe Desain</th>
                        <th>Preview</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($templates as $template)
                        <tr>
                            <td>{{ $template->id }}</td>
                            <td>{{ $template->name ?? '-' }}</td> {{-- ✅ tambahkan fallback jika null --}}
                            <td>{{ $template->tipe_desain ?? '-' }}</td>
                            <td>
                                {{-- ✅ Gunakan asset() agar kompatibel meski file di public/ --}}
                                @if (file_exists(public_path($template->path)))
                                    <img src="{{ asset($template->path) }}"
                                         alt="{{ $template->name }}"
                                         style="width: 70px; height: auto; border-radius: 8px; box-shadow: 0 0 4px rgba(0,0,0,0.2);">
                                @else
                                    <span class="text-danger">File Hilang</span>
                                @endif
                            </td>
                            <td>
                                {{-- Tombol Hapus --}}
                                <form action="{{ route('templates.destroy', $template->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus template ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada template yang diunggah.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL untuk Menambah Template --}}
@include('admin.templates.create')

@endsection

{{-- ✅ Tambahan kecil: styling opsional kalau Bootstrap belum ada --}}
@push('styles')
<style>
    table img {
        transition: transform 0.2s;
    }
    table img:hover {
        transform: scale(1.5);
    }
</style>
@endpush
