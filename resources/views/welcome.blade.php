<style>
    @keyframes blink {

        0%,
        100% {
            opacity: 0.3;
        }

        20%,
        80% {
            opacity: 1;
        }
    }

    .blink {
        animation: blink 1.5s infinite;
    }

    /* MODAL */
    .modal-bg {
        background-color: rgba(0, 0, 0, 0.5);
    }
</style>

<x-guest-layout :title="'Sistem Antrian Klinik'">
    <div class="py-6 flex justify-center">
        <div class="w-full max-w-md">

            <!-- CARD UTAMA -->
            <div class="bg-white rounded-3xl shadow-xl p-6 space-y-6">

                <!-- HEADER -->
                <div class="text-center space-y-2">
                    <img src="{{ asset('logo.webp') }}" alt="Logo" class="w-24 h-24 mx-auto object-contain">
                    <h1 class="text-2xl font-extrabold text-gray-800">dr. Agung Supermas</h1>
                    <p class="text-sm text-gray-500">Sistem Antrian Pasien</p>
                    <p class="text-xs text-gray-400">
                        Jl. Pahlawan, Nagrak Sel., Kec. Nagrak, Kabupaten Sukabumi, Jawa Barat 43356
                    </p>
                </div>

                <!-- CURRENT QUEUE -->
                <div class="bg-gray-50 rounded-3xl shadow-lg p-4 text-center border-2 border-blue-300">
                    <p class="text-sm text-gray-500 uppercase tracking-wide font-medium">Sedang Dilayani</p>
                    <div id="currentQueue" class="text-5xl md:text-6xl font-[900] text-blue-600 my-4 p-5 inline-block">
                        -
                    </div>
                    <div id="doctorInfo" class="text-sm text-gray-700 leading-relaxed">
                        Poli - <br />
                        <span class="font-bold">-</span><br />
                        - WIB
                    </div>
                </div>

                <!-- NEXT QUEUE -->
                <div class="mt-6">
                    <p class="text-sm text-gray-500 mb-3">Antrian Berikutnya</p>
                    <div id="nextQueues" class="grid grid-cols-3 gap-2 justify-items-center"></div>
                </div>

                <!-- ESTIMATE -->
                <div class="mt-6">
                    <p class="text-sm text-gray-500 mb-1">Perkiraan Waktu Tunggu</p>
                    <div id="estimateTime" class="text-lg font-bold text-emerald-600 mt-1">- menit</div>
                    <p class="text-xs text-gray-400 mt-1">*Estimasi berdasarkan rata-rata pelayanan</p>
                </div>

                <!-- BUTTONS -->
                <div class="mt-6 space-y-3">
                    <a href="{{ route('queue.public.create') }}"
                        class="flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition">
                        <i class="bi bi-ticket-fill"></i>
                        Ambil Nomor Antrian
                    </a>

                    <button id="viewMyQueueBtn"
                        class="flex items-center justify-center gap-2 w-full bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-3 rounded-xl transition">
                        <i class="bi bi-person-lines-fill"></i>
                        Lihat Antrian Saya
                    </button>
                </div>

                <!-- FOOTER -->
                <div class="text-center text-xs text-gray-400 mt-6 space-y-1">
                    <div>Terakhir diperbarui: <span id="updatedAt">-</span></div>
                    <div>Status: <span id="statusOnline" class="text-green-600 font-semibold">● Online</span></div>
                    <div>Klinik buka: 08:00 - 16:00 WIB</div>
                </div>

            </div>
        </div>
    </div>

    <!-- MODAL POPUP -->
    <div id="queueModal" class="fixed inset-0 hidden modal-bg flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-lg p-6 w-80 space-y-4">
            <h2 class="text-lg font-bold text-gray-800 text-center">Masukkan Kode Antrian</h2>
            <input type="text" id="modalQueueCode" placeholder="Contoh: PA-001, PU-001"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <div class="flex justify-between mt-4">
                <button id="closeModalBtn"
                    class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg font-semibold w-1/2 mr-2">
                    Batal
                </button>
                <button id="goQueueBtn"
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold w-1/2 ml-2">
                    Lihat
                </button>
            </div>
        </div>
    </div>

    <!-- SCRIPT -->
    <script>
        async function fetchQueue() {
            try {
                const res = await fetch("{{ url('/queues/active-public') }}");
                if (!res.ok) throw new Error('Failed to fetch');
                const data = await res.json();
                if (!data.length) return;

                const current = data.find(q => q.status === "Dipanggil") || data[0];
                const next = data.filter(q => q.status === "Menunggu");

                const currentQueueEl = document.getElementById("currentQueue");
                currentQueueEl.textContent = current.queue_code;
                currentQueueEl.classList.add('blink');

                document.getElementById("doctorInfo").innerHTML = `
                    ${current.doctor_schedule.polyclinic.name}<br>
                    <span class="font-[900]">${current.doctor_schedule.doctor.name}</span><br>
                    ${new Date(current.queue_date_time).toLocaleTimeString('id-ID', { hour:'2-digit', minute:'2-digit' })} WIB
                `;

                const nextQueuesEl = document.getElementById("nextQueues");
                nextQueuesEl.innerHTML = "";
                next.forEach(q => {
                    const div = document.createElement("div");
                    div.className =
                        "px-4 py-2 bg-blue-100 text-blue-800 rounded-lg font-bold w-full text-center";
                    div.textContent = q.queue_code;
                    nextQueuesEl.appendChild(div);
                });

                const estimateMinutes = next.length * 10;
                document.getElementById("estimateTime").textContent = `± ${estimateMinutes} menit`;

                document.getElementById("updatedAt").textContent = new Date().toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit'
                });
                document.getElementById("statusOnline").textContent = "● Online";
                document.getElementById("statusOnline").classList.replace("text-red-600", "text-green-600");
            } catch (err) {
                console.error(err);
                document.getElementById("statusOnline").textContent = "● Offline";
                document.getElementById("statusOnline").classList.replace("text-green-600", "text-red-600");
            }
        }

        fetchQueue();
        setInterval(fetchQueue, 3000);

        const modal = document.getElementById('queueModal');
        const viewBtn = document.getElementById('viewMyQueueBtn');
        const closeBtn = document.getElementById('closeModalBtn');
        const goBtn = document.getElementById('goQueueBtn');
        const input = document.getElementById('modalQueueCode');

        viewBtn.addEventListener('click', () => {
            modal.classList.remove('hidden');
            input.value = '';
            input.focus();
        });

        closeBtn.addEventListener('click', () => {
            modal.classList.add('hidden');
        });

        goBtn.addEventListener('click', () => {
            const code = input.value.trim();
            if (!code) return alert("Harap masukkan kode antrian!");
            window.location.href = `/antrian/${code}`;
        });

        input.addEventListener('keyup', (e) => {
            if (e.key === "Enter") goBtn.click();
        });
    </script>

    <!-- Tambahkan sebelum </body> -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ session('error') }}',
                confirmButtonColor: '#3085d6'
            });
        @endif
    </script>

</x-guest-layout>
