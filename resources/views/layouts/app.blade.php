<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Peminjaman | Modern Dashboard</title>

    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --primary-color: #10b981;
            --primary-hover: #059669;
            --bg-dark: #0f172a;
            --sidebar-bg: #1e293b;
            --card-bg: rgba(30, 41, 59, 0.7);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-main);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--glass-border);
            padding: 1.5rem;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .sidebar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 2.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--text-muted);
            padding: 0.8rem 1rem;
            border-radius: 12px;
            margin-bottom: 0.5rem;
            transition: all 0.2s ease;
            font-weight: 500;
            text-decoration: none;
        }

        .nav-link:hover {
            background: rgba(16, 185, 129, 0.1);
            color: var(--primary-color);
        }

        .nav-link.active {
            background: var(--primary-color);
            color: white;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 2rem;
            min-height: 100vh;
        }

        /* Card Styling */
        .card {
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            color: var(--text-main);
            margin-bottom: 1.5rem;
        }

        .card-title {
            color: var(--text-muted);
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* Table Styling */
        .table {
            color: #f8fafc !important; /* Force light text */
            border-color: var(--glass-border);
            background: transparent !important;
        }

        .table tr {
            background: transparent !important;
            color: #f8fafc !important;
        }

        .table td, .table th {
            border-color: var(--glass-border);
            background: transparent !important;
            color: #f8fafc !important; /* Ensure cell text is light */
        }

        .table tbody tr:hover {
            background: rgba(255, 255, 255, 0.03) !important;
        }

        .table thead th {
            background: rgba(255, 255, 255, 0.05) !important;
            color: var(--text-muted);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            border-bottom: 1px solid var(--glass-border);
        }

        /* Modal Styling */
        .modal-content {
            background: #1e293b !important; /* Lighter slate for better contrast */
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .modal-header, .modal-footer {
            border-color: var(--glass-border);
        }

        .form-label {
            color: #e2e8f0 !important; /* Lighter labels */
            font-weight: 500;
        }

        .form-control {
            background: rgba(15, 23, 42, 0.5) !important;
            border: 1px solid var(--glass-border) !important;
            color: white !important;
            border-radius: 10px;
        }

        .form-control:focus {
            background: rgba(15, 23, 42, 0.8) !important;
            border-color: var(--primary-color) !important;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
        }

        /* Buttons */
        .btn-primary {
            background: var(--primary-color);
            border: none;
            border-radius: 10px;
            padding: 0.6rem 1.2rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: var(--bg-dark);
        }
        ::-webkit-scrollbar-thumb {
            background: var(--sidebar-bg);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--text-muted);
        }

        @media (max-width: 992px) {
            .sidebar {
                left: -260px;
            }
            .main-content {
                margin-left: 0;
            }
            .sidebar.active {
                left: 0;
            }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-box-archive"></i>
            <span>POS PINJAM</span>
        </div>

        <nav class="nav flex-column">
            <a href="/" class="nav-link {{ request()->is('/') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i>
                Dashboard
            </a>
            <a href="/items" class="nav-link {{ request()->is('items*') ? 'active' : '' }}">
                <i class="fas fa-boxes-stacked"></i>
                Barang
            </a>
            <a href="/borrowers" class="nav-link {{ request()->is('borrowers*') ? 'active' : '' }}">
                <i class="fas fa-users"></i>
                Peminjam
            </a>
            <a href="/transactions" class="nav-link {{ request()->is('transactions*') ? 'active' : '' }}">
                <i class="fas fa-exchange-alt"></i>
                Transaksi
            </a>

            <div class="mt-auto pt-4">
                <hr style="border-color: var(--glass-border)">
                <a href="/logout" class="nav-link text-danger">
                    <i class="fas fa-right-from-bracket"></i>
                    Keluar
                </a>
            </div>
        </nav>
    </div>

    <!-- CONTENT -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>