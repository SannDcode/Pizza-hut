@extends('backend.layouts.app')

@section('content')
    <div style="max-width: 640px;">
        <form action="{{ route('backend.laporan.cetakmenu', [], false) }}" method="POST" target="_blank" class="panel" novalidate>
            @csrf
            <span class="eyebrow-label">Modul Laporan Menu</span>
            <h2 style="font-size: 1.35rem; margin-bottom: 10px;">Cetak Laporan Data Menu Restoran</h2>
            <p class="muted-text" style="margin-bottom: 20px;">
                Saring item menu berdasarkan tanggal pembuatan lalu cetak sebagai arsip data master restoran.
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

            <button type="submit" class="btn btn-primary">Cetak Laporan Menu</button>
        </form>
    </div>
@endsection
