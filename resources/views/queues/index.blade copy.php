<x-app-layout :title="'Antrian'">
    {{-- ================= HEADER ================= --}}
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Antrian Pasien') }}
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ __('Kelola dan manajemen antrian pasien') }}
            </p>
        </div>
    </x-slot>

    <div class="py-6 text-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- ================= SESSION SUCCESS ================= --}}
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

            {{-- ================= TAMBAH ANTRIAN ================= --}}
            <div class="mb-4">
                <a href="{{ route('queues.create') }}"
                    class="flex items-center gap-2 bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-md w-fit">
                    <i class="bi bi-plus"></i>
                    Tambah Antrian
                </a>
            </div>

            {{-- ================= TABLE ================= --}}
            <div class="bg-white overflow-x-auto shadow rounded-md sm:rounded-lg p-4 sm:p-5 lg:p-6">

                <table id="queues-table" class="min-w-full text-base text-gray-700">

                    {{-- ================= HEADER ================= --}}
                    <thead class="bg-gray-50 text-gray-700 uppercase text-sm">
                        <tr>
                            <th class="px-5 py-4 text-left font-semibold">Kode</th>
                            <th class="px-5 py-4 text-left font-semibold">No</th>
                            <th class="px-5 py-4 text-left font-semibold">Pasien</th>
                            <th class="px-5 py-4 text-left font-semibold">Dokter</th>
                            <th class="px-5 py-4 text-left font-semibold">Poliklinik</th>
                            <th class="px-5 py-4 text-left font-semibold">Jadwal</th>
                            <th class="px-5 py-4 text-left font-semibold">Status</th>
                            <th class="px-5 py-4 text-left font-semibold">Aksi</th>
                        </tr>

                        {{-- ================= COLUMN SEARCH ================= --}}
                        <tr class="bg-white text-gray-700">
                            <th class="px-3 py-1.5">
                                <input type="text" placeholder="Cari kode"
                                    class="column-search w-full border rounded-md px-3 py-1.5 text-sm">
                            </th>

                            <th class="px-3 py-1.5">
                                <input type="text" placeholder="No"
                                    class="column-search w-full border rounded-md px-3 py-1.5 text-sm">
                            </th>

                            <th class="px-3 py-1.5">
                                <input type="text" placeholder="Nama pasien"
                                    class="column-search w-full border rounded-md px-3 py-1.5 text-sm">
                            </th>

                            <th class="px-3 py-1.5">
                                <input type="text" placeholder="Nama dokter"
                                    class="column-search w-full border rounded-md px-3 py-1.5 text-sm">
                            </th>
                            <th><input type="text" placeholder="Cari poliklinik"
                                    class="column-search w-full border rounded-md px-3 py-1.5 text-sm"></th>
                            <th class="px-3 py-1.5">
                                <input type="date"
                                    class="column-search w-full border rounded-md px-3 py-1.5 text-sm">
                            </th>

                            <th class="px-3 py-1.5">
                                <select id="status-filter" class="w-full border rounded-md px-3 py-1.5 text-sm">
                                    <option value="">Semua</option>
                                    <option value="Menunggu">Menunggu</option>
                                    <option value="Sedang Dilayani">Sedang Dilayani</option>
                                    <option value="Selesai">Selesai</option>
                                    <option value="Batal">Batal</option>
                                    <option value="Lewat">Lewat</option>
                                </select>
                            </th>

                            <th></th>
                        </tr>
                    </thead>

                    {{-- ================= BODY ================= --}}
                    <tbody class="divide-y">
                        @foreach ($queues as $queue)
                            <tr class="hover:bg-gray-50 transition">

                                <td class="px-5 py-4 font-medium">
                                    {{ $queue->queue_code }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $queue->queue_number }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="font-medium">{{ $queue->patient_name }}</div>
                                    <div class="text-sm text-gray-500">{{ $queue->patient_phone }}</div>
                                </td>

                                <td class="px-5 py-4">
                                    {{ $queue->doctorSchedule->doctor->name ?? '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $queue->doctorSchedule->polyclinic->name ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-sm">
                                    {{ $queue->queue_date_time->format('d M Y H:i') }}
                                </td>

                                {{-- ================= STATUS ================= --}}
                                <td data-search="{{ $queue->status }}" class="px-5 py-4 text-center">
                                    <div x-data="queueStatusDropdown({{ $queue->id }}, '{{ $queue->status }}')" x-cloak class="relative w-full">

                                        <!-- BUTTON -->
                                        <button x-ref="btn" @click="toggle"
                                            class="flex items-center justify-between w-full rounded-full px-3 py-1.5 text-sm font-medium border-2 whitespace-nowrap"
                                            :class="statusClass(value)">

                                            <div class="flex items-center gap-2">
                                                <i :class="statusIcon(value)"></i>
                                                <span x-text="value"></span>
                                            </div>

                                            <i class="bi bi-chevron-down transition-transform ms-1"
                                                :class="open && 'rotate-180'"></i>
                                        </button>

                                        <!-- DROPDOWN -->
                                        <template x-teleport="body">
                                            <div x-show="open" x-transition @click.outside="close"
                                                :style="`top:${dropdownStyle.top}; left:${dropdownStyle.left}; min-width:${dropdownStyle.minWidth};`"
                                                class="absolute z-[50] rounded-md border bg-white shadow-lg whitespace-nowrap">

                                                <template x-for="item in statuses" :key="item">
                                                    <div @click="select(item)"
                                                        class="flex items-center gap-2 px-4 py-2 text-sm font-medium cursor-pointer whitespace-nowrap"
                                                        :class="[statusMeta(item).text, statusMeta(item).hover]">

                                                        <i :class="statusMeta(item).icon"></i>
                                                        <span x-text="item"></span>
                                                    </div>
                                                </template>
                                            </div>
                                        </template>
                                    </div>
                                </td>


                                {{-- ================= AKSI ================= --}}
                                <td class="px-5 py-4 text-center">
                                    <div class="flex justify-center gap-2">

                                        {{-- Panggil --}}
                                        @if ($queue->status === 'Menunggu')
                                            <form action="{{ route('queues.call', $queue) }}" method="POST">
                                                @csrf
                                                <button
                                                    class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1.5 rounded-md text-sm">
                                                    <i class="bi bi-megaphone"></i>

                                                    <!-- Tooltip -->
                                                    <span
                                                        class="absolute bottom-full mb-2 hidden group-hover:block bg-gray-800 text-white text-xs rounded px-2 py-1 whitespace-nowrap shadow-lg">
                                                        ????
                                                    </span>
                                                </button>
                                            </form>
                                        @endif

                                        <!-- Lihat Detail -->
                                        <a href="{{ route('queues.show', $queue) }}"
                                            class="relative group bg-cyan-500 hover:bg-cyan-600 text-white px-3 py-1.5 rounded-md flex items-center justify-center text-sm gap-1">
                                            <i class="bi bi-info-circle"></i>

                                            <!-- Tooltip -->
                                            <span
                                                class="absolute bottom-full mb-2 hidden group-hover:block bg-gray-800 text-white text-xs rounded px-2 py-1 whitespace-nowrap shadow-lg">
                                                Lihat Detail
                                            </span>
                                        </a>

                                        <!-- Edit -->
                                        <a href="{{ route('queues.edit', $queue) }}"
                                            class="relative group bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1.5 rounded-md flex items-center justify-center text-sm gap-1">
                                            <i class="bi bi-pencil"></i>

                                            <!-- Tooltip -->
                                            <span
                                                class="absolute bottom-full mb-2 hidden group-hover:block bg-gray-800 text-white text-xs rounded px-2 py-1 whitespace-nowrap shadow-lg">
                                                Edit Data
                                            </span>
                                        </a>

                                        <!-- Hapus -->
                                        <form action="{{ route('queues.destroy', $queue) }}" method="POST"
                                            class="form-delete relative group">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-md flex items-center justify-center text-sm gap-1">
                                                <i class="bi bi-trash3"></i>
                                            </button>

                                            <!-- Tooltip -->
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

                {{-- ================= PAGINATION ================= --}}
                <div class="mt-4">
                    {{ $queues->links() }}
                </div>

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
            table = $('#queues-table').DataTable({
                paging: true,
                pageLength: 10,
                info: true,
                searching: true,
                ordering: true,
                orderCellsTop: true,
                fixedHeader: true,

                /* ================= COLUMN CONFIG =================
                   0: Kode
                   1: No
                   2: Pasien
                   3: Dokter
                   4: Poliklinik
                   5: Jadwal
                   6: Status
                   7: Aksi
                =================================================== */
                columnDefs: [{
                    targets: [4, 7], // Poliklinik dan Aksi
                    orderable: false
                }],

                language: {
                    emptyTable: "Tidak ada antrian tersedia",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ antrian",
                    infoEmpty: "Menampilkan 0 sampai 0 dari 0 antrian",
                    infoFiltered: "(difilter dari _MAX_ total antrian)",
                    lengthMenu: "Tampilkan _MENU_ antrian",
                    search: "Cari:",
                    zeroRecords: "Antrian tidak ditemukan",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "Selanjutnya",
                        previous: "Sebelumnya"
                    }
                },
            });

            /* =====================================================
             | COLUMN SEARCH (INPUT + SELECT)
             ===================================================== */
            $('#queues-table thead tr:eq(1) th').each(function(i) {

                // Input text & date
                $('input', this).on('keyup change', function() {
                    table.column(i).search(this.value).draw();
                });

                // Select (status)
                $('select', this).on('change', function() {
                    const val = this.value;

                    if (val) {
                        table
                            .column(i)
                            .search('^' + val + '$', true, false) // regex exact match
                            .draw();
                    } else {
                        table.column(i).search('').draw();
                    }
                });
            });
        });

        function queueStatusDropdown(id, initialValue) {
            return {
                value: initialValue,
                open: false,
                dropdownStyle: {},
                statuses: [
                    'Menunggu',
                    'Dipanggil',
                    'Sedang Dilayani',
                    'Selesai',
                    'Batal',
                    'Lewat'
                ],

                /* ================= META ================= */
                statusMeta(status) {
                    return {
                        'Menunggu': {
                            icon: 'bi bi-clock',
                            text: 'text-yellow-600',
                            hover: 'hover:bg-yellow-100',
                            badge: 'bg-yellow-100 text-yellow-700 border-yellow-200'
                        },

                        'Dipanggil': {
                            icon: 'bi bi-megaphone',
                            text: 'text-indigo-600',
                            hover: 'hover:bg-indigo-100',
                            badge: 'bg-indigo-100 text-indigo-700 border-indigo-200'
                        },

                        'Sedang Dilayani': {
                            icon: 'bi bi-person-workspace',
                            text: 'text-blue-600',
                            hover: 'hover:bg-blue-100',
                            badge: 'bg-blue-100 text-blue-700 border-blue-200'
                        },

                        'Selesai': {
                            icon: 'bi bi-check-circle',
                            text: 'text-green-600',
                            hover: 'hover:bg-green-100',
                            badge: 'bg-green-100 text-green-700 border-green-200'
                        },

                        'Batal': {
                            icon: 'bi bi-x-circle',
                            text: 'text-red-600',
                            hover: 'hover:bg-red-100',
                            badge: 'bg-red-100 text-red-700 border-red-200'
                        },

                        'Lewat': {
                            icon: 'bi bi-skip-forward',
                            text: 'text-gray-600',
                            hover: 'hover:bg-gray-100',
                            badge: 'bg-gray-100 text-gray-700 border-gray-200'
                        }
                    } [status] ?? {
                        icon: 'bi bi-question-circle',
                        text: 'text-gray-500',
                        hover: 'hover:bg-gray-100',
                        badge: 'bg-gray-100 text-gray-700 border-gray-200'
                    };
                },

                /* ================= UI ================= */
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
                            minWidth: rect.width + 'px'
                        };
                    });
                },

                /* ================= ACTION ================= */
                select(val) {
                    if (this.value === val) return;

                    const oldValue = this.value;
                    this.value = val;
                    this.open = false;

                    $.ajax({
                        url: `/queues/${id}/status`,
                        type: 'PATCH',
                        data: {
                            _token: document.querySelector('meta[name="csrf-token"]').content,
                            status: val
                        },
                        success: () => {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: 'Status berhasil diperbarui',
                                timer: 1500,
                                showConfirmButton: false
                            });

                            setTimeout(() => window.location.reload(), 800);
                        },
                        error: () => {
                            this.value = oldValue;
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: 'Status antrian gagal diperbarui'
                            });
                        }
                    });
                },

                statusClass(status) {
                    return {
                        'Menunggu': 'bg-yellow-100 text-yellow-700 border-yellow-200',
                        'Dipanggil': 'bg-indigo-100 text-indigo-700 border-indigo-200',
                        'Sedang Dilayani': 'bg-blue-100 text-blue-700 border-blue-200',
                        'Selesai': 'bg-green-100 text-green-700 border-green-200',
                        'Batal': 'bg-red-100 text-red-700 border-red-200',
                        'Lewat': 'bg-gray-100 text-gray-700 border-gray-200'
                    } [status] ?? 'bg-gray-100 text-gray-700 border-gray-200';
                },

                statusIcon(status) {
                    return {
                        'Menunggu': 'bi bi-clock',
                        'Dipanggil': 'bi bi-megaphone',
                        'Sedang Dilayani': 'bi bi-person-workspace',
                        'Selesai': 'bi bi-check-circle',
                        'Batal': 'bi bi-x-circle',
                        'Lewat': 'bi bi-skip-forward'
                    } [status] ?? 'bi bi-question-circle';
                }
            };
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.form-delete').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    Swal.fire({
                        title: 'Yakin?',
                        text: 'Antrian akan dihapus permanen!',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>


</x-app-layout>
