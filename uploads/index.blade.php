
@extends('layouts.app')

@section('title', 'Kelola Petugas')

@push('styles')
<style>
    /* Modern Design System Variables */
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
        --border-radius: 12px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Page Layout */
    .container-fluid {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        padding: 2rem !important;
    }

    /* Page Header */
    .page-header {
        background: white;
        padding: 2rem;
        border-radius: var(--border-radius);
        box-shadow: var(--card-shadow);
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        animation: slideDown 0.5s ease-out;
    }

    .page-header h1 {
        font-size: 1.875rem;
        font-weight: 700;
        color: var(--dark-color);
        margin: 0;
    }

    .page-header p {
        color: #6b7280;
        font-size: 0.95rem;
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-hover));
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }

    /* Modern Button */
    .btn-modern-primary {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-hover));
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        border: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: var(--transition);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }

    .btn-modern-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(79, 70, 229, 0.4);
        color: white;
    }

    /* Alert Styles */
    .alert-custom {
        border: none;
        border-radius: var(--border-radius);
        padding: 1.25rem 1.5rem;
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
        animation: slideDown 0.4s ease-out;
        box-shadow: var(--card-shadow);
    }

    .alert-success {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
    }

    .alert-danger {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
    }

    /* Statistics Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        padding: 1.75rem;
        border-radius: var(--border-radius);
        box-shadow: var(--card-shadow);
        transition: var(--transition);
        animation: fadeInUp 0.5s ease-out;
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
        background: linear-gradient(90deg, var(--primary-color), var(--info-color));
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--card-shadow-hover);
    }

    .stat-label {
        font-size: 0.875rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
    }

    .stat-value {
        font-size: 2.5rem;
        font-weight: 800;
        line-height: 1;
        margin-bottom: 0.75rem;
    }

    .data-badge {
        padding: 0.375rem 0.75rem;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }

    /* Data Table Container */
    .data-table-container {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--card-shadow);
        overflow: hidden;
        animation: fadeInUp 0.6s ease-out;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .table {
        margin: 0;
        width: 100%;
    }

    .table thead {
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    }

    .table thead th {
        font-weight: 700;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--dark-color);
        padding: 1.25rem 1rem;
        border: none;
        white-space: nowrap;
    }

    .table tbody tr {
        border-bottom: 1px solid #e5e7eb;
        transition: var(--transition);
    }

    .table tbody tr:hover {
        background: linear-gradient(90deg, #faf5ff, #f5f3ff);
        transform: scale(1.01);
    }

    .table tbody td {
        padding: 1.25rem 1rem;
        vertical-align: middle;
        font-size: 0.9rem;
    }

    /* User Avatar */
    .user-avatar {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: linear-gradient(135deg, var(--primary-color), var(--info-color));
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.125rem;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }

    /* Action Buttons */
    .action-btn {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        cursor: pointer;
        transition: var(--transition);
        font-size: 0.9rem;
    }

    .btn-edit {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
        text-decoration: none;
        box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
    }

    .btn-edit:hover {
        transform: translateY(-2px) scale(1.05);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.5);
        color: white;
    }

    .btn-delete {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
    }

    .btn-delete:hover {
        transform: translateY(-2px) scale(1.05);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.5);
    }

    /* Pagination */
    .pagination-container {
        padding: 1.5rem 2rem;
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
        border-top: 2px solid #e5e7eb;
    }

    .pagination-info {
        display: flex;
        align-items: center;
        font-size: 0.9rem;
        color: #4b5563;
    }

    /* Empty State */
    .empty-state {
        padding: 4rem 2rem;
        text-align: center;
    }

    .empty-icon {
        width: 120px;
        height: 120px;
        background: linear-gradient(135deg, var(--primary-color), var(--info-color));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 2rem;
        box-shadow: 0 10px 30px rgba(79, 70, 229, 0.3);
        animation: pulse 2s infinite;
    }

    .empty-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--dark-color);
        margin-bottom: 0.75rem;
    }

    .empty-description {
        font-size: 1rem;
        color: #6b7280;
        margin-bottom: 2rem;
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
    }

    /* Animations */
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            gap: 1.5rem;
            text-align: center;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .table {
            font-size: 0.85rem;
        }

        .pagination-container {
            padding: 1rem;
        }

        .pagination-container .row {
            flex-direction: column;
            gap: 1rem;
        }

        .pagination-container .col-md-6 {
            text-align: center !important;
        }
    }

    /* Custom Scrollbar */
    .table-responsive::-webkit-scrollbar {
        height: 8px;
    }

    .table-responsive::-webkit-scrollbar-track {
        background: #f1f5f9;
    }

    .table-responsive::-webkit-scrollbar-thumb {
        background: linear-gradient(90deg, var(--primary-color), var(--info-color));
        border-radius: 4px;
    }

    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(90deg, var(--primary-hover), var(--primary-color));
    }

    /* Text Color Utilities */
    .text-primary { color: var(--primary-color) !important; }
    .text-success { color: var(--success-color) !important; }
    .text-warning { color: var(--warning-color) !important; }
    .text-danger { color: var(--danger-color) !important; }
    .text-dark { color: var(--dark-color) !important; }

    /* Badge Backgrounds */
    .bg-success { background-color: var(--success-color) !important; }
    .bg-info { background-color: var(--info-color) !important; }
    .bg-warning { background-color: var(--warning-color) !important; }
    .bg-primary { background-color: var(--primary-color) !important; }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="page-header mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="stat-icon">
                <i class="fas fa-user-tie"></i>
            </div>
            <div>
                <h1 class="mb-2">Manajemen Petugas</h1>
                <p class="mb-0">Kelola data akun petugas pertanian kabupaten</p>
            </div>
        </div>
        <a href="{{ route('admin.petugas.create') }}" class="btn btn-modern-primary">
            <i class="fas fa-plus-circle me-2"></i>Tambah Petugas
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
                <div>
                    <div class="stat-label text-muted">Total Petugas</div>
                    <div class="stat-value text-primary">{{ $petugas->total() }}</div>
                    <div class="d-flex align-items-center mt-2">
                        <span class="badge bg-success data-badge me-2">
                            <i class="fas fa-arrow-up me-1"></i>100%
                        </span>
                        <small class="text-muted">Petugas aktif</small>
                    </div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label text-muted">Kecamatan</div>
                    <div class="stat-value text-success">{{ $petugas->pluck('alamat_kecamatan')->filter()->unique()->count() }}</div>
                    <div class="d-flex align-items-center mt-2">
                        <span class="badge bg-info data-badge me-2">
                            <i class="fas fa-check-circle me-1"></i>Aktif
                        </span>
                        <small class="text-muted">Wilayah kerja</small>
                    </div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label text-muted">Bulan Ini</div>
                    <div class="stat-value text-warning">{{ $petugas->filter(function($p) { return $p->created_at && $p->created_at->isCurrentMonth(); })->count() }}</div>
                    <div class="d-flex align-items-center mt-2">
                        <span class="badge bg-warning data-badge me-2">
                            <i class="fas fa-clock me-1"></i>Terbaru
                        </span>
                        <small class="text-muted">Petugas baru</small>
                    </div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-calendar-plus"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="data-table-container">
        @if($petugas->count() > 0)
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Desa</th>
                        <th>Kecamatan</th>
                        <th class="text-center">Aksi</th>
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
                                    <small class="text-muted">ID: {{ $item->id }}</small>
                                </div>
                            </div>
                        </td>
                        <td class="fw-semibold text-muted">{{ $item->email }}</td>
                        <td class="fw-semibold text-success">{{ $item->telepon ?? '-' }}</td>
                        <td class="fw-semibold text-danger">{{ $item->alamat_desa ?? '-' }}</td>
                        <td class="fw-semibold text-primary">{{ $item->alamat_kecamatan ?? '-' }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('admin.petugas.edit', $item->id) }}" class="action-btn btn-edit" title="Edit Petugas">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.petugas.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn btn-delete" title="Hapus Petugas"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus petugas ini?')">
                                        <i class="fas fa-trash"></i>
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
            <div class="row align-items-center w-100">
                <div class="col-md-6">
                    <div class="pagination-info">
                        <i class="fas fa-info-circle text-primary me-2"></i>
                        <span>Menampilkan <strong>{{ $petugas->firstItem() }}</strong> sampai <strong>{{ $petugas->lastItem() }}</strong> dari <strong>{{ $petugas->total() }}</strong> data</span>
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
                <i class="fas fa-users fs-1 text-white"></i>
            </div>
            <h2 class="empty-title">Belum Ada Data Petugas</h2>
            <p class="empty-description">Silakan tambahkan petugas pertama Anda untuk memulai mengelola data petugas pertanian</p>
            <a href="{{ route('admin.petugas.create') }}" class="btn btn-modern-primary">
                <i class="fas fa-plus-circle me-2"></i>Tambah Petugas Pertama
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
