@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Manajemen Peminjam</h3>
    <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="fas fa-user-plus me-2"></i> Tambah Peminjam
    </button>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- TABLE CARD -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Nama Peminjam</th>
                        <th>No. WhatsApp / HP</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($borrowers as $b)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-light bg-opacity-10 p-2 rounded-circle me-3">
                                    <i class="fas fa-user text-primary"></i>
                                </div>
                                <span class="fw-medium">{{ $b->name }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center text-white-50">
                                <i class="fab fa-whatsapp me-2 text-success"></i>
                                {{ $b->phone ?? '-' }}
                            </div>
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-warning border-0" data-bs-toggle="modal" data-bs-target="#editModal{{ $b->id }}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger border-0" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $b->id }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODALS SECTION (Diletakkan di luar tabel agar tidak terpotong) -->

@foreach($borrowers as $b)
    <!-- EDIT MODAL -->
    <div class="modal fade" id="editModal{{ $b->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Peminjam</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('borrowers.update', $b->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="modal-body text-start">
                        <div class="mb-3">
                            <label class="form-label small">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="{{ $b->name }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Nomor HP</label>
                            <input type="text" name="phone" class="form-control" value="{{ $b->phone }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm text-white-50 text-decoration-none me-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-warning px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- DELETE MODAL -->
    <div class="modal fade" id="deleteModal{{ $b->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <i class="fas fa-user-minus text-danger fa-3x mb-3"></i>
                    <h5 class="text-white">Hapus Peminjam?</h5>
                    <p class="text-white-50 small">Anda yakin ingin menghapus <strong>{{ $b->name }}</strong>?</p>
                    <div class="d-flex gap-2 justify-content-center mt-4">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <form method="POST" action="{{ route('borrowers.destroy', $b->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Ya, Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach

<!-- ADD MODAL -->
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Peminjam Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('borrowers.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Ahmad Subardjo" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Nomor HP</label>
                        <input type="text" name="phone" class="form-control" placeholder="0812xxxx">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm text-white-50 text-decoration-none me-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary px-4">Tambah Peminjam</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
