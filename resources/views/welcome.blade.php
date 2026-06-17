<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jokiml - Jasa Joki Mobile Legends</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .glass { background: rgba(17, 24, 39, 0.7); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.1); }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen bg-[url('https://www.transparenttextures.com/patterns/stardust.png')]">
    <nav class="fixed w-full z-50 glass border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center font-bold text-xl shadow-lg shadow-purple-500/30">J</div>
                    <span class="font-bold text-2xl tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 to-purple-400">Jokiml</span>
                </div>
                <div>
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-5 py-2.5 rounded-xl font-semibold bg-white/10 hover:bg-white/20 transition-all border border-white/5">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl font-semibold hover:text-indigo-300 transition-colors mr-2">Masuk</a>
                        <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl font-semibold bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-400 hover:to-purple-500 shadow-lg shadow-purple-500/30 transition-all hover:scale-105">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="pt-32 pb-16 px-4">
        <div class="max-w-4xl mx-auto text-center mb-20">
            <h1 class="text-5xl md:text-7xl font-extrabold mb-6 leading-tight">
                Tingkatkan Rank Anda <br>
                <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400">Tanpa Ribet.</span>
            </h1>
            <p class="text-lg md:text-xl text-slate-400 mb-10 max-w-2xl mx-auto">
                Jokiml menyediakan layanan boosting rank Mobile Legends tercepat, teraman, dan termurah. Dikerjakan oleh pro player berpengalaman.
            </p>
            <a href="#packages" class="px-8 py-4 rounded-2xl font-bold text-lg bg-white text-slate-900 hover:bg-indigo-50 transition-all shadow-[0_0_40px_rgba(255,255,255,0.3)] hover:scale-105 inline-block">
                Lihat Paket Kami
            </a>
        </div>

        <div id="packages" class="max-w-7xl mx-auto">
            <h2 class="text-3xl font-bold text-center mb-12">Paket Joki Pilihan</h2>
            <div id="package-list" class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Data will be loaded here via JS -->
                <div class="col-span-3 text-center text-slate-400">Memuat paket...</div>
            </div>
        </div>
    </main>

    <footer class="border-t border-slate-800 mt-20 py-8 text-center text-slate-500">
        <p>&copy; 2026 Jokiml. All rights reserved.</p>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            fetch('/api/packages')
                .then(res => res.json())
                .then(data => {
                    const list = document.getElementById('package-list');
                    if (data.length === 0) {
                        list.innerHTML = '<div class="col-span-3 text-center text-slate-400">Belum ada paket tersedia.</div>';
                        return;
                    }
                    
                    list.innerHTML = '';
                    data.forEach(pkg => {
                        list.innerHTML += `
                            <div class="glass p-8 rounded-3xl hover:-translate-y-2 transition-all duration-300 group">
                                <div class="w-14 h-14 rounded-2xl bg-indigo-500/20 text-indigo-400 flex items-center justify-center mb-6">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                </div>
                                <h3 class="text-2xl font-bold mb-2 group-hover:text-indigo-300 transition-colors">${pkg.name}</h3>
                                <p class="text-slate-400 mb-6 line-clamp-2">${pkg.description || 'Tanpa deskripsi'}</p>
                                <div class="text-3xl font-extrabold mb-2">Rp ${new Intl.NumberFormat('id-ID').format(pkg.price)}</div>
                                <div class="text-sm text-slate-500 mb-8">Estimasi: ${pkg.estimate || 'Hubungi admin'}</div>
                                <a href="/login" class="block w-full py-3 text-center rounded-xl bg-slate-800 hover:bg-indigo-600 transition-colors font-semibold">Pesan Sekarang</a>
                            </div>
                        `;
                    });
                });
        });
    </script>
</body>
</html>
