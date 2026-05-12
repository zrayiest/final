<div class="accordion" id="jadwalAccordion">

    @foreach($all_jadwal as $jadwal)

    <div class="accordion-item mb-2 border rounded">

        {{-- HEADER --}}
        <div class="d-flex align-items-center">

            {{-- BUTTON ACCORDION --}}
            <button class="accordion-button collapsed shadow-none"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#jadwal{{ $jadwal->id }}">

                <div>
                    <div class="fw-bold">
                        {{ $jadwal->hari }}
                    </div>

                    <small class="text-muted">
                        {{ $jadwal->isBuka() ? 'Buka' : 'Libur' }}
                    </small>
                </div>

            </button>

            {{-- DROPDOWN --}}
            <div class="dropdown me-3">

                <button class="btn btn-light btn-sm border"
                    type="button"
                    data-bs-toggle="dropdown">

                    ⋮
                </button>

                <ul class="dropdown-menu dropdown-menu-end">

                    {{-- EDIT --}}
                    <li>

                        <button class="dropdown-item"
                            onclick="btnEdit(
                                '{{ $jadwal->id }}',
                                '{{ $jadwal->hari }}',
                                '{{ $jadwal->status_libur }}'
                            )">

                            ✏️ Edit Jadwal
                        </button>

                    </li>

                    {{-- DELETE --}}
                    <li>

                        <form action="{{ route('jadwal.destroy', $jadwal->id) }}"
                            method="POST"
                            onsubmit="return confirm('Hapus jadwal ini?')">

                            @csrf
                            @method('DELETE')

                            <button class="dropdown-item text-danger">

                                🗑️ Hapus Jadwal

                            </button>

                        </form>

                    </li>

                </ul>

            </div>

        </div>

        {{-- BODY --}}
        <div id="jadwal{{ $jadwal->id }}"
            class="accordion-collapse collapse"
            data-bs-parent="#jadwalAccordion">

            <div class="accordion-body">

                {{-- LIST SESI --}}
                @forelse($jadwal->sesis as $sesi)

                <div class="border rounded p-3 mb-3">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <div class="fw-bold">
                                {{ substr($sesi->jam_buka, 0, 5) }}
                                -
                                {{ substr($sesi->jam_tutup, 0, 5) }}
                            </div>

                            <small class="text-muted">

                                Kuota:
                                {{ $sesi->kouta_slot }}

                            </small>

                        </div>

                        <div>

                            <button class="btn btn-sm btn-warning"
                                onclick="editSesi(
                                    '{{ $sesi->id }}',
                                    '{{ $sesi->id_jadwal }}',
                                    '{{ substr($sesi->jam_buka,0,5) }}',
                                    '{{ substr($sesi->jam_tutup,0,5) }}',
                                    '{{ $sesi->kouta_slot }}'
                                )">
                                Edit
                            </button>

                            {{-- DELETE SESI --}}
                            <form action="{{ route('sesi.destroy', $sesi->id) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Hapus sesi ini?')">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-danger">

                                    Hapus

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

                @empty

                <div class="text-muted">

                    Belum ada sesi

                </div>

                @endforelse

                <button class="btn btn-primary btn-sm mt-2"
                    data-bs-toggle="modal"
                    data-bs-target="#modalTambahSesi"
                    onclick="setJadwal('{{ $jadwal->id }}')">

                    + Tambah Sesi

                </button>

            </div>

        </div>

    </div>

    @endforeach

</div>