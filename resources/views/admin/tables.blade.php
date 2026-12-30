@extends('layouts.admin')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-3">
  <div>
    <h1 class="fs-3 fw-bold text-d8-navy font-serif m-0">Master Meja &amp; Generator QR Code</h1>
    <p class="text-muted small mb-0">QR Code terhubung langsung ke URL meja masing-masing dan siap di-scan oleh kamera ponsel tamu.</p>
  </div>

  <button type="button" class="btn btn-sm btn-d8-navy rounded-pill px-4 py-2 text-d8-cream shadow-sm" data-bs-toggle="modal" data-bs-target="#addTableModal">
    <i class="bi bi-plus-lg me-1"></i> Tambah Meja Baru
  </button>
</div>

<div class="row row-cols-1 row-cols-md-3 row-cols-xl-4 g-4">
  @foreach ($tables as $t)
    @php
      $tableUrl = url('/menu?table=' . urlencode($t->table_code));
    @endphp
    <div class="col">
      <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
          <div>
            <div class="fs-6 fw-bold text-d8-navy">{{ $t->table_code }}</div>
            <div class="small text-muted" style="font-size: 0.72rem;">Area: {{ $t->area }}</div>
          </div>
          <form action="{{ route('admin.tables.toggle', $t->id) }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="btn btn-xs {{ $t->is_active ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border' }} rounded-pill px-2 py-1" style="font-size: 0.7rem;">
              {{ $t->is_active ? 'Aktif' : 'Nonaktif' }}
            </button>
          </form>
        </div>

        <div class="card-body p-3 text-center">
          <div class="p-3 bg-white rounded-4 d-inline-block border mb-2 shadow-sm">
            <canvas class="qr-canvas" data-url="{{ $tableUrl }}" width="130" height="130"></canvas>
          </div>
          <div class="small text-muted font-monospace text-truncate" style="font-size: 0.7rem;" title="{{ $tableUrl }}">
            {{ $tableUrl }}
          </div>
        </div>

        <div class="card-footer bg-white p-3 border-top d-flex gap-2">
          <a href="{{ route('admin.tables.print-qr', $t->id) }}" target="_blank" class="btn btn-sm btn-d8-navy rounded-pill px-3 py-2 text-d8-cream flex-grow-1 fw-bold">
            <i class="bi bi-printer me-1"></i> Cetak QR
          </a>
          <form action="{{ route('admin.tables.delete', $t->id) }}" method="POST" onsubmit="return confirm('Hapus meja {{ addslashes($t->table_code) }}?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-2" title="Hapus Meja">
              <i class="bi bi-trash3"></i>
            </button>
          </form>
        </div>
      </div>
    </div>
  @endforeach
</div>

<!-- Add Table Modal -->
<div class="modal fade" id="addTableModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form action="{{ route('admin.tables.store') }}" method="POST" class="modal-content rounded-4 border-0 shadow">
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
        <div class="mb-0">
          <label class="form-label small fw-bold">Nama Area / Lantai:</label>
          <input type="text" name="area" class="form-control" placeholder="e.g. LT1 OUTDOOR / LT2 INDOOR" required>
        </div>
      </div>
      <div class="modal-footer bg-light">
        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-d8-navy text-d8-cream rounded-pill px-4 fw-bold">Simpan Meja</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrious@4.0.2/dist/qrious.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.qr-canvas').forEach(canvas => {
      if (typeof QRious !== 'undefined') {
        new QRious({
          element: canvas,
          value: canvas.dataset.url,
          size: 130,
          foreground: '#13152E',
          background: '#FFFFFF',
          level: 'M'
        });
      }
    });
  });
</script>
@endpush
@endsection
