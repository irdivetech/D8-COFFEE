@extends('layouts.admin')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-3">
  <div>
    <h1 class="fs-3 fw-bold text-d8-navy font-serif m-0">Kategori &amp; Subkategori Menu</h1>
    <p class="text-muted small mb-0">Atur pengelompokan menu yang tampil di halaman Customer dan POS Kasir.</p>
  </div>
  <button type="button" class="btn btn-sm btn-d8-navy rounded-pill px-4 py-2 text-d8-cream shadow-sm" data-bs-toggle="modal" data-bs-target="#addSubModal">
    <i class="bi bi-plus-lg me-1"></i> Tambah Subkategori
  </button>
</div>

<div class="row g-4">
  @foreach ($categories as $cat)
    <div class="col-12 col-lg-4">
      <div class="card border-0 shadow-sm rounded-4 h-100 bg-white overflow-hidden">
        <div class="p-3 bg-d8-navy text-white d-flex justify-content-between align-items-center">
          <div>
            <div class="fw-bold text-d8-cream fs-5">{{ $cat->name }}</div>
            <div class="small text-white-50">Slug: {{ $cat->slug }}</div>
          </div>
          <span class="badge bg-warning text-dark rounded-pill">{{ $cat->products_count }} Produk</span>
        </div>

        <div class="card-body p-3">
          @if ($cat->subcategories->isEmpty())
            <div class="text-center py-4 text-muted small">
              Kategori ini tidak memiliki subkategori (langsung tampil sebagai daftar produk).
            </div>
          @else
            <div class="list-group list-group-flush">
              @foreach ($cat->subcategories as $sub)
                <div class="list-group-item px-0 d-flex align-items-center justify-content-between">
                  <div class="d-flex align-items-center gap-2">
                    <img src="{{ asset('assets/images/icons/' . ($sub->icon_svg ?? 'cat_classic.svg')) }}" alt="{{ $sub->name }}" width="26" height="26">
                    <div>
                      <div class="fw-bold text-d8-navy small">{{ $sub->name }}</div>
                      <div class="text-muted" style="font-size: 0.72rem;">{{ $sub->products_count }} produk</div>
                    </div>
                  </div>
                  <form action="{{ route('admin.categories.sub.delete', $sub->id) }}" method="POST" onsubmit="return confirm('Hapus subkategori {{ addslashes($sub->name) }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-xs btn-outline-danger rounded-pill px-2 py-0"><i class="bi bi-trash3"></i></button>
                  </form>
                </div>
              @endforeach
            </div>
          @endif
        </div>
      </div>
    </div>
  @endforeach
</div>

<!-- Add Subcategory Modal -->
<div class="modal fade" id="addSubModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form action="{{ route('admin.categories.sub.store') }}" method="POST" class="modal-content rounded-4 border-0 shadow">
      @csrf
      <div class="modal-header bg-d8-navy text-white">
        <h5 class="modal-title font-serif fs-6">Tambah Subkategori Baru</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <div class="mb-3">
          <label class="form-label small fw-bold">Kategori Induk:</label>
          <select name="category_id" class="form-select" required>
            @foreach ($categories as $cat)
              <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-bold">Nama Subkategori:</label>
          <input type="text" name="name" class="form-control" placeholder="e.g. Mocktail Series" required>
        </div>
        <div class="mb-0">
          <label class="form-label small fw-bold">Icon SVG:</label>
          <select name="icon_svg" class="form-select">
            <option value="cat_classic.svg">Classic Coffee</option>
            <option value="cat_slowbar.svg">Slow Bar</option>
            <option value="cat_cloud.svg">Cloud Series</option>
            <option value="cat_dirty.svg">Dirty Coffee</option>
            <option value="cat_sparkling.svg">Sparkling Coffee</option>
            <option value="cat_tea.svg">Tea</option>
          </select>
        </div>
      </div>
      <div class="modal-footer bg-light">
        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-d8-navy text-d8-cream rounded-pill px-4 fw-bold">Simpan</button>
      </div>
    </form>
  </div>
</div>
@endsection
