<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::with('category')->get();
        return response()->json($items);
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string',
            'stock'       => 'required|integer',
            'price'       => 'required|numeric',
        ]);

        $item = Item::create([
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'stock'       => $request->stock,
            'price'       => $request->price,
        ]);

        return response()->json([
            'message' => 'Barang berhasil ditambahkan',
            'data'    => $item
        ], 201);
    }

    public function show(Item $item)
    {
        return response()->json($item->load('category'));
    }

    public function update(Request $request, Item $item)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string',
            'stock'       => 'required|integer',
            'price'       => 'required|numeric',
        ]);

        $item->update([
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'stock'       => $request->stock,
            'price'       => $request->price,
        ]);

        return response()->json([
            'message' => 'Data barang berhasil diupdate',
            'data'    => $item
        ]);
    }

    public function destroy(Item $item)
    {
        $item->delete();

        return response()->json([
            'message' => 'Barang berhasil dihapus'
        ]);
    }
}