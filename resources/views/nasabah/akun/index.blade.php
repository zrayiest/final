@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">
            {{-- HEADER --}}
            <div class="mb-4 text-center">

                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3"
                    style="width:90px; height:90px; font-size:32px;">

                    {{ strtoupper(substr($nasabah->name, 0, 1)) }}

                </div>

                <h3 class="fw-bold mb-1">
                    {{ $nasabah->name }}
                </h3>

                <p class="text-muted mb-0">
                    {{ $nasabah->role == '1' ? 'Nasabah Bank Sampah Digital' : 'Admin Bank Sampah Digital' }}
                </p>

            </div>

            {{-- IDENTITAS --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-semibold">
                        Informasi Akun
                    </h5>
                </div>

                <div class="card-body">

                    <div class="row g-4">

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">
                                Nama
                            </small>

                            <div class="fw-semibold">
                                {{ $nasabah->name }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">
                                Email
                            </small>

                            <div class="fw-semibold">
                                {{ $nasabah->email }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">
                                Nomor Telepon
                            </small>

                            <div class="fw-semibold">
                                {{ $nasabah->no_telp ?? 'Belum ditambahkan' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">
                                Kategori Nasabah
                            </small>

                            <div class="fw-semibold">
                                {{ $nasabah->kategori_nasabah === 1 ? 'Individu' : 'Instansi' ?? 'Belum ditambahkan' }}
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            {{-- KONTAK --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-semibold">
                        Informasi Pencairan / Rekening
                    </h5>
                </div>

                <div class="card-body">

                    <div class="row g-4">

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">
                                Metode Pencairan
                            </small>

                            <div class="fw-semibold">
                                {{ $nasabah->nama_bank ?? 'Belum ditambahkan' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">
                                Nomor Pencairan / Rekening
                            </small>

                            <div class="fw-semibold">
                                {{ $nasabah->no_rekening ?? 'Belum ditambahkan' }}
                            </div>
                        </div>

                        <div class="col-12">
                            <small class="text-muted d-block mb-1">
                                Nomor Buku Tabungan
                            </small>

                            <div class="fw-semibold">
                                {{ $nasabah->no_buku_tabungan ?? 'Belum ditambahkan' }}
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            {{-- MENU --}}
            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-semibold">
                        Pengaturan Akun
                    </h5>
                </div>

                <div class="card-body">

                    <div class="d-grid gap-3">

                        <a href=" {{ route('akun.edit', Auth::id()) }} "
                            class="btn btn-outline-primary text-center py-3">

                            Ubah Profil
                        </a>

                        <a href=" {{ route('alamat.index', Auth::id()) }} "
                            class="btn btn-outline-primary text-center py-3">

                            Alamat Penjemputan
                        </a>

                        <a href="#"
                            class="btn btn-outline-primary text-center py-3">

                            Ubah Kata Sandi
                        </a>
                    </div>

                </div>

            </div>

        </div>

    </div>
</div>
@endsection