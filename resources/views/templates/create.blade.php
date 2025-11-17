@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Upload Template Baru</h2>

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

        <div class="mb-3">
            <label for="nama_template" class="form-label">Nama Template</label>
            <input type="text" name="nama_template" id="nama_template" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="tipe_desain" class="form-label">Tipe Desain</label>
            <select name="tipe_desain" id="tipe_desain" class="form-control" required>
                <option value="" disabled selected>Pilih Kategori Template</option>
                <option value="CTP Classic">CTP Classic</option>
                <option value="Nuansa Teknologi">Nuansa Teknologi</option>
                <option value="Acara Spesial">Acara Spesial</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="file" class="form-label">File Template (jpg/png/gif)</label>
            <input type="file" name="file" id="file" class="form-control" accept=".jpg,.jpeg,.png,.gif" required>
        </div>

        <button type="submit" class="btn btn-primary">Upload</button>
        <a href="{{ route('templates.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
