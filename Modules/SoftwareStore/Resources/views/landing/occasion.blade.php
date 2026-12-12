{{--
    The decoration of an occasion on a day with a real sale: a lantern coming down in Ramadan, a sheep walking and
    jumping at Eid al-Adha, a cannon firing on October 6. Drawn here as inline SVG with inline CSS (these views are not
    in the CSS build), never in the way of a click, and still when the visitor asked for less motion.
    $occasion is the occasion's key.
--}}
@php($scene = ['ramadan' => 'lantern', 'eid_al_adha' => 'sheep', 'october_6' => 'cannon'][$occasion] ?? null)
@if ($scene)
    @once
        <style>
            .cbx-scene { position: fixed; z-index: 30; pointer-events: none; }
            .cbx-lantern { top: 0; inset-inline-end: 6%; width: 96px; transform-origin: 50% 0; animation: cbx-drop 1.6s cubic-bezier(.3, 1.4, .5, 1) both, cbx-swing 4s ease-in-out 1.6s infinite; }
            .cbx-sheep { bottom: 8px; left: 0; width: 130px; animation: cbx-walk 16s linear infinite; }
            .cbx-sheep svg { animation: cbx-hop .7s ease-in-out infinite; }
            .cbx-cannon { bottom: 10px; inset-inline-start: 14px; width: 200px; }
            .cbx-cannon .barrel { transform-origin: 20% 60%; animation: cbx-recoil 4s ease-out infinite; }
            .cbx-cannon .puff { transform-origin: 100% 50%; opacity: 0; animation: cbx-smoke 4s ease-out infinite; }
            @keyframes cbx-drop { from { transform: translateY(-130%); } to { transform: translateY(0); } }
            @keyframes cbx-swing { 0%, 100% { transform: rotate(-7deg); } 50% { transform: rotate(7deg); } }
            /* the sheep faces left: walking right it is turned round, walking back it is as drawn */
            @keyframes cbx-walk { from { transform: translateX(-160px) scaleX(-1); } 49% { transform: translateX(calc(100vw - 20px)) scaleX(-1); } 50% { transform: translateX(calc(100vw - 20px)) scaleX(1); } 99% { transform: translateX(-160px) scaleX(1); } to { transform: translateX(-160px) scaleX(-1); } }
            @keyframes cbx-hop { 0%, 100% { transform: translateY(0) rotate(0); } 50% { transform: translateY(-20px) rotate(-4deg); } }
            @keyframes cbx-recoil { 0%, 8%, 100% { transform: translateX(0); } 12% { transform: translateX(-9px); } 30% { transform: translateX(0); } }
            @keyframes cbx-smoke { 0%, 8% { opacity: 0; transform: scale(.2); } 14% { opacity: .9; transform: scale(1); } 60%, 100% { opacity: 0; transform: scale(2.6) translateX(14px); } }
            @media (prefers-reduced-motion: reduce) { .cbx-scene, .cbx-scene svg, .cbx-cannon .barrel, .cbx-cannon .puff { animation: none !important; } .cbx-sheep { left: 12px; } .cbx-cannon .puff { display: none; } }
        </style>
    @endonce
    @if ($scene === 'lantern')
        {{-- a hanging lantern (فانوس) --}}
        <div class="cbx-scene cbx-lantern" aria-hidden="true">
            <svg viewBox="0 0 74 150" xmlns="http://www.w3.org/2000/svg">
                <line x1="37" y1="0" x2="37" y2="30" stroke="#8a6a1f" stroke-width="2.5"/>
                <path d="M27 30h20l-3 10H30z" fill="#b8860b"/>
                <path d="M30 40h14l8 16v34l-8 16H30l-8-16V56z" fill="#f6c453" stroke="#b8860b" stroke-width="2.5"/>
                <path d="M37 40v66M24 62h26M24 84h26" stroke="#b8860b" stroke-width="1.6" opacity=".7"/>
                <ellipse cx="37" cy="73" rx="9" ry="14" fill="#fff6c9" opacity=".95"/>
                <path d="M30 106h14l3 8H27z" fill="#b8860b"/>
                <circle cx="37" cy="120" r="3.5" fill="#b8860b"/>
                <path d="M37 123v20" stroke="#b8860b" stroke-width="2"/><circle cx="37" cy="146" r="3" fill="#f6c453" stroke="#b8860b" stroke-width="1.5"/>
            </svg>
        </div>
    @elseif ($scene === 'sheep')
        {{-- a sheep (خروف العيد) walking along the bottom of the page, hopping as it goes --}}
        <div class="cbx-scene cbx-sheep" aria-hidden="true">
            <svg viewBox="0 0 96 70" xmlns="http://www.w3.org/2000/svg">
                <rect x="24" y="48" width="7" height="20" rx="3" fill="#4b3a2a"/><rect x="38" y="48" width="7" height="20" rx="3" fill="#4b3a2a"/>
                <rect x="58" y="48" width="7" height="20" rx="3" fill="#4b3a2a"/><rect x="70" y="48" width="7" height="20" rx="3" fill="#4b3a2a"/>
                <g fill="#fbfaf6" stroke="#d6d1c4" stroke-width="2">
                    <circle cx="30" cy="36" r="14"/><circle cx="46" cy="30" r="15"/><circle cx="62" cy="32" r="15"/><circle cx="72" cy="42" r="12"/><circle cx="40" cy="46" r="12"/><circle cx="56" cy="46" r="12"/>
                </g>
                <ellipse cx="16" cy="38" rx="11" ry="12" fill="#4b3a2a"/><circle cx="12" cy="35" r="2.2" fill="#fff"/><circle cx="12" cy="35" r="1" fill="#000"/>
                <ellipse cx="25" cy="30" rx="5" ry="3" fill="#4b3a2a" transform="rotate(-25 25 30)"/>
                <path d="M9 44q4 3 8 0" stroke="#fff" stroke-width="1.6" fill="none" stroke-linecap="round"/>
            </svg>
        </div>
    @else
        {{-- a cannon on October 6, firing every few seconds --}}
        <div class="cbx-scene cbx-cannon" aria-hidden="true">
            <svg viewBox="0 0 150 90" xmlns="http://www.w3.org/2000/svg">
                <g class="puff"><circle cx="146" cy="30" r="12" fill="#d9d9d9"/><circle cx="136" cy="22" r="9" fill="#ececec"/><circle cx="140" cy="38" r="8" fill="#e4e4e4"/></g>
                <g class="barrel"><rect x="28" y="26" width="104" height="22" rx="8" fill="#3d4650" transform="rotate(-14 50 40)"/><rect x="114" y="22" width="14" height="26" rx="5" fill="#2c343c" transform="rotate(-14 120 36)"/></g>
                <circle cx="42" cy="66" r="19" fill="#6b4a2b" stroke="#4a3219" stroke-width="3"/><circle cx="42" cy="66" r="6" fill="#4a3219"/>
                <path d="M42 47v38M23 66h38M29 53l26 26M55 53L29 79" stroke="#4a3219" stroke-width="2"/>
                <rect x="14" y="80" width="70" height="6" rx="3" fill="#3a2a18"/>
            </svg>
        </div>
    @endif
@endif
