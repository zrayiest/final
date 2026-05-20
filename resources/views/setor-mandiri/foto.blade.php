@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-10">

            <div class="card border-0 shadow-lg overflow-hidden">

                {{-- HEADER --}}
                <div class="bg-warning text-dark py-4 px-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <h4 class="fw-bold mb-1">
                                Setor Mandiri
                            </h4>

                            <small>
                                Tahap 3 dari 4 • Foto Sampah
                            </small>

                        </div>

                        <span class="badge bg-dark text-warning px-3 py-2">
                            Step 4
                        </span>

                    </div>

                </div>

                {{-- BODY --}}
                <div class="card-body p-4 p-lg-5">

                    <div class="text-center mb-5">

                        <div class="bg-warning bg-opacity-25 rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-sm"
                            style="width:80px; height:80px;">

                            <i class="fas fa-camera text-warning fs-2"></i>

                        </div>

                        <h4 class="fw-bold mb-2">
                            Upload Foto Sampah
                        </h4>

                        <p class="text-muted mb-0">
                            Upload foto agar petugas dapat memperkirakan kondisi sampah
                        </p>

                    </div>

                    <form action="{{ route('setor.mandiri.foto.store') }}"
                        method="POST"
                        enctype="multipart/form-data">

                        @csrf

                        <div class="mb-4">

                            <label class="form-label fw-semibold required">
                                Foto Sampah
                            </label>

                            <div class="row g-4">

                                @for($i = 0; $i < 3; $i++)

                                    <div class="col-md-4">

                                    <div class="card border-0 shadow-sm rounded-4 h-100">

                                        <div class="card-body">

                                            <label class="form-label fw-semibold">

                                                Foto {{ $i + 1 }}

                                                @if($i == 0)
                                                <span class="text-danger">*</span>
                                                @endif

                                            </label>

                                            <input type="file"
                                                name="foto_sampah[]"
                                                class="form-control foto-input"
                                                accept="image/*"
                                                capture="environment">

                                            <div class="preview-image mt-3"></div>

                                        </div>

                                    </div>

                            </div>

                            @endfor

                        </div>

                        @error('foto_sampah')

                        <div class="invalid-feedback d-block mt-2">
                            {{ $message }}
                        </div>

                        @enderror

                        <small class="text-muted d-block mt-3">
                            Upload 1 - 3 foto • JPG/PNG • Maksimal 2MB per foto
                        </small>

                </div>

                {{-- BUTTON --}}
                <div class="d-flex gap-3 justify-content-center mt-5">

                    <a href="{{ route('penjemputan.sampah') }}"
                        class="btn btn-outline-secondary rounded-pill px-4">

                        Ubah Data Sampah

                    </a>

                    <button type="submit"
                        class="btn btn-warning rounded-pill px-5 shadow">

                        Review
                        <i class="fas fa-arrow-right ms-2"></i>

                    </button>

                </div>

                </form>

            </div>

        </div>

    </div>

</div>

</div>

@endsection

@push('script')
<script>
    document.querySelectorAll('.foto-input').forEach(input => {

        input.addEventListener('change', function() {

            const file = this.files[0];

            const previewContainer =
                this.closest('.col-md-4')
                .querySelector('.preview-image');

            previewContainer.innerHTML = '';

            if (!file) return;

            if (!file.type.startsWith('image/')) {
                return;
            }

            const reader = new FileReader();

            reader.onload = function(e) {

                previewContainer.innerHTML = `

                    <div class="card border-0 shadow-sm overflow-hidden rounded-4 position-relative">

                        <img 
                            src="${e.target.result}"
                            class="w-100"
                            style="height:220px; object-fit:cover;">

                        <button
                            type="button"
                            class="btn btn-danger btn-sm rounded-circle position-absolute top-0 end-0 m-2 remove-photo">

                            <i class="fas fa-times"></i>

                        </button>

                        <div class="p-3 small text-muted text-truncate">

                            ${file.name}

                        </div>

                    </div>
                `;

                previewContainer
                    .querySelector('.remove-photo')
                    .addEventListener('click', function() {

                        input.value = '';

                        previewContainer.innerHTML = '';
                    });
            };

            reader.readAsDataURL(file);
        });

    });
</script>
@endpush