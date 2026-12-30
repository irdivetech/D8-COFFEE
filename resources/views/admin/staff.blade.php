@extends('layouts.admin')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-3">
  <div>
    <h1 class="fs-3 fw-bold text-d8-navy font-serif m-0">Kelola Akun Staff &amp; Kasir</h1>
    <p class="text-muted small mb-0">Buat akun kasir terpisah agar setiap pergantian shift tercatat atas nama kasir masing-masing.</p>
  </div>

  <button type="button" class="btn btn-sm btn-d8-navy rounded-pill px-4 py-2 text-d8-cream shadow-sm" data-bs-toggle="modal" data-bs-target="#addStaffModal">
    <i class="bi bi-person-plus me-1"></i> Tambah Akun Staff
  </button>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0 small">
      <thead class="table-light">
        <tr>
          <th>Nama Lengkap</th>
          <th>Email Login</th>
          <th>Role</th>
          <th>Status Akun</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($users as $u)
          <tr>
            <td class="fw-bold text-d8-navy fs-6">{{ $u->name }}</td>
            <td>{{ $u->email }}</td>
            <td>
              <span class="badge {{ $u->role === 'admin' ? 'bg-warning text-dark' : 'bg-primary' }} text-uppercase">
                {{ $u->role }}
              </span>
            </td>
            <td>
              @if ($u->is_active)
                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1">Aktif</span>
              @else
                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-1">Nonaktif</span>
              @endif
            </td>
            <td class="text-end text-nowrap">
              <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1" data-bs-toggle="modal" data-bs-target="#resetPassModal{{ $u->id }}">
                <i class="bi bi-key me-1"></i> Reset Password
              </button>
              @if ($u->id !== auth()->id())
                <form action="{{ route('admin.staff.toggle', $u->id) }}" method="POST" class="d-inline">
                  @csrf
                  <button type="submit" class="btn btn-sm {{ $u->is_active ? 'btn-outline-danger' : 'btn-outline-success' }} rounded-pill px-3 py-1">
                    {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                  </button>
                </form>
              @endif
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

@foreach ($users as $u)
  <div class="modal fade" id="resetPassModal{{ $u->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <form action="{{ route('admin.staff.reset-password', $u->id) }}" method="POST" class="modal-content rounded-4 border-0 shadow">
        @csrf
        <div class="modal-header bg-d8-navy text-white">
          <h5 class="modal-title font-serif fs-6">Reset Password: {{ $u->name }}</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body p-4">
          <label class="form-label small fw-bold">Password Baru (min. 6 karakter):</label>
          <input type="password" name="password" class="form-control" minlength="6" required>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-d8-navy text-d8-cream rounded-pill px-4 fw-bold">Simpan Password</button>
        </div>
      </form>
    </div>
  </div>
@endforeach

<!-- Add Staff Modal -->
<div class="modal fade" id="addStaffModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form action="{{ route('admin.staff.store') }}" method="POST" class="modal-content rounded-4 border-0 shadow">
      @csrf
      <div class="modal-header bg-d8-navy text-white">
        <h5 class="modal-title font-serif fs-6">Tambah Akun Staff Baru</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <div class="mb-3">
          <label class="form-label small fw-bold">Nama Staff:</label>
          <input type="text" name="name" class="form-control" placeholder="e.g. Kasir Shift Sore" required>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-bold">Email Login:</label>
          <input type="email" name="email" class="form-control" placeholder="e.g. kasir2@dneightt.com" required>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-bold">Role Akses:</label>
          <select name="role" class="form-select" required>
            <option value="cashier">Cashier (Kasir POS)</option>
            <option value="admin">Admin (Full Control)</option>
          </select>
        </div>
        <div class="mb-0">
          <label class="form-label small fw-bold">Password Awal (min. 6 karakter):</label>
          <input type="password" name="password" class="form-control" minlength="6" required>
        </div>
      </div>
      <div class="modal-footer bg-light">
        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-d8-navy text-d8-cream rounded-pill px-4 fw-bold">Buat Akun</button>
      </div>
    </form>
  </div>
</div>
@endsection
