@extends('layouts.app')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-semibold">Edit Alamat</h5>
                </div>

                <div class="card-body p-4">

                    <form action="{{ route('alamat.update', $alamat->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="id_user" value="{{ Auth::id() }}">

                        <!-- INISIAL -->
                        <div class="mb-3">
                            <label class="form-label fw-medium required">Inisial Alamat</label>
                            <input type="text"
                                class="form-control"
                                id="inisial"
                                name="inisial"
                                placeholder="Contoh: Rumah, Kantor, dll."
                                value="{{ old('inisial', $alamat->inisial) }}"
                                autofocus>
                        </div>

                        <!-- GPS SECTION -->
                        <div class="mb-3 p-3 border rounded-3 bg-light">

                            <div class="d-flex gap-2 mb-2">
                                <button type="button" id="gps-btn" class="btn btn-primary btn-sm">
                                    Ambil GPS
                                </button>

                                <button type="button" id="gps-again" class="btn btn-outline-secondary btn-sm">
                                    Ulangi
                                </button>
                            </div>

                            <div id="gps-status" class="small text-muted mb-2">
                                Siap deteksi GPS
                            </div>

                            <div id="map" class="rounded-3 border" style="height: 320px;"></div>
                        </div>

                        <!-- DETAIL JALAN -->
                        <div class="mb-3">
                            <label class="form-label fw-medium required">Detail Jalan</label>
                            <input type="text"
                                class="form-control"
                                id="detail_jalan"
                                name="detail_jalan"
                                placeholder="Alamat lengkap"
                                value="{{ old('detail_jalan', $alamat->detail_jalan) }}">
                        </div>

                        <!-- LAT LNG -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Latitude</label>
                                <input type="text"
                                    class="form-control bg-light"
                                    id="latitude"
                                    name="latitude"
                                    value="{{ old('latitude', $alamat->latitude) }}"
                                    readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Longitude</label>
                                <input type="text"
                                    class="form-control bg-light"
                                    id="longitude"
                                    name="longitude"
                                    value="{{ old('longitude', $alamat->longitude) }}"
                                    readonly>
                            </div>
                        </div>

                        <!-- PATOKAN -->
                        <div class="mb-4">
                            <label class="form-label fw-medium">Patokan</label>
                            <input type="text"
                                class="form-control"
                                id="patokan"
                                name="patokan"
                                placeholder="Patokan dekat alamat"
                                value="{{ old('patokan', $alamat->patokan) }}">
                        </div>

                        <!-- BUTTON -->
                        <div class="d-flex gap-3 justify-content-center pt-3">
                            <a href="{{ route('alamat.index') }}"
                                class="btn btn-outline-secondary">
                                Kembali
                            </a>

                            <button type="submit"
                                class="btn btn-primary px-4">
                                Simpan
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<style>
    #map {
        height: 350px;
        border-radius: 12px;
        overflow: hidden;
    }

    .leaflet-container {
        border-radius: 12px;
    }

    .map-box {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 12px;
        border: 1px solid #e9ecef;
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
            this.loadMap();
            this.bindEvents();
            this.autoStartGPS();
        }

        // =====================
        // INIT MAP
        // =====================
        loadMap() {
            const mapEl = document.getElementById('map');
            if (!mapEl) return;

            const lat = parseFloat(document.getElementById('latitude').value) || -7.2575;
            const lng = parseFloat(document.getElementById('longitude').value) || 112.7521;

            this.map = L.map('map').setView([lat, lng], 16);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap'
            }).addTo(this.map);

            this.marker = L.marker([lat, lng], {
                draggable: true
            }).addTo(this.map);

            this.updateInputs(lat, lng);

            setTimeout(() => {
                this.map.invalidateSize();
            }, 300);
        }

        // =====================
        // AUTO GPS
        // =====================
        autoStartGPS() {
            if (!navigator.geolocation) return;

            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    const latlng = {
                        lat: pos.coords.latitude,
                        lng: pos.coords.longitude
                    };

                    this.setPosition(latlng);
                    this.reverseGeocode(latlng.lat, latlng.lng);
                },
                (err) => {
                    console.log("GPS gagal:", err.message);
                }, {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        }

        // =====================
        // EVENTS
        // =====================
        bindEvents() {

            document.getElementById('gps-btn')?.addEventListener('click', () => {
                this.getGPS();
            });

            document.getElementById('gps-again')?.addEventListener('click', () => {
                this.getGPS();
            });

            // klik map
            this.map.on('click', (e) => {
                this.setPosition(e.latlng);
                this.reverseGeocode(e.latlng.lat, e.latlng.lng);
            });

            // drag marker
            this.marker.on('dragend', () => {
                const pos = this.marker.getLatLng();
                this.setPosition(pos);
                this.reverseGeocode(pos.lat, pos.lng);
            });
        }

        // =====================
        // SET POSITION
        // =====================
        setPosition(latlng) {
            this.marker.setLatLng(latlng);
            this.map.setView(latlng, 17);

            this.updateInputs(latlng.lat, latlng.lng);
        }

        // =====================
        // GPS MANUAL
        // =====================
        getGPS() {
            if (!navigator.geolocation) {
                this.toast('GPS tidak support di browser', 'danger');
                return;
            }

            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    const latlng = {
                        lat: pos.coords.latitude,
                        lng: pos.coords.longitude
                    };

                    this.setPosition(latlng);
                    this.reverseGeocode(latlng.lat, latlng.lng);
                    this.toast('Lokasi ditemukan', 'success');
                },
                (err) => {
                    this.toast('GPS gagal: ' + err.message, 'warning');
                }, {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 30000
                }
            );
        }

        // =====================
        // REVERSE GEOCODING
        // =====================
        async reverseGeocode(lat, lng) {
            try {
                const input = document.getElementById('detail_jalan');
                if (input) input.value = "Mencari alamat...";

                const url = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`;

                const res = await fetch(url);
                const data = await res.json();

                if (data?.display_name) {
                    if (input) input.value = data.display_name;
                }
            } catch (err) {
                console.log("Geocode error:", err);
            }
        }

        // =====================
        // INPUT UPDATE
        // =====================
        updateInputs(lat, lng) {
            document.getElementById('latitude').value = lat.toFixed(8);
            document.getElementById('longitude').value = lng.toFixed(8);
        }

        // =====================
        // TOAST
        // =====================
        toast(msg, type = 'info') {
            const el = document.createElement('div');
            el.className = `alert alert-${type} position-fixed shadow`;
            el.style.cssText = 'top:20px;right:20px;z-index:9999;';
            el.innerText = msg;

            document.body.appendChild(el);

            setTimeout(() => el.remove(), 2500);
        }
    }

    // =====================
    // INIT SAFE
    // =====================
    document.addEventListener('DOMContentLoaded', () => {
        if (typeof L === 'undefined') {
            console.error("Leaflet belum ke-load");
            return;
        }

        new SimpleProfilMap();
    });
</script>
@endpush