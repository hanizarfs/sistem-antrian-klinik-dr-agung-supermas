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
</style>

<x-guest-layout :title="'Antrian Saya asdasas'">

    <div class="py-6 flex justify-center min-h-screen bg-slate-100 font-sans">
        <div class="w-full max-w-md">

            <!-- CARD UTAMA -->
            <div class="bg-white rounded-3xl shadow-xl p-6 space-y-6 text-center">

                <!-- HEADER -->
                <div class="space-y-2">
                    <h2 class="text-2xl font-extrabold text-gray-800">Antrian Saya</h2>
                    <p class="text-sm text-gray-500">
                        {{ $queue->doctorSchedule->polyclinic->name ?? '-' }} —
                        {{ $queue->doctorSchedule->doctor->name ?? '-' }}
                    </p>
                </div>

                <!-- NOMOR ANTRIAN -->
                <div class="border-t pt-6">
                    <p class="text-sm text-gray-500">Nomor Antrian Anda</p>
                    <div id="myNumber" class="text-6xl font-extrabold text-blue-600">
                        {{ $queue->queue_code ?? '-' }}
                    </div>
                    <div id="myStatus" class="text-sm mt-2 font-semibold">
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full border text-sm font-medium
                            {{ $queue->status === 'Menunggu' ? 'bg-yellow-100 text-yellow-700 border-yellow-200' : '' }}
                            {{ $queue->status === 'Dipanggil' ? 'bg-purple-100 text-purple-700 border-purple-200' : '' }}
                            {{ $queue->status === 'Sedang Dilayani' ? 'bg-blue-100 text-blue-700 border-blue-200' : '' }}
                            {{ $queue->status === 'Selesai' ? 'bg-green-100 text-green-700 border-green-200' : '' }}
                            {{ $queue->status === 'Batal' ? 'bg-red-100 text-red-700 border-red-200' : '' }}
                            {{ $queue->status === 'Lewat' ? 'bg-gray-100 text-gray-700 border-gray-200' : '' }}">
                            {{ $queue->status ?? '-' }}
                        </span>
                    </div>
                </div>

                <!-- ESTIMASI WAKTU TUNGGU -->
                <div class="border-t pt-6 mt-6">
                    <p class="text-sm text-gray-500">Estimasi Waktu Tunggu</p>
                    <div id="estimatedWaitTime" class="text-2xl font-bold text-gray-800">
                        {{ $estimatedWait ?? '-' }} menit
                    </div>
                </div>

                <!-- ANTRIAN DILAYANI -->
                <div class="border-t pt-6 mt-6">
                    <p class="text-sm text-gray-500">Sedang Dilayani</p>
                    <div id="currentNumber" class="text-4xl font-bold text-gray-800">
                        {{ $queue->doctorSchedule->queues()->where('status', 'Sedang Dilayani')->latest('served_at')->value('queue_code') ?? '-' }}
                    </div>
                </div>

                <!-- 5 ANTRIAN BERIKUTNYA -->
                <div class="border-t pt-6 mt-6">
                    <p class="text-sm text-gray-500 mb-4">5 Antrian Berikutnya</p>
                    <div id="nextQueues"
                        class="flex gap-3 overflow-x-auto pb-2 scrollbar-thin scrollbar-thumb-slate-300">
                        @forelse ($nextQueues as $q)
                            <div
                                class="min-w-[90px] flex-shrink-0 bg-slate-100 border border-slate-200 rounded-xl px-4 py-3 text-center font-bold text-slate-700 shadow-sm">
                                <div class="text-xs text-slate-500 mb-1">Antrian</div>
                                <div class="text-2xl">#{{ $q->queue_code }}</div>
                            </div>
                        @empty
                            <div
                                class="text-slate-400 italic px-4 py-3 bg-slate-50 border border-dashed border-slate-300 rounded-xl">
                                Belum ada antrian
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- AUDIO -->
    <audio id="callSound">
        <source src="https://actions.google.com/sounds/v1/alarms/beep_short.ogg" />
    </audio>

    <script>
        /* ===================== STATE ===================== */
        let notificationEnabled = true; // ⬅️ DEFAULT AKTIF
        let audioUnlocked = false;
        let beepInterval = null;
        let lastStatus = null;

        /* ===================== ELEMENT ===================== */
        const sound = document.getElementById("callSound");
        const enableBtn = document.getElementById("enableSound");

        /* ===================== INIT BUTTON ===================== */
        enableBtn.textContent = "🔕 Nonaktifkan Notifikasi";
        enableBtn.classList.remove("bg-blue-600");
        enableBtn.classList.add("bg-red-600");

        /* ===================== TRY AUTO UNLOCK AUDIO ===================== */
        const tryUnlockAudio = async () => {
            if (audioUnlocked) return;
            try {
                await sound.play();
                sound.pause();
                sound.currentTime = 0;
                audioUnlocked = true;
                console.log("🔓 Audio unlocked");
            } catch {}
        };

        document.addEventListener("click", tryUnlockAudio, {
            once: true
        });
        document.addEventListener("touchstart", tryUnlockAudio, {
            once: true
        });

        /* ===================== AUDIO ===================== */
        function playBeepLoop() {
            if (!audioUnlocked || !notificationEnabled) return;

            stopBeepLoop();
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

        /* ===================== VIBRATION ===================== */
        function vibratePhone() {
            if (navigator.vibrate && notificationEnabled) {
                navigator.vibrate([300, 150, 300]);
            }
        }

        /* ===================== ALERT ===================== */
        function showCallAlert() {
            if (!notificationEnabled) return;

            vibratePhone();
            playBeepLoop();

            Swal.fire({
                title: "📢 Nomor Anda Dipanggil!",
                text: audioUnlocked ?
                    "Silakan segera menuju poli" : "Ketuk layar untuk mengaktifkan suara panggilan",
                icon: "warning",
                confirmButtonText: "Saya Mengerti",
                allowOutsideClick: false,
                allowEscapeKey: false,
            }).then(() => {
                stopBeepLoop();
            });
        }

        /* ===================== TOGGLE BUTTON ===================== */
        enableBtn.addEventListener("click", () => {
            notificationEnabled = !notificationEnabled;

            if (!notificationEnabled) {
                stopBeepLoop();
                enableBtn.textContent = "🔔 Aktifkan Notifikasi";
                enableBtn.classList.remove("bg-red-600");
                enableBtn.classList.add("bg-blue-600");
                Swal.fire("🔕 Notifikasi Dimatikan", "", "info");
            } else {
                enableBtn.textContent = "🔕 Nonaktifkan Notifikasi";
                enableBtn.classList.remove("bg-blue-600");
                enableBtn.classList.add("bg-red-600");
                Swal.fire("🔔 Notifikasi Aktif", "", "success");
            }
        });

        /* ===================== UI STATUS ===================== */
        function updateStatusBadgeAndNumber(status) {
            const badge = document.getElementById("statusBadge");
            const icon = document.getElementById("statusIcon");
            const text = document.getElementById("statusText");
            const myNumber = document.getElementById("myNumber");

            const map = {
                "Menunggu": {
                    icon: "bi bi-clock",
                    badge: "bg-yellow-100 text-yellow-700 border-yellow-200",
                    number: "text-blue-600",
                    pulse: false
                },
                "Dipanggil": {
                    icon: "bi bi-megaphone",
                    badge: "bg-indigo-100 text-indigo-700 border-indigo-200",
                    number: "text-indigo-600",
                    pulse: true
                },
                "Sedang Dilayani": {
                    icon: "bi bi-person-workspace",
                    badge: "bg-blue-100 text-blue-700 border-blue-200",
                    number: "text-red-600",
                    pulse: true
                },
                "Selesai": {
                    icon: "bi bi-check-circle",
                    badge: "bg-green-100 text-green-700 border-green-200",
                    number: "text-blue-600",
                    pulse: false
                },
                "Batal": {
                    icon: "bi bi-x-circle",
                    badge: "bg-red-100 text-red-700 border-red-200",
                    number: "text-blue-600",
                    pulse: false
                },
                "Lewat": {
                    icon: "bi bi-skip-forward",
                    badge: "bg-gray-100 text-gray-700 border-gray-200",
                    number: "text-blue-600",
                    pulse: false
                }
            };

            const cfg = map[status] || map["Menunggu"];

            icon.className = cfg.icon + " mr-1";
            badge.className = "inline-flex items-center px-3 py-1 rounded-full border text-sm font-medium " + cfg.badge;
            text.textContent = status;

            myNumber.className = "text-6xl font-extrabold " + cfg.number;
            myNumber.classList.toggle("animate-pulseSlow", cfg.pulse);
        }

        /* ===================== AJAX POLLING ===================== */
        const POLL_URL = "{{ route('queues.poll', $queue->id) }}";

        setInterval(async () => {
            try {
                const res = await fetch(POLL_URL, {
                    headers: {
                        "Accept": "application/json"
                    }
                });

                const data = await res.json();

                /* ===== UI ===== */
                updateStatusBadgeAndNumber(data.status);

                document.getElementById("currentNumber").textContent =
                    data.current_queue ?? "-";

                document.getElementById("estimatedWaitTime").textContent =
                    (data.estimated_wait ?? 0) + " menit";

                const next = document.getElementById("nextQueues");

                function renderNextQueues(queues, myQueueCode) {
                    next.innerHTML = "";

                    if (!queues || queues.length === 0) {
                        next.innerHTML = `
            <div class="text-slate-400 italic px-4 py-3
                        bg-slate-50 border border-dashed border-slate-300
                        rounded-xl">
                Belum ada antrian
            </div>
        `;
                        return;
                    }

                    queues.forEach(q => {
                        const card = document.createElement("div");

                        const isMe = q.queue_code === myQueueCode;

                        card.className = `
            min-w-[90px] flex-shrink-0
            rounded-xl px-4 py-3 text-center font-bold shadow-sm
            ${isMe
                ? "bg-indigo-600 text-white animate-pulseSlow"
                : "bg-slate-100 border border-slate-200 text-slate-700"}
        `;

                        card.innerHTML = `
            <div class="text-xs ${isMe ? "text-indigo-100" : "text-slate-500"} mb-1">
                ${isMe ? "Antrian Anda" : "Antrian"}
            </div>
            <div class="text-2xl">#${q.queue_code}</div>
        `;

                        next.appendChild(card);
                    });
                }

                /* ===== 🔔 ALERT LOGIC (FIXED) ===== */
                if (data.status === "Dipanggil" && lastStatus !== "Dipanggil") {
                    showCallAlert(); // ⬅️ HANYA SEKALI SAAT TRANSISI
                }

                if (data.status !== "Dipanggil") {
                    stopBeepLoop(); // ⬅️ PAKSA STOP JIKA STATUS BERUBAH
                }

                lastStatus = data.status;

            } catch (err) {
                console.error("Polling error:", err);
            }
        }, 3000);
    </script>


    </body>
</x-guest-layout>
