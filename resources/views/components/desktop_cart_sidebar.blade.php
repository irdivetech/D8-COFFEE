<!-- DESKTOP PERSISTENT CART SIDEBAR (>= 992px) -->
<aside class="desktop-cart-sidebar card border-0 shadow-sm rounded-4 overflow-hidden" style="position: sticky; top: 20px; z-index: 10;">
  
  <!-- Sidebar Header -->
  <div class="bg-d8-navy p-3 text-white border-bottom border-secondary">
    <div class="d-flex justify-content-between align-items-center mb-1">
      <div class="d-flex align-items-center gap-2">
        <i class="bi bi-bag-check-fill text-d8-caramel fs-5"></i>
        <h3 class="fs-6 fw-bold m-0 font-serif text-d8-cream">Current Order</h3>
      </div>
      <span class="badge bg-warning text-dark px-2 py-1 small fw-bold">
        Table {{ $table ?? 'LT1 OUTDOOR/003' }}
      </span>
    </div>
    <div class="d-flex justify-content-between align-items-center text-white-50" style="font-size: 0.75rem;">
      <span>Guest: <strong class="text-white">{{ $customerName ?? 'AFGAN' }}</strong></span>
      <span>{{ $cartCount ?? 0 }} item(s)</span>
    </div>
  </div>

  <!-- Sidebar Body (Items List) -->
  <div class="card-body p-3 bg-white" style="max-height: 420px; overflow-y: auto;">
    @php
      $items = $cartItems ?? \App\Models\Cart::getItems();
    @endphp

    @if (empty($items))
      <div class="text-center py-5">
        <div style="font-size: 2.5rem; color: #DDD;">
          <i class="bi bi-cup-hot"></i>
        </div>
        <div class="fw-bold text-d8-navy fs-6 mt-2">Your cart is empty</div>
        <p class="text-muted small mt-1 mb-0">Select your favorite coffee or pastry from the menu to start ordering.</p>
      </div>
    @else
      <div class="desktop-cart-items-list">
        @foreach ($items as $itemId => $item)
          <div class="py-2 border-bottom">
            <div class="d-flex justify-content-between align-items-start">
              <div class="flex-grow-1 pe-2">
                <div class="fw-bold text-d8-navy small">{{ $item['name'] }}</div>
                
                @if (!empty($item['options']))
                  <div class="text-muted" style="font-size: 0.75rem;">
                    {{ implode(', ', array_values($item['options'])) }}
                  </div>
                @endif

                @if (!empty($item['notes']))
                  <div class="badge bg-light text-muted border mt-1" style="font-size: 0.7rem; font-weight: normal;">
                    <i class="bi bi-pencil-fill me-1 text-d8-caramel"></i>{{ $item['notes'] }}
                  </div>
                @endif
              </div>

              <!-- Price & Remove -->
              <div class="text-end">
                <div class="fw-bold text-d8-navy small">{{ \App\Helpers\Format::rupiah((float) $item['total_price']) }}</div>
                <form action="{{ route('cart.remove') }}" method="POST" class="d-inline">
                  @csrf
                  <input type="hidden" name="item_id" value="{{ $itemId }}">
                  <button type="submit" class="btn btn-link text-danger p-0 border-0" title="Remove" style="font-size: 0.75rem;">
                    <i class="bi bi-trash3"></i> Remove
                  </button>
                </form>
              </div>
            </div>

            <!-- Quantity Controls -->
            <div class="d-flex align-items-center justify-content-between mt-2 pt-1">
              <span class="text-muted small" style="font-size: 0.75rem;">Qty: {{ $item['quantity'] }}</span>
              <div class="d-flex align-items-center gap-2">
                <form action="{{ route('cart.update') }}" method="POST" class="d-inline">
                  @csrf
                  <input type="hidden" name="item_id" value="{{ $itemId }}">
                  <input type="hidden" name="quantity" value="{{ max(1, $item['quantity'] - 1) }}">
                  <button type="submit" class="btn btn-sm btn-outline-dark rounded-circle" style="width: 26px; height: 26px; padding: 0; line-height: 24px;" {{ $item['quantity'] <= 1 ? 'disabled' : '' }}>
                    <i class="bi bi-dash"></i>
                  </button>
                </form>

                <span class="fw-bold small px-1">{{ $item['quantity'] }}</span>

                <form action="{{ route('cart.update') }}" method="POST" class="d-inline">
                  @csrf
                  <input type="hidden" name="item_id" value="{{ $itemId }}">
                  <input type="hidden" name="quantity" value="{{ $item['quantity'] + 1 }}">
                  <button type="submit" class="btn btn-sm btn-outline-dark rounded-circle" style="width: 26px; height: 26px; padding: 0; line-height: 24px;">
                    <i class="bi bi-plus"></i>
                  </button>
                </form>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>

  <!-- Sidebar Footer (Calculations & Checkout CTA) -->
  @if (!empty($items))
    @php
      $sidebarSubtotal = (float) ($cartTotal ?? 0);
      $sidebarSetting = \App\Models\StoreSetting::current();
      $sidebarCalc = $sidebarSetting->calculateBreakdown($sidebarSubtotal);
    @endphp
    <div class="card-footer bg-light p-3 border-top">
      <div class="d-flex justify-content-between text-muted small mb-1">
        <span>Subtotal</span>
        <span>{{ \App\Helpers\Format::rupiah($sidebarSubtotal) }}</span>
      </div>
      @if ($sidebarSetting->tax_enabled && $sidebarCalc['tax_amount'] > 0)
        <div class="d-flex justify-content-between text-muted small mb-1">
          <span>{{ $sidebarSetting->tax_label }} ({{ $sidebarSetting->tax_rate }}%)</span>
          <span>{{ \App\Helpers\Format::rupiah($sidebarCalc['tax_amount']) }}</span>
        </div>
      @endif
      @if ($sidebarSetting->service_enabled && $sidebarCalc['service_amount'] > 0)
        <div class="d-flex justify-content-between text-muted small mb-2">
          <span>Service ({{ $sidebarSetting->service_rate }}%)</span>
          <span>{{ \App\Helpers\Format::rupiah($sidebarCalc['service_amount']) }}</span>
        </div>
      @elseif (!$sidebarSetting->tax_enabled && !$sidebarSetting->service_enabled)
        <div class="d-flex justify-content-between text-muted small mb-2">
          <span>Service &amp; Tax (Dine-in)</span>
          <span class="text-success fw-semibold">Free</span>
        </div>
      @endif
      <div class="d-flex justify-content-between fw-bold fs-6 text-d8-navy pt-2 border-top mb-3">
        <span>Total Amount</span>
        <span class="text-d8-caramel fs-5">{{ \App\Helpers\Format::rupiah($sidebarCalc['total']) }}</span>
      </div>

      <a href="{{ route('checkout') }}" class="btn btn-d8-navy w-100 py-3 rounded-pill fw-bold text-d8-cream shadow d-flex align-items-center justify-content-center gap-2">
        <span>PROCEED TO CHECKOUT</span>
        <i class="bi bi-arrow-right"></i>
      </a>
    </div>
  @endif

</aside>
