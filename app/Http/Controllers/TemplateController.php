<?php

namespace App\Http\Controllers;

use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TemplateController extends Controller
{
    /**
     * Halaman admin: daftar semua template
     */
    public function index()
    {
        $templates = Template::all();
        $designTypes = Template::select('tipe_desain')->distinct()->pluck('tipe_desain');
        return view('admin.templates.index', compact('templates', 'designTypes'));
    }

    /**
     * Simpan template baru dari modal tambah
     */
  public function store(Request $request)
{
    $request->validate([
        'file_template' => 'required|image|mimes:png,jpg,jpeg|max:4096',
        'tipe_desain'   => 'required|string',
        'name'          => 'nullable|string|max:255',
    ]);

    // Simpan ke storage/app/public/templates
    $path = $request->file('file_template')->store('templates', 'public');

    // Hapus awalan 'public/' dari path biar asset() cocok
    $path = str_replace('public/', '', $path);

    // Simpan ke database
    Template::create([
        'name'        => $request->name ?? $request->tipe_desain,
        'tipe_desain' => $request->tipe_desain,
        'path'        => $path,
    ]);

    return redirect()->back()->with('success', 'Template berhasil diunggah!');
}



    /**
     * Hapus template
     */
    public function destroy(Template $template)
    {
        if (Storage::exists($template->path)) {
            Storage::delete($template->path);
        }

        $template->delete();

        return redirect()->route('templates.index')->with('success', 'Template berhasil dihapus!');
    }

    /**
     * (Opsional) Halaman untuk user/photobooth: tampilkan kategori template
     */
    public function showCategories()
    {
        $templates = Template::all()->groupBy('tipe_desain');

        $preview_categories = Template::select('tipe_desain', 'path')
            ->orderBy('tipe_desain')
            ->get()
            ->unique('tipe_desain');

        $categories_only = $preview_categories->map(function ($category) {
            $final_path = Str::startsWith($category->path, 'public/')
                ? Str::after($category->path, 'public/')
                : $category->path;

            return (object) [
                'tipe_desain' => $category->tipe_desain,
                'path' => $final_path,
            ];
        });

        return view('photobooth.templates', [
            'templates' => $templates,
            'preview_categories' => $categories_only,
        ]);
    }
}
