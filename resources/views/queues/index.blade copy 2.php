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

            {{-- ================= SECTION 1: Active Queues ================= --}}
            <div class="bg-white overflow-x-auto shadow rounded-md sm:rounded-lg p-4 sm:p-5 lg:p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Antrian Aktif</h3>

                <table id="queues-active-table" class="min-w-full text-base text-gray-700">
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
                    </thead>
                    <tbody class="divide-y">
                        @foreach ($queues->whereIn('status', ['Menunggu', 'Sedang Dilayani']) as $queue)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-5 py-4 font-medium">{{ $queue->queue_code }}</td>
                                <td class="px-5 py-4">{{ $queue->queue_number }}</td>
                                <td class="px-5 py-4">
                                    <div class="font-medium">{{ $queue->patient_name }}</div>
                                    <div class="text-sm text-gray-500">{{ $queue->patient_phone }}</div>
                                </td>
                                <td class="px-5 py-4">{{ $queue->doctorSchedule->doctor->name ?? '-' }}</td>
                                <td class="px-5 py-4">{{ $queue->doctorSchedule->polyclinic->name ?? '-' }}</td>
                                <td class="px-5 py-4">
                                    {{ $queue->queue_date_time->format('d M Y') }}<br>
                                    Pukul {{ $queue->queue_date_time->format('H:i') }}
                                </td>

                                <td class="px-5 py-4 text-center">
                                    @php
                                        $statusClasses = '';
                                        $statusIcon = '';

                                        if ($queue->status === 'Menunggu') {
                                            $statusClasses = 'bg-yellow-100 text-yellow-700 border-yellow-200';
                                            $statusIcon = 'bi bi-clock';
                                        } elseif ($queue->status === 'Dipanggil') {
                                            $statusClasses = 'bg-indigo-100 text-indigo-700 border-indigo-200';
                                            $statusIcon = 'bi bi-megaphone';
                                        } elseif ($queue->status === 'Sedang Dilayani') {
                                            $statusClasses = 'bg-blue-100 text-blue-700 border-blue-200';
                                            $statusIcon = 'bi bi-person-workspace';
                                        } elseif ($queue->status === 'Selesai') {
                                            $statusClasses = 'bg-green-100 text-green-700 border-green-200';
                                            $statusIcon = 'bi bi-check-circle';
                                        } elseif ($queue->status === 'Batal') {
                                            $statusClasses = 'bg-red-100 text-red-700 border-red-200';
                                            $statusIcon = 'bi bi-x-circle';
                                        } elseif ($queue->status === 'Lewat') {
                                            $statusClasses = 'bg-gray-100 text-gray-700 border-gray-200';
                                            $statusIcon = 'bi bi-skip-forward';
                                        } else {
                                            $statusClasses = 'bg-gray-100 text-gray-700 border-gray-200';
                                            $statusIcon = 'bi bi-question-circle';
                                        }
                                    @endphp

                                    <span
                                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border text-sm whitespace-nowrap {{ $statusClasses }}">
                                        <i class="{{ $statusIcon }}"></i> {{ $queue->status }}
                                    </span>
                                </td>


                                {{-- ================= AKSI KHUSUS SECTION 1 ================= --}}
                                <td class="px-5 py-4 text-center">
                                    <div class="flex justify-center gap-2">

                                        {{-- Panggil / Call --}}
                                        @if ($queue->status === 'Menunggu')
                                            <form action="{{ route('queues.call', $queue) }}" method="POST"
                                                class="relative group">
                                                @csrf
                                                <button
                                                    class="flex items-center gap-2 bg-blue-500 hover:bg-blue-600 text-white px-3 py-1.5 rounded-md text-sm">
                                                    <i class="bi bi-megaphone"></i> Call
                                                </button>
                                                <span
                                                    class="absolute bottom-full mb-2 hidden group-hover:block bg-gray-800 text-white text-xs rounded px-2 py-1 whitespace-nowrap shadow-lg">
                                                    Panggil pasien
                                                </span>
                                            </form>
                                        @endif

                                        {{-- Serve --}}
                                        @if ($queue->status === 'Dipanggil')
                                            <form action="{{ route('queues.serve', $queue) }}" method="POST"
                                                class="relative group">
                                                @csrf
                                                <button
                                                    class="flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white px-3 py-1.5 rounded-md text-sm">
                                                    <i class="bi bi-play-circle"></i> Serve
                                                </button>
                                                <span
                                                    class="absolute bottom-full mb-2 hidden group-hover:block bg-gray-800 text-white text-xs rounded px-2 py-1 whitespace-nowrap shadow-lg">
                                                    Mulai layani pasien
                                                </span>
                                            </form>
                                        @endif

                                        {{-- Finish --}}
                                        @if ($queue->status === 'Sedang Dilayani')
                                            <form action="{{ route('queues.finish', $queue) }}" method="POST"
                                                class="relative group">
                                                @csrf
                                                <button
                                                    class="flex items-center gap-2 bg-cyan-500 hover:bg-cyan-600 text-white px-3 py-1.5 rounded-md text-sm">
                                                    <i class="bi bi-check-circle"></i> Finish
                                                </button>
                                                <span
                                                    class="absolute bottom-full mb-2 hidden group-hover:block bg-gray-800 text-white text-xs rounded px-2 py-1 whitespace-nowrap shadow-lg">
                                                    Tandai selesai
                                                </span>
                                            </form>
                                        @endif

                                        {{-- Cancel --}}
                                        <form action="{{ route('queues.cancel', $queue) }}" method="POST"
                                            class="relative group">
                                            @csrf
                                            <button
                                                class="flex items-center gap-2 bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-md text-sm">
                                                <i class="bi bi-x-circle"></i> Cancel
                                            </button>
                                            <span
                                                class="absolute bottom-full mb-2 hidden group-hover:block bg-gray-800 text-white text-xs rounded px-2 py-1 whitespace-nowrap shadow-lg">
                                                Batalkan antrian
                                            </span>
                                        </form>

                                        {{-- Skip --}}
                                        <form action="{{ route('queues.skip', $queue) }}" method="POST"
                                            class="relative group">
                                            @csrf
                                            <button
                                                class="flex items-center gap-2 bg-gray-500 hover:bg-gray-600 text-white px-3 py-1.5 rounded-md text-sm">
                                                <i class="bi bi-forward"></i> Skip
                                            </button>
                                            <span
                                                class="absolute bottom-full mb-2 hidden group-hover:block bg-gray-800 text-white text-xs rounded px-2 py-1 whitespace-nowrap shadow-lg">
                                                Lewatkan pasien
                                            </span>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Pastikan sudah load DataTables CSS & JS -->
                <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
                <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
                <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const url = "{{ route('queues.active-public') }}";
                        const csrfToken = "{{ csrf_token() }}";

                        // Mapping status -> badge & icon
                        const statusMap = {
                            'Menunggu': {
                                classes: 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                icon: 'bi bi-clock'
                            },
                            'Dipanggil': {
                                classes: 'bg-indigo-100 text-indigo-700 border-indigo-200',
                                icon: 'bi bi-megaphone'
                            },
                            'Sedang Dilayani': {
                                classes: 'bg-blue-100 text-blue-700 border-blue-200',
                                icon: 'bi bi-person-workspace'
                            },
                            'Selesai': {
                                classes: 'bg-green-100 text-green-700 border-green-200',
                                icon: 'bi bi-check-circle'
                            },
                            'Batal': {
                                classes: 'bg-red-100 text-red-700 border-red-200',
                                icon: 'bi bi-x-circle'
                            },
                            'Lewat': {
                                classes: 'bg-gray-100 text-gray-700 border-gray-200',
                                icon: 'bi bi-skip-forward'
                            }
                        };

                        // Inisialisasi DataTables
                        const table = $('#queues-active-table').DataTable({
                            columns: [{
                                    data: 'queue_code'
                                },
                                {
                                    data: 'queue_number'
                                },
                                {
                                    data: 'patient_name'
                                },
                                {
                                    data: 'doctor_name'
                                },
                                {
                                    data: 'polyclinic_name'
                                },
                                {
                                    data: 'queue_date_time'
                                },
                                {
                                    data: 'status',
                                    orderable: false
                                },
                                {
                                    data: 'actions',
                                    orderable: false,
                                    searchable: false
                                }
                            ],
                            pageLength: 10,
                            language: {
                                url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
                            }
                        });

                        // Fungsi fetch & render
                        async function fetchQueues() {
                            try {
                                const res = await fetch(url, {
                                    headers: {
                                        'Accept': 'application/json'
                                    }
                                });
                                if (!res.ok) throw new Error('HTTP ' + res.status);

                                const queues = await res.json();
                                table.clear();

                                queues.forEach(queue => {
                                    const dateTime = new Date(queue.queue_date_time);

                                    // Format tanggal & jam, 2 baris seperti di Blade
                                    const formattedDateHtml = `${dateTime.toLocaleDateString('id-ID', {
                                            day: '2-digit',
                                            month: 'short',
                                            year: 'numeric'
                                        })}<br>Pukul ${dateTime.toLocaleTimeString('id-ID', {
                                            hour: '2-digit',
                                            minute: '2-digit'
                                        })}`;

                                    // Badge & icon untuk status
                                    const statusInfo = statusMap[queue.status] ?? {
                                        classes: 'bg-gray-100 text-gray-700 border-gray-200',
                                        icon: 'bi bi-question-circle'
                                    };

                                    // Hanya span, tanpa <td>
                                    const statusHtml = `
                                    <div class="flex justify-center gap-2">
                                    <span class="flex items-center gap-2 px-3 py-1.5 rounded-full border text-sm ${statusInfo.classes}">
                                            <i class="${statusInfo.icon}"></i> ${queue.status}
                                        </span>
                                        </div>
                                        `;

                                    // Tombol aksi
                                    const actions = `
                                        <div class="flex justify-center gap-2">
                                            ${queue.status === 'Menunggu' ? `
                                                                                                                                                                <form class="ajax-action" data-url="/queues/${queue.id}/call">
                                                                                                                                                                    <button class="flex items-center gap-2 bg-blue-500 hover:bg-blue-600 text-white px-3 py-1.5 rounded-md text-sm">
                                                                                                                                                                        <i class="bi bi-megaphone"></i> Call
                                                                                                                                                                    </button>
                                                                                                                                                                </form>` : ''}

                                            ${queue.status === 'Dipanggil' ? `
                                                                                                                                                                <form class="ajax-action" data-url="/queues/${queue.id}/serve">
                                                                                                                                                                    <button class="flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white px-3 py-1.5 rounded-md text-sm">
                                                                                                                                                                        <i class="bi bi-play-circle"></i> Serve
                                                                                                                                                                    </button>
                                                                                                                                                                </form>` : ''}

                                            ${queue.status === 'Sedang Dilayani' ? `
                                                                                                                                                                <form class="ajax-action" data-url="/queues/${queue.id}/finish">
                                                                                                                                                                    <button class="flex items-center gap-2 bg-cyan-500 hover:bg-cyan-600 text-white px-3 py-1.5 rounded-md text-sm">
                                                                                                                                                                        <i class="bi bi-check-circle"></i> Finish
                                                                                                                                                                    </button>
                                                                                                                                                                </form>` : ''}

                                            <!-- Cancel & Skip selalu muncul -->
                                            <form class="ajax-action" data-url="/queues/${queue.id}/cancel">
                                                <button class="flex items-center gap-2 bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-md text-sm">
                                                    <i class="bi bi-x-circle"></i> Cancel
                                                </button>
                                            </form>

                                            <form class="ajax-action" data-url="/queues/${queue.id}/skip">
                                                <button class="flex items-center gap-2 bg-gray-500 hover:bg-gray-600 text-white px-3 py-1.5 rounded-md text-sm">
                                                    <i class="bi bi-forward"></i> Skip
                                                </button>
                                            </form>
                                        </div>
                                    `;

                                    table.row.add({
                                        queue_code: queue.queue_code,
                                        queue_number: queue.queue_number,
                                        patient_name: `${queue.patient_name} <br><small>${queue.patient_phone}</small>`,
                                        doctor_name: queue.doctor_schedule?.doctor?.name ?? '-',
                                        polyclinic_name: queue.doctor_schedule?.polyclinic?.name ?? '-',
                                        queue_date_time: formattedDateHtml,
                                        status: statusHtml,
                                        actions: actions
                                    });
                                });

                                table.draw();

                                // Bind tombol aksi
                                $('.ajax-action').off('submit').on('submit', async function(e) {
                                    e.preventDefault();
                                    const form = $(this);
                                    const actionUrl = form.data('url');

                                    try {
                                        const res = await fetch(actionUrl, {
                                            method: 'POST',
                                            headers: {
                                                'X-CSRF-TOKEN': csrfToken,
                                                'Accept': 'application/json'
                                            }
                                        });
                                        if (!res.ok) throw new Error('HTTP ' + res.status);
                                        fetchQueues(); // refresh tabel setelah aksi
                                    } catch (err) {
                                        console.error('Gagal aksi:', err);
                                    }
                                });

                            } catch (err) {
                                console.error('Gagal fetch queues:', err);
                            }
                        }

                        fetchQueues();
                        setInterval(fetchQueues, 3000); // polling tiap 3 detik
                    });
                </script>


            </div>

            {{-- ================= SECTION 2: All Queues / Normal ================= --}}
            <div class="bg-white overflow-x-auto shadow rounded-md sm:rounded-lg p-4 sm:p-5 lg:p-6">
                <h3 class="text-lg font-semibold mb-4">Semua Antrian</h3>

                <table id="queues-table" class="min-w-full text-base text-gray-700">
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
                    </thead>
                    <tbody class="divide-y">
                        @foreach ($queues as $queue)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-5 py-4 font-medium">{{ $queue->queue_code }}</td>
                                <td class="px-5 py-4">{{ $queue->queue_number }}</td>
                                <td class="px-5 py-4">
                                    <div class="font-medium">{{ $queue->patient_name }}</div>
                                    <div class="text-sm text-gray-500">{{ $queue->patient_phone }}</div>
                                </td>
                                <td class="px-5 py-4">{{ $queue->doctorSchedule->doctor->name ?? '-' }}</td>
                                <td class="px-5 py-4">{{ $queue->doctorSchedule->polyclinic->name ?? '-' }}</td>
                                <td class="px-5 py-4 text-sm">{{ $queue->queue_date_time->format('d M Y H:i') }}</td>

                                {{-- ================= STATUS TABLES 2 ================= --}}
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


                                {{-- AKSI --}}
                                <td class="px-5 py-4 text-center">
                                    <div class="flex justify-center gap-2">

                                        <!-- Lihat Detail -->
                                        <a href="{{ route('queues.show', $queue) }}"
                                            class="relative group bg-cyan-500 hover:bg-cyan-600 text-white px-3 py-1.5 rounded-md flex items-center justify-center text-sm gap-2">
                                            <i class="bi bi-info-circle"></i>

                                            <!-- Tooltip -->
                                            <span
                                                class="absolute bottom-full mb-2 hidden group-hover:block bg-gray-800 text-white text-xs rounded px-2 py-1 whitespace-nowrap shadow-lg">
                                                Lihat Detail
                                            </span>
                                        </a>

                                        <!-- Edit -->
                                        <a href="{{ route('queues.edit', $queue) }}"
                                            class="relative group bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1.5 rounded-md flex items-center justify-center text-sm gap-2">
                                            <i class="bi bi-pencil"></i>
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
                                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-md flex items-center justify-center text-sm gap-2">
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
        document.addEventListener('DOMContentLoaded', function() {
            const url = "{{ route('queues.table-queues') }}"; // endpoint JSON
            const csrfToken = "{{ csrf_token() }}";

            // ================= STATUS MAP =================
            const statusMap = {
                'Menunggu': {
                    classes: 'bg-yellow-100 text-yellow-700 border-yellow-200',
                    icon: 'bi bi-clock'
                },
                'Dipanggil': {
                    classes: 'bg-indigo-100 text-indigo-700 border-indigo-200',
                    icon: 'bi bi-megaphone'
                },
                'Sedang Dilayani': {
                    classes: 'bg-blue-100 text-blue-700 border-blue-200',
                    icon: 'bi bi-person-workspace'
                },
                'Selesai': {
                    classes: 'bg-green-100 text-green-700 border-green-200',
                    icon: 'bi bi-check-circle'
                },
                'Batal': {
                    classes: 'bg-red-100 text-red-700 border-red-200',
                    icon: 'bi bi-x-circle'
                },
                'Lewat': {
                    classes: 'bg-gray-100 text-gray-700 border-gray-200',
                    icon: 'bi bi-skip-forward'
                }
            };

            // ================= DATATABLE INIT =================
            const table = $('#queues-table').DataTable({
                columns: [{
                        data: 'queue_code'
                    },
                    {
                        data: 'queue_number'
                    },
                    {
                        data: 'patient_name'
                    },
                    {
                        data: 'doctor_name'
                    },
                    {
                        data: 'polyclinic_name'
                    },
                    {
                        data: 'queue_date_time'
                    },
                    {
                        data: 'status',
                        orderable: false
                    },
                    {
                        data: 'actions',
                        orderable: false,
                        searchable: false
                    }
                ],
                paging: true,
                pageLength: 10,
                info: true,
                searching: true,
                ordering: true,
                orderCellsTop: true,
                fixedHeader: true,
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
                }
            });

            // ================= FETCH QUEUES =================
            async function fetchQueues() {
                try {
                    const res = await fetch(url, {
                        headers: {
                            'Accept': 'application/json'
                        }
                    });
                    if (!res.ok) throw new Error('HTTP ' + res.status);

                    const queues = await res.json();
                    table.clear();

                    queues.forEach(queue => {
                        const dateTime = new Date(queue.queue_date_time);
                        const formattedDate = dateTime.toLocaleDateString('id-ID', {
                                day: '2-digit',
                                month: 'short',
                                year: 'numeric'
                            }) +
                            '<br>Pukul ' + dateTime.toLocaleTimeString('id-ID', {
                                hour: '2-digit',
                                minute: '2-digit'
                            });

                        // ================= STATUS DROPDOWN ALPINE.JS =================
                        const statusHtml = `
                        <div x-data="queueStatusDropdown(${queue.id}, '${queue.status}')" x-cloak class="relative w-full">
                            <button x-ref="btn" @click="toggle"
                                class="flex items-center justify-between w-full rounded-full px-3 py-1.5 text-sm font-medium border-2 whitespace-nowrap"
                                :class="statusClass(value)">
                                <div class="flex items-center gap-2">
                                    <i :class="statusIcon(value)"></i>
                                    <span x-text="value"></span>
                                </div>
                                <i class="bi bi-chevron-down transition-transform ms-1" :class="open && 'rotate-180'"></i>
                            </button>

                            <template x-teleport="body">
                                <div x-show="open" x-transition @click.outside="close"
                                    :style="\`top:${dropdownStyle.top}; left:${dropdownStyle.left}; min-width:${dropdownStyle.minWidth};\`"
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
                        </div>`;

                        // ================= ACTION BUTTONS CRUD =================
                        const actions = `<div class="flex justify-center gap-2">
                            <a href="/queues/${queue.id}" class="relative group bg-cyan-500 hover:bg-cyan-600 text-white px-3 py-1.5 rounded-md flex items-center justify-center text-sm gap-2">
                                <i class="bi bi-info-circle"></i>
                                <span class="absolute bottom-full mb-2 hidden group-hover:block bg-gray-800 text-white text-xs rounded px-2 py-1 whitespace-nowrap shadow-lg">
                                    Lihat Detail
                                </span>
                            </a>

                            <a href="/queues/${queue.id}/edit" class="relative group bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1.5 rounded-md flex items-center justify-center text-sm gap-2">
                                <i class="bi bi-pencil"></i>
                                <span class="absolute bottom-full mb-2 hidden group-hover:block bg-gray-800 text-white text-xs rounded px-2 py-1 whitespace-nowrap shadow-lg">
                                    Edit Data
                                </span>
                            </a>

                            <form action="/queues/${queue.id}" method="POST" class="form-delete relative group">
                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-md flex items-center justify-center text-sm gap-2">
                                    <i class="bi bi-trash3"></i>
                                </button>
                                <span class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 hidden group-hover:block bg-gray-800 text-white text-xs rounded px-2 py-1 whitespace-nowrap shadow-lg">
                                    Hapus Data
                                </span>
                            </form>
                        </div>`;

                        table.row.add({
                            queue_code: queue.queue_code,
                            queue_number: queue.queue_number,
                            patient_name: `<div class="font-medium">${queue.patient_name}</div><div class="text-sm text-gray-500">${queue.patient_phone}</div>`,
                            doctor_name: queue.doctor_schedule?.doctor?.name ?? '-',
                            polyclinic_name: queue.doctor_schedule?.polyclinic?.name ?? '-',
                            queue_date_time: formattedDate,
                            status: statusHtml,
                            actions: actions
                        });
                    });

                    table.draw();
                } catch (err) {
                    console.error('Gagal fetch queues:', err);
                }
            }

            fetchQueues();
            setInterval(fetchQueues, 3000); // polling tiap 3 detik
        });
    </script>

    <!-- ================= ALPINE JS STATUS FUNCTION ================= -->
    <script>
        function queueStatusDropdown(id, initialValue) {
            return {
                value: initialValue,
                open: false,
                dropdownStyle: {},
                statuses: ['Menunggu', 'Dipanggil', 'Sedang Dilayani', 'Selesai', 'Batal', 'Lewat'],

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
                    return this.statusMeta(status).badge;
                },
                statusIcon(status) {
                    return this.statusMeta(status).icon;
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
