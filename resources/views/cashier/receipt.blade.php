<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Struk Nota — {{ $order->order_code }}</title>
  <style>
    @page {
      margin: 0;
      size: 80mm auto;
    }
    body {
      font-family: 'Courier New', Courier, monospace;
      width: 76mm;
      margin: 0 auto;
      padding: 10px 4px;
      color: #000;
      font-size: 11px;
      line-height: 1.35;
    }
    .text-center { text-align: center; }
    .text-right { text-align: right; }
    .bold { font-weight: bold; }
    .divider { border-top: 1px dashed #000; margin: 6px 0; }
    .double-divider { border-top: 2px solid #000; margin: 8px 0; }
    table { width: 100%; border-collapse: collapse; }
    td { vertical-align: top; }
    .no-print {
      margin-bottom: 12px;
      padding: 8px;
      background: #EEE;
      text-align: center;
      font-family: sans-serif;
    }
    @media print {
      .no-print { display: none; }
    }
  </style>
</head>
<body>

  <div class="no-print">
    <button onclick="window.print()" style="padding: 6px 14px; font-weight: bold; cursor: pointer;">
      Cetak Struk (Print)
    </button>
    <a href="{{ route('cashier.orders') }}" style="margin-left: 10px; font-size: 12px;">Kembali ke Console</a>
  </div>

  <div class="text-center">
    <div class="bold" style="font-size: 15px; letter-spacing: 1px;">{{ $setting->store_name ?? 'DNEIGHTT COFFEE' }}</div>
    @if (!empty($setting->store_tagline))
      <div style="font-size: 9px;">{{ $setting->store_tagline }}</div>
    @endif
    @if (!empty($setting->address))
      <div style="font-size: 9px;">{{ $setting->address }}</div>
    @endif
    @if (!empty($setting->phone))
      <div style="font-size: 9px;">Telp: {{ $setting->phone }}</div>
    @endif
  </div>

  <div class="double-divider"></div>

  <table>
    <tr>
      <td>No. Order</td>
      <td class="text-right bold">{{ $order->order_code }}</td>
    </tr>
    <tr>
      <td>Tanggal</td>
      <td class="text-right">{{ $order->created_at ? $order->created_at->format('d/m/Y H:i') : date('d/m/Y H:i') }}</td>
    </tr>
    <tr>
      <td>Meja</td>
      <td class="text-right bold">{{ $order->delivery_table }}</td>
    </tr>
    <tr>
      <td>Pelanggan</td>
      <td class="text-right">{{ $order->customer_name }}</td>
    </tr>
    <tr>
      <td>Metode Bayar</td>
      <td class="text-right bold">{{ strtoupper($order->payment_method) }}</td>
    </tr>
  </table>

  <div class="divider"></div>

  <table>
    @foreach ($order->items as $it)
      <tr>
        <td colspan="2" class="bold">{{ $it->name }}</td>
      </tr>
      @if (!empty($it->options))
        <tr>
          <td colspan="2" style="font-size: 9px; padding-left: 6px;">{{ implode(', ', array_values($it->options)) }}</td>
        </tr>
      @endif
      @if (!empty($it->notes))
        <tr>
          <td colspan="2" style="font-size: 9px; padding-left: 6px;">* {{ $it->notes }}</td>
        </tr>
      @endif
      <tr>
        <td style="padding-left: 6px;">{{ $it->quantity }} x {{ number_format($it->unit_price, 0, ',', '.') }}</td>
        <td class="text-right bold">{{ number_format($it->total_price, 0, ',', '.') }}</td>
      </tr>
    @endforeach
  </table>

  <div class="divider"></div>

  <table>
    <tr>
      <td>Subtotal</td>
      <td class="text-right bold">{{ number_format($order->subtotal, 0, ',', '.') }}</td>
    </tr>
    @if (($order->tax_amount ?? 0) > 0)
      <tr>
        <td>{{ $setting->tax_label ?? 'Pajak' }}</td>
        <td class="text-right">{{ number_format($order->tax_amount, 0, ',', '.') }}</td>
      </tr>
    @endif
    @if (($order->service_amount ?? 0) > 0)
      <tr>
        <td>Service Charge</td>
        <td class="text-right">{{ number_format($order->service_amount, 0, ',', '.') }}</td>
      </tr>
    @endif
    <tr style="font-size: 13px;">
      <td class="bold">TOTAL</td>
      <td class="text-right bold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
    </tr>
  </table>

  <div class="divider"></div>

  <div class="text-center" style="margin-top: 10px;">
    <div class="bold">TERIMA KASIH</div>
    @if (!empty($setting->receipt_footer))
      <div style="font-size: 9px;">{{ $setting->receipt_footer }}</div>
    @endif
    @if (!empty($setting->wifi_info))
      <div style="font-size: 8px; margin-top: 4px;">WiFi: {{ $setting->wifi_info }}</div>
    @endif
  </div>

</body>
</html>
