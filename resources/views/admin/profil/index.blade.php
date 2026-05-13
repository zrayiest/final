@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    <h1 class="mb-4">Profil Bank Sampah</h1>

    <div class="card mb-4">
        <div class="card-body">

            <form action="{{ route('profil.update', $profil) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">

                    {{-- LEFT FORM --}}
                    <div class="col-md-6">

                        <div class="mb-3">
                            <label class="form-label required">Nama Instansi</label>
                            <input type="text"
                                name="nama_instansi"
                                class="form-control"
                                value="{{ old('nama_instansi', $profil->nama_instansi) }}"
                                placeholder="Bank Sampah ..."
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label required">Alamat</label>
                            <textarea name="alamat"
                                class="form-control"
                                rows="3"
                                placeholder="Alamat lengkap ..."
                                required>{{ old('alamat', $profil->alamat) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label required">Kontak CS</label>
                            <input type="text"
                                name="kontak_cs"
                                class="form-control"
                                value="{{ old('kontak_cs', $profil->kontak_cs) }}"
                                placeholder="Nomor telepon ..."
                                required>
                        </div>

                    </div>

                    {{-- RIGHT MAP --}}
                    <div class="col-md-6">

                        <div class="mb-2">
                            <p><label class="form-label required">Latitude & Longitude Auto Detection</label></p>
                            <button type="button" id="gps-btn" class="btn btn-outline-primary btn-sm">
                                Ambil GPS
                            </button>

                            <button type="button" id="gps-again" class="btn btn-outline-secondary btn-sm">
                                Ulangi
                            </button>
                        </div>

                        <div id="gps-status" class="small text-muted mb-2">
                            Siap deteksi GPS
                        </div>

                        <div id="map"
                            class="border rounded mb-3"
                            style="height: 350px;"></div>

                        <div class="row">

                            <div class="col-md-6">
                                <label class="form-label">Latitude</label>
                                <input type="text" id="latitude" name="latitude_depot" class="form-control"
                                    readonly value="{{ old('latitude_depot', $profil->latitude_depot ?? '') }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Longitude</label>
                                <input type="text" id="longitude" name="longitude_depot" class="form-control"
                                    readonly value="{{ old('longitude_depot', $profil->longitude_depot ?? '') }}">
                            </div>

                        </div>

                    </div>

                </div>

                <div class="mt-4">
                    <button type="submit" id="submit-btn" class="btn btn-primary w-100">
                        Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
    #map {
        border-radius: 0.375rem !important;
        height: 350px;
    }

    .leaflet-container {
        border-radius: 0.375rem !important;
    }

    .fw-mono {
        font-family: 'Courier New', monospace;
    }
</style>
@endpush

@push('script')
<script>
    class SimpleProfilMap {
        constructor() {
            this.map = null;
            this.marker = null;
            this.init();
        }

        init() {
            this.preventFormEnter(); // ✅ ANTI ENTER
            this.loadMap();
            this.bindEvents();
        }

        // 🔥 GLOBAL ENTER PREVENTION
        preventFormEnter() {
            document.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    const isButton = e.target.tagName === 'BUTTON' && e.target.type === 'submit';
                    const isTextarea = e.target.tagName === 'TEXTAREA';

                    if (!isButton && !isTextarea) {
                        e.preventDefault();
                        e.stopPropagation();
                        return false;
                    }
                }
            });
        }

        loadMap() {
            const lat = parseFloat(document.getElementById('latitude').value) || -7.2575;
            const lng = parseFloat(document.getElementById('longitude').value) || 112.7521;

            this.map = L.map('map').setView([lat, lng], 16);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap'
            }).addTo(this.map);

            this.marker = L.marker([lat, lng], {
                    draggable: true
                })
                .bindPopup('Drag untuk ubah lokasi')
                .addTo(this.map);

            this.updateInputs({
                lat,
                lng
            });
            this.updateStatus('Siap deteksi GPS', 'info');
        }

        bindEvents() {

            const gpsBtn = document.getElementById('gps-btn');
            const gpsAgain = document.getElementById('gps-again');

            if (gpsBtn) gpsBtn.addEventListener('click', () => this.getGPS());
            if (gpsAgain) gpsAgain.addEventListener('click', () => this.getGPS());

            this.map.on('click', (e) => {
                this.marker.setLatLng(e.latlng);
                this.map.setView(e.latlng, 18);
                this.updateInputs(e.latlng);
            });

            this.marker.on('dragend', () => {
                this.updateInputs(this.marker.getLatLng());
            });
        }

        // 🚀 GPS DETECTION - CORE FEATURE
        getGPS() {
            const statusEl = document.getElementById('gps-status');

            if (!navigator.geolocation) {
                this.showToast('Browser tidak support GPS', 'danger');
                return;
            }

            this.updateStatus('🔄 Mendeteksi GPS...', 'warning');

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const latlng = {
                        lat: position.coords.latitude,
                        lng: position.coords.longitude
                    };

                    this.marker.setLatLng(latlng);
                    this.map.flyTo(latlng, 18);
                    this.updateInputs(latlng);

                    this.updateStatus('✅ GPS berhasil! Akurasi: ' + Math.round(position.coords.accuracy) + 'm', 'success');
                    this.showToast('📱 GPS terkunci!', 'success');
                },
                (error) => {
                    let message = 'GPS gagal';
                    switch (error.code) {
                        case error.PERMISSION_DENIED:
                            message = 'GPS ditolak';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            message = 'Lokasi tidak tersedia';
                            break;
                        case error.TIMEOUT:
                            message = 'GPS timeout';
                            break;
                    }
                    this.updateStatus(message, 'danger');
                    this.showToast(message, 'warning');
                }, {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 60000
                }
            );
        }

        updateInputs({
            lat,
            lng
        }) {
            document.getElementById('latitude').value = lat.toFixed(8);
            document.getElementById('longitude').value = lng.toFixed(8);
        }

        updateStatus(message, type) {
            const el = document.getElementById('gps-status');
            const icons = {
                success: 'bi-check-circle-fill text-success',
                warning: 'bi-clock-fill text-warning',
                info: 'bi-info-circle-fill text-info',
                danger: 'bi-x-circle-fill text-danger'
            };

            el.innerHTML = `<i class="${icons[type] || 'bi-info-circle-fill text-muted'} me-2"></i> ${message}`;
            el.className = `small ${type}`;
        }

        showToast(message, type = 'info') {
            const toast = document.createElement('div');
            toast.className = `alert alert-${type} border-0 shadow-sm position-fixed fade show`;
            toast.style.cssText = 'top: 1.5rem; right: 1.5rem; z-index: 9999; min-width: 300px;';

            toast.innerHTML = `<i class="bi bi-${type === 'success' ? 'check-circle-fill' : 'info-circle-fill'} me-2"></i>${message}`;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }
    }

    // 🚀 AUTO INIT
    document.addEventListener('DOMContentLoaded', () => {
        new SimpleProfilMap();

        // Form submit
        document.getElementById('profil-form').addEventListener('submit', function() {
            const btn = document.getElementById('submit-btn');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
        });
    });
</script>
@endpush