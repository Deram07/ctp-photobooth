<div class="modal fade" id="addTemplateModal" tabindex="-1" aria-labelledby="addTemplateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> {{-- ✅ sedikit lebih lebar biar form lega --}}
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="addTemplateModalLabel">Tambah Template Photobooth Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('templates.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">

                    {{-- Hidden Type --}}
                    <input type="hidden" name="type" value="frame">
                    {{-- ✅ kamu bisa ubah nilainya di controller kalau mau otomatis berdasarkan tipe_desain --}}

                    {{-- Nama Template --}}
                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold">Nama Template</label>
                        <input
                            type="text"
                            class="form-control @error('name') is-invalid @enderror"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama template, misal: CTP Classic"
                            required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tipe Desain --}}
                    <div class="mb-3">
                        <label for="tipe_desain" class="form-label fw-bold">Tipe Desain (Kategori)</label>
                        <select
                            class="form-select @error('tipe_desain') is-invalid @enderror"
                            id="tipe_desain"
                            name="tipe_desain"
                            required
                            onchange="toggleNewCategoryInput(this)">
                            <option value="">Pilih Kategori</option>
                            @foreach ($designTypes as $type)
                                <option value="{{ $type }}" {{ old('tipe_desain') == $type ? 'selected' : '' }}>
                                    {{ $type }}
                                </option>
                            @endforeach
                            <option value="Baru">-- Tambah Kategori Baru --</option>
                        </select>
                        @error('tipe_desain')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        {{-- ✅ input muncul jika user pilih "Tambah Kategori Baru" --}}
                        <input
                            type="text"
                            class="form-control mt-2 d-none"
                            id="newCategoryInput"
                            name="new_tipe_desain"
                            placeholder="Masukkan kategori baru (misal: Wedding, Retro, dll)">
                    </div>

                    {{-- File Template --}}
                    <div class="mb-3">
                        <label for="file_template" class="form-label fw-bold">File Template (PNG/JPG)</label>
                        <input
                            class="form-control @error('file_template') is-invalid @enderror"
                            type="file"
                            id="file_template"
                            name="file_template"
                            accept=".png,.jpg,.jpeg"
                            required>
                        <div class="form-text">
                            Maksimal 5MB. Gunakan file dengan latar belakang transparan (.PNG) untuk bingkai.
                        </div>
                        @error('file_template')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- ✅ Preview Gambar sebelum upload --}}
                    <div class="text-center mt-3">
                        <img id="previewImage" src="#" alt="Preview Template" class="img-fluid rounded d-none" style="max-height: 200px;">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan Template</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ✅ Tambahkan script kecil untuk preview dan kategori baru --}}
@push('scripts')
<script>
function toggleNewCategoryInput(select) {
    const newInput = document.getElementById('newCategoryInput');
    if (select.value === 'Baru') {
        newInput.classList.remove('d-none');
        newInput.required = true;
    } else {
        newInput.classList.add('d-none');
        newInput.required = false;
    }
}

document.getElementById('file_template').addEventListener('change', function(event) {
    const [file] = event.target.files;
    const preview = document.getElementById('previewImage');
    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');
    } else {
        preview.classList.add('d-none');
    }
});
</script>
@endpush
