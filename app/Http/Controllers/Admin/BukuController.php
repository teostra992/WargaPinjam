<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::with('kategori');

        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        if ($request->filled('keyword')) {
            $kw = $request->keyword;
            $query->where(function ($q) use ($kw) {
                $q->where('judul_buku', 'like', "%{$kw}%")
                  ->orWhere('pengarang', 'like', "%{$kw}%")
                  ->orWhere('isbn', 'like', "%{$kw}%");
            });
        }

        $buku = $query->orderBy('id', 'desc')->get();
        $kategori = Kategori::all();

        return view('admin.buku.index', compact('buku', 'kategori'));
    }

    /**
     * Generate kode inventaris barang otomatis yang unik (misal: BRG-001).
     */
    private function generateKodeBarang(): string
    {
        $nextNumber = (int) Buku::max('id') + 1;
        do {
            $kode = 'BRG-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (Buku::where('isbn', $kode)->exists());

        return $kode;
    }

    public function generateKodeAjax()
    {
        return response()->json([
            'kode' => $this->generateKodeBarang(),
        ]);
    }

    public function create()
    {
        $kategori = Kategori::all();
        $kodeOtomatis = $this->generateKodeBarang();
        return view('admin.buku.create', compact('kategori', 'kodeOtomatis'));
    }

    public function store(Request $request)
    {
        $messages = [
            'judul_buku.required' => 'Nama barang harus diisi.',
            'id_kategori.required' => 'Kategori harus dipilih.',
            'stok.required' => 'Jumlah stok barang harus diisi.',
            'image.image' => 'Gambar harus berupa file foto (jpg/png).',
            'image.max' => 'Maksimal ukuran file 2 MB.',
        ];

        $request->validate([
            'judul_buku' => 'required|string|max:128',
            'id_kategori' => 'required|exists:kategori,id',
            'pengarang' => 'nullable|string|max:64',
            'penerbit' => 'nullable|string|max:64',
            'tahun_terbit' => 'nullable|integer',
            'isbn' => 'nullable|string|max:64',
            'stok' => 'required|integer|min:0',
            'dipinjam' => 'nullable|integer|min:0',
            'dibooking' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,jpg,png|file|max:2048',
        ], $messages);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('cover-buku', 'public');
        } else {
            $imagePath = 'cover-buku/book-default-cover.jpg';
        }

        $data = $request->only([
            'judul_buku', 'id_kategori', 'penerbit',
            'tahun_terbit', 'stok'
        ]);
        $data['isbn'] = $request->filled('isbn') ? $request->isbn : $this->generateKodeBarang();
        $data['pengarang'] = $request->input('pengarang', '-');
        $data['penerbit'] = $request->input('penerbit', '-');
        $data['dipinjam'] = $request->input('dipinjam', 0);
        $data['dibooking'] = $request->input('dibooking', 0);
        $data['image'] = $imagePath;

        Buku::create($data);

        return redirect()->route('admin.master.buku.index')->with('success', 'Barang fasilitas warga berhasil ditambahkan!');
    }

    public function show(Buku $buku)
    {
        $buku->load('kategori');
        return view('admin.buku.show', compact('buku'));
    }

    public function edit(Buku $buku)
    {
        $kategori = Kategori::all();
        return view('admin.buku.edit', compact('buku', 'kategori'));
    }

    public function update(Request $request, string $id)
    {
        $messages = [
            'judul_buku.required' => 'Nama barang harus diisi.',
            'id_kategori.required' => 'Kategori harus dipilih.',
            'stok.required' => 'Jumlah stok barang harus diisi.',
            'image.image' => 'Gambar harus berupa file foto (jpg/png).',
            'image.max' => 'Maksimal ukuran file 2 MB.',
        ];

        $request->validate([
            'judul_buku' => 'required|string|max:128',
            'id_kategori' => 'required|exists:kategori,id',
            'pengarang' => 'nullable|string|max:64',
            'penerbit' => 'nullable|string|max:64',
            'tahun_terbit' => 'nullable|integer',
            'isbn' => 'nullable|string|max:64',
            'stok' => 'required|integer|min:0',
            'dipinjam' => 'nullable|integer|min:0',
            'dibooking' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,jpg,png|file|max:2048',
        ], $messages);

        $data = $request->only([
            'judul_buku', 'id_kategori', 'penerbit',
            'tahun_terbit', 'stok', 'dipinjam', 'dibooking'
        ]);
        $data['isbn'] = $request->filled('isbn') ? $request->isbn : $this->generateKodeBarang();

        if ($request->filled('pengarang')) {
            $data['pengarang'] = $request->pengarang;
        }

        if ($request->hasFile('image')) {
            if ($request->oldImage && $request->oldImage !== 'cover-buku/book-default-cover.jpg') {
                Storage::delete($request->oldImage);
            }
            $data['image'] = $request->file('image')->store('cover-buku', 'public');
        }

        Buku::where('id', $id)->update($data);

        return redirect()->route('admin.master.buku.index')->with('success', 'Data barang berhasil diupdate.');
    }

    public function destroy(Buku $buku)
    {
        if ($buku->image && $buku->image !== 'cover-buku/book-default-cover.jpg') {
            Storage::delete($buku->image);
        }

        $buku->delete();

        return redirect()->back()->with('success', 'Data barang berhasil dihapus.');
    }
}
