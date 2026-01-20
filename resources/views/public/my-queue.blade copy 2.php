<x-guest-layout :title="'Antrian Saya'">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ["Inter", "sans-serif"]
                    },
                    animation: {
                        pulseSlow: "pulse 1.5s infinite"
                    },
                },
            },
        };
    </script>

    <body class="bg-slate-100 min-h-screen flex items-center justify-center p-4 font-sans">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-6 text-center">

            <!-- HEADER -->
            <h2 class="text-2xl font-extrabold text-slate-800">Antrian Saya</h2>
            <p class="text-sm text-slate-500 mb-4">
                {{ $queue->doctorSchedule->polyclinic->name }} — {{ $queue->doctorSchedule->doctor->name }}
            </p>

            <!-- AKTIFKAN AUDIO -->
            <button id="enableSound" class="mb-4 px-4 py-2 bg-red-600 text-white rounded-lg font-semibold">
                🔕 Nonaktifkan Notifikasi
            </button>

            <!-- NOMOR SAYA -->
            <div class="border-t pt-6">
                <p class="text-sm text-slate-500">Nomor Antrian Anda</p>
                <div id="myNumber"
                    class="text-6xl font-extrabold {{ $queue->status === 'Sedang Dilayani' ? 'text-red-600 animate-pulseSlow' : 'text-blue-600' }}">
                    {{ $queue->queue_code }}
                </div>

                <div id="myStatus" class="text-sm mt-2 font-semibold">
                    <span id="statusBadge"
                        class="inline-flex items-center px-3 py-1 rounded-full border text-sm font-medium
                            {{ $queue->status === 'Menunggu' ? 'bg-yellow-100 text-yellow-700 border-yellow-200' : '' }}
                            {{ $queue->status === 'Sedang Dilayani' ? 'bg-blue-100 text-blue-700 border-blue-200' : '' }}
                            {{ $queue->status === 'Selesai' ? 'bg-green-100 text-green-700 border-green-200' : '' }}
                            {{ $queue->status === 'Batal' ? 'bg-red-100 text-red-700 border-red-200' : '' }}
                            {{ $queue->status === 'Lewat' ? 'bg-gray-100 text-gray-700 border-gray-200' : '' }}">
                        <i id="statusIcon"
                            class="{{ $queue->status === 'Menunggu' ? 'bi bi-clock' : '' }}
                                 {{ $queue->status === 'Sedang Dilayani' ? 'bi bi-person-workspace' : '' }}
                                 {{ $queue->status === 'Selesai' ? 'bi bi-check-circle' : '' }}
                                 {{ $queue->status === 'Batal' ? 'bi bi-x-circle' : '' }}
                                 {{ $queue->status === 'Lewat' ? 'bi bi-skip-forward' : '' }} mr-1"></i>
                        <span id="statusText">{{ $queue->status }}</span>
                    </span>
                </div>
            </div>

            <!-- ESTIMASI WAKTU TUNGGU -->
            <div class="border-t pt-6 mt-6">
                <p class="text-sm text-slate-500">Estimasi Waktu Tunggu</p>
                <div id="estimatedWaitTime" class="text-2xl font-bold text-slate-800">
                    {{ $estimatedWait }} menit
                </div>
            </div>

            <!-- ANTRIAN DIPANGGIL -->
            <div class="border-t pt-6 mt-6">
                <p class="text-sm text-slate-500">Sedang Dipanggil</p>
                <div id="currentNumber" class="text-4xl font-bold text-slate-800">
                    {{ $queue->doctorSchedule->queues()->where('status', 'Sedang Dilayani')->latest('called_at')->value('queue_code') ?? '-' }}
                </div>
            </div>

            <!-- 5 ANTRIAN BERIKUTNYA -->
            <div class="border-t pt-6 mt-6">
                <p class="text-sm text-slate-500">5 Antrian Berikutnya</p>
                <ul id="nextQueues" class="text-slate-800 font-semibold space-y-1">
                    @foreach ($nextQueues as $q)
                        <li>#{{ $q->queue_code }} — {{ $q->patient_name }}</li>
                    @endforeach
                </ul>
            </div>

        </div>

        <!-- AUDIO -->
        <audio id="callSound">
            <source src="https://actions.google.com/sounds/v1/alarms/beep_short.ogg" />
        </audio>

        <script>
            let audioUnlocked = true;
            let alerted = false;
            let beepInterval = null;
            const sound = document.getElementById("callSound");
            const enableBtn = document.getElementById("enableSound");

            // Unlock autoplay
            window.addEventListener("load", async () => {
                try {
                    await sound.play();
                    sound.pause();
                    sound.currentTime = 0;
                } catch {}
            });

            function playBeepLoop() {
                if (!audioUnlocked) return;
                if (beepInterval) clearInterval(beepInterval);
                beepInterval = setInterval(() => {
                    sound.currentTime = 0;
                    sound.play().catch(() => {});
                }, 1000);
            }

            function stopBeepLoop() {
                if (beepInterval) {
                    clearInterval(beepInterval);
                    beepInterval = null;
                }
                sound.pause();
                sound.currentTime = 0;
            }

            function vibratePhone() {
                navigator.vibrate?.([300, 150, 300]);
            }

            function showCallAlert() {
                if (!audioUnlocked) return;
                playBeepLoop();
                vibratePhone();
                Swal.fire({
                    title: "📢 Nomor Anda Dipanggil!",
                    text: "Silakan segera menuju poli",
                    icon: "warning",
                    confirmButtonText: "Saya Mengerti",
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                }).then(() => stopBeepLoop());
            }

            enableBtn.onclick = async () => {
                if (!audioUnlocked) {
                    try {
                        await sound.play();
                        sound.pause();
                        sound.currentTime = 0;
                        audioUnlocked = true;
                        enableBtn.textContent = "🔕 Nonaktifkan Notifikasi";
                        enableBtn.classList.replace("bg-blue-600", "bg-red-600");
                        Swal.fire("✅ Siap!", "Notifikasi suara aktif", "success");
                    } catch {
                        alert("Browser memblokir audio");
                    }
                } else {
                    audioUnlocked = false;
                    stopBeepLoop();
                    enableBtn.textContent = "🔔 Aktifkan Notifikasi";
                    enableBtn.classList.replace("bg-red-600", "bg-blue-600");
                    Swal.fire("ℹ️ Notifikasi dimatikan", "", "info");
                }
            }

            function updateStatusBadgeAndNumber(status) {
                const badge = document.getElementById('statusBadge');
                const icon = document.getElementById('statusIcon');
                const text = document.getElementById('statusText');
                const myNumberDiv = document.getElementById('myNumber');

                const statusMap = {
                    'Menunggu': ['bi bi-clock', 'bg-yellow-100 text-yellow-700 border-yellow-200', 'text-blue-600', false],
                    'Sedang Dilayani': ['bi bi-person-workspace', 'bg-blue-100 text-blue-700 border-blue-200',
                        'text-red-600', true
                    ],
                    'Selesai': ['bi bi-check-circle', 'bg-green-100 text-green-700 border-green-200', 'text-blue-600',
                        false
                    ],
                    'Batal': ['bi bi-x-circle', 'bg-red-100 text-red-700 border-red-200', 'text-blue-600', false],
                    'Lewat': ['bi bi-skip-forward', 'bg-gray-100 text-gray-700 border-gray-200', 'text-blue-600', false],
                };

                let [iconClass, badgeClass, numberColorClass, shouldPulse] = statusMap[status] || ['bi bi-info-circle',
                    'bg-gray-100 text-gray-700 border-gray-200', 'text-blue-600', false
                ];

                icon.className = iconClass + ' mr-1';
                badge.className = 'inline-flex items-center px-3 py-1 rounded-full border text-sm font-medium ' + badgeClass;
                text.textContent = status;
                myNumberDiv.className = 'text-6xl font-extrabold ' + numberColorClass;
                myNumberDiv.classList.toggle('animate-pulseSlow', shouldPulse);
            }

            // Polling tiap 3 detik untuk update realtime
            setInterval(async () => {
                try {
                    const res = await fetch("{{ route('queue.poll', $queue->id) }}");
                    const data = await res.json();

                    // Update nomor sedang dipanggil
                    document.getElementById("currentNumber").textContent = data.current_queue ?? "-";

                    // Update status badge & nomor sendiri
                    updateStatusBadgeAndNumber(data.status);

                    // Play alert jika sedang dipanggil
                    if (data.status === "Sedang Dilayani" && !alerted) {
                        alerted = true;
                        showCallAlert();
                    }
                    if (data.status !== "Sedang Dilayani") {
                        alerted = false;
                    }

                    // Update estimasi waktu tunggu
                    document.getElementById("estimatedWaitTime").textContent = (data.estimated_wait ?? 0) +
                        ' menit';

                    // Update next 5 antrian
                    const nextContainer = document.getElementById("nextQueues");
                    nextContainer.innerHTML = '';
                    (data.next_queues || []).forEach(q => {
                        const li = document.createElement('li');
                        li.textContent = `#${q.queue_code} — ${q.patient_name}`;
                        li.className = 'text-sm text-slate-600';
                        nextContainer.appendChild(li);
                    });

                } catch (err) {
                    console.error("Polling error:", err);
                }
            }, 3000);
        </script>
    </body>
</x-guest-layout>
