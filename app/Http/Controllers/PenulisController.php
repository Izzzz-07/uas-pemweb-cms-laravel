<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penulis;
use Illuminate\Support\Facades\Storage; // Wajib ditambahkan untuk upload foto

class PenulisController extends Controller
{
    public function index()
    {
        $penulis = Penulis::orderBy('nama_depan', 'asc')->get();
        return view('penulis.index', compact('penulis'));
    }

    public function create()
    {
        return view('penulis.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_depan' => 'required|string|max:100',
            'nama_belakang' => 'required|string|max:100',
            'user_name' => 'required|string|max:50|unique:penulis,user_name',
            'password' => 'required|string|min:8',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $namaFoto = 'default.png';

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFoto = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('foto', $namaFoto, 'public');
        }

        Penulis::create([
            'nama_depan' => $request->nama_depan,
            'nama_belakang' => $request->nama_belakang,
            'user_name' => $request->user_name,
            'password' => bcrypt($request->password), // Enkripsi password
            'foto' => $namaFoto,
        ]);

        return redirect()->route('penulis.index')
            ->with('sukses', 'Penulis berhasil ditambahkan.');
    }
    
    // ... biarkan fungsi edit, update, dan destroy tetap kosong dulu ...


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $penulis = Penulis::findOrFail($id);
        return view('penulis.edit', compact('penulis'));
    }

    public function update(Request $request, string $id)
    {
        $penulis = Penulis::findOrFail($id);
        
        $request->validate([
            'nama_depan' => 'required|string|max:100',
            'nama_belakang' => 'required|string|max:100',
            'user_name' => 'required|string|max:50|unique:penulis,user_name,' . $id,
            'password' => 'nullable|string|min:8',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'nama_depan' => $request->nama_depan,
            'nama_belakang' => $request->nama_belakang,
            'user_name' => $request->user_name,
        ];

        // Jika password diisi yang baru, maka enkripsi dan masukkan ke array data
        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        // Jika ada upload foto baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika bukan foto default
            if ($penulis->foto !== 'default.png') {
                Storage::disk('public')->delete('foto/' . $penulis->foto);
            }
            $file = $request->file('foto');
            $namaFoto = uniqid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('foto', $namaFoto, 'public');
            $data['foto'] = $namaFoto;
        }

        $penulis->update($data);

        return redirect()->route('penulis.index')
            ->with('sukses', 'Data penulis berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $penulis = Penulis::findOrFail($id);
        try {
            // Simpan nama foto dulu
            $foto = $penulis->foto;
            
            // Hapus data penulis
            $penulis->delete();
            
            // Setelah berhasil hapus database, baru hapus file fisik fotonya
            if ($foto !== 'default.png') {
                Storage::disk('public')->delete('foto/' . $foto);
            }
            
            return redirect()->route('penulis.index')
                ->with('sukses', 'Data penulis berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('penulis.index')
                ->with('gagal', 'Penulis tidak dapat dihapus karena masih memiliki artikel.');
        }
    }
}
