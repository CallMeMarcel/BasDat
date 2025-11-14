
@extends('layouts.app')

@section('title', 'Kelola Petugas')

@push('styles')
<style>
    /* Modern Design System */
    :root {
        --primary-color: #4f46e5;
        --primary-hover: #4338ca;
        --success-color: #10b981;
        --warning-color: #f59e0b;
        --danger-color: #ef4444;
        --info-color: #06b6d4;
        --light-bg: #f8fafc;
        --card-shadow: 0 1px 3px rgba(0,0,0,0.1);
        --card-shadow-hover: 0 10px 25px rgba(0,0,0,0.1);
    }

    /* Page Layout */
    .container-fluid {
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Page Header */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem;
        background: white;
        border-radius: 12px;
        box-shadow: var(--card-shadow);
        margin-bottom: 1.5rem;
    }

    .page-header h1 {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .page-header p {
        color: #64748b;
        font-size: 0.95rem;
    }

    .page-header .stat-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--primary-color), #7c3aed);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
    }

    /* Modern Button */
    .btn-modern-primary {
        background: linear-gradient(135deg, var(--primary-color), #7c3aed);
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px rgba(79, 70, 229, 0.3);
    }

    .btn-modern-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(79, 70, 229, 0.4);
        color: white;
    }

    /* Alert Messages */
    .alert-custom {
        display: flex;
        align-items: center;
        padding: 1rem 1.5rem;
        border-radius: 12px;
        border: none;
        margin-bottom: 1.5rem;
        animation: slideInDown 0.5s ease;
    }

    .alert-success {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
    }

    .alert-danger {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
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

    /* Statistics Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .stat-card {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: var(--card-shadow);
        transition: all 0.3s ease;
        border: 1px solid #e2e8f0;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--card-shadow-hover);
    }

    .stat-card .stat-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .stat-label {
        font-size: 0.875rem;
        font-weight: 500;
        color: #64748b;
        margin-bottom: 0.5rem;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        margin: 0.5rem 0;
    }

    .data-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    /* Data Table Container */
    .data-table-container {
        background: white;
        border-radius: 12px;
        box-shadow: var(--card-shadow);
        overflow: hidden;
    }

    .table-responsive {
        padding: 1.5rem;
    }

    .table {
        margin-bottom: 0;
    }

    .table thead {
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
        border-bottom: 2px solid #e2e8f0;
    }

    .table thead th {
        font-weight: 700;
        color: #475569;
        padding: 1rem;
        border: none;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .table tbody tr {
        transition: all 0.2s ease;
        border-bottom: 1px solid #f1f5f9;
    }

    .table tbody tr:hover {
        background: #f8fafc;
        transform: scale(1.01);
    }

    .table tbody td {
        padding: 1rem;
        vertical-align: middle;
        color: #334155;
    }

    /* User Avatar */
    .user-avatar {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, var(--primary-color), #7c3aed);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.125rem;
    }

    /* Action Buttons */
    .action-btn {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn-edit {
        background: linear-gradient(135deg, #06b6d4, #0891b2);
        color: white;
    }

    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(6, 182, 212, 0.4);
        color: white;
    }

    .btn-delete {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
    }

    .btn-delete:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(239, 68, 68, 0.4);
    }

    /* Pagination */
    .pagination-container {
        padding: 1.5rem;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
    }

    .pagination-info {
        display: flex;
        align-items: center;
        color: #64748b;
        font-size: 0.9rem;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }

    .empty-icon {
        width: 100px;
        height: 100px;
        margin: 0 auto 2rem;
        background: linear-gradient(135deg, var(--primary-color), #7c3aed);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .empty-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.75rem;
    }

    .empty-description {
        color: #64748b;
        margin-bottom: 2rem;
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            gap: 1rem;
        }

        .page-header > div:first-child {
            width: 100%;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .table-responsive {
            padding: 1rem;
        }

        .pagination-container .col-md-6 {
            margin-bottom: 1rem;
        }

        .pagination-container .text-end {
            text-align: center !important;
        }
    }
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
