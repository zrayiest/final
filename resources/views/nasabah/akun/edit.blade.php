@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Ubah Profil</h4>
                </div>

                <form action="{{ route('akun.update', $user->id) }}"
                    method="POST">

                    @csrf
                    @method('PUT')

                    <div class="card-body">

                        {{-- INFORMASI AKUN --}}
                        <div class="card mb-4 border-0 bg-light">

                            <div class="card-body">

                                <h5 class="mb-4">
                                    Informasi Akun
                                </h5>

                                <div class="mb-3">
                                    <label class="form-label required">
                                        Nama Lengkap
                                    </label>

                                    <input type="text"
                                        name="name"
                                        class="form-control @error('name') is-invalid @enderror "
                                        value="{{ old('name', $user->name) }}"
                                        required
                                        autofocus>

                                    @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">
                                        Email
                                    </label>

                                    <input type="email"
                                        class="form-control"
                                        value="{{ $user->email }}"
                                        readonly
                                        disabled>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label required">
                                        Nomor Telepon
                                    </label>

                                    <input type="text"
                                        name="no_telp"
                                        class="form-control @error('no_telp') is-invalid @enderror "
                                        value="{{ old('no_telp', $user->no_telp) }}"
                                        required>

                                    @error('no_telp')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="mb-0">
                                    <label class="form-label">
                                        Kategori Nasabah
                                    </label>

                                    <input type="text"
                                        class="form-control"
                                        value="{{ $user->kategori_nasabah === 1 ? 'Individu' : 'Instansi' }}"
                                        readonly
                                        disabled>
                                </div>

                            </div>

                        </div>

                        {{-- INFORMASI REKENING --}}
                        <div class="card border-0 bg-light">

                            <div class="card-body">

                                <h5 class="mb-4">
                                    Informasi Rekening
                                </h5>

                                <div class="mb-3">
                                    <label class="form-label required">
                                        Nama Bank
                                    </label>

                                    <input type="text"
                                        name="nama_bank"
                                        class="form-control @error('nama_bank') is-invalid @enderror"
                                        value="{{ old('nama_bank', $user->nama_bank) }}">

                                    @error('nama_bank')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label required">
                                        Nomor Rekening
                                    </label>

                                    <input type="text"
                                        name="no_rekening"
                                        class="form-control @error('no_rekening') is-invalid @enderror"
                                        value="{{ old('no_rekening', $user->no_rekening) }}">

                                    @error('no_rekening')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="mb-0">
                                    <label class="form-label">
                                        Nomor Buku Tabungan
                                    </label>

                                    <input type="text"
                                        class="form-control"
                                        value="{{ $user->no_buku_tabungan }}"
                                        readonly
                                        disabled>
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="card-footer bg-white">

                        <div class="d-flex justify-content-between">

                            <a href="{{ route('akun.index') }}"
                                class="btn btn-secondary">
                                Kembali
                            </a>

                            <button type="submit"
                                class="btn btn-primary">
                                Simpan Perubahan
                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>
@endsection