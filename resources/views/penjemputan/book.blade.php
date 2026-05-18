@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            {{-- SUCCESS --}}
            <div class="text-center mb-5">

                <div
                    class="bg-success rounded-circle d-flex align-items-center justify-content-center mx-auto shadow"
                    style="width: 100px; height: 100px;">

                    <i class="fas fa-check text-white fa-3x"></i>

                </div>

                <h1 class="fw-bold text-success mt-4 mb-2">
                    Pesanan Berhasil Dibuat
                </h1>

                <p class="text-muted mb-0">
                    Penjemputan sampah berhasil dijadwalkan.
                </p>

            </div>

            {{-- CARD --}}
            <div class="card border-0 shadow-lg">

                {{-- HEADER --}}
                <div class="card-header bg-success text-white py-4">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                        <div>

                            <h4 class="mb-1">
                                Kode Pesanan
                            </h4>

                            <small>
                                Simpan kode ini untuk tracking pesanan
                            </small>

                        </div>

                        <div class="text-end">

                            <h2 class="fw-bold mb-0">
                                {{ $pesanan->kode_unik }}
                            </h2>

                        </div>

                    </div>

                </div>

                {{-- BODY --}}
                <div class="card-body p-4">

                    {{-- STATUS --}}
                    <div class="alert alert-warning border-0 mb-4">

                        <div class="d-flex align-items-center">

                            <i class="fas fa-clock me-3 fs-4"></i>

                            <div>

                                <strong>
                                    Menunggu Validasi Admin
                                </strong>

                                <div class="small">
                                    Pesanan akan segera diproses oleh petugas.
                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- DETAIL --}}
                    <div class="row g-4">

                        {{-- JADWAL --}}
                        <div class="col-md-6">

                            <div class="card border-0 bg-light h-100">

                                <div class="card-body">

                                    <h6 class="text-muted mb-3">
                                        Jadwal Penjemputan
                                    </h6>

                                    <h5 class="mb-2">

                                        {{
                                            \Carbon\Carbon::parse(
                                                $pesanan->jadwalHarian->tanggal
                                            )->format('d M Y')
                                        }}

                                    </h5>

                                    <span class="badge bg-primary">

                                        {{
                                            \Carbon\Carbon::parse(
                                                $pesanan->jadwalHarian->sesi->jam_buka
                                            )->format('H:i')
                                        }}

                                        -

                                        {{
                                            \Carbon\Carbon::parse(
                                                $pesanan->jadwalHarian->sesi->jam_tutup
                                            )->format('H:i')
                                        }}

                                    </span>

                                </div>

                            </div>

                        </div>

                        {{-- ALAMAT --}}
                        <div class="col-md-6">

                            <div class="card border-0 bg-light h-100">

                                <div class="card-body">

                                    <h6 class="text-muted mb-3">
                                        Lokasi Penjemputan
                                    </h6>

                                    <h6 class="mb-1">
                                        {{ $pesanan->alamat->inisial }}
                                    </h6>

                                    <p class="small text-muted mb-0">
                                        {{ $pesanan->alamat->detail_jalan }}
                                    </p>

                                </div>

                            </div>

                        </div>

                        {{-- LAYANAN --}}
                        <div class="col-md-4">

                            <div class="border rounded p-3 h-100">

                                <small class="text-muted d-block mb-1">
                                    Tipe Layanan
                                </small>

                                <strong>
                                    {{
                                        $pesanan->tipe_layanan == 1
                                            ? 'Penjemputan'
                                            : 'Setor Mandiri'
                                    }}
                                </strong>

                            </div>

                        </div>

                        {{-- PENCAIRAN --}}
                        <div class="col-md-4">

                            <div class="border rounded p-3 h-100">

                                <small class="text-muted d-block mb-1">
                                    Metode Pencairan
                                </small>

                                <strong>
                                    {{ ucfirst($pesanan->metode_pencairan) }}
                                </strong>

                            </div>

                        </div>

                        {{-- ONGKOS --}}
                        <div class="col-md-4">

                            <div class="border rounded p-3 h-100">

                                <small class="text-muted d-block mb-1">
                                    Ongkos Jemput
                                </small>

                                <strong class="text-success">

                                    Rp {{
                                        number_format(
                                            $pesanan->ongkos_jemput,
                                            0,
                                            ',',
                                            '.'
                                        )
                                    }}

                                </strong>

                            </div>

                        </div>

                    </div>

                    {{-- PETUNJUK --}}
                    <div class="mt-5">

                        <h6 class="mb-3">
                            Petunjuk
                        </h6>

                        <ul class="small text-muted mb-0">

                            <li>
                                Siapkan sampah sesuai kategori yang dipilih.
                            </li>

                            <li>
                                Pastikan lokasi sampah mudah dijangkau petugas.
                            </li>

                            <li>
                                Simpan kode pesanan untuk tracking.
                            </li>

                            <li>
                                Petugas akan datang sesuai jadwal.
                            </li>

                        </ul>

                    </div>

                </div>

                {{-- FOOTER --}}
                <div class="card-footer bg-white border-0 p-4">

                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">

                        <a
                            href="{{ route('penjemputan.jadwal') }}"
                            class="btn btn-outline-secondary">

                            <i class="fas fa-plus me-2"></i>
                            Buat Pesanan Lagi

                        </a>

                        <a
                            href="{{ route('pesanan.saya') }}"
                            class="btn btn-success">

                            <i class="fas fa-box me-2"></i>
                            Lihat Pesanan Saya

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection