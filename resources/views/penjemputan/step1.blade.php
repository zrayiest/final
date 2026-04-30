@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Penjemputan Sampah</h4>
                    <small>Tahap 1/5: Alamat & Waktu</small>
                </div>
                <div class="card-body">
                    {{-- Card Alamat --}}
                    <div class="card mb-4 border-primary">
                        <div class="card-header bg-light">
                            <h6 class="mb-0"><i class="fas fa-map-marker-alt"></i> Detail Penjemputan & Tujuan</h6>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-8">
                                    <h6>{{ auth()->user()->name }}</h6>
                                    <small class="text-muted">{{ auth()->user()->phone ?? 'Tidak ada nomor' }}</small>
                                </div>
                            </div>

                            {{-- Alamat tersimpan --}}
                            <div class="row mb-3">
                                @foreach($alamats as $alamat)
                                <div class="col-md-6 mb-2">
                                    <div class="card alamat-card {{ old('id_alamat') == $alamat->id ? 'border-primary shadow-sm' : '' }}">
                                        <div class="card-body p-3">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h6 class="mb-1">{{ $alamat->inisial }}</h6>
                                                    <p class="mb-1 small">{{ $alamat->detail_jalan }}</p>
                                                    <small class="text-muted">{{ $alamat->patokan }}</small>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="id_alamat"
                                                        id="alamat{{ $alamat->id }}" value="{{ $alamat->id }}"
                                                        {{ old('id_alamat') == $alamat->id ? 'checked' : '' }}>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            {{-- Tujuan --}}
                            <div class="alert alert-info">
                                <strong>Tujuan:</strong> {{ $profil->nama_instansi }}<br>
                                <small>{{ $profil->alamat }}</small>
                            </div>

                            {{-- Keterangan rumah --}}
                            <div class="mb-3">
                                <label class="form-label">Keterangan lokasi sampah</label>
                                <textarea class="form-control" name="posisi_sampah" rows="2"
                                    placeholder="Contoh: Di depan rumah, di garasi, dll">{{ old('posisi_sampah') }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Card Tanggal & Slot --}}
                    <div class="card">
                        <div class="card-header bg-light">
                            <h6 class="mb-0"><i class="fas fa-calendar"></i> Pilih Tanggal & Waktu</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach($jadwals as $tanggal => $sesis)
                                <div class="col-md-6 mb-3">
                                    <div class="card tanggal-card">
                                        <div class="card-header bg-light">
                                            <h6>{{ \Carbon\Carbon::parse($tanggal)->format('d M Y') }}</h6>
                                        </div>
                                        <div class="card-body">
                                            @foreach($sesis as $sesi)
                                            <div class="form-check mb-2">
                                                <input class="form-check-input slot-radio" type="radio"
                                                    name="id_slot" id="slot{{ $sesi->id }}" value="{{ $sesi->id }}"
                                                    data-kouta="{{ $sesi->kouta_slot }}" {{ old('id_slot') == $sesi->id ? 'checked' : '' }}
                                                    {{ $sesi->kouta_slot <= 0 ? 'disabled' : '' }}>
                                                <label class="form-check-label" for="slot{{ $sesi->id }}">
                                                    {{ \Carbon\Carbon::createFromFormat('H:i:s', $sesi->jam_buka)->format('H:i') }} -
                                                    {{ \Carbon\Carbon::createFromFormat('H:i:s', $sesi->jam_tutup)->format('H:i') }}
                                                    <span class="badge {{ $sesi->kouta_slot > 5 ? 'bg-success' : 'bg-warning' }} ms-2">
                                                        {{ $sesi->kouta_slot }} slot
                                                    </span>
                                                </label>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <div class="d-flex justify-content-between">
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" form="step1-form" class="btn btn-primary">Selanjutnya <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="step1-form" method="POST" action="{{ route('penjemputan.store.step1') }}">
    @csrf
</form>

<script>
    document.querySelectorAll('input[name="id_alamat"], input[name="id_slot"]').forEach(radio => {
        radio.addEventListener('change', function() {
            document.querySelectorAll('.alamat-card, .tanggal-card').forEach(card => {
                card.classList.remove('border-primary', 'shadow-sm');
            });
            this.closest('.card').classList.add('border-primary', 'shadow-sm');
        });
    });
</script>
@endsection