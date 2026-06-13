<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Artikel;
use App\Models\KategoriArtikel;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $kategori_widget = KategoriArtikel::all();
        $kategori_aktif = $request->query('kategori');

        $artikel = Artikel::with(['penulis', 'kategori'])
            ->when($kategori_aktif, function($query) use ($kategori_aktif) {
                return $query->where('id_kategori', $kategori_aktif);
            })
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        return view('blog.index', compact('artikel', 'kategori_widget', 'kategori_aktif'));
    }

    public function show($id)
    {
        $artikel = Artikel::with(['penulis', 'kategori'])->findOrFail($id);
        $artikel_terkait = Artikel::where('id_kategori', $artikel->id_kategori)
            ->where('id', '!=', $id)
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        return view('blog.show', compact('artikel', 'artikel_terkait'));
    }
}