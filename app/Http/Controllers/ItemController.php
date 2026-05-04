<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;

class ItemController extends Controller
{
    public function index()
    {
        return view('items.index', [
            'items' => Item::all()
        ]);
    }

    public function store(Request $request)
    {
        Item::create($request->all());
        return back()->with('success', 'Barang ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $item = Item::findOrFail($id);
        $item->update($request->all());

        return back()->with('success', 'Barang diupdate');
    }

    public function destroy($id)
    {
        Item::destroy($id);
        return back()->with('success', 'Barang dihapus');
    }
}