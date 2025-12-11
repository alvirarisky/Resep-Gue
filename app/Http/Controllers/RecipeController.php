<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Builder; // Import Builder untuk query yang lebih baik

class RecipeController extends Controller
{
    // 1. READ (Galeri Publik) - Dengan Fitur Cari
    public function index(Request $request)
    {
        $keyword = $request->input('search');

        $recipes = Recipe::latest();

        // Jika ada keyword, terapkan filter pencarian
        if ($keyword) {
            $recipes->where(function (Builder $query) use ($keyword) {
                $query->where('nama_masakan', 'like', '%' . $keyword . '%')
                    ->orWhere('bahan_bahan', 'like', '%' . $keyword . '%');
            });
        }

        $recipes = $recipes->get();

        return view('galeri.index', compact('recipes'));
    }

    // 2. READ (Dashboard Admin) - Dengan Fitur Cari
    public function adminDashboard(Request $request) // <-- Tambahkan Request $request
    {
        $keyword = $request->input('search');

        $recipes = Recipe::latest();

        // Jika ada keyword, terapkan filter pencarian untuk Admin Dashboard
        if ($keyword) {
            $recipes->where(function (Builder $query) use ($keyword) {
                $query->where('nama_masakan', 'like', '%' . $keyword . '%')
                    ->orWhere('bahan_bahan', 'like', '%' . $keyword . '%');
            });
        }

        $recipes = $recipes->get();
        return view('admin.dashboard', compact('recipes'));
    }

    // 3. CREATE (Tampilkan Form - form_resep.html)
    public function create()
    {
        return view('admin.form_resep');
    }

    // 4. CREATE (Simpan Data Baru)
    public function store(Request $request)
    {
        $request->validate([
            'nama_masakan' => 'required|string|max:100',
            'kategori' => 'required|in:Sarapan,Lauk Utama,Dessert',
            'bahan_bahan' => 'nullable|string',
            'cara_membuat' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('resep', 'public');
        }

        Recipe::create([
            'nama_masakan' => $request->nama_masakan,
            'kategori' => $request->kategori,
            'bahan_bahan' => $request->bahan_bahan,
            'cara_membuat' => $request->cara_membuat,
            'foto' => $fotoPath,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Resep berhasil ditambahkan!');
    }

    // 5. EDIT (Tampilkan Form Edit)
    public function edit(Recipe $recipe)
    {
        return view('admin.form_resep', compact('recipe'));
    }

    // 6. UPDATE (Simpan Perubahan)
    public function update(Request $request, Recipe $recipe)
    {
        $request->validate([
            'nama_masakan' => 'required|string|max:100',
            'kategori' => 'required|in:Sarapan,Lauk Utama,Dessert',
            'bahan_bahan' => 'nullable|string',
            'cara_membuat' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $fotoPath = $recipe->foto;
        if ($request->hasFile('foto')) {
            if ($recipe->foto) {
                Storage::disk('public')->delete($recipe->foto);
            }
            $fotoPath = $request->file('foto')->store('resep', 'public');
        }

        $recipe->update([
            'nama_masakan' => $request->nama_masakan,
            'kategori' => $request->kategori,
            'bahan_bahan' => $request->bahan_bahan,
            'cara_membuat' => $request->cara_membuat,
            'foto' => $fotoPath,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Resep berhasil diperbarui!');
    }

    // 7. DELETE
    public function destroy(Recipe $recipe)
    {
        if ($recipe->foto) {
            Storage::disk('public')->delete($recipe->foto);
        }
        $recipe->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Resep berhasil dihapus!');
    }

    // 8. READ (Detail Resep Publik)
    public function show(Recipe $recipe)
    {
        // Anda perlu membuat file view baru: resources/views/galeri/show.blade.php
        return view('galeri.show', compact('recipe'));
    }
}
