@extends('layouts.staff')

@section('content')
<div class="pos-screen-layout">

  <!-- Left: Catalog & Product Selection -->
  <main class="pos-catalog-pane">
    
    <!-- Top Filter & Search Bar -->
    <div class="d-flex align-items-center justify-content-between mb-3 gap-3">
      <!-- Category Tabs -->
      <div class="d-flex align-items-center gap-2 overflow-x-auto pb-1">
        <a href="{{ route('cashier.index', ['category' => 'all']) }}" 
           class="btn btn-sm {{ $selectedCat === 'all' ? 'btn-d8-navy text-d8-cream' : 'btn-white border' }} rounded-pill px-3 py-2 fw-semibold">
          <i class="bi bi-grid-fill me-1"></i> SEMUA ({{ count($products) }})
        </a>
        @foreach ($categories as $cat)
          <a href="{{ route('cashier.index', ['category' => $cat->slug]) }}" 
             class="btn btn-sm {{ $selectedCat === $cat->slug ? 'btn-d8-navy text-d8-cream' : 'btn-white border' }} rounded-pill px-3 py-2 fw-semibold">
            {{ $cat->name }}
          </a>
        @endforeach
      </div>

      <!-- Quick Search -->
      <form action="{{ route('cashier.index') }}" method="GET" class="position-relative" style="min-width: 260px;">
        @if ($selectedCat !== 'all')
          <input type="hidden" name="category" value="{{ $selectedCat }}">
        @endif
        <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
        <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm rounded-pill ps-5 py-2 border shadow-sm" placeholder="Cari nama menu...">
      </form>
    </div>

    <!-- Products Grid -->
    <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3">
      @foreach ($products as $prod)
        <div class="col">
          <div class="pos-product-card h-100 shadow-sm" 
               onclick="posCart.addItem({{ $prod->id }}, '{{ addslashes($prod->name) }}', {{ (float) $prod->price }}, '{{ asset('assets/images/' . $prod->image) }}')">
            <div style="height: 125px; background: #EEE; overflow: hidden; position: relative;">
              <img src="{{ asset('assets/images/' . $prod->image) }}" alt="{{ $prod->name }}" class="w-100 h-100 object-fit-cover">
              @if ($prod->badge)
                <span class="badge position-absolute top-0 start-0 m-2 bg-d8-navy text-d8-cream" style="font-size: 0.65rem;">
                  {{ $prod->badge }}
                </span>
              @endif
            </div>

            <div class="p-2 d-flex flex-column justify-content-between flex-grow-1">
              <div>
                <div class="fw-bold text-d8-navy small line-clamp-1 mb-1">{{ $prod->name }}</div>
                <div class="text-muted" style="font-size: 0.72rem;">{{ $prod->category->name ?? 'BEVERAGES' }}</div>
              </div>
              <div class="d-flex align-items-center justify-content-between pt-2 border-top mt-2">
                <span class="fw-bold text-d8-caramel small">{{ \App\Helpers\Format::rupiah((float) $prod->price) }}</span>
                <button type="button" class="btn btn-sm btn-outline-dark rounded-circle" style="width: 24px; height: 24px; padding: 0; line-height: 22px;">
                  <i class="bi bi-plus"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>

  </main>

  <!-- Right: Cashier Billing Panel -->
  <aside class="pos-billing-pane">
    
    <!-- Shift Status Bar -->
    <div class="px-3 py-2 {{ $activeShift ? 'bg-success-subtle text-success-emphasis' : 'bg-warning-subtle text-warning-emphasis' }} border-bottom d-flex align-items-center justify-content-between">
      @if ($activeShift)
        <div class="small fw-bold">
          <i class="bi bi-safe-fill me-1"></i> Shift Aktif ({{ $activeShift->opened_at->format('H:i') }})
        </div>
        <button type="button" class="btn btn-xs btn-outline-danger rounded-pill px-2 py-0 fw-bold" style="font-size: 0.72rem;" data-bs-toggle="modal" data-bs-target="#closeShiftModal">
          Tutup Shift
        </button>
      @else
        <div class="small fw-bold">
          <i class="bi bi-exclamation-triangle-fill me-1"></i> Shift Belum Dibuka
        </div>
        <button type="button" class="btn btn-xs btn-d8-navy text-d8-cream rounded-pill px-3 py-1 fw-bold" style="font-size: 0.72rem;" data-bs-toggle="modal" data-bs-target="#openShiftModal">
          Buka Shift
        </button>
      @endif
    </div>

    <!-- Billing Header (Dine-in / Takeaway & Table selector) -->
    <div class="p-3 bg-light border-bottom">
      <div class="btn-group w-100 mb-2" role="group">
        <input type="radio" class="btn-check" name="order_type_toggle" id="typeDineIn" checked onchange="posCart.setOrderType('dine_in')">
        <label class="btn btn-sm btn-outline-dark fw-bold py-2" for="typeDineIn">
          <i class="bi bi-cup-hot me-1"></i> DINE-IN (MEJA)
        </label>

        <input type="radio" class="btn-check" name="order_type_toggle" id="typeTakeaway" onchange="posCart.setOrderType('takeaway')">
        <label class="btn btn-sm btn-outline-dark fw-bold py-2" for="typeTakeaway">
          <i class="bi bi-bag me-1"></i> TAKEAWAY
        </label>
      </div>

      <div class="row g-2" id="dineInFields">
        <div class="col-6">
          <label class="small text-muted mb-1" style="font-size: 0.75rem;">Nomor Meja</label>
          <select id="posTableCode" class="form-select form-select-sm fw-bold">
            @foreach ($tables as $t)
              <option value="{{ $t->table_code }}">{{ $t->table_code }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-6">
          <label class="small text-muted mb-1" style="font-size: 0.75rem;">Nama Tamu (Opsional)</label>
          <input type="text" id="posCustomerName" class="form-control form-control-sm" placeholder="Nama pelanggan" value="Guest Walk-in">
        </div>
      </div>
    </div>

    <!-- Cart Items Scroll Area -->
    <div class="flex-grow-1 p-3 overflow-y-auto" id="posCartList">
      <div class="text-center py-5 text-muted" id="posEmptyState">
        <i class="bi bi-cart3 fs-1 text-secondary opacity-50"></i>
        <div class="fw-bold mt-2">Keranjang Kasir Kosong</div>
        <p class="small" style="font-size: 0.75rem;">Klik menu di sebelah kiri untuk menambahkan pesanan.</p>
      </div>
    </div>

    <!-- Billing Footer & Payment Execution -->
    <div class="p-3 bg-light border-top">
      <div class="d-flex justify-content-between text-muted small mb-1">
        <span>Subtotal</span>
        <span class="fw-bold text-dark" id="posSubtotal">Rp 0</span>
      </div>
      @if ($setting->tax_enabled)
        <div class="d-flex justify-content-between text-muted small mb-1">
          <span>{{ $setting->tax_label }} ({{ $setting->tax_rate }}%)</span>
          <span class="fw-bold text-dark" id="posTaxAmount">Rp 0</span>
        </div>
      @endif
      @if ($setting->service_enabled)
        <div class="d-flex justify-content-between text-muted small mb-1">
          <span>Service ({{ $setting->service_rate }}%)</span>
          <span class="fw-bold text-dark" id="posServiceAmount">Rp 0</span>
        </div>
      @endif
      <div class="d-flex justify-content-between fs-5 fw-bold text-d8-navy mb-3">
        <span>Total Bayar</span>
        <span class="text-d8-caramel fs-4" id="posTotal">Rp 0</span>
      </div>

      <!-- Payment Method Selection -->
      <div class="row g-2 mb-3">
        <div class="col-6">
          <input type="radio" class="btn-check" name="pos_pay_method" id="payCash" checked onchange="posCart.setPaymentMethod('cash')">
          <label class="btn btn-sm btn-outline-success w-100 py-2 fw-bold" for="payCash">
            <i class="bi bi-cash-stack me-1"></i> TUNAI / CASH
          </label>
        </div>
        <div class="col-6">
          <input type="radio" class="btn-check" name="pos_pay_method" id="payQris" onchange="posCart.setPaymentMethod('qris')">
          <label class="btn btn-sm btn-outline-primary w-100 py-2 fw-bold" for="payQris">
            <i class="bi bi-qr-code me-1"></i> QRIS
          </label>
        </div>
      </div>

      <!-- Cash Calculator Inputs -->
      <div id="cashCalcArea" class="mb-3">
        <div class="d-flex align-items-center justify-content-between mb-1">
          <label class="small text-muted fw-bold" style="font-size: 0.75rem;">Uang Tunai Diterima:</label>
          <span class="small fw-bold text-success" id="posChangeDisplay">Kembalian: Rp 0</span>
        </div>
        <div class="input-group input-group-sm mb-2">
          <span class="input-group-text">Rp</span>
          <input type="number" id="posCashReceived" class="form-control fw-bold fs-6" placeholder="0" oninput="posCart.calculateChange()">
        </div>
        <!-- Quick Cash Buttons -->
        <div class="d-flex gap-1">
          <button type="button" class="btn btn-xs btn-outline-secondary py-1 px-2" style="font-size: 0.7rem;" onclick="posCart.quickCash('exact')">Uang Pas</button>
          <button type="button" class="btn btn-xs btn-outline-secondary py-1 px-2" style="font-size: 0.7rem;" onclick="posCart.quickCash(50000)">50.000</button>
          <button type="button" class="btn btn-xs btn-outline-secondary py-1 px-2" style="font-size: 0.7rem;" onclick="posCart.quickCash(100000)">100.000</button>
          <button type="button" class="btn btn-xs btn-outline-secondary py-1 px-2" style="font-size: 0.7rem;" onclick="posCart.quickCash(200000)">200.000</button>
        </div>
      </div>

      <!-- Submit & Print Button -->
      <button type="button" id="posSubmitBtn" class="btn btn-d8-navy w-100 py-3 rounded-pill text-d8-cream fw-bold shadow d-flex align-items-center justify-content-center gap-2" onclick="posCart.submitOrder()">
        <i class="bi bi-printer-fill"></i>
        <span>BAYAR &amp; CETAK STRUK</span>
      </button>

    </div>

  </aside>

</div>

<!-- Open Shift Modal -->
<div class="modal fade" id="openShiftModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form action="{{ route('cashier.shift.open') }}" method="POST" class="modal-content rounded-4 border-0 shadow">
      @csrf
      <div class="modal-header bg-d8-navy text-white">
        <h5 class="modal-title font-serif fs-6">Buka Shift Kasir</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <div class="mb-3">
          <label class="form-label small fw-bold">Modal Awal Laci Kasir (Rp):</label>
          <input type="number" name="opening_cash" class="form-control form-control-lg fw-bold" value="300000" min="0" required>
        </div>
        <div class="mb-0">
          <label class="form-label small fw-bold">Catatan Shift (Opsional):</label>
          <input type="text" name="notes" class="form-control" placeholder="e.g. Shift Pagi">
        </div>
      </div>
      <div class="modal-footer bg-light">
        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-d8-navy text-d8-cream rounded-pill px-4 fw-bold">Mulai Shift</button>
      </div>
    </form>
  </div>
</div>

@if ($activeShift)
<!-- Close Shift Modal -->
<div class="modal fade" id="closeShiftModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form action="{{ route('cashier.shift.close') }}" method="POST" class="modal-content rounded-4 border-0 shadow">
      @csrf
      <div class="modal-header bg-d8-navy text-white">
        <h5 class="modal-title font-serif fs-6">Tutup Shift &amp; Rekap Kas</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <div class="bg-light p-3 rounded-3 border small mb-3">
          <div class="d-flex justify-content-between mb-1"><span>Modal Awal:</span><span class="fw-bold">{{ \App\Helpers\Format::rupiah((float) $activeShift->opening_cash) }}</span></div>
          <div class="d-flex justify-content-between mb-1"><span>Penjualan Tunai:</span><span class="fw-bold text-success">{{ \App\Helpers\Format::rupiah((float) $activeShift->cash_sales_total) }}</span></div>
          <div class="d-flex justify-content-between mb-1"><span>Penjualan QRIS:</span><span class="fw-bold text-primary">{{ \App\Helpers\Format::rupiah((float) $activeShift->qris_sales_total) }}</span></div>
          <hr class="my-2">
          <div class="d-flex justify-content-between fw-bold text-d8-navy fs-6">
            <span>Ekspektasi Tunai di Laci:</span>
            <span>{{ \App\Helpers\Format::rupiah((float) $activeShift->expected_cash) }}</span>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-bold">Uang Tunai Aktual di Laci (Rp):</label>
          <input type="number" name="actual_cash" class="form-control form-control-lg fw-bold" value="{{ (float) $activeShift->expected_cash }}" min="0" required>
        </div>
        <div class="mb-0">
          <label class="form-label small fw-bold">Catatan Tutup Shift:</label>
          <input type="text" name="notes" class="form-control" placeholder="e.g. Laci sesuai">
        </div>
      </div>
      <div class="modal-footer bg-light">
        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold">Tutup Shift Sekarang</button>
      </div>
    </form>
  </div>
</div>
@endif

@push('scripts')
<script>
const posCart = {
  items: {},
  orderType: 'dine_in',
  paymentMethod: 'cash',
  hasOpenShift: {{ $activeShift ? 'true' : 'false' }},
  taxEnabled: {{ $setting->tax_enabled ? 'true' : 'false' }},
  taxRate: {{ (float) $setting->tax_rate }},
  serviceEnabled: {{ $setting->service_enabled ? 'true' : 'false' }},
  serviceRate: {{ (float) $setting->service_rate }},
  subtotal: 0,
  total: 0,

  setOrderType(type) {
    this.orderType = type;
    const fields = document.getElementById('dineInFields');
    if (fields) {
      fields.style.display = (type === 'dine_in') ? 'flex' : 'none';
    }
  },

  setPaymentMethod(method) {
    this.paymentMethod = method;
    const calc = document.getElementById('cashCalcArea');
    if (calc) {
      calc.style.display = (method === 'cash') ? 'block' : 'none';
    }
    this.calculateChange();
  },

  addItem(id, name, price, img) {
    if (this.items[id]) {
      this.items[id].qty++;
    } else {
      this.items[id] = { id, name, price, qty: 1, notes: '', img };
    }
    this.render();
  },

  updateQty(id, delta) {
    if (!this.items[id]) return;
    this.items[id].qty += delta;
    if (this.items[id].qty <= 0) {
      delete this.items[id];
    }
    this.render();
  },

  updateNotes(id, text) {
    if (this.items[id]) {
      this.items[id].notes = text;
    }
  },

  removeItem(id) {
    delete this.items[id];
    this.render();
  },

  render() {
    const listEl = document.getElementById('posCartList');
    const emptyEl = document.getElementById('posEmptyState');
    const subtotalEl = document.getElementById('posSubtotal');
    const totalEl = document.getElementById('posTotal');

    const keys = Object.keys(this.items);
    if (keys.length === 0) {
      listEl.innerHTML = '';
      listEl.appendChild(emptyEl);
      emptyEl.classList.remove('d-none');
      this.subtotal = 0;
      this.total = 0;
      subtotalEl.textContent = 'Rp 0';
      totalEl.textContent = 'Rp 0';
      this.calculateChange();
      return;
    }

    emptyEl.classList.add('d-none');
    listEl.innerHTML = '';

    let sub = 0;
    keys.forEach(id => {
      const it = this.items[id];
      const itemTotal = it.price * it.qty;
      sub += itemTotal;

      const div = document.createElement('div');
      div.className = 'py-2 border-bottom';
      div.innerHTML = `
        <div class="d-flex justify-content-between align-items-start">
          <div class="flex-grow-1 pe-2">
            <div class="fw-bold text-d8-navy small">${it.name}</div>
            <div class="text-muted" style="font-size: 0.72rem;">@ ${it.price.toLocaleString('id-ID')}</div>
            <input type="text" class="form-control form-control-sm mt-1 border-0 bg-light p-1" style="font-size: 0.75rem;" 
                   placeholder="Catatan..." value="${it.notes}" onchange="posCart.updateNotes(${it.id}, this.value)">
          </div>
          <div class="text-end">
            <div class="fw-bold text-d8-navy small">Rp ${itemTotal.toLocaleString('id-ID')}</div>
            <button type="button" class="btn btn-link text-danger p-0 border-0" style="font-size: 0.75rem;" onclick="posCart.removeItem(${it.id})">
              <i class="bi bi-trash3"></i>
            </button>
          </div>
        </div>
        <div class="d-flex align-items-center justify-content-end gap-2 mt-1">
          <button type="button" class="btn btn-sm btn-outline-dark rounded-circle" style="width: 22px; height: 22px; padding: 0; line-height: 20px;" onclick="posCart.updateQty(${it.id}, -1)">
            <i class="bi bi-dash"></i>
          </button>
          <span class="fw-bold small px-1">${it.qty}</span>
          <button type="button" class="btn btn-sm btn-outline-dark rounded-circle" style="width: 22px; height: 22px; padding: 0; line-height: 20px;" onclick="posCart.updateQty(${it.id}, 1)">
            <i class="bi bi-plus"></i>
          </button>
        </div>
      `;
      listEl.appendChild(div);
    });

    const tax = this.taxEnabled ? Math.round(sub * (this.taxRate / 100)) : 0;
    const svc = this.serviceEnabled ? Math.round(sub * (this.serviceRate / 100)) : 0;
    this.subtotal = sub;
    this.total = sub + tax + svc;
    subtotalEl.textContent = 'Rp ' + sub.toLocaleString('id-ID');
    const taxEl = document.getElementById('posTaxAmount');
    if (taxEl) taxEl.textContent = 'Rp ' + tax.toLocaleString('id-ID');
    const svcEl = document.getElementById('posServiceAmount');
    if (svcEl) svcEl.textContent = 'Rp ' + svc.toLocaleString('id-ID');
    totalEl.textContent = 'Rp ' + this.total.toLocaleString('id-ID');
    this.calculateChange();
  },

  quickCash(amt) {
    const input = document.getElementById('posCashReceived');
    if (amt === 'exact') {
      input.value = this.total;
    } else {
      input.value = amt;
    }
    this.calculateChange();
  },

  calculateChange() {
    const input = document.getElementById('posCashReceived');
    const display = document.getElementById('posChangeDisplay');
    if (!input || !display) return;

    if (this.paymentMethod === 'qris') {
      display.textContent = 'QRIS: Lunas Instan';
      return;
    }

    const val = parseFloat(input.value) || 0;
    const change = Math.max(0, val - this.total);
    display.textContent = 'Kembalian: Rp ' + change.toLocaleString('id-ID');
  },

  submitOrder() {
    if (!this.hasOpenShift) {
      const openModal = document.getElementById('openShiftModal');
      if (openModal) {
        new bootstrap.Modal(openModal).show();
      } else {
        alert('Silakan Buka Shift terlebih dahulu sebelum melakukan transaksi.');
      }
      return;
    }

    const keys = Object.keys(this.items);
    if (keys.length === 0) {
      alert('Pilih setidaknya 1 item menu terlebih dahulu.');
      return;
    }

    const cashInput = document.getElementById('posCashReceived');
    const cashVal = parseFloat(cashInput.value) || 0;
    if (this.paymentMethod === 'cash' && cashVal < this.total) {
      alert('Nominal uang tunai diterima kurang dari total bayar.');
      return;
    }

    const payload = {
      order_type: this.orderType,
      table_code: document.getElementById('posTableCode').value,
      customer_name: document.getElementById('posCustomerName').value,
      payment_method: this.paymentMethod,
      cash_received: cashVal,
      items: Object.values(this.items)
    };

    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch('{{ route("cashier.direct-order") }}', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': token,
        'Accept': 'application/json'
      },
      body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        window.location.href = data.print_url;
      } else {
        alert('Gagal memproses pesanan.');
      }
    })
    .catch(err => {
      console.error(err);
      alert('Terjadi kesalahan jaringan.');
    });
  }
};
</script>
@endpush
@endsection
