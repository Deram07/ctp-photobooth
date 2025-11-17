<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB; // Tambahkan DB untuk kueri unik
use App\Models\Template; // Pastikan model Template sudah di-import

class PhotoboothController extends Controller
{
    /**
     * Halaman 1: Landing Page (Home)
     */
    public function index()
    {
        session()->forget('visitor_id');
        return view('photobooth.index');
    }

    /**
     * Halaman 2: Menampilkan Form Data Diri
     */
    public function showForm()
    {
        return view('photobooth.form');
    }

    /**
     * Menyimpan data pengunjung
     */
    public function storeData(Request $request)
    {
        $request->validate([
            // Sesuaikan validasi jika nama kolom form berbeda
            'nama_lengkap' => 'required|string|max:100',
            'no_hp' => 'nullable|string|max:15',
            'email' => 'required|email|max:255',
        ]);

        // Menyimpan data ke database dengan nama kolom yang benar
        $visitor = Visitor::create([
            'name' => $request->input('nama_lengkap'),
            'phone_number' => $request->input('no_hp'),
            'email' => $request->input('email'),
        ]);

        session(['visitor_id' => $visitor->id]);

        return redirect()->route('templates');
    }

    /**
     * Halaman 3: Menampilkan Menu Template (KATEGORI UNIK & SEMUA TEMPLATE)
     * Mengirim DUA variabel: $preview_categories (untuk Step 1) dan $templates (untuk Step 2)
     */
    public function showTemplates()
    {
        if (!session('visitor_id')) {
            return redirect()->route('form')->with('error', 'Anda harus mengisi data diri terlebih dahulu.');
        }

        // 1. Variabel untuk Step 1: Mengambil KATEGORI UNIK dan satu contoh gambarnya
        $preview_categories = Template::select('tipe_desain', DB::raw('MIN(path) as path'))
            ->groupBy('tipe_desain')
            ->get();

        // 2. Variabel untuk Step 2: Mengambil SEMUA template, dikelompokkan berdasarkan tipe_desain
        $templates = Template::all()->groupBy('tipe_desain');

        // PERBAIKAN: Mengirimkan kedua variabel ke view
        return view('photobooth.templates', compact('preview_categories', 'templates'));
    }

    /**
     * Halaman 4: Menampilkan Halaman Capture
     */
    public function showCapture($template_id)
    {
        // Pastikan sesi masih ada
        if (!session('visitor_id')) {
            return redirect()->route('form')->with('error', 'Sesi Anda telah berakhir. Silakan isi form lagi.');
        }

        // Ambil data template dari database berdasarkan ID yang dipilih
        $template = \App\Models\Template::findOrFail($template_id);

        // Kirim data template ke view
        return view('photobooth.capture', compact('template'));
    }

    /**
     * Menerima Data Foto Base64 dan Menyimpan
     */
    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'image' => 'required|string',
        ]);

        $visitor_id = session('visitor_id');
        if (!$visitor_id) {
            return response()->json(['success' => false, 'message' => 'Sesi tidak ditemukan. Silakan ulangi dari awal.'], 400);
        }

        try {
            // Dekode gambar dari base64
            $imageData = $request->input('image');
            $image = str_replace('data:image/png;base64,', '', $imageData);
            $image = str_replace(' ', '+', $image);
            $imageBinary = base64_decode($image);

            // Tentukan nama dan path file
            $fileName = 'photobooth_' . $visitor_id . '_' . time() . '.png';
            $storagePath = 'photobooth_results';
            $filePath = $storagePath . '/' . $fileName;

            // Simpan file menggunakan Storage facade ke disk 'public'
            Storage::disk('public')->put($filePath, $imageBinary);

            // Update path foto di database
            $visitor = Visitor::find($visitor_id);
            if ($visitor) {
                $visitor->photo_path = $filePath; // Simpan path relatif
                $visitor->save();

                $request->session()->forget('visitor_id');

                return response()->json(['success' => true, 'message' => 'Foto berhasil disimpan!', 'redirect' => route('success')]);
            }

            return response()->json(['success' => false, 'message' => 'Data pengunjung tidak ditemukan.']);

        } catch (\Exception $e) {
            // Log::error('Gagal upload foto: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal memproses foto.'], 500);
        }
    }

    /**
     * Halaman Sukses/Terima Kasih
     */
    public function success()
    {
        return view('photobooth.success');
    }
}
