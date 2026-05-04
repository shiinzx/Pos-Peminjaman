@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Riwayat Transaksi</h3>
    <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addTrxModal">
        <i class="fas fa-plus-circle me-2"></i> Transaksi Baru
    </button>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- TRANSACTIONS TABLE -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="p-4 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-muted small uppercase">Daftar Transaksi Peminjaman</h5>
            <span class="badge bg-light text-dark">{{ count($transactions) }} Record</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Detail Pinjam</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Denda</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $trx)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-white">{{ $trx->item->name }}</div>
                            <div class="small text-white-50">{{ $trx->borrower->name }}</div>
                        </td>
                        <td>
                            <div class="small">{{ \Carbon\Carbon::parse($trx->borrow_date)->format('d M Y') }}</div>
                            <div class="text-xs text-white-50">Hingga: {{ $trx->due_date ? \Carbon\Carbon::parse($trx->due_date)->format('d M Y') : '-' }}</div>
                        </td>
                        <td>
                            @if($trx->status == 'borrowed')
                                @if($trx->due_date && now()->gt($trx->due_date))
                                    <span class="badge rounded-pill bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-3">Terlambat</span>
                                @else
                                    <span class="badge rounded-pill bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-3">Dipinjam</span>
                                @endif
                            @else
                                <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3">Kembali</span>
                            @endif
                        </td>
                        <td>
                            @if($trx->fine > 0)
                                <span class="text-danger fw-bold">Rp {{ number_format($trx->fine) }}</span>
                            @else
                                <span class="text-white-50">-</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            @if($trx->status == 'borrowed')
                            <form method="POST" action="/return/{{ $trx->id }}">
                                @csrf
                                <button class="btn btn-sm btn-success px-3 shadow-sm rounded-pill">
                                    <i class="fas fa-undo-alt me-1"></i> Kembali
                                </button>
                            </form>
                            @else
                            <button class="btn btn-sm btn-secondary px-3 rounded-pill disabled" disabled>
                                Selesai
                            </button>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ADD TRANSACTION MODAL -->
<div class="modal fade" id="addTrxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-white">Buat Transaksi Peminjaman</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('transactions.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small">Pilih Barang</label>
                        <select name="item_id" class="form-select" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($items as $i)
                                <option value="{{ $i->id }}">
                                    {{ $i->name }} (Stok: {{ $i->stock }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Pilih Peminjam</label>
                        <select name="borrower_id" class="form-select" required>
                            <option value="">-- Pilih Peminjam --</option>
                            @foreach($borrowers as $b)
                                <option value="{{ $b->id }}">{{ $b->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="p-3 bg-light bg-opacity-10 rounded-3 border border-secondary border-opacity-25">
                        <div class="d-flex align-items-start gap-2">
                            <i class="fas fa-info-circle text-info mt-1"></i>
                            <div class="small text-white-50">
                                Peminjaman berlaku selama 3 hari sejak hari ini. Keterlambatan akan dikenakan denda Rp 1.000 / hari.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm text-white-50 text-decoration-none me-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary px-4">Proses Pinjam</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
