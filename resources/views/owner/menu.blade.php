@extends('layouts.staff')

@section('content')
<div class="container-fluid py-4 px-3 px-lg-4">

  <!-- Header Title & Action -->
  <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-3">
    <div>
      <h1 class="fs-3 fw-bold text-d8-navy font-serif m-0">Master Menu &amp; Stok Ketersediaan</h1>
      <p class="text-muted small mb-0">Kelola katalog produk, harga, deskripsi, dan toggle status ketersediaan (In Stock / Sold Out).</p>
    </div>

    <!-- Modal Trigger Tambah Produk -->
    <button type="button" class="btn btn-sm btn-d8-navy rounded-pill px-4 py-2 text-d8-cream shadow-sm" data-bs-toggle="modal" data-bs-target="#addProductModal">
      <i class="bi bi-plus-lg me-1"></i> Tambah Menu Baru
    </button>
  </div>

  <!-- Products Table Card -->
  <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light small">
          <tr>
            <th style="width: 70px;">Foto</th>
            <th>Nama Menu</th>
            <th>Kategori</th>
            <th>Subkategori</th>
            <th>Harga Jual</th>
            <th>Badge</th>
            <th class="text-center">Status Stok</th>
            <th class="text-end">Aksi Toggle</th>
          </tr>
        </thead>
        <tbody class="small">
          @foreach ($products as $p)
            <tr>
              <td>
                <div style="width: 48px; height: 48px; border-radius: 10px; background: #EEE; overflow: hidden;">
                  <img src="{{ asset('assets/images/' . $p->image) }}" alt="{{ $p->name }}" class="w-100 h-100 object-fit-cover">
                </div>
              </td>
              <td>
                <div class="fw-bold text-d8-navy fs-6">{{ $p->name }}</div>
                <div class="text-muted small line-clamp-1" style="max-width: 280px; font-size: 0.75rem;">
                  {{ $p->description }}
                </div>
              </td>
              <td>
                <span class="badge bg-light text-dark border">{{ $p->category->name ?? 'BEVERAGES' }}</span>
              </td>
              <td>
                <span class="text-muted">{{ $p->subcategory->name ?? '-' }}</span>
              </td>
              <td class="fw-bold text-d8-caramel fs-6">
                {{ \App\Helpers\Format::rupiah((float) $p->price) }}
              </td>
              <td>
                @if ($p->badge)
                  <span class="badge bg-d8-navy text-d8-cream">{{ $p->badge }}</span>
                @else
                  <span class="text-muted small">-</span>
                @endif
              </td>
              <td class="text-center">
                @if ($p->is_available)
                  <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1">
                    <i class="bi bi-check-circle-fill me-1"></i> Tersedia
                  </span>
                @else
                  <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-1">
                    <i class="bi bi-x-circle-fill me-1"></i> Habis / Sold Out
                  </span>
                @endif
              </td>
              <td class="text-end">
                <form action="{{ route('owner.menu.toggle', $p->id) }}" method="POST" class="d-inline">
                  @csrf
                  <button type="submit" class="btn btn-sm {{ $p->is_available ? 'btn-outline-danger' : 'btn-outline-success' }} rounded-pill px-3 py-1">
                    {{ $p->is_available ? 'Tandai Habis' : 'Aktifkan Kembali' }}
                  </button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

</div>

<!-- Modal Tambah Menu Baru -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form action="{{ route('owner.menu.store') }}" method="POST" class="modal-content rounded-4 border-0 shadow">
      @csrf
      <div class="modal-header bg-d8-navy text-white">
        <h5 class="modal-title font-serif fs-6">Tambah Menu Baru</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body p-4">
        <div class="mb-3">
          <label class="form-label small fw-bold">Nama Menu:</label>
          <input type="text" name="name" class="form-control" placeholder="e.g. Vanilla Bean Latte" required>
        </div>

        <div class="row g-2 mb-3">
          <div class="col-6">
            <label class="form-label small fw-bold">Kategori:</label>
            <select name="category_id" class="form-select" required>
              @foreach ($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-6">
            <label class="form-label small fw-bold">Subkategori Minuman:</label>
            <select name="subcategory_id" class="form-select">
              <option value="">- Tanpa Subkategori -</option>
              @foreach ($subcategories as $sub)
                <option value="{{ $sub->id }}">{{ $sub->name }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="row g-2 mb-3">
          <div class="col-6">
            <label class="form-label small fw-bold">Harga Jual (Rp):</label>
            <input type="number" name="price" class="form-control" placeholder="35000" min="0" required>
          </div>
          <div class="col-6">
            <label class="form-label small fw-bold">Badge Promosi (Opsional):</label>
            <input type="text" name="badge" class="form-control" placeholder="e.g. Signature / Baru">
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label small fw-bold">Deskripsi Produk:</label>
          <textarea name="description" class="form-control" rows="2" placeholder="Jelaskan aroma, cita rasa, dan bahan baku menu ini..."></textarea>
        </div>
      </div>

      <div class="modal-footer bg-light">
        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-d8-navy text-d8-cream rounded-pill px-4 fw-bold">
          <i class="bi bi-save me-1"></i> Simpan Menu
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
