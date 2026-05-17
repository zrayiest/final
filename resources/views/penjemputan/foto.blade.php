@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-10">

            <div class="card shadow">

                <div class="card-body p-4">
                    <div class="card-header bg-primary text-white py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-1">Penjemputan Sampah</h5>
                                <small>Tahap 3 dari 5 • Foto Sampah</small>
                            </div>

                            <span class="badge bg-light text-primary">
                                Step 3
                            </span>
                        </div>
                    </div>
                    <br><br>
                    <div class="mb-4 text-center ">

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

                            <label class="form-label fw-semibold required">
                                Foto Sampah
                            </label>

                            <div class="row g-3">

                                @for($i = 0; $i < 3; $i++)

                                    <div class="col-md-4">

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

                                    <div class="preview-image mt-2"></div>

                            </div>

                            @endfor

                        </div>

                        @error('foto_sampah')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror

                        <small class="text-muted">
                            Upload 1 - 3 foto • JPG/PNG • Maksimal 2MB per foto
                        </small>

                </div>


                <div class="d-flex gap-3 justify-content-center">
                    <a href="{{ route('penjemputan.sampah') }}"
                        class="btn btn-outline-secondary">

                        Ubah Data Sampah
                    </a>

                    <button type="submit"
                        class="btn btn-primary px-4">

                        Pilih Armada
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

                    <div class="card border-0 shadow-sm overflow-hidden position-relative">

                        <img 
                            src="${e.target.result}"
                            class="w-100"
                            style="height:220px; object-fit:cover;">

                        <button
                            type="button"
                            class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2 remove-photo">

                            <i class="fas fa-times"></i>

                        </button>

                        <div class="p-2 small text-muted text-truncate">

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