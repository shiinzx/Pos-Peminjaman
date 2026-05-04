<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrower;

class BorrowerController extends Controller
{
    public function index()
    {
        return view('borrowers.index', [
            'borrowers' => Borrower::all()
        ]);
    }

    public function store(Request $request)
    {
        Borrower::create($request->all());
        return back()->with('success', 'Peminjam ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $b = Borrower::findOrFail($id);
        $b->update($request->all());

        return back()->with('success', 'Peminjam diupdate');
    }

    public function destroy($id)
    {
        Borrower::destroy($id);
        return back()->with('success', 'Peminjam dihapus');
    }
}