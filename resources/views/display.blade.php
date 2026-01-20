<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <title>Display Antrian</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet" />

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ["Inter", "sans-serif"]
                    },
                },
            },
        };
    </script>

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
</head>

<body class="bg-slate-950 text-white min-h-screen flex flex-col justify-between">
    <!-- HEADER -->
    <header class="py-10 text-center border-b border-slate-800">
        <h1 class="text-5xl font-extrabold tracking-wide">Klinik Sehat Sentosa</h1>
        <p class="text-slate-400 mt-2 text-xl">Display Antrian Pelayanan</p>
    </header>

    <!-- MAIN -->
    <main class="flex-1 flex flex-col items-center justify-center text-center px-6">
        <div class="text-slate-400 text-2xl mb-4 uppercase tracking-widest">Sedang Dilayani</div>

        <!-- CURRENT NUMBER -->
        <div id="currentNumber" class="text-[10rem] font-extrabold text-emerald-400 drop-shadow-lg leading-none">-</div>

        <!-- NEXT QUEUE -->
        <div class="mt-12">
            <div class="text-xl text-slate-300 mb-3 tracking-wide">Antrian Berikutnya</div>

            <div id="nextQueues" class="flex flex-wrap justify-center gap-6 text-4xl font-bold text-slate-100">
                <!-- Next queues akan dimasukkan di sini -->
            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="py-6 text-center text-slate-500 text-lg border-t border-slate-800">
        Mohon menunggu panggilan • Harap perhatikan layar
    </footer>

    <!-- SOUND -->
    <audio id="ding">
        <source src="https://actions.google.com/sounds/v1/alarms/beep_short.ogg" type="audio/ogg" />
    </audio>

    <!-- SCRIPT -->
    <script>
        let lastCalled = "";

        async function fetchQueues() {
            try {
                const res = await fetch("http://sistem-antrian-klinik.test/queues/active-public");
                if (!res.ok) throw new Error("Failed to fetch data");
                const data = await res.json();

                if (!data.length) {
                    document.getElementById("currentNumber").innerText = "-";
                    document.getElementById("nextQueues").innerHTML = "";
                    return;
                }

                // Ambil queue yang sedang dipanggil
                const currentQueue = data.find(q => q.status === "Dipanggil") || data[0];
                const nextQueues = data.filter(q => q.status === "Menunggu").slice(0, 5);

                const currentEl = document.getElementById("currentNumber");
                currentEl.innerText = currentQueue.queue_code;
                currentEl.classList.add("blink");

                const nextEl = document.getElementById("nextQueues");
                nextEl.innerHTML = "";

                nextQueues.forEach(q => {
                    const span = document.createElement("span");
                    span.className = "px-6 py-3 rounded-xl bg-slate-800 shadow-md";
                    span.innerText = q.queue_code;
                    nextEl.appendChild(span);
                });

                // Putar suara jika ada queue baru yang dipanggil
                if (currentQueue.queue_code !== lastCalled) {
                    document.getElementById("ding").play();
                    lastCalled = currentQueue.queue_code;
                }
            } catch (err) {
                console.error("Error fetching queue:", err);
            }
        }

        // Polling setiap 3 detik
        fetchQueues();
        setInterval(fetchQueues, 3000);
    </script>
</body>

</html>
