<x-app-layout :title="'Data Poliklinik'">

    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Data Poliklinik') }}
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ __('Daftar seluruh poliklinik yang tersedia di klinik') }}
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

            {{-- Tambah polyclinic --}}
            <div class="mb-4">
                <a href="{{ route('polyclinics.create') }}"
                    class="flex items-center gap-2 bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-md w-fit">
                    <i class="bi bi-plus"></i>
                    Tambah Poliklinik
                </a>
            </div>

            {{-- Table --}}
            <div class="bg-white overflow-x-auto shadow rounded-md sm:rounded-lg p-4 sm:p-5 lg:p-6">

                <table id="polyclinics-table" class="min-w-full text-base text-gray-700">

                    {{-- HEADER --}}
                    <thead class="bg-gray-50 text-gray-700 uppercase text-sm">
                        <tr>
                            <th class="px-5 py-4 text-left font-semibold">Poliklinik</th>
                            <th class="px-5 py-4 text-left font-semibold">Kode Poli</th>
                            <th class="px-5 py-4 text-left font-semibold th-status">Status</th>
                            <th class="px-5 py-4 text-left font-semibold th-aksi">Aksi</th>
                        </tr>

                        {{-- COLUMN SEARCH --}}
                        <tr class="bg-white text-gray-700">
                            <th>
                                <input type="text" placeholder="Cari poliklinik"
                                    class="column-search w-full border rounded-md px-3 py-1.5 text-sm">
                            </th>
                            <th>
                                <input type="text" placeholder="Cari kode"
                                    class="column-search w-full border rounded-md px-3 py-1.5 text-sm">
                            </th>
                            <th>
                                <select class="column-search w-full border rounded-md px-3 py-1.5 text-sm">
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
                        @foreach ($polyclinics as $polyclinic)
                            <tr class="hover:bg-gray-50 transition">

                                <td class="px-5 py-4 font-medium">
                                    {{ $polyclinic->name }}
                                </td>

                                <td class="px-5 py-4 font-medium">
                                    {{ $polyclinic->code }}
                                </td>

                                <td data-search="{{ $polyclinic->is_active ? 'Aktif' : 'Tidak Aktif' }}"
                                    class="px-5 py-4 text-center">
                                    <div x-data="statusDropdown({{ $polyclinic->id }}, {{ $polyclinic->is_active ? 1 : 0 }})" x-cloak class="relative w-full">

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
                                        <a href="{{ route('polyclinics.show', $polyclinic) }}"
                                            class="relative group bg-cyan-500 hover:bg-cyan-600 text-white px-3 py-1.5 rounded-md flex items-center justify-center text-sm gap-1">
                                            <i class="bi bi-info-circle"></i>

                                            <!-- Tooltip -->
                                            <span
                                                class="absolute bottom-full mb-2 hidden group-hover:block bg-gray-800 text-white text-xs rounded px-2 py-1 whitespace-nowrap shadow-lg">
                                                Lihat Detail
                                            </span>
                                        </a>

                                        <!-- Edit -->
                                        <a href="{{ route('polyclinics.edit', $polyclinic) }}"
                                            class="relative group bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1.5 rounded-md flex items-center justify-center text-sm gap-1">
                                            <i class="bi bi-pencil"></i>
                                            <span
                                                class="absolute bottom-full mb-2 hidden group-hover:block bg-gray-800 text-white text-xs rounded px-2 py-1 whitespace-nowrap shadow-lg">
                                                Edit Data
                                            </span>
                                        </a>

                                        <!-- Hapus -->
                                        <form action="{{ route('polyclinics.destroy', $polyclinic) }}" method="POST"
                                            class="form-delete relative group">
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

    {{-- DataTables --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <script>
        let table;

        $(document).ready(function() {

            table = $('#polyclinics-table').DataTable({
                paging: true,
                pageLength: 10,
                ordering: true,
                orderCellsTop: true,
                fixedHeader: true,
                columnDefs: [{
                    targets: [3],
                    orderable: false
                }],
                language: {
                    emptyTable: "Tidak ada data polyclinic",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ polyclinic",
                    infoEmpty: "Menampilkan 0 sampai 0 dari 0 polyclinic",
                    infoFiltered: "(difilter dari _MAX_ total polyclinic)",
                    lengthMenu: "Tampilkan _MENU_ data",
                    search: "Cari:",
                    zeroRecords: "Data tidak ditemukan",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "Selanjutnya",
                        previous: "Sebelumnya"
                    }
                }
            });

            /* ================= COLUMN FILTER ================= */
            $('#polyclinics-table thead tr:eq(1) th').each(function(i) {
                $('input', this).on('keyup change', function() {
                    table.column(i).search(this.value).draw();
                });

                $('select', this).on('change', function() {
                    let val = this.value;

                    if (val) {
                        table
                            .column(i)
                            .search('^' + val + '$', true, false)
                            .draw();
                    } else {
                        table.column(i).search('').draw();
                    }
                });
            });
        });

        /* =========================================================
         | ALPINE STATUS DROPDOWN (ANTI OVERFLOW)
         ========================================================= */
        function statusDropdown(id, initialValue) {
            return {
                open: false,
                value: initialValue,
                dropdownStyle: {},

                toggle(event) {
                    this.open = !this.open;

                    if (this.open) {
                        this.$nextTick(() => this.setPosition(event));
                    }
                },

                close() {
                    this.open = false;
                },

                setPosition(event) {
                    const button = event.target.closest('button');
                    const rect = button.getBoundingClientRect();

                    this.dropdownStyle = {
                        top: rect.bottom + window.scrollY + 'px',
                        left: rect.left + window.scrollX + 'px',
                        width: rect.width + 'px'
                    };
                },

                select(val) {
                    this.value = val;
                    this.open = false;
                    this.updateStatus();
                },

                updateStatus() {
                    $.ajax({
                        url: `/polyclinics/${id}/status`,
                        type: 'PATCH',
                        data: {
                            _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            is_active: this.value
                        },
                        success: () => {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: 'Status polyclinic berhasil diperbarui',
                                timer: 1200,
                                showConfirmButton: false
                            });

                            setTimeout(() => {
                                window.location.reload();
                            }, 1200);
                        },
                        error: () => {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: 'Status polyclinic gagal diperbarui'
                            });

                            // rollback value
                            this.value = this.value === 1 ? 0 : 1;
                        }
                    });
                }
            }
        }
    </script>

    {{-- SweetAlert Delete --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.form-delete').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Yakin?',
                        text: 'Data polyclinic akan dihapus!',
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
