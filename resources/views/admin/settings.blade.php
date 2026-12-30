@extends('layouts.admin')

@section('content')
<div class="mb-4">
  <h1 class="fs-3 fw-bold text-d8-navy font-serif m-0">Pengaturan Toko, Struk &amp; Pajak Khusus</h1>
  <p class="text-muted small mb-0">Atur identitas toko pada struk thermal serta persentase Pajak (PB1) &amp; Service Charge sesuai kebijakan outlet.</p>
</div>

<form action="{{ route('admin.settings.update') }}" method="POST">
  @csrf
  <div class="row g-4">
    
    <!-- Left Column: Store & Receipt Info -->
    <div class="col-12 col-lg-6">
      <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
        <h2 class="fs-5 fw-bold text-d8-navy font-serif mb-3">
          <i class="bi bi-shop me-2 text-d8-caramel"></i>Identitas Toko &amp; Struk
        </h2>

        <div class="mb-3">
          <label class="form-label small fw-bold">Nama Outlet / Brand:</label>
          <input type="text" name="store_name" class="form-control" value="{{ $setting->store_name }}" required>
        </div>

        <div class="mb-3">
          <label class="form-label small fw-bold">Tagline:</label>
          <input type="text" name="store_tagline" class="form-control" value="{{ $setting->store_tagline }}">
        </div>

        <div class="mb-3">
          <label class="form-label small fw-bold">Alamat Outlet:</label>
          <input type="text" name="address" class="form-control" value="{{ $setting->address }}">
        </div>

        <div class="row g-2 mb-3">
          <div class="col-6">
            <label class="form-label small fw-bold">Telepon / WhatsApp:</label>
            <input type="text" name="phone" class="form-control" value="{{ $setting->phone }}">
          </div>
          <div class="col-6">
            <label class="form-label small fw-bold">Info WiFi di Struk:</label>
            <input type="text" name="wifi_info" class="form-control" value="{{ $setting->wifi_info }}">
          </div>
        </div>

        <div class="mb-0">
          <label class="form-label small fw-bold">Pesan Footer Struk:</label>
          <input type="text" name="receipt_footer" class="form-control" value="{{ $setting->receipt_footer }}">
        </div>
      </div>
    </div>

    <!-- Right Column: Custom Tax & Service Charge -->
    <div class="col-12 col-lg-6">
      <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
        <h2 class="fs-5 fw-bold text-d8-navy font-serif mb-3">
          <i class="bi bi-percent me-2 text-d8-caramel"></i>Pengaturan Khusus Pajak &amp; Servis
        </h2>

        <!-- Tax Switch & Rate -->
        <div class="p-3 bg-light rounded-3 border mb-3">
          <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" name="tax_enabled" id="taxEnabledSwitch" value="1" {{ $setting->tax_enabled ? 'checked' : '' }} onchange="updateTaxPreview()">
            <label class="form-check-label fw-bold text-d8-navy" for="taxEnabledSwitch">
              Aktifkan Pajak Restoran / PB1
            </label>
          </div>
          <div class="row g-2">
            <div class="col-6">
              <label class="form-label small text-muted mb-1">Label Pajak di Struk:</label>
              <input type="text" name="tax_label" id="taxLabelInput" class="form-control form-control-sm" value="{{ $setting->tax_label }}" required oninput="updateTaxPreview()">
            </div>
            <div class="col-6">
              <label class="form-label small text-muted mb-1">Tarif Pajak (%):</label>
              <input type="number" step="0.01" min="0" max="100" name="tax_rate" id="taxRateInput" class="form-control form-control-sm" value="{{ $setting->tax_rate }}" required oninput="updateTaxPreview()">
            </div>
          </div>
        </div>

        <!-- Service Charge Switch & Rate -->
        <div class="p-3 bg-light rounded-3 border mb-4">
          <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" name="service_enabled" id="serviceEnabledSwitch" value="1" {{ $setting->service_enabled ? 'checked' : '' }} onchange="updateTaxPreview()">
            <label class="form-check-label fw-bold text-d8-navy" for="serviceEnabledSwitch">
              Aktifkan Service Charge
            </label>
          </div>
          <div>
            <label class="form-label small text-muted mb-1">Tarif Service Charge (%):</label>
            <input type="number" step="0.01" min="0" max="100" name="service_rate" id="serviceRateInput" class="form-control form-control-sm" value="{{ $setting->service_rate }}" required oninput="updateTaxPreview()">
          </div>
        </div>

        <!-- Live Calculation Preview -->
        <div class="p-3 rounded-3 border border-warning bg-warning-subtle small mb-4">
          <div class="fw-bold text-d8-navy mb-2">Simulasi Perhitungan (Subtotal Rp 100.000):</div>
          <div class="d-flex justify-content-between"><span>Subtotal Menu</span><span class="fw-bold">Rp 100.000</span></div>
          <div class="d-flex justify-content-between"><span id="previewTaxLabel">Pajak (PB1 10%)</span><span id="previewTaxAmt">Rp 0</span></div>
          <div class="d-flex justify-content-between"><span id="previewServiceLabel">Service Charge</span><span id="previewServiceAmt">Rp 0</span></div>
          <hr class="my-2">
          <div class="d-flex justify-content-between fw-bold fs-6 text-d8-navy"><span>Total Bayar</span><span id="previewTotalAmt">Rp 100.000</span></div>
        </div>

        <button type="submit" class="btn btn-d8-navy w-100 py-3 rounded-pill text-d8-cream fw-bold shadow">
          <i class="bi bi-save me-2"></i> SIMPAN PENGATURAN
        </button>
      </div>
    </div>

  </div>
</form>

@push('scripts')
<script>
  function updateTaxPreview() {
    const base = 100000;
    const taxOn = document.getElementById('taxEnabledSwitch').checked;
    const taxLabel = document.getElementById('taxLabelInput').value || 'Pajak';
    const taxRate = parseFloat(document.getElementById('taxRateInput').value) || 0;
    const svcOn = document.getElementById('serviceEnabledSwitch').checked;
    const svcRate = parseFloat(document.getElementById('serviceRateInput').value) || 0;

    const taxAmt = taxOn ? Math.round(base * (taxRate / 100)) : 0;
    const svcAmt = svcOn ? Math.round(base * (svcRate / 100)) : 0;
    const total = base + taxAmt + svcAmt;

    document.getElementById('previewTaxLabel').textContent = taxOn ? `${taxLabel} (${taxRate}%)` : `${taxLabel} (Nonaktif)`;
    document.getElementById('previewTaxAmt').textContent = 'Rp ' + taxAmt.toLocaleString('id-ID');
    document.getElementById('previewServiceLabel').textContent = svcOn ? `Service (${svcRate}%)` : 'Service (Nonaktif)';
    document.getElementById('previewServiceAmt').textContent = 'Rp ' + svcAmt.toLocaleString('id-ID');
    document.getElementById('previewTotalAmt').textContent = 'Rp ' + total.toLocaleString('id-ID');
  }
  document.addEventListener('DOMContentLoaded', updateTaxPreview);
</script>
@endpush
@endsection
