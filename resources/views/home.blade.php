@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#2a1728] via-[#1f1624] to-[#16121b] border-2 border-[#4a2e4e] p-6 sm:p-8 mb-10 shadow-2xl">
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-300 text-xs font-mono mb-3">
                    <span>Sótano B2</span>
                    <span>•</span>
                    <span>Habitación de la Tienda</span>
                </div>
                <h2 class="text-2xl sm:text-4xl font-black text-amber-100 font-isaac tracking-wide mb-2">
                    BIENVENIDO A LA TIENDA DE GREED
                </h2>
                <p class="text-sm text-zinc-300 max-w-2xl leading-relaxed">
                    Usa tus preciadas monedas para adquirir poderosos objetos pasivos y activos. Cada reliquia alterará el destino de tus lágrimas y tu supervivencia.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 bg-[#110d14]/80 p-4 rounded-xl border border-[#3a273e]">
                <div class="text-right">
                    <div class="text-xs uppercase text-zinc-400 font-mono tracking-wider">Catálogo Activo</div>
                    <div class="text-2xl font-black font-pixel text-amber-400">{{ $products->count() }}</div>
                </div>
                <div class="hidden sm:block h-10 w-px bg-zinc-700"></div>
                <div class="text-xs text-zinc-400 space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-purple-500"></span>
                        <span>Nivel Máximo: Tier 4</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                        <span>Moneda: ¢ Monedas</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative z-10 mt-6 pt-6 border-t border-[#3a273e] flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2" id="filter-buttons">
                <button type="button" onclick="filterItems('all')" class="filter-btn active px-3.5 py-1.5 rounded-lg text-xs font-bold font-mono uppercase tracking-wider bg-amber-500 text-stone-950 transition-colors cursor-pointer" data-filter="all">
                    Todos ({{ $products->count() }})
                </button>
                <button type="button" onclick="filterItems('Passive')" class="filter-btn px-3.5 py-1.5 rounded-lg text-xs font-bold font-mono uppercase tracking-wider bg-[#1d1622] hover:bg-[#2c2033] text-zinc-300 border border-[#3b2a41] transition-colors cursor-pointer" data-filter="Passive">
                    Pasivos
                </button>
                <button type="button" onclick="filterItems('Active')" class="filter-btn px-3.5 py-1.5 rounded-lg text-xs font-bold font-mono uppercase tracking-wider bg-[#1d1622] hover:bg-[#2c2033] text-zinc-300 border border-[#3b2a41] transition-colors cursor-pointer" data-filter="Active">
                    Activos
                </button>
                <button type="button" onclick="filterItems('tier4')" class="filter-btn px-3.5 py-1.5 rounded-lg text-xs font-bold font-mono uppercase tracking-wider bg-[#1d1622] hover:bg-[#2c2033] text-purple-300 border border-purple-900/50 transition-colors cursor-pointer" data-filter="tier4">
                    Tier 4 ★
                </button>
            </div>

            <div class="text-xs text-amber-200/70 font-mono">
                Ordenado por: <span class="text-amber-400 font-bold">Calidad &amp; Rareza</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6" id="products-grid">
        @foreach ($products as $product)
            @include('partials.product-card', ['product' => $product])
        @endforeach
    </div>
</div>

<script>
    function filterItems(category) {
        const cards = document.querySelectorAll('#products-grid > div');
        const buttons = document.querySelectorAll('.filter-btn');

        buttons.forEach(btn => {
            if (btn.getAttribute('data-filter') === category) {
                btn.classList.add('bg-amber-500', 'text-stone-950');
                btn.classList.remove('bg-[#1d1622]', 'text-zinc-300', 'text-purple-300');
            } else {
                btn.classList.remove('bg-amber-500', 'text-stone-950');
                btn.classList.add('bg-[#1d1622]');
                if (btn.getAttribute('data-filter') === 'tier4') {
                    btn.classList.add('text-purple-300');
                } else {
                    btn.classList.add('text-zinc-300');
                }
            }
        });

        cards.forEach(card => {
            const type = card.getAttribute('data-type');
            const quality = card.getAttribute('data-quality');

            if (category === 'all') {
                card.style.display = 'flex';
            } else if (category === 'tier4') {
                card.style.display = (quality === '4') ? 'flex' : 'none';
            } else {
                card.style.display = (type === category) ? 'flex' : 'none';
            }
        });
    }
</script>
@endsection
