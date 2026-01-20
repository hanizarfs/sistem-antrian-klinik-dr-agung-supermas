<x-app-layout :title="'Data Jadwal Dokter'">
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Data Jadwal Dokter') }}
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ __('Daftar semua jadwal dokter di klinik beserta hari dan jam praktiknya') }}
            </p>
        </div>
    </x-slot>

    <div class="py-6 text-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Session Success --}}
            @if (session('success'))
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: "{{ session('success') }}",
                            timer: 2000,
                            showConfirmButton: false
                        });
                    });
                </script>
            @endif

            {{-- Tambah Jadwal Dokter --}}
            <div class="mb-4">
                <a href="{{ route('doctor-schedules.create') }}"
                    class="flex items-center gap-2 bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-md w-fit">
                    <i class="bi bi-plus"></i>
                    Tambah Jadwal Dokter
                </a>
            </div>

            {{-- Table Jadwal Dokter --}}
            <div class="bg-white overflow-x-auto shadow rounded-md sm:rounded-lg p-4 sm:p-5 lg:p-6">

                <table id="schedules-table" class="min-w-full text-base text-gray-700">

                    {{-- HEADER --}}
                    <thead class="bg-gray-50 text-gray-700 uppercase text-sm">
                        <tr>
                            <th class="px-5 py-4 text-left font-semibold">Dokter</th>
                            <th class="px-5 py-4 text-left font-semibold">Spesialisasi</th>
                            <th class="px-5 py-4 text-left font-semibold">Poliklinik</th>
                            <th class="px-5 py-4 text-left font-semibold">Hari</th>
                            <th class="px-5 py-4 text-left font-semibold">Mulai</th>
                            <th class="px-5 py-4 text-left font-semibold">Selesai</th>
                            <th class="px-5 py-4 text-left font-semibold">Ruangan</th>
                            <th class="px-5 py-4 text-left font-semibold">Kuota</th>
                            <th class="px-5 py-4 text-center font-semibold">Status</th>
                            <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                        </tr>

                        {{-- COLUMN SEARCH --}}
                        <tr class="bg-white text-gray-700">
                            <th><input type="text" placeholder="Cari dokter"
                                    class="column-search w-full border rounded-md px-3 py-1.5 text-sm"></th>
                            <th><input type="text" placeholder="Cari spesialisasi"
                                    class="column-search w-full border rounded-md px-3 py-1.5 text-sm"></th>
                            <th><input type="text" placeholder="Cari poliklinik"
                                    class="column-search w-full border rounded-md px-3 py-1.5 text-sm"></th>
                            <th><input type="text" placeholder="Cari hari"
                                    class="column-search w-full border rounded-md px-3 py-1.5 text-sm"></th>
                            <!-- Ganti input time dengan dua input: start dan end -->
                            <th>
                                <input type="time" id="start-time-filter"
                                    class="column-search w-full border rounded-md px-3 py-1.5 text-sm mb-1"
                                    placeholder="Mulai">
                            </th>
                            <th>
                                <input type="time" id="end-time-filter"
                                    class="column-search w-full border rounded-md px-3 py-1.5 text-sm"
                                    placeholder="Selesai">
                            </th>

                            <th><input type="text" placeholder="Cari ruangan"
                                    class="column-search w-full border rounded-md px-3 py-1.5 text-sm"></th>
                            <th><input type="text" placeholder="Cari kuota"
                                    class="column-search w-full border rounded-md px-3 py-1.5 text-sm"></th>
                            <th class="px-3 py-1.5">
                                <select id="status-filter" class="w-full border rounded-md px-3 py-1.5 text-sm">
                                    <option value="">Semua</option>
                                    <option value="Aktif">Aktif</option>
                                    <option value="Tidak Aktif">Tidak Aktif</option>
                                </select>
                            </th>
                            <th></th>
                        </tr>
                    </thead>

                    {{-- BODY --}}
                    <tbody class="divide-y">
                        @foreach ($schedules as $schedule)
                            <tr class="hover:bg-gray-50 transition">

                                {{-- Dokter --}}
                                <td class="px-5 py-4 font-medium">{{ $schedule->doctor->name }}</td>

                                {{-- Spesialisasi --}}
                                <td class="px-5 py-4">
                                    @if ($schedule->doctor->specializations->count())
                                        <div class="flex flex-wrap gap-1 max-w-xs">
                                            @foreach ($schedule->doctor->specializations as $spec)
                                                <span
                                                    class="px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-600 border border-blue-200 whitespace-nowrap"
                                                    title="{{ $spec->name }}">
                                                    {{ $spec->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-gray-400 text-sm">Belum ada spesialisasi</span>
                                    @endif
                                </td>

                                {{-- Poliklinik --}}
                                <td class="px-5 py-4">{{ $schedule->polyclinic->name ?? '-' }}</td>

                                {{-- Hari --}}
                                <td class="px-5 py-4">{{ $schedule->day_of_week }}</td>

                                {{-- Mulai --}}
                                <td class="px-5 py-4" data-start="{{ $schedule->start_time }}">
                                    {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}
                                </td>

                                {{-- Selesai --}}
                                <td class="px-5 py-4" data-end="{{ $schedule->end_time }}">
                                    {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                                </td>

                                {{-- Ruangan --}}
                                <td class="px-5 py-4">{{ $schedule->room ?? '-' }}</td>

                                {{-- Catatan --}}
                                <td class="px-5 py-4">{{ $schedule->quota ?? '-' }}</td>

                                {{-- STATUS --}}
                                <td data-search="{{ $schedule->is_active ? 'Aktif' : 'Tidak Aktif' }}"
                                    class="px-5 py-4 text-center">
                                    <div x-data="statusDropdown({{ $schedule->id }}, {{ $schedule->is_active ? 1 : 0 }})" x-cloak class="relative w-full">

                                        <!-- BUTTON -->
                                        <button x-ref="btn" @click="toggle"
                                            class="dropdown-untuk-status flex items-center justify-between rounded-full px-3 py-1.5 text-sm font-medium whitespace-nowrap border-2"
                                            :class="value == 1 ? 'bg-green-100 text-green-600 border-green-200' :
                                                'bg-red-100 text-red-600 border-red-200'">

                                            <div class="flex items-center gap-2">
                                                <i :class="value == 1 ? 'bi bi-check-circle' : 'bi bi-x-circle'"></i>
                                                <span x-text="value == 1 ? 'Aktif' : 'Tidak Aktif'"></span>
                                            </div>

                                            <i class="bi bi-chevron-down transition-transform"
                                                :class="open && 'rotate-180'"></i>
                                        </button>

                                        <!-- DROPDOWN -->
                                        <template x-teleport="body">
                                            <div x-show="open" x-transition @click.outside="close"
                                                :style="`top: ${dropdownStyle.top}; left: ${dropdownStyle.left}; width: ${dropdownStyle.width};`"
                                                class="absolute z-[50] rounded-md border bg-white shadow-lg max-h-60 overflow-auto">

                                                <div @click="select(1)"
                                                    class="flex items-center gap-2 px-3 py-2 hover:bg-green-100 cursor-pointer text-sm font-medium whitespace-nowrap text-green-600">
                                                    <i class="bi bi-check-circle"></i> Aktif
                                                </div>

                                                <div @click="select(0)"
                                                    class="flex items-center gap-2 px-3 py-2 hover:bg-red-100 cursor-pointer text-sm font-medium whitespace-nowrap text-red-600">
                                                    <i class="bi bi-x-circle"></i> Tidak Aktif
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </td>

                                {{-- AKSI --}}
                                <td class="px-5 py-4 text-center">
                                    <div class="flex justify-center gap-2">

                                        <!-- Lihat Detail -->
                                        <a href="{{ route('doctor-schedules.show', $schedule) }}"
                                            class="relative group bg-cyan-500 hover:bg-cyan-600 text-white px-3 py-1.5 rounded-md flex items-center justify-center text-sm gap-1">
                                            <i class="bi bi-info-circle"></i>

                                            <!-- Tooltip -->
                                            <span
                                                class="absolute bottom-full mb-2 hidden group-hover:block bg-gray-800 text-white text-xs rounded px-2 py-1 whitespace-nowrap shadow-lg">
                                                Lihat Detail
                                            </span>
                                        </a>

                                        <!-- Edit -->
                                        <a href="{{ route('doctor-schedules.edit', $schedule) }}"
                                            class="relative group bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1.5 rounded-md flex items-center justify-center text-sm gap-1">
                                            <i class="bi bi-pencil"></i>
                                            <span
                                                class="absolute bottom-full mb-2 hidden group-hover:block bg-gray-800 text-white text-xs rounded px-2 py-1 whitespace-nowrap shadow-lg">
                                                Edit Data
                                            </span>
                                        </a>

                                        <!-- Hapus -->
                                        <form action="{{ route('doctor-schedules.destroy', $schedule) }}"
                                            method="POST" class="form-delete relative group">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-md flex items-center justify-center text-sm gap-1">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                            <span
                                                class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 hidden group-hover:block bg-gray-800 text-white text-xs rounded px-2 py-1 whitespace-nowrap shadow-lg">
                                                Hapus Data
                                            </span>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>


        </div>
    </div>

    {{-- Include jQuery & DataTables --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <script>
        let table;

        $(document).ready(function() {
            table = $('#schedules-table').DataTable({
                paging: true,
                pageLength: 10,
                info: true,
                searching: true,
                ordering: true,
                orderCellsTop: true,
                fixedHeader: true,
                columnDefs: [{
                    targets: [1, 2, 3, 4, 5, 6, 9],
                    orderable: false
                }],
                language: {
                    emptyTable: "Tidak ada jadwal tersedia",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ jadwal",
                    infoEmpty: "Menampilkan 0 sampai 0 dari 0 jadwal",
                    infoFiltered: "(difilter dari _MAX_ total jadwal)",
                    lengthMenu: "Tampilkan _MENU_ Jadwal",
                    search: "Cari:",
                    zeroRecords: "Tidak ditemukan jadwal",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "Selanjutnya",
                        previous: "Sebelumnya"
                    }
                }
            });

            $.fn.dataTable.ext.search.push(
                function(settings, data, dataIndex) {
                    let startFilter = $('#start-time-filter').val();
                    let endFilter = $('#end-time-filter').val();

                    let startTime = data[4]; // kolom Mulai (index 4)
                    let endTime = data[5]; // kolom Selesai (index 5)

                    if (!startFilter && !endFilter) {
                        return true; // tidak ada filter, tampilkan semua
                    }

                    // Convert ke menit untuk perbandingan
                    const toMinutes = t => t.split(':').reduce((h, m) => +h * 60 + +m);

                    let startMinutes = startTime ? toMinutes(startTime) : 0;
                    let endMinutes = endTime ? toMinutes(endTime) : 1440; // 24*60

                    let filterStartMinutes = startFilter ? toMinutes(startFilter) : 0;
                    let filterEndMinutes = endFilter ? toMinutes(endFilter) : 1440;

                    // Cek overlap
                    return endMinutes >= filterStartMinutes && startMinutes <= filterEndMinutes;
                }
            );

            // Trigger filtering saat input berubah
            $('#start-time-filter, #end-time-filter').on('change', function() {
                table.draw();
            });


            // =====================
            // FILTER STATUS
            // =====================
            $('#status-filter').on('change', function() {
                let val = $(this).val();

                if (val) {
                    table
                        .column(8) // kolom Status
                        .search('^' + val + '$', true, false)
                        .draw();
                } else {
                    table
                        .column(8)
                        .search('')
                        .draw();
                }
            });

            // =====================
            // FILTER TEXT COLUMN (biasa)
            // =====================
            $('#schedules-table thead tr:eq(1) th').each(function(i) {
                $('input', this).on('keyup change', function() {
                    table.column(i).search(this.value).draw();
                });
            });
        });

        /* =========================================================
        | ALPINE STATUS DROPDOWN (ANTI OVERFLOW)
        ========================================================= */
        function initDropdown() {
            return {
                open: false,
                dropdownStyle: {},
                updateStyle() {
                    const rect = this.$refs.btn.getBoundingClientRect();
                    this.dropdownStyle = {
                        width: rect.width + 'px',
                        top: rect.bottom + 'px',
                        left: rect.left + 'px'
                    }
                }
            }
        }

        function statusDropdown(id, initialValue) {
            return {
                value: initialValue,
                open: false,
                dropdownStyle: {
                    top: '0px',
                    left: '0px',
                    width: '0px'
                },

                toggle() {
                    this.open = !this.open;
                    if (this.open) this.setPosition();
                },

                close() {
                    this.open = false;
                },

                setPosition() {
                    this.$nextTick(() => {
                        const rect = this.$refs.btn.getBoundingClientRect();
                        this.dropdownStyle = {
                            top: rect.bottom + window.scrollY + 4 + 'px',
                            left: rect.left + window.scrollX + 'px',
                            width: rect.width + 'px'
                        };
                    });
                },

                select(val) {
                    if (this.value === val) return;
                    this.value = val;
                    this.open = false;
                    this.updateStatus();
                },

                updateStatus() {
                    $.ajax({
                        url: `/doctor-schedules/${id}/status`,
                        type: 'PATCH',
                        data: {
                            _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            is_active: this.value
                        },
                        success: () => {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: 'Status berhasil diperbarui',
                                timer: 2000,
                                showConfirmButton: false
                            });
                            // reload kalau mau
                            setTimeout(() => window.location.reload(), 1000);
                        },
                        error: () => {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: 'Status gagal diperbarui'
                            });
                            // rollback value
                            this.value = this.value === 1 ? 0 : 1;
                        }
                    });
                }
            }
        }
    </script>


    {{-- Form Delete SweetAlert --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.form-delete').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Yakin?',
                        text: 'Data jadwal akan dihapus permanen!',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) form.submit();
                    });
                });
            });
        });
    </script>

</x-app-layout>
