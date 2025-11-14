
@extends('layouts.app')

@section('title', 'Kelola Petugas')

@push('styles')
<style>
    /* Modern Color Palette */
    :root {
        --primary-color: #4f46e5;
        --primary-hover: #4338ca;
        --success-color: #10b981;
        --warning-color: #f59e0b;
        --danger-color: #ef4444;
        --info-color: #3b82f6;
        --dark-color: #1f2937;
        --light-bg: #f9fafb;
        --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --card-shadow-hover: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    /* Page Header Styling */
    .page-header {
        background: linear-gradient(135deg, var(--primary-color) 0%, #6366f1 100%);
        border-radius: 16px;
        padding: 2rem;
        box-shadow: var(--card-shadow);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.5rem;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        z-index: 0;
    }

    .page-header > * {
        position: relative;
        z-index: 1;
    }

    .page-header-content {
        display: flex;
        align-items: center;
        gap: 1.5rem;
    }

    .page-header-icon {
        width: 64px;
        height: 64px;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: white;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }

    .page-header-text h1 {
        color: white;
        font-size: 1.875rem;
        font-weight: 700;
        margin: 0 0 0.5rem 0;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .page-header-text p {
        color: rgba(255, 255, 255, 0.9);
        font-size: 1rem;
        margin: 0;
    }

    .btn-modern-primary {
        background: white;
        color: var(--primary-color);
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .btn-modern-primary:hover {
        background: #f3f4f6;
        color: var(--primary-hover);
        transform: translateY(-2px);
        box-shadow: 0 8px 12px rgba(0, 0, 0, 0.15);
    }

    /* Alert Styling */
    .alert-custom {
        border: none;
        border-radius: 12px;
        padding: 1rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--card-shadow);
        animation: slideInDown 0.4s ease;
    }

    @keyframes slideInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .alert-success {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #065f46;
    }

    .alert-danger {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        color: #991b1b;
    }

    /* Statistics Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 1.75rem;
        box-shadow: var(--card-shadow);
        transition: all 0.3s ease;
        border: 1px solid #e5e7eb;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-color), #6366f1);
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--card-shadow-hover);
    }

    .stat-label {
        font-size: 0.875rem;
        font-weight: 500;
        color: #6b7280;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-value {
        font-size: 2.25rem;
        font-weight: 700;
        margin-bottom: 0.75rem;
        line-height: 1;
    }

    .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        background: linear-gradient(135deg, var(--primary-color), #6366f1);
        color: white;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }

    .data-badge {
        padding: 0.375rem 0.75rem;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }

    /* Table Container */
    .data-table-container {
        background: white;
        border-radius: 16px;
        box-shadow: var(--card-shadow);
        overflow: hidden;
        border: 1px solid #e5e7eb;
    }

    .table-header {
        background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
        padding: 1.5rem;
        border-bottom: 2px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .table-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--dark-color);
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .search-box {
        position: relative;
        max-width: 300px;
        width: 100%;
    }

    .search-box input {
        width: 100%;
        padding: 0.625rem 1rem 0.625rem 2.5rem;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        font-size: 0.875rem;
        transition: all 0.3s ease;
    }

    .search-box input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }

    .search-box i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
    }

    /* Table Styling */
    .table {
        margin: 0;
        width: 100%;
    }

    .table thead {
        background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
    }

    .table thead th {
        padding: 1.25rem 1rem;
        font-weight: 700;
        font-size: 0.875rem;
        color: var(--dark-color);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e5e7eb;
        white-space: nowrap;
    }

    .table tbody tr {
        transition: all 0.2s ease;
        border-bottom: 1px solid #f3f4f6;
    }

    .table tbody tr:hover {
        background: #f9fafb;
        transform: scale(1.01);
    }

    .table tbody td {
        padding: 1.25rem 1rem;
        vertical-align: middle;
        font-size: 0.9375rem;
    }

    /* User Avatar */
    .user-avatar {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: linear-gradient(135deg, var(--primary-color), #6366f1);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.125rem;
        box-shadow: 0 4px 8px rgba(79, 70, 229, 0.2);
    }

    /* Action Buttons */
    .action-btn {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn-edit {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        color: #1e40af;
    }

    .btn-edit:hover {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(59, 130, 246, 0.3);
    }

    .btn-delete {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        color: #991b1b;
    }

    .btn-delete:hover {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(239, 68, 68, 0.3);
    }

    .btn-view {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #065f46;
    }

    .btn-view:hover {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(16, 185, 129, 0.3);
    }

    /* Pagination */
    .pagination-container {
        padding: 1.5rem;
        background: #f9fafb;
        border-top: 2px solid #e5e7eb;
    }

    .pagination-info {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #6b7280;
        font-size: 0.9375rem;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }

    .empty-icon {
        width: 120px;
        height: 120px;
        margin: 0 auto 2rem;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-color), #6366f1);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 20px 40px rgba(79, 70, 229, 0.3);
        animation: pulse 2s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
    }

    .empty-icon i {
        font-size: 3rem;
    }

    .empty-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--dark-color);
        margin-bottom: 1rem;
    }

    .empty-description {
        font-size: 1.125rem;
        color: #6b7280;
        margin-bottom: 2rem;
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            text-align: center;
        }

        .page-header-content {
            flex-direction: column;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .table-header {
            flex-direction: column;
        }

        .search-box {
            max-width: 100%;
        }

        .pagination-container .row {
            flex-direction: column;
            gap: 1rem;
        }

        .pagination-container .col-md-6 {
            text-align: center !important;
        }
    }

    /* Loading Animation */
    @keyframes shimmer {
        0% {
            background-position: -1000px 0;
        }
        100% {
            background-position: 1000px 0;
        }
    }

    .loading {
        animation: shimmer 2s infinite;
        background: linear-gradient(to right, #f3f4f6 4%, #e5e7eb 25%, #f3f4f6 36%);
        background-size: 1000px 100%;
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-content">
            <div class="page-header-icon">
                <i class="fas fa-user-tie"></i>
            </div>
            <div class="page-header-text">
                <h1>Manajemen Petugas</h1>
                <p>Kelola data akun petugas pertanian kabupaten</p>
            </div>
        </div>
        <a href="{{ route('admin.petugas.create') }}" class="btn btn-modern-primary">
            <i class="fas fa-plus-circle"></i>
            <span>Tambah Petugas</span>
        </a>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
    <div class="alert alert-custom alert-success fade show">
        <i class="fas fa-check-circle me-3 fs-4"></i>
        <div class="fw-semibold">{{ session('success') }}</div>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-custom alert-danger fade show">
        <i class="fas fa-exclamation-circle me-3 fs-4"></i>
        <div class="fw-semibold">{{ session('error') }}</div>
    </div>
    @endif

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div class="flex-grow-1">
                    <div class="stat-label">Total Petugas</div>
                    <div class="stat-value text-primary">{{ $petugas->total() }}</div>
                    <div class="d-flex align-items-center mt-2">
                        <span class="badge bg-success data-badge me-2">
                            <i class="fas fa-check-circle"></i>
                            <span>Aktif</span>
                        </span>
                        <small class="text-muted">Semua petugas terdaftar</small>
                    </div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div class="flex-grow-1">
                    <div class="stat-label">Wilayah Kecamatan</div>
                    <div class="stat-value text-success">{{ $petugas->pluck('alamat_kecamatan')->filter()->unique()->count() }}</div>
                    <div class="d-flex align-items-center mt-2">
                        <span class="badge bg-info data-badge me-2">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Lokasi</span>
                        </span>
                        <small class="text-muted">Area cakupan kerja</small>
                    </div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div class="flex-grow-1">
                    <div class="stat-label">Petugas Baru</div>
                    <div class="stat-value text-warning">{{ $petugas->filter(function($p) { return $p->created_at && $p->created_at->isCurrentMonth(); })->count() }}</div>
                    <div class="d-flex align-items-center mt-2">
                        <span class="badge bg-warning data-badge me-2">
                            <i class="fas fa-calendar-check"></i>
                            <span>Bulan Ini</span>
                        </span>
                        <small class="text-muted">Pendaftaran terbaru</small>
                    </div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="data-table-container">
        @if($petugas->count() > 0)
        <!-- Table Header with Search -->
        <div class="table-header">
            <div class="table-title">
                <i class="fas fa-table"></i>
                <span>Daftar Petugas</span>
            </div>
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Cari petugas..." onkeyup="searchTable()">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table" id="petugasTable">
                <thead>
                    <tr>
                        <th style="width: 80px;">No</th>
                        <th style="min-width: 200px;">Nama Petugas</th>
                        <th style="min-width: 220px;">Email</th>
                        <th style="min-width: 140px;">Telepon</th>
                        <th style="min-width: 150px;">Desa</th>
                        <th style="min-width: 150px;">Kecamatan</th>
                        <th class="text-center" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($petugas as $index => $item)
                    <tr>
                        <td>
                            <span class="badge bg-primary data-badge">{{ $petugas->firstItem() + $index }}</span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="user-avatar me-3">
                                    {{ strtoupper(substr($item->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ $item->name }}</div>
                                    <small class="text-muted">
                                        <i class="fas fa-id-badge me-1"></i>ID: {{ $item->id }}
                                    </small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-envelope text-muted me-2"></i>
                                <span class="fw-semibold text-dark">{{ $item->email }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-phone text-success me-2"></i>
                                <span class="fw-semibold text-dark">{{ $item->telepon ?? '-' }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-home text-info me-2"></i>
                                <span class="fw-semibold text-dark">{{ $item->alamat_desa ?? '-' }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-map-pin text-primary me-2"></i>
                                <span class="fw-semibold text-dark">{{ $item->alamat_kecamatan ?? '-' }}</span>
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('admin.petugas.edit', $item->id) }}" 
                                   class="action-btn btn-edit" 
                                   title="Edit Petugas"
                                   data-bs-toggle="tooltip">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.petugas.destroy', $item->id) }}" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirmDelete(event, '{{ $item->name }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="action-btn btn-delete" 
                                            title="Hapus Petugas"
                                            data-bs-toggle="tooltip">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="pagination-container">
            <div class="row align-items-center w-100 g-3">
                <div class="col-md-6">
                    <div class="pagination-info">
                        <i class="fas fa-info-circle text-primary me-2"></i>
                        <span>Menampilkan <strong class="text-primary">{{ $petugas->firstItem() }}</strong> sampai <strong class="text-primary">{{ $petugas->lastItem() }}</strong> dari <strong class="text-primary">{{ $petugas->total() }}</strong> data petugas</span>
                    </div>
                </div>
                <div class="col-md-6 text-end">
                    {{ $petugas->links() }}
                </div>
            </div>
        </div>
        @else
        <!-- Empty State -->
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-users text-white"></i>
            </div>
            <h2 class="empty-title">Belum Ada Data Petugas</h2>
            <p class="empty-description">Mulai kelola data petugas pertanian dengan menambahkan petugas pertama Anda. Sistem siap untuk mencatat dan mengelola informasi petugas secara efisien.</p>
            <a href="{{ route('admin.petugas.create') }}" class="btn btn-modern-primary" style="padding: 1rem 2rem; font-size: 1.125rem;">
                <i class="fas fa-plus-circle me-2"></i>
                <span>Tambah Petugas Pertama</span>
            </a>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    // Search functionality
    function searchTable() {
        const input = document.getElementById('searchInput');
        const filter = input.value.toLowerCase();
        const table = document.getElementById('petugasTable');
        const tr = table.getElementsByTagName('tr');

        for (let i = 1; i < tr.length; i++) {
            const row = tr[i];
            const cells = row.getElementsByTagName('td');
            let found = false;

            for (let j = 0; j < cells.length; j++) {
                const cell = cells[j];
                if (cell) {
                    const textValue = cell.textContent || cell.innerText;
                    if (textValue.toLowerCase().indexOf(filter) > -1) {
                        found = true;
                        break;
                    }
                }
            }

            if (found) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        }
    }

    // Confirm delete with custom styling
    function confirmDelete(event, name) {
        event.preventDefault();
        
        const confirmed = confirm(
            `⚠️ Konfirmasi Penghapusan\n\n` +
            `Apakah Anda yakin ingin menghapus petugas "${name}"?\n\n` +
            `Tindakan ini tidak dapat dibatalkan!`
        );
        
        if (confirmed) {
            event.target.submit();
        }
        
        return false;
    }

    // Initialize tooltips if Bootstrap is available
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Bootstrap tooltips
        if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        }

        // Auto-hide alerts after 5 seconds
        const alerts = document.querySelectorAll('.alert-custom');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-20px)';
                setTimeout(() => alert.remove(), 500);
            }, 5000);
        });

        // Add smooth scroll behavior
        document.documentElement.style.scrollBehavior = 'smooth';
    });

    // Add loading state to buttons
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {
            const button = this.querySelector('button[type="submit"]');
            if (button && !button.classList.contains('btn-delete')) {
                button.disabled = true;
                button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
            }
        });
    });
</script>
@endpush
@endsection
