@extends('layouts.app')
@section('title', 'Pesanan Saya — Seoul Serenity')

@push('styles')
<style>
.order-status {
  display: inline-block;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
}

.status-pending { background: #ff980020; color: #ff9800; }
.status-processing { background: #2196f320; color: #2196f3; }
.status-confirmed { background: #4caf5020; color: #4caf50; }
.status-delivered { background: #00c85320; color: #00c853; }
.status-cancelled { background: #f4433620; color: #f44336; }

.order-card {
  background: var(--parchment);
  border-radius: 16px;
  margin-bottom: 20px;
  overflow: hidden;
  transition: transform 0.3s;
}

.order-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.order-header {
  padding: 20px;
  background: rgba(0,0,0,0.02);
  border-bottom: 1px solid rgba(0,0,0,0.05);
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 10px;
}

.order-body {
  padding: 20px;
}

.order-items {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.order-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 10px 0;
  border-bottom: 1px solid rgba(0,0,0,0.05);
}

.order-footer {
  padding: 20px;
  background: rgba(0,0,0,0.02);
  border-top: 1px solid rgba(0,0,0,0.05);
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 15px;
}

.tracking-progress {
  display: flex;
  justify-content: space-between;
  margin-top: 15px;
  position: relative;
}

.tracking-step {
  flex: 1;
  text-align: center;
  position: relative;
  z-index: 1;
}

.tracking-step .step-icon {
  width: 30px;
  height: 30px;
  background: #e0e0e0;
  border-radius: 50%;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 5px;
}

.tracking-step.active .step-icon {
  background: var(--gochujang);
  color: white;
}

.tracking-step.completed .step-icon {
  background: #4caf50;
  color: white;
}

.step-label {
  font-size: 10px;
  color: var(--ash);
}

.action-group {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}

.btn-cancel {
  background: #ff9800;
  color: white;
  border: none;
  padding: 8px 16px;
  border-radius: 30px;
  font-size: 12px;
  font-weight: 600;
  cursor: pointer;
}

.btn-pay {
  background: #4caf50;
  color: white;
  border: none;
  padding: 8px 16px;
  border-radius: 30px;
  font-size: 12px;
  font-weight: 600;
  cursor: pointer;
}

.btn-order-again {
  background: var(--gochujang);
  color: white;
  border: none;
  padding: 8px 16px;
  border-radius: 30px;
  font-size: 12px;
  font-weight: 600;
  cursor: pointer;
  text-decoration: none;
}

.btn-delete {
  background: #f44336;
  color: white;
  border: none;
  padding: 8px 16px;
  border-radius: 30px;
  font-size: 12px;
  font-weight: 600;
  cursor: pointer;
}

@media (max-width: 768px) {
  .order-header {
    flex-direction: column;
    align-items: flex-start;
  }
  
  .order-footer {
    flex-direction: column;
    align-items: stretch;
  }
  
  .action-group {
    justify-content: center;
  }
}
</style>
@endpush

@section('content')
<div style="max-width: 1000px; margin: 0 auto; padding: 40px 20px;">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px;">
    <h2 style="font-family: var(--font-display);">📋 Pesanan Saya</h2>
    <a href="{{ route('customer.menu') }}" class="btn-red" style="padding: 10px 20px; font-size: 14px;">+ Pesan Lagi</a>
  </div>
  
  @if(isset($orders) && $orders->count() > 0)
    @foreach($orders as $order)
    <div class="order-card">
      <div class="order-header">
        <div>
          <div style="font-weight: 700; font-size: 16px;">{{ $order->order_number }}</div>
          <div style="font-size: 12px; color: var(--ash); margin-top: 4px;">
            {{ $order->created_at->format('d F Y H:i') }}
          </div>
        </div>
        <div>
          @php
            $statusClass = '';
            $statusText = '';
            switch($order->status) {
              case 'pending': $statusClass = 'status-pending'; $statusText = 'Menunggu Pembayaran'; break;
              case 'process': $statusClass = 'status-processing'; $statusText = 'Diproses'; break;
              case 'ready': $statusClass = 'status-confirmed'; $statusText = 'Siap'; break;
              case 'done': $statusClass = 'status-delivered'; $statusText = 'Selesai'; break;
              case 'cancelled': $statusClass = 'status-cancelled'; $statusText = 'Dibatalkan'; break;
              default: $statusClass = 'status-pending'; $statusText = 'Menunggu'; break;
            }
          @endphp
          <span class="order-status {{ $statusClass }}">{{ $statusText }}</span>
        </div>
      </div>
      
      <div class="order-body">
        <div class="order-items">
          @foreach($order->items as $item)
          <div class="order-item">
            <div style="display: flex; gap: 12px; align-items: center;">
              <div style="font-size: 28px;">{{ $item->menu_emoji ?? '🍽️' }}</div>
              <div>
                <div style="font-weight: 600;">{{ $item->menu_name }}</div>
                <div style="font-size: 12px; color: var(--ash);">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</div>
              </div>
            </div>
            <div style="font-weight: 600;">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</div>
          </div>
          @endforeach
        </div>
        
        <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid rgba(0,0,0,0.05);">
          <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
            <span>Subtotal</span>
            <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
          </div>
          <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
            <span>Pajak (10%)</span>
            <span>Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
          </div>
          <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
            <span>Pengiriman</span>
            <span>Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</span>
          </div>
          <div style="display: flex; justify-content: space-between; font-size: 18px; font-weight: 700; margin-top: 10px; padding-top: 10px; border-top: 1px solid rgba(0,0,0,0.1);">
            <span>Total</span>
            <span style="color: var(--gochujang);">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
          </div>
        </div>
        
        <div style="margin-top: 15px; background: #f9f9f9; padding: 12px; border-radius: 8px;">
          <div style="font-size: 12px; color: var(--ash); display: flex; gap: 20px; flex-wrap: wrap;">
            <div>📞 {{ $order->customer_phone }}</div>
            <div>📍 {{ $order->customer_address }}</div>
          </div>
          @if($order->notes)
          <div style="font-size: 12px; color: var(--ash); margin-top: 8px;">📝 Catatan: {{ $order->notes }}</div>
          @endif
          <div style="font-size: 12px; color: var(--ash); margin-top: 8px;">
            💳 @switch($order->payment_method)
              @case('qris') QRIS @break
              @case('cod') COD (Cash on Delivery) @break
              @case('transfer_bca') Transfer Bank BCA @break
              @case('transfer_mandiri') Transfer Bank Mandiri @break
              @default {{ $order->payment_method }}
            @endswitch
          </div>
        </div>
      </div>
      
      <div class="order-footer">
        <div>
          @if($order->status == 'processing')
            ⏳ Pesanan sedang diproses
          @elseif($order->status == 'pending')
            💳 Menunggu pembayaran
          @elseif($order->status == 'confirmed')
            👨‍🍳 Sedang dimasak
          @elseif($order->status == 'delivered')
            ✅ Pesanan selesai • Terima kasih!
          @elseif($order->status == 'cancelled')
            ❌ Pesanan telah dibatalkan
          @endif
        </div>
        <div class="action-group">
          @if($order->status == 'pending')
            <button class="btn-cancel" onclick="cancelOrder('{{ $order->order_number }}')">❌ Batalkan</button>
            <button class="btn-pay" onclick="payNow('{{ $order->order_number }}')">💳 Bayar</button>
          @endif
          @if($order->status == 'delivered' || $order->status == 'cancelled')
            <button class="btn-order-again" onclick="orderAgain('{{ $order->order_number }}')">🔄 Pesan Lagi</button>
          @endif
          <button class="btn-delete" onclick="showDeleteModal('{{ $order->order_number }}')">🗑️ Hapus</button>
        </div>
      </div>
    </div>
    @endforeach
  @else
    <div style="text-align: center; padding: 60px; background: var(--parchment); border-radius: 20px;">
      <div style="font-size: 64px; margin-bottom: 20px;">📭</div>
      <h3>Belum ada pesanan</h3>
      <p style="margin-top: 10px;">Mulai pesan menu favorit Anda sekarang!</p>
      <a href="{{ route('customer.menu') }}" class="btn-red" style="display: inline-block; margin-top: 20px;">Lihat Menu</a>
    </div>
  @endif
</div>

<!-- Modal Konfirmasi Hapus -->
<div id="deleteModal" class="modal-overlay" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.7);z-index:1000;justify-content:center;align-items:center;">
  <div style="background:white;border-radius:20px;max-width:400px;width:90%;padding:30px;text-align:center;">
    <h3>🗑️ Hapus Pesanan</h3>
    <p>Apakah Anda yakin ingin menghapus pesanan ini?<br>Tindakan ini tidak dapat dibatalkan.</p>
    <div style="display:flex;gap:12px;justify-content:center;">
      <button id="confirmDeleteBtn" style="background:#f44336;color:white;border:none;padding:10px 24px;border-radius:30px;cursor:pointer;">Ya, Hapus</button>
      <button id="cancelDeleteBtn" style="background:#e0e0e0;color:#333;border:none;padding:10px 24px;border-radius:30px;cursor:pointer;">Batal</button>
    </div>
  </div>
</div>

@push('scripts')
<script>
let orderToDelete = null;

function cancelOrder(orderNumber) {
  if (confirm('Yakin ingin membatalkan pesanan ini?')) {
    fetch('/order/cancel/' + orderNumber, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('Pesanan telah dibatalkan');
        location.reload();
      }
    });
  }
}

function payNow(orderNumber) {
  window.location.href = '/customer/checkout?order=' + orderNumber;
}

function orderAgain(orderNumber) {
  fetch('/order/again/' + orderNumber, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': '{{ csrf_token() }}'
    }
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      window.location.href = '/customer/checkout';
    }
  });
}

function showDeleteModal(orderNumber) {
  orderToDelete = orderNumber;
  document.getElementById('deleteModal').style.display = 'flex';
}

function closeDeleteModal() {
  document.getElementById('deleteModal').style.display = 'none';
  orderToDelete = null;
}

document.getElementById('confirmDeleteBtn')?.addEventListener('click', function() {
  if (orderToDelete) {
    fetch('/order/delete/' + orderToDelete, {
      method: 'DELETE',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('Pesanan berhasil dihapus');
        location.reload();
      }
    });
    closeDeleteModal();
  }
});

document.getElementById('cancelDeleteBtn')?.addEventListener('click', closeDeleteModal);
</script>
@endpush
@endsection