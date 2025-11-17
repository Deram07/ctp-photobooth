<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Desain Photobooth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"> <style>
        :root {
            --primary-color: #3B82F6; /* Biru Neon Modern */
            --secondary-color: #6c757d;
            --light-bg: #F9FAFB;
            --card-bg: #ffffff;
            --shadow-light: 0 4px 15px rgba(0, 0, 0, 0.08);
            --shadow-hover: 0 10px 25px rgba(59, 130, 246, 0.3);
            --category-text-color: #FFFFFF;
        }

        body {
            background-color: var(--light-bg);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .selection-card {
            background-color: var(--card-bg);
            border-radius: 25px;
            padding: 40px;
            box-shadow: var(--shadow-light);
            max-width: 1100px;
            width: 100%;
        }

        h1 {
            font-weight: 800;
            color: #1F2937;
        }

        /* --- STEP 1: KATEGORI DESAIN (Gradient Card Style) --- */
        .design-type {
            position: relative;
            overflow: hidden;
            height: 280px;
            border-radius: 15px;
            cursor: pointer;

            /* Default Gradient */
            background: linear-gradient(135deg, #1D4ED8, #3B82F6);

            border: none;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);

            transition: transform 0.3s ease, box-shadow 0.3s ease, opacity 0.3s ease;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        /* Warna Gradient Kustom Berdasarkan Tipe */
        .design-type[data-type*="Classic"] {
            background: linear-gradient(135deg, #FF6F61, #FF9B9B); /* Coral / Peach */
        }
        .design-type[data-type*="Teknologi"] {
            background: linear-gradient(135deg, #4CAF50, #81C784); /* Hijau */
        }
        .design-type[data-type*="Acara"] {
            background: linear-gradient(135deg, #9C27B0, #D1C4E9); /* Ungu */
        }

        .design-type:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
            opacity: 0.95;
        }

        .design-type i.icon {
            font-size: 4rem;
            color: var(--category-text-color);
            margin-bottom: 20px;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.4);
        }

        .design-type h5 {
            color: var(--category-text-color);
            font-weight: 700;
            font-size: 1.5rem;
            margin: 0;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.9);
        }

        /* --- STEP 2: TEMPLATE SPESIFIK --- */
        .step2-header {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
        }

        .step2-header h1 {
            flex-grow: 1;
            text-align: center;
            margin: 0;
            font-size: 2rem;
            color: var(--primary-color);
        }

        #backButton {
            border-radius: 50px;
            font-weight: 600;
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .template-option {
            background-color: #f8f9fa;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            text-align: center;
            padding-bottom: 10px;
            border: 1px solid #e0e0e0;
        }

        .template-option:hover {
            transform: scale(1.03);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .template-option img {
            width: 100%;
            height: auto;
            border-radius: 15px 15px 0 0;
            display: block;
            min-height: 150px;
            object-fit: cover;
        }

        .template-option p {
            font-weight: 600;
            color: #495057;
            margin-top: 1rem;
        }

        .hidden {
            display: none;
        }

        @media (max-width: 768px) {
            .design-type {
                height: 220px;
            }
            .design-type h5 {
                font-size: 1.3rem;
            }
            .design-type i.icon {
                font-size: 3rem;
            }
            .step2-header h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="selection-card">

        <div id="step1">
            <h1 class="text-center">Pilih Tipe Desain Anda</h1>
            <p class="text-center text-muted mb-4">Jelajahi kategori dan temukan bingkai yang paling cocok!</p>

            <h3 class="text-center text-secondary mb-5 fs-5 fw-normal">
                Pilih Kategori:
            </h3>

            <div class="row g-4 justify-content-center">
                {{-- Looping untuk menampilkan KATEGORI UNIK --}}
                @forelse ($preview_categories as $category)
                    @php
                        $type_name = $category->tipe_desain;
                        $display_name = $type_name;

                        // Tentukan Ikon berdasarkan Tipe Desain
                        $icon_class = 'fa-camera'; // Default
                        if (Str::contains($type_name, 'Classic')) {
                            $icon_class = 'fa-wand-magic-sparkles';
                        } elseif (Str::contains($type_name, 'Teknologi')) {
                            $icon_class = 'fa-microchip';
                        } elseif (Str::contains($type_name, 'Acara')) {
                            $icon_class = 'fa-champagne-glasses';
                        }
                    @endphp
                    <div class="col-6 col-md-4 col-lg-3">
                        {{-- Kategori (Step 1) --}}
                        <div class="design-type" data-type="{{ $type_name }}">

                            {{-- Ikon Kategori --}}
                            <i class="icon fa-solid {{ $icon_class }}"></i>

                            {{-- Nama Kategori --}}
                            <h5>{{ $display_name }}</h5>

                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <div class="alert alert-warning" role="alert">
                            Belum ada tipe desain yang tersedia. Silakan hubungi admin.
                        </div>
                    </div>
                @endforelse
            </div>

        </div>

        <div id="step2" class="hidden">
            <div class="step2-header">
                <button id="backButton" class="btn btn-primary btn-lg">← Kembali</button>
                <h1 id="template-title" class="text-primary"></h1>
            </div>

            <div id="template-options-container">
                {{-- Looping untuk TEMPLATE di kategori yang dipilih --}}
                @foreach ($templates as $type => $templateGroup)
    <div class="template-group hidden" data-type-group="{{ $type }}">
        <div class="row g-4">
            @foreach ($templateGroup as $template)
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route('capture', ['template_id' => $template->id]) }}" class="text-decoration-none">
                        <div class="template-option">
                            <img src="{{ asset('storage/' . $template->path) }}"
                                 onerror="this.onerror=null;this.src='https://placehold.co/400x600/CCCCCC/4B5563?text=Template+Belum+Diunggah';"
                                 alt="Template {{ $template->name }}">
                            <p class="mt-3 mb-0">{{ $template->name }}</p>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
@endforeach

            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const step1 = document.getElementById('step1');
            const step2 = document.getElementById('step2');
            const backButton = document.getElementById('backButton');
            const templateTitle = document.getElementById('template-title');

            // --- Logika Navigasi Step 1 ke Step 2 ---
            document.querySelectorAll('.design-type').forEach(button => {
                button.addEventListener('click', function () {
                    const selectedType = this.getAttribute('data-type');

                    document.querySelectorAll('.template-group').forEach(group => {
                        group.classList.add('hidden');
                    });

                    const targetGroup = document.querySelector(`.template-group[data-type-group="${selectedType}"]`);
                    if (targetGroup) {
                        targetGroup.classList.remove('hidden');
                    }

                    templateTitle.innerText = selectedType;
                    step1.classList.add('hidden');
                    step2.classList.remove('hidden');
                });
            });

            // --- Logika Tombol Kembali (Step 2 ke Step 1) ---
            backButton.addEventListener('click', function () {
                step2.classList.add('hidden');
                step1.classList.remove('hidden');
            });
        });
    </script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


<x-footer />


</body>
</html>
