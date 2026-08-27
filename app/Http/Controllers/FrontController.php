<?php
namespace App\Http\Controllers;

use App\Models\Produk;

class FrontController extends Controller
{
    // index - API Public Produk
    public function index()
    {
        $produk = Produk::with('kategori')->paginate(10);

        return response()->json([
            'status'  => true,
            'message' => 'Data produk berhasil diambil.',
            'data'    => $produk,
        ]);
    }
}
