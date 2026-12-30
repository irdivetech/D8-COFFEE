@extends('layouts.staff')

@section('content')
<div class="container-fluid py-4 px-3 px-lg-4">

  <!-- Header Title & Action -->
  <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-3">
    <div>
      <h1 class="fs-3 fw-bold text-d8-navy font-serif m-0">Master Meja &amp; Generator Cetak QR Code</h1>
      <p class="text-muted small mb-0">Kelola nomor meja fisik dan cetak kartu QR Code untuk ditempel di meja pelanggan.</p>
    </div>

    <!-- Modal Tambah Meja -->
    <button type="button" class="btn btn-sm btn-d8-navy rounded-pill px-4 py-2 text-d8-cream shadow-sm" data-bs-toggle="modal" data-bs-target="#addTableModal">
      <i class="bi bi-plus-lg me-1"></i> Tambah Meja Baru
    </button>
  </div>

  <!-- Tables Grid -->
  <div class="row row-cols-1 row-cols-md-3 row-cols-xl-4 g-4">
    @foreach ($tables as $t)
      <div class="col">
        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white">
          <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
            <div>
              <div class="fs-5 fw-bold text-d8-navy">{{ $t->table_code }}</div>
              <div class="small text-muted">Area: {{ $t->area }}</div>
            </div>
            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
              Aktif
            </span>
          </div>

          <div class="card-body p-4 text-center">
            <div class="p-3 bg-light rounded-4 d-inline-block border mb-3">
              <svg width="130" height="130" viewBox="0 0 130 130" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect width="130" height="130" fill="white"/>
                <rect x="10" y="10" width="30" height="30" rx="3" fill="#13152E"/>
                <rect x="16" y="16" width="18" height="18" fill="white"/>
                <rect x="20" y="20" width="10" height="10" fill="#13152E"/>

                <rect x="90" y="10" width="30" height="30" rx="3" fill="#13152E"/>
                <rect x="96" y="16" width="18" height="18" fill="white"/>
                <rect x="100" y="20" width="10" height="10" fill="#13152E"/>

                <rect x="10" y="90" width="30" height="30" rx="3" fill="#13152E"/>
                <rect x="16" y="96" width="18" height="18" fill="white"/>
                <rect x="20" y="100" width="10" height="10" fill="#13152E"/>

                <circle cx="65" cy="65" r="16" fill="#F9F7CD" stroke="#13152E" stroke-width="1.5"/>
                <text x="65" y="70" font-family="serif" font-weight="bold" font-size="11" fill="#13152E" text-anchor="middle">D8</text>

                <rect x="50" y="15" width="8" height="8" fill="#13152E"/>
                <rect x="65" y="25" width="10" height="8" fill="#13152E"/>
                <rect x="50" y="90" width="10" height="10" fill="#13152E"/>
                <rect x="70" y="95" width="15" height="8" fill="#13152E"/>
                <rect x="95" y="55" width="15" height="10" fill="#13152E"/>
              </svg>
            </div>

            <div class="small text-muted font-monospace" style="font-size: 0.75rem;">
              {{ url('/menu?table=' . urlencode($t->table_code)) }}
            </div>
          </div>

          <div class="card-footer bg-white p-3 border-top text-center">
            <a href="{{ route('owner.tables.print-qr', $t->id) }}" target="_blank" class="btn btn-sm btn-d8-navy rounded-pill px-4 py-2 text-d8-cream w-100 fw-bold">
              <i class="bi bi-printer me-1"></i> Cetak Kartu Meja QR
            </a>
          </div>
        </div>
      </div>
    @endforeach
  </div>

</div>

<!-- Modal Tambah Meja -->
<div class="modal fade" id="addTableModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form action="{{ route('owner.tables.store') }}" method="POST" class="modal-content rounded-4 border-0 shadow">
      @csrf
      <div class="modal-header bg-d8-navy text-white">
        <h5 class="modal-title font-serif fs-6">Tambah Meja Fisik Baru</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body p-4">
        <div class="mb-3">
          <label class="form-label small fw-bold">Kode / Nomor Meja:</label>
          <input type="text" name="table_code" class="form-control" placeholder="e.g. LT1 OUTDOOR/006" required>
        </div>

        <div class="mb-3">
          <label class="form-label small fw-bold">Nama Area / Lantai:</label>
          <input type="text" name="area" class="form-control" placeholder="e.g. LT1 OUTDOOR / LT2 INDOOR / VIP ROOM" required>
        </div>
      </div>

      <div class="modal-footer bg-light">
        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-d8-navy text-d8-cream rounded-pill px-4 fw-bold">
          <i class="bi bi-save me-1"></i> Simpan Meja
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
