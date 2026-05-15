@extends('layouts.app')

@section('content')
<div class="container py-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1 fw-semibold">Daftar Alamat</h4>
            <div class="text-muted small">
                {{ Auth::user()->name }}
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('akun.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>

            <a href="{{ route('alamat.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah
            </a>
        </div>
    </div>

    <!-- GRID -->
    <div class="row g-3">

        @foreach($alamats as $alamat)
        <div class="col-md-3">

            <!-- RADIO -->
            <input
                type="radio"
                class="btn-check"
                name="id_alamat"
                form="step1-form"
                id="alamat{{ $alamat->id }}"
                value="{{ $alamat->id }}"
                autocomplete="off"
                {{ old('id_alamat') == $alamat->id ? 'checked' : '' }}>

            <!-- CARD -->
            <label
                for="alamat{{ $alamat->id }}"
                class="card border-0 shadow-sm h-100 alamat-card">

                <div class="card-body p-3">

                    <div class="d-flex justify-content-between">

                        <div class="me-2">

                            <h6 class="fw-semibold mb-1">
                                {{ $alamat->inisial ?: 'Alamat' }}
                            </h6>

                            <div class="text-muted small mb-2">
                                <i class="bi bi-geo-alt me-1"></i>
                                {{ $alamat->detail_jalan ?: 'Alamat tidak tersedia' }}
                            </div>

                            <div class="small text-secondary">
                                <i class="bi bi-pin-map me-1"></i>
                                {{ $alamat->patokan ?: '-' }}
                            </div>

                        </div>

                        <div class="text-end">
                            <div class="d-flex flex-column align-items-end gap-2">
                                <!-- KEBAB MENU -->
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light border-0"
                                        type="button"
                                        data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>

                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">

                                        <li>
                                            <a class="dropdown-item" href="{{ route('alamat.edit', $alamat->id) }}">
                                                <i class="bi bi-pencil me-2"></i> Edit
                                            </a>
                                        </li>

                                        <li>
                                            <form action="{{ route('alamat.destroy', $alamat->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="dropdown-item text-danger"
                                                    onclick="return confirm('Yakin ingin hapus alamat ini?')">
                                                    <i class="bi bi-trash me-2"></i> Hapus
                                                </button>
                                            </form>
                                        </li>

                                    </ul>
                                </div>

                            </div>
                        </div>

                    </div>

                </div>

            </label>

        </div>
        @endforeach

    </div>
</div>
@endsection

@push('styles')
<style>
    .alamat-card {
        cursor: pointer;
        transition: all 0.2s ease;
        border-radius: 12px;
    }

    .alamat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }

    /* ketika radio dipilih */
    .btn-check:checked+.alamat-card {
        border: 2px solid #0d6efd;
        background: #f0f6ff;
        box-shadow: 0 10px 25px rgba(13, 110, 253, 0.15);
    }

    /* badge lebih smooth */
    .badge {
        font-weight: 500;
    }
</style>
@endpush