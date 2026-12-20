@extends('backend.layouts.app')

@section('content')
    <div style="max-width: 640px;">
        <form action="{{ route('backend.laporan.cetakorder', [], false) }}" method="POST" target="_blank" class="panel" novalidate>
            @csrf
            <span class="eyebrow-label">Modul Laporan Pesanan</span>
            <h2 style="font-size: 1.35rem; margin-bottom: 10px;">Cetak Laporan Pesanan &amp; Pendapatan</h2>
            <p class="muted-text" style="margin-bottom: 20px;">
                Pilih rentang tanggal pesanan yang ingin dicetak. Halaman cetak akan terbuka pada tab baru.
            </p>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="tanggal_awal" class="form-label">Tanggal Awal</label>
                    <input type="date"
                           id="tanggal_awal"
                           name="tanggal_awal"
                           class="form-control @error('tanggal_awal') is-invalid @enderror"
                           value="{{ old('tanggal_awal', '2025-01-01') }}"
                           required>
                    @error('tanggal_awal')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="tanggal_akhir" class="form-label">Tanggal Akhir</label>
                    <input type="date"
                           id="tanggal_akhir"
                           name="tanggal_akhir"
                           class="form-control @error('tanggal_akhir') is-invalid @enderror"
                           value="{{ old('tanggal_akhir', now()->toDateString()) }}"
                           required>
                    @error('tanggal_akhir')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Cetak Laporan Pesanan</button>
        </form>
    </div>
@endsection
