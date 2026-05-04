<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Borrower;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class TransactionController extends Controller
{
    /**
     * Display the main dashboard with statistics.
     */
    public function dashboard()
    {
        $totalItems = Item::count();
        $borrowed = Transaction::where('status', 'borrowed')->count();
        $returned = Transaction::where('status', 'returned')->count();

        $chart = Transaction::select('item_id', DB::raw('count(*) as total'))
            ->groupBy('item_id')->get();

        $chartLabels = [];
        $chartData = [];

        foreach ($chart as $c) {
            $chartLabels[] = $c->item->name;
            $chartData[] = $c->total;
        }

        return view('dashboard', compact(
            'totalItems',
            'borrowed',
            'returned',
            'chartLabels',
            'chartData'
        ));
    }

    /**
     * Display a listing of the transactions.
     */
    public function index()
    {
        $transactions = Transaction::with(['item', 'borrower'])->orderBy('created_at', 'desc')->get();
        $items = Item::where('stock', '>', 0)->get();
        $borrowers = Borrower::all();

        return view('transactions.index', compact('transactions', 'items', 'borrowers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $r)
{
    $item = Item::find($r->item_id);

    if ($item->stock <= 0) {
        return back()->with('error','Stok habis');
    }

    Transaction::create([
        'item_id' => $r->item_id,
        'borrower_id' => $r->borrower_id,
        'borrow_date' => now(),
        'due_date' => now()->addDays(3), // 🔥 batas 3 hari
        'status' => 'borrowed'
    ]);

    $item->decrement('stock');

    return back();
}

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        //
    }

    public function return($id)
{
    $trx = Transaction::findOrFail($id);

    $today = Carbon::now();
    $due = Carbon::parse($trx->due_date);

    $lateDays = 0;
    $fine = 0;

    if ($today->gt($due)) {
        $lateDays = $due->diffInDays($today);
        $fine = $lateDays * 1000; // 🔥 1000 per hari
    }

    $trx->update([
        'status' => 'returned',
        'return_date' => $today,
        'fine' => $fine
    ]);

    $trx->item->increment('stock');

    return back()->with('success', 'Dikembalikan. Denda: Rp'.$fine);
}
}
