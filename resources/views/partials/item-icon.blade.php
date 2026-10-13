<div class="relative flex items-center justify-center w-24 h-24 mx-auto">
    <div class="absolute inset-0 rounded-full bg-amber-500/10 blur-md pointer-events-none"></div>
    @if ($product->item_key === 'brimstone')
        <svg viewBox="0 0 64 64" class="w-20 h-20 filter drop-shadow-[0_0_8px_rgba(239,68,68,0.7)]" fill="none">
            <path d="M32 6V38M20 16H44M24 26H40" stroke="#dc2626" stroke-width="4" stroke-linecap="round"/>
            <path d="M22 46C22 51.5228 17.5228 56 12 56C6.47715 56 2 51.5228 2 46C2 40.4772 6.47715 36 12 36C22 36 28 46 32 46C36 46 42 36 52 36C57.5228 36 62 40.4772 62 46C62 51.5228 57.5228 56 52 56C46.4772 56 42 51.5228 42 46" stroke="#991b1b" stroke-width="4" stroke-linecap="round"/>
            <path d="M32 8V36M22 16H42M25 26H39" stroke="#ef4444" stroke-width="2.5" stroke-linecap="round"/>
            <circle cx="12" cy="46" r="3" fill="#f87171"/>
            <circle cx="52" cy="46" r="3" fill="#f87171"/>
        </svg>
    @elseif ($product->item_key === 'godhead')
        <svg viewBox="0 0 64 64" class="w-20 h-20 filter drop-shadow-[0_0_10px_rgba(250,204,21,0.8)]" fill="none">
            <polygon points="32,8 58,54 6,54" fill="#78350f" stroke="#f59e0b" stroke-width="3"/>
            <polygon points="32,14 54,52 10,52" fill="#fbbf24" fill-opacity="0.25"/>
            <path d="M18 38 Q32 26 46 38 Q32 50 18 38 Z" fill="#ffffff" stroke="#d97706" stroke-width="2"/>
            <circle cx="32" cy="38" r="6" fill="#38bdf8"/>
            <circle cx="32" cy="38" r="3" fill="#0369a1"/>
            <circle cx="33" cy="36" r="1.5" fill="#ffffff"/>
            <path d="M32 44 C31 48 30 52 32 56 C34 52 33 48 32 44 Z" fill="#38bdf8"/>
            <line x1="32" y1="2" x2="32" y2="7" stroke="#fef08a" stroke-width="2" stroke-linecap="round"/>
            <line x1="50" y1="14" x2="46" y2="18" stroke="#fef08a" stroke-width="2" stroke-linecap="round"/>
            <line x1="14" y1="14" x2="18" y2="18" stroke="#fef08a" stroke-width="2" stroke-linecap="round"/>
        </svg>
    @elseif ($product->item_key === 'sacred-heart')
        <svg viewBox="0 0 64 64" class="w-20 h-20 filter drop-shadow-[0_0_10px_rgba(244,63,94,0.8)]" fill="none">
            <ellipse cx="32" cy="14" rx="14" ry="4" stroke="#fbbf24" stroke-width="2.5" fill="none"/>
            <path d="M32 58 C16 46 8 36 8 26 C8 18 14 14 21 14 C26 14 30 18 32 21 C34 18 38 14 43 14 C50 14 56 18 56 26 C56 36 48 46 32 58 Z" fill="#b91c1c" stroke="#dc2626" stroke-width="2.5"/>
            <path d="M22 22 Q27 18 32 23 Q37 18 42 22 Q46 32 32 50 Q18 32 22 22 Z" fill="#ef4444" fill-opacity="0.6"/>
            <path d="M32 20 V34 M26 26 H38" stroke="#fef08a" stroke-width="2" stroke-linecap="round"/>
            <path d="M18 30 Q32 38 46 30" stroke="#7f1d1d" stroke-width="2" fill="none"/>
            <circle cx="32" cy="55" r="2" fill="#ef4444"/>
        </svg>
    @elseif ($product->item_key === 'the-d6')
        <svg viewBox="0 0 64 64" class="w-20 h-20 filter drop-shadow-[0_0_8px_rgba(220,38,38,0.6)]" fill="none">
            <rect x="10" y="10" width="44" height="44" rx="8" fill="#b91c1c" stroke="#ef4444" stroke-width="3"/>
            <rect x="14" y="14" width="36" height="36" rx="6" fill="#dc2626"/>
            <circle cx="23" cy="22" r="3.5" fill="#ffffff"/>
            <circle cx="41" cy="22" r="3.5" fill="#ffffff"/>
            <circle cx="23" cy="32" r="3.5" fill="#ffffff"/>
            <circle cx="41" cy="32" r="3.5" fill="#ffffff"/>
            <circle cx="23" cy="42" r="3.5" fill="#ffffff"/>
            <circle cx="41" cy="42" r="3.5" fill="#ffffff"/>
        </svg>
    @elseif ($product->item_key === 'magic-mushroom')
        <svg viewBox="0 0 64 64" class="w-20 h-20 filter drop-shadow-[0_0_8px_rgba(248,113,113,0.6)]" fill="none">
            <path d="M22 36 C22 36 22 54 24 56 C26 58 38 58 40 56 C42 54 42 36 42 36 Z" fill="#cbd5e1" stroke="#475569" stroke-width="2"/>
            <ellipse cx="28" cy="46" rx="1.5" ry="3.5" fill="#1e293b"/>
            <ellipse cx="36" cy="46" rx="1.5" ry="3.5" fill="#1e293b"/>
            <path d="M8 36 C8 20 18 10 32 10 C46 10 56 20 56 36 C56 38 8 38 8 36 Z" fill="#dc2626" stroke="#991b1b" stroke-width="2.5"/>
            <circle cx="32" cy="18" r="4.5" fill="#ffffff"/>
            <circle cx="18" cy="26" r="3.5" fill="#ffffff"/>
            <circle cx="46" cy="26" r="3.5" fill="#ffffff"/>
            <circle cx="24" cy="33" r="2.5" fill="#ffffff"/>
            <circle cx="40" cy="33" r="2.5" fill="#ffffff"/>
        </svg>
    @elseif ($product->item_key === 'polyphemus')
        <svg viewBox="0 0 64 64" class="w-20 h-20 filter drop-shadow-[0_0_8px_rgba(168,85,247,0.6)]" fill="none">
            <circle cx="32" cy="30" r="22" fill="#f8fafc" stroke="#475569" stroke-width="3"/>
            <path d="M14 26 Q24 28 30 29 M48 26 Q40 28 34 29 M28 14 Q30 20 31 26 M36 14 Q34 20 33 26" stroke="#ef4444" stroke-width="1.5" stroke-linecap="round"/>
            <circle cx="32" cy="30" r="11" fill="#7c3aed"/>
            <circle cx="32" cy="30" r="6" fill="#1e1b4b"/>
            <circle cx="34" cy="28" r="2.5" fill="#ffffff"/>
            <path d="M30 42 C29 48 28 54 32 58 C35 54 34 48 33 42 Z" fill="#38bdf8"/>
        </svg>
    @elseif ($product->item_key === 'mutant-spider')
        <svg viewBox="0 0 64 64" class="w-20 h-20 filter drop-shadow-[0_0_8px_rgba(147,51,234,0.6)]" fill="none">
            <ellipse cx="32" cy="32" rx="14" ry="16" fill="#18181b" stroke="#3f3f46" stroke-width="2.5"/>
            <circle cx="26" cy="26" r="2.5" fill="#a855f7"/>
            <circle cx="38" cy="26" r="2.5" fill="#a855f7"/>
            <circle cx="28" cy="34" r="2.5" fill="#a855f7"/>
            <circle cx="36" cy="34" r="2.5" fill="#a855f7"/>
            <path d="M18 24 L6 14 M18 30 L4 28 M18 36 L6 42 M18 42 L8 54" stroke="#52525b" stroke-width="3" stroke-linecap="round"/>
            <path d="M46 24 L58 14 M46 30 L60 28 M46 36 L58 42 M46 42 L56 54" stroke="#52525b" stroke-width="3" stroke-linecap="round"/>
        </svg>
    @elseif ($product->item_key === 'crickets-head')
        <svg viewBox="0 0 64 64" class="w-20 h-20 filter drop-shadow-[0_0_8px_rgba(251,191,36,0.6)]" fill="none">
            <path d="M18 24 L12 10 L26 18 Z" fill="#78350f" stroke="#451a03" stroke-width="2"/>
            <path d="M46 24 L52 10 L38 18 Z" fill="#78350f" stroke="#451a03" stroke-width="2"/>
            <ellipse cx="32" cy="36" rx="20" ry="16" fill="#b45309" stroke="#78350f" stroke-width="2.5"/>
            <ellipse cx="23" cy="34" rx="5" ry="6" fill="#0f172a"/>
            <circle cx="24" cy="32" r="2" fill="#ffffff"/>
            <ellipse cx="41" cy="34" rx="5" ry="6" fill="#0f172a"/>
            <circle cx="42" cy="32" r="2" fill="#ffffff"/>
            <polygon points="32,40 30,43 34,43" fill="#f43f5e"/>
            <path d="M30 43 Q32 46 34 43" stroke="#451a03" stroke-width="1.5" fill="none"/>
        </svg>
    @elseif ($product->item_key === 'holy-mantle')
        <svg viewBox="0 0 64 64" class="w-20 h-20 filter drop-shadow-[0_0_12px_rgba(56,189,248,0.8)]" fill="none">
            <path d="M32 6 L52 16 V32 C52 46 32 58 32 58 C32 58 12 46 12 32 V16 Z" fill="#0284c7" fill-opacity="0.3" stroke="#38bdf8" stroke-width="3"/>
            <path d="M32 14 L46 21 V32 C46 42 32 50 32 50 C32 50 18 42 18 32 V21 Z" fill="#bae6fd" fill-opacity="0.3" stroke="#e0f2fe" stroke-width="2"/>
            <path d="M32 20 V42 M24 28 H40" stroke="#ffffff" stroke-width="3" stroke-linecap="round"/>
            <circle cx="32" cy="28" r="2" fill="#38bdf8"/>
        </svg>
    @elseif ($product->item_key === 'spoon-bender')
        <svg viewBox="0 0 64 64" class="w-20 h-20 filter drop-shadow-[0_0_10px_rgba(192,132,252,0.8)]" fill="none">
            <path d="M12 28 C8 24 10 18 16 16 C22 14 26 20 28 26 L48 48 C52 52 50 56 46 56 C42 56 38 52 36 50 L24 38 Z" fill="#94a3b8" stroke="#cbd5e1" stroke-width="2.5"/>
            <ellipse cx="18" cy="22" rx="6" ry="4" fill="#e2e8f0"/>
            <path d="M10 8 Q24 4 36 12 M6 16 Q20 12 30 20 M14 42 Q28 48 40 42" stroke="#c084fc" stroke-width="2" stroke-linecap="round" fill="none"/>
            <circle cx="48" cy="18" r="2" fill="#e879f9"/>
            <circle cx="54" cy="30" r="1.5" fill="#e879f9"/>
        </svg>
    @elseif ($product->item_key === 'the-sad-onion')
        <svg viewBox="0 0 64 64" class="w-20 h-20 filter drop-shadow-[0_0_8px_rgba(147,51,234,0.6)]" fill="none">
            <path d="M32 6 Q30 18 32 22 Q34 18 32 6 Z" fill="#22c55e" stroke="#15803d" stroke-width="2"/>
            <path d="M32 18 C18 18 12 30 12 42 C12 54 20 58 32 58 C44 58 52 54 52 42 C52 30 46 18 32 18 Z" fill="#7e22ce" stroke="#581c87" stroke-width="2.5"/>
            <path d="M32 24 C22 24 18 34 18 42 C18 50 24 52 32 52 C40 52 46 50 46 42 C46 34 42 24 32 24 Z" fill="#a855f7" fill-opacity="0.4"/>
            <ellipse cx="24" cy="38" rx="2" ry="4" fill="#3b0764"/>
            <ellipse cx="40" cy="38" rx="2" ry="4" fill="#3b0764"/>
            <path d="M28 46 Q32 43 36 46" stroke="#3b0764" stroke-width="2" stroke-linecap="round" fill="none"/>
            <path d="M22 42 Q20 50 22 54 M42 42 Q44 50 42 54" stroke="#38bdf8" stroke-width="2.5" stroke-linecap="round"/>
        </svg>
    @elseif ($product->item_key === 'guppys-head')
        <svg viewBox="0 0 64 64" class="w-20 h-20 filter drop-shadow-[0_0_8px_rgba(59,130,246,0.6)]" fill="none">
            <polygon points="14,24 8,8 26,18" fill="#1e293b" stroke="#0f172a" stroke-width="2"/>
            <polygon points="50,24 56,8 38,18" fill="#1e293b" stroke="#0f172a" stroke-width="2"/>
            <ellipse cx="32" cy="36" rx="20" ry="16" fill="#334155" stroke="#1e293b" stroke-width="2.5"/>
            <line x1="20" y1="32" x2="28" y2="36" stroke="#94a3b8" stroke-width="2.5" stroke-linecap="round"/>
            <line x1="20" y1="36" x2="28" y2="32" stroke="#94a3b8" stroke-width="2.5" stroke-linecap="round"/>
            <ellipse cx="42" cy="34" rx="4" ry="5" fill="#020617"/>
            <circle cx="43" cy="33" r="1.5" fill="#38bdf8"/>
            <ellipse cx="14" cy="18" rx="4" ry="2" fill="#38bdf8" fill-opacity="0.7"/>
            <ellipse cx="50" cy="18" rx="4" ry="2" fill="#38bdf8" fill-opacity="0.7"/>
        </svg>
    @elseif ($product->item_key === 'moms-knife')
        <svg viewBox="0 0 64 64" class="w-20 h-20 filter drop-shadow-[0_0_8px_rgba(244,63,94,0.7)]" fill="none">
            <path d="M12 10 L44 10 C52 10 56 22 48 30 L22 30 L12 10 Z" fill="#e2e8f0" stroke="#94a3b8" stroke-width="2"/>
            <path d="M22 30 L10 54 L6 50 L18 28 Z" fill="#78350f" stroke="#451a03" stroke-width="2"/>
            <circle cx="12" cy="46" r="1.5" fill="#fef08a"/>
            <circle cx="16" cy="38" r="1.5" fill="#fef08a"/>
            <path d="M38 12 L48 24" stroke="#dc2626" stroke-width="2" stroke-linecap="round"/>
            <circle cx="42" cy="26" r="1" fill="#dc2626"/>
        </svg>
    @elseif ($product->item_key === 'breakfast')
        <svg viewBox="0 0 64 64" class="w-20 h-20 filter drop-shadow-[0_0_8px_rgba(255,255,255,0.5)]" fill="none">
            <polygon points="20,20 32,10 44,20" fill="#93c5fd" stroke="#3b82f6" stroke-width="2"/>
            <rect x="20" y="20" width="24" height="36" fill="#f8fafc" stroke="#64748b" stroke-width="2.5"/>
            <rect x="20" y="28" width="24" height="12" fill="#3b82f6"/>
            <text x="32" y="37" font-size="7" font-weight="bold" fill="#ffffff" text-anchor="middle" font-family="sans-serif">MILK</text>
            <circle cx="28" cy="48" r="2" fill="#e2e8f0"/>
        </svg>
    @else
        <div class="w-16 h-16 rounded-lg bg-amber-900/40 border border-amber-600/50 flex items-center justify-center text-amber-300 font-bold text-xl">
            ?
        </div>
    @endif
</div>
