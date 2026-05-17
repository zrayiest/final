@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-7">

            <div class="card shadow-sm border-0">

                <div class="card-body p-4">

                    <div class="mb-4 text-center">

                        <h4 class="fw-bold">
                            Upload Foto Sampah
                        </h4>

                        <p class="text-muted mb-0">
                            Upload foto agar petugas dapat memperkirakan kondisi sampah
                        </p>

                    </div>

                    <form action="{{ route('penjemputan.store.foto') }}"
                        method="POST"
                        enctype="multipart/form-data">

                        @csrf

                        <div class="mb-4">

                            <label class="form-label fw-semibold">
                                Foto Sampah
                            </label>

                            <input type="file"
                                name="foto_sampah"
                                class="form-control @error('foto_sampah') is-invalid @enderror"
                                accept="image/*">

                            @error('foto_sampah')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror

                            <small class="text-muted">
                                JPG, PNG, maksimal 2MB
                            </small>

                        </div>

                        <div class="d-flex justify-content-between">

                            <a href="{{ route('penjemputan.sampah') }}"
                                class="btn btn-outline-secondary">

                                Kembali
                            </a>

                            <button type="submit"
                                class="btn btn-primary px-4">

                                Lanjut
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection