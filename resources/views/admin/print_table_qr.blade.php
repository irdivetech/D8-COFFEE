<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Cetak Kartu Meja — {{ $table->table_code }}</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@500;700;800&display=swap" rel="stylesheet">

  <style>
    @page { size: A5 portrait; margin: 0; }
    body {
      margin: 0; padding: 0;
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: #F4F4F6;
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      min-height: 100vh;
    }
    .print-controls { margin-bottom: 20px; }
    .table-stand-card {
      width: 135mm; height: 190mm;
      background: #13152E; color: #FFFFFF;
      border-radius: 20px; padding: 30px 24px;
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
      display: flex; flex-direction: column;
      align-items: center; justify-content: space-between;
      text-align: center; box-sizing: border-box;
      border: 3px solid #C3915B;
    }
    .brand-title {
      font-family: 'Playfair Display', serif;
      font-size: 26px; font-weight: 800;
      color: #F9F7CD; letter-spacing: 2px;
      margin: 6px 0 2px;
    }
    .brand-sub {
      font-size: 11px; letter-spacing: 3px;
      color: rgba(255, 255, 255, 0.6); text-transform: uppercase;
    }
    .qr-box {
      background: #FFFFFF; padding: 16px;
      border-radius: 18px; margin: 18px 0;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25);
    }
    .table-badge {
      background: #F9F7CD; color: #13152E;
      padding: 10px 28px; border-radius: 50px;
      font-size: 20px; font-weight: 800;
      letter-spacing: 1px; margin-bottom: 8px;
    }
    .steps-list {
      font-size: 11px; color: rgba(255, 255, 255, 0.8);
      line-height: 1.6; margin: 0; padding: 0; list-style: none;
    }
    @media print {
      body { background: none; }
      .print-controls { display: none; }
      .table-stand-card { box-shadow: none; margin: auto; }
    }
  </style>
</head>
<body>

  <div class="print-controls">
    <button onclick="window.print()" style="padding: 10px 24px; font-size: 15px; font-weight: bold; background: #13152E; color: #FFF; border: none; border-radius: 30px; cursor: pointer;">
      Cetak Kartu Meja (Print A5 / Stand)
    </button>
  </div>

  <div class="table-stand-card">
    <div>
      <img src="{{ asset('assets/images/brand/d8-logo-cream.png') }}" alt="D8 Logo" height="52">
      <div class="brand-title">DNEIGHTT COFFEE</div>
      <div class="brand-sub">Specialty Coffee &amp; Slow Bar</div>
    </div>

    <div class="qr-box">
      <canvas id="printQrCanvas" width="210" height="210"></canvas>
    </div>

    <div>
      <div class="table-badge">{{ $table->table_code }}</div>
      <div style="font-size: 13px; color: #C3915B; font-weight: bold; margin-bottom: 12px;">SCAN TO ORDER &amp; PAY</div>
      <ul class="steps-list">
        <li>1. Arahkan kamera ponsel ke QR Code di atas.</li>
        <li>2. Pilih menu signature coffee &amp; pastry favorit Anda.</li>
        <li>3. Bayar via QRIS atau Tunai, pesanan langsung diantar ke meja ini!</li>
      </ul>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/qrious@4.0.2/dist/qrious.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      if (typeof QRious !== 'undefined') {
        new QRious({
          element: document.getElementById('printQrCanvas'),
          value: @json($qrUrl),
          size: 210,
          foreground: '#13152E',
          background: '#FFFFFF',
          level: 'H'
        });
      }
    });
  </script>
</body>
</html>
