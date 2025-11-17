@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center">
        <h1>Manajemen Template</h1>
    </div>

    {{-- Form Upload Template Baru --}}
    <div class="card mt-4">
        <div class="card-header">
            <h4>Upload Template Baru</h4>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('templates.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- NAMA TEMPLATE --}}
                <div class="mb-3">
                    <label for="nama_template" class="form-label">Nama Template</label>
                    <input type="text" name="nama_template" id="nama_template" class="form-control" required>
                </div>

                {{-- PILIH TIPE DESAIN --}}
                <div class="mb-3">
                    <label for="tipe_desain" class="form-label">Pilih Tipe Desain</label>
                    <select class="form-select" id="tipe_desain" name="tipe_desain" required>
                        {{-- **OPSI DROP DOWN YANG TIDAK MUNCUL** --}}
                        <option selected disabled value="">Pilih salah satu...</option>
                        <option value="CTP Classic">CTP Classic</option>
                        <option value="Nuansa Teknologi">Nuansa Teknologi</option>
                        <option value="Acara Spesial">Acara Spesial</option>
                    </select>
                </div>

                {{-- FILE UPLOAD --}}
                <div class="mb-3">
                    <label for="file" class="form-label">File Template (PNG/JPG/GIF)</label>
                    <input class="form-control" type="file" id="file" name="file" accept=".jpg,.jpeg,.png,.gif" required>
                </div>

                <button type="submit" class="btn btn-primary">Upload</button>
            </form>
        </div>
    </div>

    <hr class="my-4">
    <h4>Template Tersimpan</h4>

    {{-- Bagian Tabel Template --}}
    <div class="card mt-3">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th scope="col">Preview</th>
                        <th scope="col">Nama Template</th> {{-- Judul Kolom Disesuaikan --}}
                        <th scope="col">Tipe Desain</th> {{-- Judul Kolom Disesuaikan --}}
                        <th scope="col">Tanggal Upload</th>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($templates as $template)
                        <tr>
                            <td>
                                <img src="{{ asset('storage/' . $template->path) }}" alt="{{ $template->type }}" style="width: 100px; border-radius: 5px;">
                            </td>
                            <td>{{ $template->type }}</td> {{-- Menampilkan Nama Template --}}
                            <td>{{ $template->tipe_desain }}</td> {{-- **PERBAIKAN TAMPILAN** Menampilkan Kategori --}}
                            <td>{{ $template->created_at->format('d M Y') }}</td>
                            <td class="text-end">
                                <form action="{{ route('templates.destroy', $template) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus template ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada template yang di-upload.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
