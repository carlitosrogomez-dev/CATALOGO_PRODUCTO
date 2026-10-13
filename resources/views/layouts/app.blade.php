<!DOCTYPE html>
<html lang="es" class="h-full bg-[#0d0a0f]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>The Binding of Isaac - Tienda de Greed</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=MedievalSharp&family=Press+Start+2P&family=Space+Grotesk:wght@400;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .font-pixel { font-family: 'Press Start 2P', monospace; }
        .font-isaac { font-family: 'MedievalSharp', cursive, serif; }
        body {
            background-color: #0d0a0f;
            background-image:
                radial-gradient(circle at 50% 0%, rgba(180, 83, 9, 0.15) 0%, transparent 60%),
                radial-gradient(circle at 10% 20%, rgba(120, 53, 15, 0.1) 0%, transparent 40%),
                radial-gradient(circle at 90% 20%, rgba(120, 53, 15, 0.1) 0%, transparent 40%);
        }
    </style>
</head>
<body class="min-h-full flex flex-col text-zinc-100 font-sans selection:bg-amber-600 selection:text-white">
    <header class="sticky top-0 z-40 bg-[#161118]/95 backdrop-blur border-b-2 border-[#3d2e42] shadow-2xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <div class="flex items-center gap-4">
                    <div class="relative w-12 h-12 rounded-lg bg-gradient-to-br from-amber-700 to-amber-950 border-2 border-amber-500/70 flex items-center justify-center shadow-[0_0_15px_rgba(245,158,11,0.4)]">
                        <svg viewBox="0 0 40 40" class="w-8 h-8" fill="none">
                            <circle cx="20" cy="20" r="14" fill="#fcd34d" stroke="#b45309" stroke-width="2"/>
                            <ellipse cx="15" cy="18" rx="2.5" ry="3.5" fill="#1c1917"/>
                            <ellipse cx="25" cy="18" rx="2.5" ry="3.5" fill="#1c1917"/>
                            <circle cx="16" cy="17" r="1" fill="#ffffff"/>
                            <circle cx="26" cy="17" r="1" fill="#ffffff"/>
                            <path d="M15 24 C17 28 23 28 25 24" stroke="#1c1917" stroke-width="2" stroke-linecap="round" fill="none"/>
                            <path d="M13 22 Q11 28 13 32 M27 22 Q29 28 27 32" stroke="#38bdf8" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs tracking-widest text-amber-500 font-pixel uppercase">Greed's Vault</span>
                            <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        </div>
                        <h1 class="text-xl sm:text-2xl font-black tracking-wider text-amber-200 font-isaac">
                            TIENDA DE ISAAC
                        </h1>
                    </div>
                </div>

                <div class="flex items-center gap-3 sm:gap-6 bg-[#0a070c] px-4 py-2 rounded-xl border border-[#332537]">
                    <div class="flex items-center gap-2" title="Monedas disponibles">
                        <div class="w-7 h-7 rounded-full bg-gradient-to-br from-yellow-300 via-amber-400 to-yellow-600 flex items-center justify-center text-amber-950 font-black text-xs shadow-[0_0_8px_rgba(250,204,21,0.7)] border border-yellow-200">
                            ¢
                        </div>
                        <span id="player-coins" class="text-lg font-black font-mono text-amber-300">99</span>
                    </div>

                    <div class="hidden md:flex items-center gap-2 text-zinc-400" title="Bombas">
                        <div class="w-6 h-6 rounded-full bg-zinc-800 border border-zinc-600 flex items-center justify-center text-xs">
                            💣
                        </div>
                        <span class="text-sm font-mono font-bold text-zinc-300">10</span>
                    </div>

                    <div class="hidden md:flex items-center gap-2 text-zinc-400" title="Llaves">
                        <div class="w-6 h-6 rounded-full bg-zinc-800 border border-zinc-600 flex items-center justify-center text-xs">
                            🗝️
                        </div>
                        <span class="text-sm font-mono font-bold text-zinc-300">05</span>
                    </div>

                    <div class="h-6 w-px bg-zinc-800"></div>

                    <div class="flex items-center gap-2 text-xs">
                        <span class="text-zinc-400">Objetos:</span>
                        <span id="inventory-count" class="px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-300 font-bold font-mono">0</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="bg-[#100c12] border-t-2 border-[#2b202e] py-8 mt-16 text-center text-zinc-500 text-xs">
        <div class="max-w-7xl mx-auto px-4 space-y-2">
            <p class="font-pixel text-[10px] text-amber-600/80">THE BINDING OF ISAAC - CATÁLOGO DE OBJETOS</p>
            <p>Todos los objetos pueden comprarse con monedas de Isaac durante tu descenso por el Sótano.</p>
        </div>
    </footer>

    <div id="toast" class="fixed bottom-6 right-6 z-50 transform translate-y-20 opacity-0 transition-all duration-300 pointer-events-none bg-stone-900 border-2 border-amber-500 rounded-xl p-4 shadow-[0_0_20px_rgba(245,158,11,0.5)] flex items-center gap-3">
        <div class="w-8 h-8 rounded-full bg-amber-500/20 flex items-center justify-center text-amber-400 text-lg">
            ★
        </div>
        <div>
            <div id="toast-title" class="font-bold text-amber-200 text-sm">Objeto adquirido</div>
            <div id="toast-message" class="text-zinc-300 text-xs font-mono"></div>
        </div>
    </div>

    <script>
        let currentCoins = 99;
        let purchasedCount = 0;

        function playBuySound() {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'triangle';
                osc.frequency.setValueAtTime(587.33, ctx.currentTime);
                osc.frequency.exponentialRampToValueAtTime(880, ctx.currentTime + 0.15);
                gain.gain.setValueAtTime(0.2, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.2);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start();
                osc.stop(ctx.currentTime + 0.2);
            } catch (e) {}
        }

        function showToast(title, message) {
            const toast = document.getElementById('toast');
            document.getElementById('toast-title').textContent = title;
            document.getElementById('toast-message').textContent = message;
            toast.classList.remove('translate-y-20', 'opacity-0');
            toast.classList.add('translate-y-0', 'opacity-100');
            setTimeout(() => {
                toast.classList.remove('translate-y-0', 'opacity-100');
                toast.classList.add('translate-y-20', 'opacity-0');
            }, 3000);
        }

        function buyItem(name, price) {
            if (currentCoins < price) {
                showToast('¡Sin monedas!', 'No tienes suficientes monedas para ' + name);
                return;
            }
            currentCoins -= price;
            purchasedCount += 1;
            document.getElementById('player-coins').textContent = currentCoins;
            document.getElementById('inventory-count').textContent = purchasedCount;
            playBuySound();
            showToast('¡Objeto comprado!', name + ' añadido a tu inventario (-' + price + ' monedas)');
        }
    </script>
</body>
</html>
