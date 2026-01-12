<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKategoriRequest;
use App\Http\Requests\UpdateKategoriRequest;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriController extends Controller
{

    public function index()
    {
        $categories = Kategori::latest()->paginate(10);
        return view('pages.admin.kategoris.index', compact('categories'));
    }


    public function create()
    {
        return view('pages.admin.kategoris.create');
    }


    public function store(StoreKategoriRequest $request)
    {
        Kategori::create($request->validated());

        return redirect()->route('admin.kategoris.index')->with('success', 'Kategori berhasil ditambahkan!');
    }


    public function show(Kategori $kategori)
    {
        return view('pages.admin.kategoris.show', compact('kategori'));
    }


    public function edit(Kategori $kategori)
    {
        return view('pages.admin.kategoris.edit', compact('kategori'));
    }


    public function update(UpdateKategoriRequest $request, Kategori $kategori)
    {
        $kategori->update($request->validated());

        return redirect()->route('admin.kategoris.index')->with('success', 'Kategori berhasil diperbarui!');
    }


    public function destroy(Kategori $kategori)
    {
        $kategori->delete();
        return redirect()->route('admin.kategoris.index')->with('success', 'Kategori berhasil dihapus!');
    }
}
