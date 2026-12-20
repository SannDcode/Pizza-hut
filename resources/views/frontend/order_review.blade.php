@extends('frontend.layouts.app')

@section('content')
    <section class="section-block" style="padding-top: 40px;">
        <div class="container">
            <div class="section-header" style="margin-bottom: 24px;">
                <div>
                    <span class="eyebrow-label">Tahap Akhir Pemesanan</span>
                    <h1>Detail Pengiriman &amp; Konfirmasi</h1>
                </div>
                <a href="{{ route('cart.index') }}" class="btn btn-outline">Kembali ke Keranjang</a>
            </div>

            <div class="two-col-layout">
                <form action="{{ route('orders.store', [], false) }}" method="POST" class="panel" novalidate>
                    @csrf
                    <h2 style="font-size: 1.35rem; margin-bottom: 18px;">Alamat &amp; Penerima</h2>

                    @foreach ($items as $item)
                        <input type="hidden" name="selected_items[]" value="{{ $item->id }}">
                    @endforeach
                    <input type="hidden" name="payment_mode" value="{{ $paymentMode }}">

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="firstName" class="form-label">Nama Depan</label>
                            <input type="text"
                                   id="firstName"
                                   name="firstName"
                                   class="form-control @error('firstName') is-invalid @enderror"
                                   value="{{ old('firstName', $user->firstName) }}"
                                   required>
                            @error('firstName')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="lastName" class="form-label">Nama Belakang</label>
                            <input type="text"
                                   id="lastName"
                                   name="lastName"
                                   class="form-control @error('lastName') is-invalid @enderror"
                                   value="{{ old('lastName', $user->lastName) }}"
                                   required>
                            @error('lastName')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="email" class="form-label">Email Akun</label>
                            <input type="email"
                                   id="email"
                                   class="form-control"
                                   value="{{ $user->email }}"
                                   readonly>
                        </div>

                        <div class="form-group">
                            <label for="contact" class="form-label">Nomor Telepon Aktif</label>
                            <input type="tel"
                                   id="contact"
                                   name="contact"
                                   class="form-control @error('contact') is-invalid @enderror"
                                   value="{{ old('contact', $user->contact) }}"
                                   required>
                            @error('contact')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="address" class="form-label">Alamat Lengkap Pengantaran</label>
                        <textarea id="address"
                                  name="address"
                                  class="form-control @error('address') is-invalid @enderror"
                                  placeholder="Jalan, nomor rumah, RT/RW, patokan lokasi"
                                  required>{{ old('address') }}</textarea>
                        @error('address')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="order_note" class="form-label">Catatan Pesanan (Opsional)</label>
                        <input type="text"
                               id="order_note"
                               name="order_note"
                               class="form-control @error('order_note') is-invalid @enderror"
                               value="{{ old('order_note') }}"
                               placeholder="Contoh: ekstra saus sambal atau tanpa paprika">
                        @error('order_note')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-brand btn-block">Buat Pesanan Sekarang</button>
                </form>

                <aside class="panel" aria-label="Ringkasan item pesanan">
                    <h2 style="font-size: 1.35rem; margin-bottom: 16px;">Item yang Dipesan</h2>

                    <div style="display: flex; flex-direction: column; gap: 14px; margin-bottom: 18px;">
                        @foreach ($items as $item)
                            <div style="display: flex; align-items: center; gap: 12px; padding-bottom: 12px; border-bottom: 1px solid var(--border-subtle);">
                                <img src="{{ asset('storage/img-menu/' . rawurlencode($item->image)) }}"
                                     alt="{{ $item->itemName }}"
                                     width="60"
                                     height="48"
                                     style="width: 60px; height: 48px; object-fit: cover; border-radius: var(--radius-sm); flex-shrink: 0;">
                                <div style="flex: 1; min-width: 0;">
                                    <div style="font-weight: 600; font-size: 0.94rem;">{{ $item->itemName }}</div>
                                    <div class="muted-text" style="font-size: 0.84rem;">
                                        {{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}
                                    </div>
                                </div>
                                <div style="font-weight: 600; white-space: nowrap;">
                                    Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="summary-row">
                        <span class="muted-text">Metode Pembayaran</span>
                        <span>{{ $paymentMode }}</span>
                    </div>
                    <div class="summary-row">
                        <span class="muted-text">Subtotal</span>
                        <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row">
                        <span class="muted-text">Biaya Pengantaran</span>
                        <span>Rp {{ number_format($deliveryFee, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total Tagihan</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    @if ($paymentMode === 'QRIS')
                        <div style="margin-top: 18px;">
                            @include('frontend.partials.qris_box', [
                                'orderId' => null,
                                'amount' => $total,
                                'paymentStatus' => 'Pending',
                            ])
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </section>
@endsection
