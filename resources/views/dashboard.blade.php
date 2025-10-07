@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold text-primary mb-1">
            <svg xmlns="http://www.w3.org/2000/svg"  width="36" height="36" fill="currentColor"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
            </svg>
        Dashboard
        </h1>
    </div>


    <div class="row">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card text-white bg-primary shadow d-flex justify-content-center align-items-center">

                <div class="card-body text-center">
                    <div class="fw-bold text-uppercase mb-2">
                        <i class="bi bi-people-fill me-2"></i>Total Semua Peminjam
                    </div>
                    <div class="fw-bolder" style="font-size: 6rem;">
                        {{ $totalPeminjam }}
                    </div>
                </div>
            </div>
        </div>


        {{-- PEMINJAM PER KOTA --}}
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 fw-bold text-primary text-uppercase">
                        <i class="bi bi-geo-alt-fill me-2"></i>Peminjam per Kota
                    </h6>
                </div>
                <div class="card-body">
                    @if ($peminjamPerKota->isEmpty())
                        <div class="text-center text-muted mt-3">
                            <p>Belum ada data peminjam.</p>
                        </div>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach ($peminjamPerKota as $kota => $jumlah)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    {{ $kota }}
                                    <span class="badge bg-primary rounded-pill">{{ $jumlah }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>

        {{-- RIWAYAT TERAKHIR --}}
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 fw-bold text-primary text-uppercase">
                        <i class="bi bi-clock-history me-2"></i>5 Peminjam Terakhir
                    </h6>
                </div>
                <div class="card-body">
                    @if ($riwayatTerakhir->isEmpty())
                        <div class="text-center text-muted mt-3">
                            <p>Belum ada riwayat peminjam.</p>
                        </div>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach ($riwayatTerakhir as $p)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-bold">{{ $p->nama }}</div>
                                        <small class="text-muted">{{ $p->kota }}</small>
                                    </div>
                                    <small
                                        class="text-muted">{{ \Carbon\Carbon::parse($p->tanggal_peminjaman)->diffForHumans() }}</small>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@endpush
