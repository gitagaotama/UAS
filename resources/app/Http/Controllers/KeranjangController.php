<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class KeranjangController extends Controller
{
    private $file = 'produk.json';

    private function getProduk()
    {
        return json_decode(Storage::get($this->file), true);
    }

    public function index()
    {
        $keranjang = Session::get('keranjang', []);
        return view('keranjang', compact('keranjang'));
    }

    public function add($id)
    {
        $produk = collect($this->getProduk())->firstWhere('id', $id);
        $keranjang = Session::get('keranjang', []);

        if (isset($keranjang[$id])) {
            $keranjang[$id]['qty'] += 1;
        } else {
            $keranjang[$id] = [
                'id' => $produk['id'],
                'nama' => $produk['nama'],
                'harga' => $produk['harga'],
                'gambar' => $produk['gambar'],
                'qty' => 1
            ];
        }

        Session::put('keranjang', $keranjang);
        return redirect()->route('keranjang.index');
    }

    public function remove($id)
    {
        $keranjang = Session::get('keranjang', []);
        unset($keranjang[$id]);
        Session::put('keranjang', $keranjang);
        return redirect()->route('keranjang.index');
    }

    public function checkout()
    {
        Session::forget('keranjang');
        return redirect()->route('produk.index')->with('success', 'Checkout berhasil (simulasi)');
    }
}
