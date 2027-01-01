{{-- Logo bergerak: diafragma lensa terbuka dan memperlihatkan pemandangan Subang --}}
<svg class="logo-gambar" viewBox="0 0 120 120" aria-hidden="true">
    <defs>
        <linearGradient id="logo-emas" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#fff3c4"/><stop offset=".35" stop-color="#fbbf24"/><stop offset=".6" stop-color="#b45309"/><stop offset="1" stop-color="#fde68a"/>
        </linearGradient>
        <linearGradient id="logo-langit" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#38bdf8"/><stop offset="1" stop-color="#fef3c7"/>
        </linearGradient>
        <linearGradient id="logo-daun" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#1f2937"/><stop offset="1" stop-color="#4b5563"/>
        </linearGradient>
        <clipPath id="logo-kaca"><circle cx="60" cy="60" r="46"/></clipPath>
    </defs>
    <circle cx="60" cy="60" r="58" fill="url(#logo-emas)"/>
    <circle cx="60" cy="60" r="49" fill="#0b2e18"/>
    <g clip-path="url(#logo-kaca)">
        <rect x="14" y="14" width="92" height="92" fill="url(#logo-langit)"/>
        <circle class="logo-matahari" cx="74" cy="48" r="11" fill="#f59e0b"/>
        <path d="M10 82 36 54h10l6 5h12l7-6 39 31v26H10z" fill="#166534"/>
        <path d="M10 84q26-12 50-2t50-4v32H10z" fill="#4ade80"/>
        <path d="M10 95q28-10 52-1t48-5" fill="none" stroke="#15803d" stroke-width="3"/>
        <g class="logo-diafragma" stroke="#9ca3af" stroke-width="1.5" fill="url(#logo-daun)">
            <g transform="translate(60 60) rotate(0)"><path class="logo-daun" d="M-70-90H70V0H-70z"/></g>
            <g transform="translate(60 60) rotate(60)"><path class="logo-daun" d="M-70-90H70V0H-70z"/></g>
            <g transform="translate(60 60) rotate(120)"><path class="logo-daun" d="M-70-90H70V0H-70z"/></g>
            <g transform="translate(60 60) rotate(180)"><path class="logo-daun" d="M-70-90H70V0H-70z"/></g>
            <g transform="translate(60 60) rotate(240)"><path class="logo-daun" d="M-70-90H70V0H-70z"/></g>
            <g transform="translate(60 60) rotate(300)"><path class="logo-daun" d="M-70-90H70V0H-70z"/></g>
        </g>
        <path class="logo-kilau" d="M-20 0h16L-34 120h-16z" fill="#fff" opacity=".65"/>
    </g>
    <path d="M28 44a36 36 0 0 1 24-20" fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round" opacity=".75"/>
</svg>
<span class="logo-tulisan">Lensa <span class="logo-angka">30</span> Subang</span>
