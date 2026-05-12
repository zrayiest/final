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
                                    {{ $sesi->jam_buka }}
                                    -
                                    {{ $sesi->jam_tutup }}
                                </div>

                                <small class="text-muted">

                                    Kuota:
                                    {{ $sesi->kouta_slot }}

                                </small>

                            </div>

                            <div>

                                {{-- EDIT SESI --}}
                                <a href="{{ route('sesi.edit', $sesi->id) }}"
                                    class="btn btn-sm btn-warning">

                                    Edit
                                </a>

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

                    {{-- TAMBAH SESI --}}
                    <a href="{{ route('sesi.create', ['jadwal_id' => $jadwal->id]) }}"
                        class="btn btn-primary btn-sm mt-2">

                        + Tambah Sesi

                    </a>

                </div>

            </div>

        </div>

        @endforeach

    </div>