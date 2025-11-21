<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use Illuminate\Support\Facades\Auth;

class ProdukController extends Controller
{
    // Semua role bisa melihat produk
    public function index()
    {
        $produk = Produk::all();
        return view('produk.index', compact('produk'));
    }

    // Penjual dan Admin bisa menambah produk
    public function create()
    {
        if (!in_array(Auth::user()->role, ['penjual', 'admin'])) {
            abort(403);
        }
        return view('produk.create');
    }

    public function store(Request $request)
    {
        if (!in_array(Auth::user()->role, ['penjual', 'admin'])) {
            abort(403);
        }
        Produk::create($request->all());
        return redirect()->route('produk.index');
    }

    // Admin dan Penjual bisa edit
    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        if (!in_array(Auth::user()->role, ['penjual', 'admin'])) {
            abort(403);
        }
        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);
        if (!in_array(Auth::user()->role, ['penjual', 'admin'])) {
            abort(403);
        }
        $produk->update($request->all());
        return redirect()->route('produk.index');
    }

    // Hanya admin bisa hapus
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        if (Auth::user()->role != 'admin') {
            abort(403);
        }
        $produk->delete();
        return redirect()->route('produk.index');
    }
}
