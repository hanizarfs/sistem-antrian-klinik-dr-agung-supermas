<x-app-layout :title="'Antrian'">
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Antrian') }}
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ __('Kelola antrian pasien per dokter') }}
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

            {{-- Tambah Antrian --}}
            <div class="mb-4">
                <a href="{{ route('queues.create') }}"
                    class="flex items-center gap-2 bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-md w-fit">
                    <i class="bi bi-plus"></i>
                    Tambah Antrian
                </a>
            </div>

            {{-- Table Antrian --}}
            <div class="bg-white overflow-x-auto shadow rounded-md sm:rounded-lg p-4 sm:p-5 lg:p-6">

                <table id="queues-table" class="min-w-full text-base text-gray-700">

                    {{-- HEADER --}}
                    <thead class="bg-gray-50 text-gray-700 uppercase text-sm">
                        <tr>
                            <th class="px-5 py-4 text-left font-semibold">No Antrian</th>
                            <th class="px-5 py-4 text-left font-semibold">Nama Pasien</th>
                            <th class="px-5 py-4 text-left font-semibold">Telepon</th>
                            <th class="px-5 py-4 text-left font-semibold">Dokter</th>
                            <th class="px-5 py-4 text-left font-semibold">Tanggal</th>
                            <th class="px-5 py-4 text-left font-semibold">Status</th>
                            <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                        </tr>

                        {{-- COLUMN SEARCH --}}
                        <tr class="bg-white text-gray-700">
                            <th><input type="number" placeholder="Cari no"
                                    class="column-search w-full border rounded-md px-3 py-1.5 text-sm"></th>
                            <th><input type="text" placeholder="Cari pasien"
                                    class="column-search w-full border rounded-md px-3 py-1.5 text-sm"></th>
                            <th><input type="text" placeholder="Cari telepon"
                                    class="column-search w-full border rounded-md px-3 py-1.5 text-sm"></th>
                            <th>
                                <select class="column-search w-full border rounded-md px-3 py-1.5 text-sm">
                                    <option value="">Semua Dokter</option>
                                    @foreach ($doctors as $doctor)
                                        <option value="{{ $doctor->name }}">{{ $doctor->name }}</option>
                                    @endforeach
                                </select>
                            </th>
                            <th><input type="date"
                                    class="column-search w-full border rounded-md px-3 py-1.5 text-sm"></th>
                            <th>
                                <select class="column-search w-full border rounded-md px-3 py-1.5 text-sm">
                                    <option value="">Semua</option>
                                    <option value="Menunggu">Menunggu</option>
                                    <option value="Sedang Dilayani">Sedang Dilayani</option>
                                    <option value="Selesai">Selesai</option>
                                    <option value="Batal">Batal</option>
                                </select>
                            </th>
                            <th></th>
                        </tr>
                    </thead>

                    {{-- BODY --}}
                    <tbody class="divide-y">
                        @foreach ($queues as $queue)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-5 py-4 font-medium">{{ $queue->queue_number }}</td>
                                <td class="px-5 py-4">{{ $queue->patient_name }}</td>
                                <td class="px-5 py-4">{{ $queue->patient_phone ?? '-' }}</td>
                                <td class="px-5 py-4">{{ $queue->doctor->name }}</td>
                                <td class="px-5 py-4">{{ \Carbon\Carbon::parse($queue->queue_date)->format('d-m-Y') }}
                                <td class="px-5 py-4 text-center">
                                    <select
                                        class="status-dropdown w-full rounded-md text-sm font-semibold px-3 py-1.5 cursor-pointer"
                                        data-id="{{ $queue->id }}">
                                        <option value="menunggu"
                                            {{ strtolower($queue->status) == 'menunggu' ? 'selected' : '' }}>🕒
                                            Menunggu</option>
                                        <option value="sedang dilayani"
                                            {{ strtolower($queue->status) == 'sedang dilayani' ? 'selected' : '' }}>📣
                                            Sedang Dilayani</option>
                                        <option value="selesai"
                                            {{ strtolower($queue->status) == 'selesai' ? 'selected' : '' }}>✔️ Selesai
                                        </option>
                                        <option value="batal"
                                            {{ strtolower($queue->status) == 'batal' ? 'selected' : '' }}>❌ Batal
                                        </option>
                                    </select>
                                </td>

                                {{-- <td class="px-5 py-4 text-center">
                                    @switch(strtolower($queue->status))
                                        @case('menunggu')
                                            <span
                                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-semibold whitespace-nowrap bg-yellow-100 text-yellow-700">
                                                <i class="bi bi-clock"></i> Menunggu
                                            </span>
                                        @break

                                        @case('sedang dilayani')
                                            <span
                                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-semibold whitespace-nowrap bg-blue-100 text-blue-700">
                                                <i class="bi bi-megaphone"></i> Sedang Dilayani
                                            </span>
                                        @break

                                        @case('selesai')
                                            <span
                                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-semibold whitespace-nowrap bg-green-100 text-green-700">
                                                <i class="bi bi-check-circle"></i> Selesai
                                            </span>
                                        @break

                                        @case('batal')
                                            <span
                                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-semibold whitespace-nowrap bg-red-100 text-red-700">
                                                <i class="bi bi-x-circle"></i> Batal
                                            </span>
                                        @break

                                        @default
                                            <span
                                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-semibold whitespace-nowrap bg-gray-100 text-gray-700">
                                                <i class="bi bi-question-circle"></i> Tidak Diketahui
                                            </span>
                                    @endswitch
                                </td> --}}

                                <td class="px-5 py-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('queues.show', $queue) }}"
                                            class="bg-green-500 hover:bg-green-600 text-white px-3 py-1.5 rounded-md text-sm">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <form action="{{ route('queues.destroy', $queue) }}" method="POST"
                                            class="form-delete">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-md text-sm">
                                                <i class="bi bi-trash"></i>
                                            </button>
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
        $(document).ready(function() {
            let table = $('#queues-table').DataTable({
                paging: true,
                pageLength: 10,
                info: true,
                searching: true,
                ordering: true,
                orderCellsTop: true,
                fixedHeader: true,
                columnDefs: [{
                    targets: [6],
                    orderable: false
                }],
                language: {
                    emptyTable: "Tidak ada antrian tersedia",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ antrian",
                    infoEmpty: "Menampilkan 0 sampai 0 dari 0 antrian",
                    infoFiltered: "(difilter dari _MAX_ total antrian)",
                    lengthMenu: "Tampilkan _MENU_ antrian",
                    search: "Cari:",
                    zeroRecords: "Tidak ditemukan antrian",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "Selanjutnya",
                        previous: "Sebelumnya"
                    }
                }
            });

            // Column search
            $('#queues-table thead tr:eq(1) th').each(function(i) {
                $('input, select', this).on('keyup change', function() {
                    let val = $(this).val();
                    table.column(i).search(val, true, false, true).draw();
                });
            });
        });
    </script>

    {{-- Form Delete SweetAlert --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.form-delete').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Yakin?',
                        text: 'Data antrian akan dihapus permanen!',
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

    <script>
        $(document).ready(function() {
            function updateSelectStyle(select) {
                let val = $(select).val();
                $(select).removeClass(
                    'bg-yellow-100 text-yellow-700 bg-blue-100 text-blue-700 bg-green-100 text-green-700 bg-red-100 text-red-700'
                );

                switch (val) {
                    case 'menunggu':
                        $(select).addClass('bg-yellow-100 text-yellow-700');
                        break;
                    case 'sedang dilayani':
                        $(select).addClass('bg-blue-100 text-blue-700');
                        break;
                    case 'selesai':
                        $(select).addClass('bg-green-100 text-green-700');
                        break;
                    case 'batal':
                        $(select).addClass('bg-red-100 text-red-700');
                        break;
                    default:
                        $(select).addClass('bg-gray-100 text-gray-700');
                }
            }

            // Set awal warna sesuai status saat load halaman
            $('.status-dropdown').each(function() {
                updateSelectStyle(this);
            });

            // Event change untuk update status via AJAX
            $('.status-dropdown').on('change', function() {
                let queueId = $(this).data('id');
                let status = $(this).val();

                // Update warna select
                updateSelectStyle(this);

                // Kirim AJAX
                $.ajax({
                    url: '/queues/' + queueId + '/status',
                    type: 'PATCH',
                    data: {
                        _token: '{{ csrf_token() }}',
                        status: status
                    },
                    success: function(res) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: 'Status antrian diperbarui!',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    },
                    error: function(err) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Gagal memperbarui status!',
                        });
                    }
                });
            });
        });
    </script>

</x-app-layout>
