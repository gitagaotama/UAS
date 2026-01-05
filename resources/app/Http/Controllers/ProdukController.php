<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    private $file = 'produk.json';

    private function getData()
    {
        if (!Storage::exists($this->file)) {
            Storage::put($this->file, json_encode([]));
        }
        $json = Storage::get($this->file);
        return json_decode($json, true);
    }

    private function saveData($data)
    {
        Storage::put($this->file, json_encode($data, JSON_PRETTY_PRINT));
    }

    public function index()
    {
        $produk = $this->getData();
        return view('index', compact('produk'));
    }

    public function search(Request $request)
    {
        $produk = $this->getData();
        $keyword = strtolower($request->query('q', ''));
        if ($keyword) {
            $produk = array_filter($produk, fn($p) => str_contains(strtolower($p['nama']), $keyword));
        }
        return view('index', ['produk' => $produk, 'keyword' => $keyword]);
    }

    public function create()
    {
        return view('tambah');
    }

    public function store(Request $request)
    {
        $produk = $this->getData();
        $id = count($produk) > 0 ? max(array_column($produk, 'id')) + 1 : 1;

        $namaGambar = time() . '_' . $request->file('gambar')->getClientOriginalName();
        $request->file('gambar')->move(public_path('images'), $namaGambar);

        $produk[] = [
            'id' => $id,
            'nama' => $request->nama,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'gambar' => $namaGambar,
        ];

        $this->saveData($produk);
        return redirect()->route('produk.index');
    }

    public function edit($id)
    {
        $produk = collect($this->getData())->firstWhere('id', $id);
        return view('edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        $produk = $this->getData();
        foreach ($produk as &$item) {
            if ($item['id'] == $id) {
                $item['nama'] = $request->nama;
                $item['harga'] = $request->harga;
                $item['stok'] = $request->stok;
                if ($request->hasFile('gambar')) {
                    $namaGambar = time() . '_' . $request->file('gambar')->getClientOriginalName();
                    $request->file('gambar')->move(public_path('images'), $namaGambar);
                    $item['gambar'] = $namaGambar;
                }
            }
        }
        $this->saveData($produk);
        return redirect()->route('produk.index');
    }

    public function destroy($id)
    {
        $produk = array_values(array_filter($this->getData(), fn($p) => $p['id'] != $id));
        $this->saveData($produk);
        return redirect()->route('produk.index');
    }
}
