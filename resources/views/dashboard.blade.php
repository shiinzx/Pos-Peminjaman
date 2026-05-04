@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">Dashboard Overview</h3>
    <div class="text-muted small">{{ now()->format('l, d F Y') }}</div>
</div>

<div class="row g-4 mb-4">
    <!-- Total Barang -->
    <div class="col-md-4">
        <div class="card p-3 border-0 h-100">
            <div class="d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3 text-primary">
                    <i class="fas fa-boxes-stacked fa-2x"></i>
                </div>
                <div>
                    <p class="card-title mb-0">Total Barang</p>
                    <h2 class="fw-bold mb-0">{{ $totalItems }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Dipinjam -->
    <div class="col-md-4">
        <div class="card p-3 border-0 h-100">
            <div class="d-flex align-items-center">
                <div class="bg-warning bg-opacity-10 p-3 rounded-3 me-3 text-warning">
                    <i class="fas fa-hand-holding-hand fa-2x"></i>
                </div>
                <div>
                    <p class="card-title mb-0">Sedang Dipinjam</p>
                    <h2 class="fw-bold mb-0 text-warning">{{ $borrowed }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Dikembalikan -->
    <div class="col-md-4">
        <div class="card p-3 border-0 h-100">
            <div class="d-flex align-items-center">
                <div class="bg-success bg-opacity-10 p-3 rounded-3 me-3 text-success">
                    <i class="fas fa-circle-check fa-2x"></i>
                </div>
                <div>
                    <p class="card-title mb-0">Telah Kembali</p>
                    <h2 class="fw-bold mb-0 text-success">{{ $returned }}</h2>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart Container -->
<div class="card p-4 border-0 shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">Statistik Transaksi</h5>
        <i class="fas fa-ellipsis-v text-muted"></i>
    </div>
    <div style="height: 300px; display: flex; justify-content: center;">
        <canvas id="chart"></canvas>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('chart');
    if (ctx) {
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [{
                    data: {!! json_encode($chartData) !!},
                    backgroundColor: [
                        '#10b981', '#3b82f6', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899'
                    ],
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#94a3b8',
                            usePointStyle: true,
                            padding: 20,
                            font: { size: 11 }
                        }
                    }
                },
                cutout: '70%'
            }
        });
    }
});
</script>

@endsection