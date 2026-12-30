@extends('layouts.admin')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-3">
  <div>
    <h1 class="fs-3 fw-bold text-d8-navy font-serif m-0">Master Menu, Foto &amp; Opsi Kustomisasi</h1>
    <p class="text-muted small mb-0">Menu yang diatur di sini otomatis tersinkronisasi ke halaman Customer dan POS Kasir.</p>
  </div>

  <button type="button" class="btn btn-sm btn-d8-navy rounded-pill px-4 py-2 text-d8-cream shadow-sm" data-bs-toggle="modal" data-bs-target="#addProductModal">
    <i class="bi bi-plus-lg me-1"></i> Tambah Menu Baru
  </button>
</div>

<!-- Filter & Search -->
<div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white">
  <form action="{{ route('admin.menu') }}" method="GET" class="row g-2 align-items-center">
    <div class="col-12 col-md-4">
      <select name="category" class="form-select form-select-sm" onchange="this.form.submit()">
        <option value="all" {{ $selectedCat === 'all' ? 'selected' : '' }}>Semua Kategori</option>
        @foreach ($categories as $cat)
          <option value="{{ $cat->id }}" {{ (string)$selectedCat === (string)$cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-12 col-md-5">
      <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari nama menu...">
    </div>
    <div class="col-12 col-md-3 d-flex gap-2">
      <button type="submit" class="btn btn-sm btn-d8-navy text-d8-cream flex-fill rounded-pill">Cari</button>
      <a href="{{ route('admin.menu') }}" class="btn btn-sm btn-outline-secondary rounded-pill">Reset</a>
    </div>
  </form>
</div>

<!-- Products Table -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0 small">
      <thead class="table-light">
        <tr>
          <th style="width: 68px;">Foto</th>
          <th>Nama Menu</th>
          <th>Kategori / Sub</th>
          <th>Harga Jual</th>
          <th>Opsi Kustomisasi</th>
          <th class="text-center">Stok</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($products as $p)
          <tr>
            <td>
              <div style="width: 50px; height: 50px; border-radius: 10px; background: #EEE; overflow: hidden;">
                <img src="{{ asset('assets/images/' . $p->image) }}" alt="{{ $p->name }}" class="w-100 h-100 object-fit-cover">
              </div>
            </td>
            <td>
              <div class="fw-bold text-d8-navy fs-6">{{ $p->name }}</div>
              @if ($p->badge)
                <span class="badge bg-d8-navy text-d8-cream" style="font-size: 0.65rem;">{{ $p->badge }}</span>
              @endif
              <div class="text-muted line-clamp-1" style="max-width: 240px; font-size: 0.74rem;">{{ $p->description }}</div>
            </td>
            <td>
              <span class="badge bg-light text-dark border">{{ $p->category->name ?? '-' }}</span>
              @if ($p->subcategory)
                <div class="text-muted mt-1" style="font-size: 0.72rem;">{{ $p->subcategory->name }}</div>
              @endif
            </td>
            <td class="fw-bold text-d8-caramel fs-6">{{ \App\Helpers\Format::rupiah((float) $p->price) }}</td>
            <td>
              <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1" data-bs-toggle="modal" data-bs-target="#optionsModal{{ $p->id }}">
                <i class="bi bi-sliders2 me-1"></i> {{ $p->optionsRelation->count() }} Opsi
              </button>
            </td>
            <td class="text-center">
              <form action="{{ route('admin.menu.toggle', $p->id) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm {{ $p->is_available ? 'btn-success-subtle text-success border border-success-subtle' : 'btn-danger-subtle text-danger border border-danger-subtle' }} rounded-pill px-3 py-1 fw-semibold">
                  {{ $p->is_available ? 'Tersedia' : 'Sold Out' }}
                </button>
              </form>
            </td>
            <td class="text-end text-nowrap">
              <button type="button" class="btn btn-sm btn-outline-dark rounded-pill px-3 py-1" data-bs-toggle="modal" data-bs-target="#editProductModal{{ $p->id }}">
                <i class="bi bi-pencil"></i> Edit
              </button>
              <form action="{{ route('admin.menu.delete', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus menu {{ addslashes($p->name) }}?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-1" title="Hapus">
                  <i class="bi bi-trash3"></i>
                </button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<!-- Modals for Edit & Options per Product -->
@foreach ($products as $p)
  <!-- Edit Product Modal -->
  <div class="modal fade" id="editProductModal{{ $p->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <form action="{{ route('admin.menu.update', $p->id) }}" method="POST" enctype="multipart/form-data" class="modal-content rounded-4 border-0 shadow">
        @csrf
        <div class="modal-header bg-d8-navy text-white">
          <h5 class="modal-title font-serif fs-6">Edit Menu: {{ $p->name }}</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label small fw-bold">Nama Menu:</label>
            <input type="text" name="name" class="form-control" value="{{ $p->name }}" required>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-6">
              <label class="form-label small fw-bold">Kategori:</label>
              <select name="category_id" class="form-select" required>
                @foreach ($categories as $cat)
                  <option value="{{ $cat->id }}" {{ $p->category_id === $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-6">
              <label class="form-label small fw-bold">Subkategori:</label>
              <select name="subcategory_id" class="form-select">
                <option value="">- Tanpa Subkategori -</option>
                @foreach ($subcategories as $sub)
                  <option value="{{ $sub->id }}" {{ $p->subcategory_id === $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-6">
              <label class="form-label small fw-bold">Harga Jual (Rp):</label>
              <input type="number" name="price" class="form-control" value="{{ (float) $p->price }}" min="0" required>
            </div>
            <div class="col-6">
              <label class="form-label small fw-bold">Badge Promosi:</label>
              <input type="text" name="badge" class="form-control" value="{{ $p->badge }}">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-bold">Ganti Foto Produk (Opsional):</label>
            <input type="file" name="image_file" class="form-control form-control-sm" accept="image/*">
          </div>
          <div class="mb-0">
            <label class="form-label small fw-bold">Deskripsi:</label>
            <textarea name="description" class="form-control" rows="2">{{ $p->description }}</textarea>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-d8-navy text-d8-cream rounded-pill px-4 fw-bold">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Options Modal -->
  <div class="modal fade" id="optionsModal{{ $p->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content rounded-4 border-0 shadow">
        <div class="modal-header bg-d8-navy text-white">
          <h5 class="modal-title font-serif fs-6">Opsi Kustomisasi: {{ $p->name }}</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body p-4">
          <form action="{{ route('admin.menu.options.store', $p->id) }}" method="POST" class="row g-2 mb-4 p-3 bg-light rounded-3 border">
            @csrf
            <div class="col-12 col-md-4">
              <label class="form-label small fw-bold">Grup Opsi:</label>
              <select name="option_type" class="form-select form-select-sm" required>
                <option value="temperature">Temperature (Hot/Iced)</option>
                <option value="sweetness">Sweetness (Gula)</option>
                <option value="milk">Milk (Susu/Oat)</option>
                <option value="extra">Extra (Shot/Syrup)</option>
              </select>
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label small fw-bold">Nama Pilihan:</label>
              <input type="text" name="option_name" class="form-control form-control-sm" placeholder="e.g. Oat Milk" required>
            </div>
            <div class="col-12 col-md-2">
              <label class="form-label small fw-bold">Tambahan (Rp):</label>
              <input type="number" name="extra_price" class="form-control form-control-sm" value="0" min="0">
            </div>
            <div class="col-12 col-md-2 d-flex align-items-end">
              <button type="submit" class="btn btn-sm btn-d8-navy text-d8-cream w-100 fw-bold">+ Tambah</button>
            </div>
          </form>

          @if ($p->optionsRelation->isEmpty())
            <div class="text-center text-muted small py-3">Belum ada opsi kustomisasi untuk menu ini.</div>
          @else
            <div class="table-responsive" style="max-height: 280px; overflow-y: auto;">
              <table class="table table-sm align-middle small mb-0">
                <thead class="table-light">
                  <tr>
                    <th>Tipe</th>
                    <th>Nama Opsi</th>
                    <th>Harga Tambahan</th>
                    <th class="text-end">Hapus</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($p->optionsRelation as $opt)
                    <tr>
                      <td><span class="badge bg-secondary text-uppercase">{{ $opt->option_type }}</span></td>
                      <td class="fw-bold">{{ $opt->option_name }}</td>
                      <td>{{ $opt->extra_price > 0 ? '+ ' . \App\Helpers\Format::rupiah((float) $opt->extra_price) : 'Gratis' }}</td>
                      <td class="text-end">
                        <form action="{{ route('admin.menu.options.delete', $opt->id) }}" method="POST" class="d-inline">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-xs btn-outline-danger rounded-pill px-2 py-0"><i class="bi bi-x"></i></button>
                        </form>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
@endforeach

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data" class="modal-content rounded-4 border-0 shadow">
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
            <label class="form-label small fw-bold">Subkategori:</label>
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
            <label class="form-label small fw-bold">Badge (Opsional):</label>
            <input type="text" name="badge" class="form-control" placeholder="e.g. Signature">
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-bold">Upload Foto Produk:</label>
          <input type="file" name="image_file" class="form-control form-control-sm" accept="image/*">
        </div>
        <div class="mb-0">
          <label class="form-label small fw-bold">Deskripsi Produk:</label>
          <textarea name="description" class="form-control" rows="2" placeholder="Jelaskan cita rasa menu ini..."></textarea>
        </div>
      </div>
      <div class="modal-footer bg-light">
        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-d8-navy text-d8-cream rounded-pill px-4 fw-bold">Simpan Menu</button>
      </div>
    </form>
  </div>
</div>
@endsection
