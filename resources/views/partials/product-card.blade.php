<div class="group relative flex flex-col justify-between bg-gradient-to-b from-[#241d24] to-[#18131a] border-2 border-[#3d3142] hover:border-[#f59e0b] rounded-xl p-5 shadow-2xl transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_0_25px_rgba(245,158,11,0.25)]"
     data-price="{{ $product->price }}"
     data-quality="{{ $product->quality }}"
     data-type="{{ $product->item_type }}">
    <div>
        <div class="flex items-center justify-between gap-2 mb-3">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded text-xs font-semibold uppercase tracking-wider
                @if ($product->quality === 4) bg-purple-950/80 text-purple-300 border border-purple-500/50 shadow-[0_0_8px_rgba(168,85,247,0.4)]
                @elseif ($product->quality === 3) bg-sky-950/80 text-sky-300 border border-sky-500/50
                @elseif ($product->quality === 2) bg-emerald-950/80 text-emerald-300 border border-emerald-500/50
                @else bg-zinc-800 text-zinc-300 border border-zinc-600/50
                @endif">
                <span>Tier {{ $product->quality }}</span>
                <span class="text-amber-400">★</span>
            </span>

            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-mono
                @if ($product->item_type === 'Active') bg-amber-950/70 text-amber-300 border border-amber-600/40
                @else bg-zinc-900/80 text-zinc-400 border border-zinc-700/50
                @endif">
                {{ $product->item_type }}
                @if ($product->charges)
                    <span class="text-amber-400 font-bold">({{ $product->charges }})</span>
                @endif
            </span>
        </div>

        <div class="relative py-4 my-2 flex flex-col items-center justify-center">
            <div class="transform group-hover:scale-110 transition-transform duration-300">
                @include('partials.item-icon', ['product' => $product])
            </div>
            <div class="w-24 h-4 bg-gradient-to-r from-transparent via-[#3a2f3d] to-transparent rounded-full blur-[2px] mt-1"></div>
        </div>

        <div class="text-center mt-2">
            <h3 class="text-lg font-bold text-amber-100 tracking-wide font-serif group-hover:text-amber-400 transition-colors">
                {{ $product->name }}
            </h3>
            <p class="text-xs italic text-amber-200/70 font-mono mt-0.5">
                "{{ $product->quote }}"
            </p>
        </div>

        <p class="text-xs text-zinc-400 text-center mt-3 leading-relaxed min-h-[40px] px-1">
            {{ $product->description }}
        </p>
    </div>

    <div class="mt-5 pt-4 border-t border-[#342938] flex items-center justify-between gap-3">
        <div class="flex items-center gap-2 bg-[#120e14] px-3 py-1.5 rounded-lg border border-[#2e2333]">
            <div class="w-6 h-6 rounded-full bg-gradient-to-br from-yellow-300 via-amber-400 to-yellow-600 flex items-center justify-center text-amber-950 font-black text-xs shadow-[0_0_8px_rgba(250,204,21,0.6)] border border-yellow-200">
                ¢
            </div>
            <div class="flex flex-col leading-none">
                <span class="text-base font-extrabold text-amber-300 font-mono">{{ $product->price }}</span>
                <span class="text-[9px] uppercase tracking-wider text-amber-400/60 font-semibold">Monedas</span>
            </div>
        </div>

        <button type="button"
                onclick="buyItem('{{ addslashes($product->name) }}', {{ $product->price }})"
                class="flex-1 inline-flex items-center justify-center gap-1.5 bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-500 hover:to-amber-600 active:scale-95 text-stone-950 font-black text-xs uppercase tracking-wider py-2.5 px-3 rounded-lg shadow-lg hover:shadow-[0_0_15px_rgba(245,158,11,0.5)] transition-all cursor-pointer">
            <span>Comprar</span>
        </button>
    </div>
</div>
