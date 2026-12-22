<svg
    {{ $attributes->merge(['class' => 'auth-illustration']) }}
    viewBox="0 0 560 440"
    fill="none"
    xmlns="http://www.w3.org/2000/svg"
    preserveAspectRatio="xMidYMid meet"
    aria-hidden="true"
    focusable="false"
>
    <defs>
        <radialGradient id="va-glow" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(286 212) rotate(90) scale(198)">
            <stop stop-color="#FBBF24" stop-opacity=".34" />
            <stop offset=".62" stop-color="#F59E0B" stop-opacity=".10" />
            <stop offset="1" stop-color="#F59E0B" stop-opacity="0" />
        </radialGradient>
        <linearGradient id="va-arch" x1="292" y1="62" x2="292" y2="402" gradientUnits="userSpaceOnUse">
            <stop stop-color="#176A61" />
            <stop offset="1" stop-color="#0E4842" />
        </linearGradient>
    </defs>

    <!-- Warm halo behind the neighbourhood -->
    <circle cx="286" cy="212" r="198" fill="url(#va-glow)" />

    <!-- Arched Dhaka skyline window -->
    <path d="M132 402V222C132 133 204 62 292 62C380 62 452 133 452 222V402Z" fill="url(#va-arch)" />
    <path d="M132 402V222C132 133 204 62 292 62C380 62 452 133 452 222V402Z" stroke="#5EEAD4" stroke-opacity=".22" stroke-width="2" />
    <path d="M156 402V224C156 149 218 88 292 88C366 88 428 149 428 224V402" stroke="#5EEAD4" stroke-opacity=".12" stroke-width="2" />

    <!-- Sun over the rooftops -->
    <circle cx="196" cy="170" r="40" fill="#FBBF24" fill-opacity=".9" />
    <circle cx="196" cy="170" r="54" fill="#FBBF24" fill-opacity=".14" />

    <!-- Far skyline -->
    <g fill-opacity=".95" stroke="#5EEAD4" stroke-opacity=".16" stroke-width="1.5">
        <rect x="146" y="280" width="44" height="122" rx="8" fill="#0F4E48" />
        <rect x="282" y="286" width="56" height="116" rx="8" fill="#0F524C" />
        <rect x="348" y="310" width="58" height="92" rx="8" fill="#0C4741" />
        <rect x="414" y="292" width="38" height="110" rx="8" fill="#0F524C" />
    </g>

    <!-- Windows on the far buildings -->
    <g fill="#FCD34D" fill-opacity=".8">
        <rect x="156" y="294" width="7" height="9" rx="2" />
        <rect x="172" y="294" width="7" height="9" rx="2" fill-opacity=".35" />
        <rect x="156" y="312" width="7" height="9" rx="2" fill-opacity=".35" />
        <rect x="172" y="312" width="7" height="9" rx="2" />
        <rect x="156" y="330" width="7" height="9" rx="2" />
        <rect x="172" y="330" width="7" height="9" rx="2" fill-opacity=".35" />
        <rect x="294" y="300" width="7" height="9" rx="2" fill-opacity=".4" />
        <rect x="309" y="300" width="7" height="9" rx="2" />
        <rect x="294" y="318" width="7" height="9" rx="2" />
        <rect x="309" y="318" width="7" height="9" rx="2" fill-opacity=".35" />
        <rect x="360" y="324" width="7" height="9" rx="2" fill-opacity=".35" />
        <rect x="376" y="324" width="7" height="9" rx="2" />
        <rect x="360" y="342" width="7" height="9" rx="2" fill-opacity=".35" />
        <rect x="424" y="306" width="7" height="9" rx="2" />
        <rect x="438" y="306" width="7" height="9" rx="2" fill-opacity=".35" />
    </g>
    <g fill="#5EEAD4" fill-opacity=".35">
        <rect x="188" y="312" width="7" height="9" rx="2" />
        <rect x="326" y="300" width="7" height="9" rx="2" />
        <rect x="424" y="326" width="7" height="9" rx="2" />
    </g>

    <!-- Mosque dome and minaret -->
    <rect x="200" y="304" width="42" height="98" rx="5" fill="#0D4A44" />
    <path d="M200 304C200 283 210 270 221 270C232 270 242 283 242 304Z" fill="#F59E0B" />
    <path d="M221 270V256" stroke="#FFF7E8" stroke-width="2.4" stroke-linecap="round" />
    <path d="M221 258C225 255 229 257 229 260C226 261 222 260 221 258Z" fill="#FFF7E8" />
    <rect x="247" y="266" width="9" height="136" rx="4.5" fill="#0F4E48" />
    <path d="M246 266C246 258 251.5 252 251.5 252C251.5 252 257 258 257 266Z" fill="#5EEAD4" />
    <rect x="244" y="296" width="15" height="5" rx="2.5" fill="#5EEAD4" fill-opacity=".55" />
    <path d="M221 324V356" stroke="#5EEAD4" stroke-opacity=".35" stroke-width="2" />
    <rect x="211" y="280" width="6" height="10" rx="3" fill="#FEF3C7" fill-opacity=".9" />

    <!-- Ground -->
    <ellipse cx="290" cy="400" rx="232" ry="30" fill="#072A27" fill-opacity=".55" />

    <!-- Dotted route from a nearby household to the phone -->
    <path d="M190 244C238 210 320 212 378 238" stroke="#FCD34D" stroke-width="2.4" stroke-dasharray="1 9" stroke-linecap="round" stroke-opacity=".85" />
    <g transform="translate(168 238)">
        <path d="M0 18C-10 7-16 -1-16 -9A16 16 0 1 1 16 -9C16 -1 10 7 0 18Z" fill="#F59E0B" />
        <circle cx="0" cy="-9" r="6" fill="#FFF7E8" />
    </g>

    <!-- Potted plant on the left -->
    <g transform="translate(56 316)">
        <path d="M10 34H54L49 68C47 72 44 74 40 74H24C20 74 17 72 15 68Z" fill="#C9794A" />
        <path d="M8 30C8 27 10 25 13 25H51C54 25 56 27 56 30V36C56 39 54 41 51 41H13C10 41 8 39 8 36Z" fill="#E7A46C" />
        <path d="M32 26C24 16 12 14 4 2C18 0 30 10 32 26Z" fill="#2DD4BF" />
        <path d="M32 26C32 12 38 2 48 -4C54 8 46 22 32 26Z" fill="#5EEAD4" />
        <path d="M32 26C44 26 54 32 60 42C46 44 36 38 32 26Z" fill="#0D9488" />
    </g>

    <!-- Toolbox in the foreground -->
    <g transform="translate(152 356)">
        <ellipse cx="42" cy="49" rx="46" ry="7" fill="#072A27" fill-opacity=".4" />
        <path d="M22 14C22 4 30 0 42 0C54 0 62 4 62 14" stroke="#0B3B36" stroke-width="7" stroke-linecap="round" />
        <rect x="0" y="20" width="84" height="28" rx="8" fill="#F59E0B" />
        <rect x="-3" y="10" width="90" height="16" rx="8" fill="#FBBF24" />
        <rect x="34" y="16" width="16" height="14" rx="4" fill="#D97706" />
        <rect x="10" y="30" width="16" height="4" rx="2" fill="#FDE68A" fill-opacity=".75" />
    </g>

    <!-- Verified local pro checking job requests on his phone -->
    <ellipse cx="352" cy="398" rx="44" ry="9" fill="#072A27" fill-opacity=".42" />
    <rect x="328" y="318" width="24" height="72" rx="10" fill="#EAD9BD" />
    <rect x="355" y="318" width="24" height="72" rx="10" fill="#EAD9BD" />
    <rect x="320" y="386" width="36" height="14" rx="7" fill="#3B2E25" />
    <rect x="350" y="386" width="38" height="14" rx="7" fill="#3B2E25" />

    <path d="M327 252C327 240 338 232 352 232C366 232 377 240 377 252L376 320C362 328 340 328 327 320Z" fill="#FFF7E8" />
    <path d="M327 252C327 241 337 233 352 233C367 233 377 241 377 252L376 320C362 327 342 327 327 320Z" fill="#14B8A6" />
    <path d="M344 233H360L358 325C353 326 349 326 345 325Z" fill="#FFF7E8" />
    <rect x="331" y="262" width="11" height="14" rx="2.5" fill="#FFF7E8" />
    <rect x="333.5" y="266" width="6" height="1.8" rx=".9" fill="#14B8A6" />
    <rect x="333.5" y="270.5" width="4" height="1.6" rx=".8" fill="#CBD5E1" />
    <rect x="360" y="284" width="12" height="15" rx="3" fill="#0F766E" />
    <rect x="332" y="284" width="12" height="15" rx="3" fill="#0F766E" />

    <!-- Tool belt -->
    <rect x="325" y="313" width="56" height="11" rx="5.5" fill="#D97706" />
    <rect x="346" y="311" width="10" height="15" rx="3" fill="#FCD34D" />
    <rect x="363" y="316" width="17" height="22" rx="5" fill="#B45309" />
    <g transform="rotate(16 371 316)">
        <rect x="368" y="290" width="6" height="28" rx="3" fill="#E2E8F0" />
        <path d="M365 294C365 289 369 286 374 288L372 293L369 292L369 294Z" fill="#E2E8F0" />
    </g>

    <!-- Waving arm and phone arm -->
    <path d="M329 256C317 250 310 236 309 222" stroke="#FFF7E8" stroke-width="15" stroke-linecap="round" />
    <circle cx="309" cy="214" r="9" fill="#E3B183" />
    <path d="M297 197C294 202 293 209 294 216" stroke="#FCD34D" stroke-width="2.4" stroke-linecap="round" stroke-opacity=".85" />
    <path d="M290 211C288 216 288 222 290 227" stroke="#FCD34D" stroke-width="2.4" stroke-linecap="round" stroke-opacity=".6" />

    <path d="M375 256C388 262 394 278 392 292" stroke="#FFF7E8" stroke-width="15" stroke-linecap="round" />

    <!-- Head (faceless) -->
    <rect x="343" y="220" width="18" height="16" rx="7" fill="#D9A273" />
    <ellipse cx="352" cy="206" rx="21" ry="24" fill="#E3B183" />
    <circle cx="331" cy="209" r="5" fill="#E3B183" />
    <circle cx="373" cy="209" r="5" fill="#E3B183" />
    <path d="M330 204C329 188 338 178 352 178C367 178 376 189 374 205C368 195 360 192 352 192C343 192 336 196 330 204Z" fill="#26302C" />

    <!-- Big phone with live job requests -->
    <g transform="translate(414 264) rotate(6)">
        <rect x="-33" y="-56" width="66" height="112" rx="16" fill="#072A27" />
        <rect x="-29" y="-51" width="58" height="102" rx="12" fill="#F0FDFA" />
        <rect x="-9" y="-47" width="18" height="4" rx="2" fill="#0B3B36" fill-opacity=".35" />
        <rect x="-23" y="-38" width="46" height="24" rx="8" fill="#FFFFFF" stroke="#CCFBF1" stroke-width="1.6" />
        <circle cx="-12" cy="-26" r="7" fill="#FEF3C7" />
        <path d="M-12 -31C-15 -31 -17 -28.6 -17 -25.5V-22L-18.6 -20H-5.4L-7 -22V-25.5C-7 -28.6 -9 -31 -12 -31Z" fill="#D97706" />
        <rect x="-1" y="-30" width="18" height="4" rx="2" fill="#CBD5E1" />
        <rect x="-1" y="-23" width="12" height="3.5" rx="1.75" fill="#E2E8F0" />
        <rect x="-23" y="-8" width="46" height="24" rx="8" fill="#CCFBF1" />
        <circle cx="-12" cy="4" r="7" fill="#0F766E" />
        <path d="M-12 7C-14.5 5 -16 2.8 -16 .8A4 4 0 1 1 -8 .8C-8 2.8 -9.5 5 -12 7Z" fill="#FFFFFF" />
        <rect x="-1" y="0" width="18" height="4" rx="2" fill="#0F766E" fill-opacity=".55" />
        <rect x="-1" y="7" width="11" height="3.5" rx="1.75" fill="#0F766E" fill-opacity=".3" />
        <rect x="-23" y="22" width="46" height="18" rx="8" fill="#FEF3C7" />
        <circle cx="-12" cy="31" r="5.5" fill="#F59E0B" />
        <path d="M-12 28V34M-14.6 29.4L-9.4 32.6M-9.4 29.4L-14.6 32.6" stroke="#FFFFFF" stroke-width="1.6" stroke-linecap="round" />
        <rect x="-1" y="27" width="16" height="4" rx="2" fill="#D97706" fill-opacity=".65" />
        <rect x="-1" y="34" width="10" height="3.5" rx="1.75" fill="#D97706" fill-opacity=".3" />
    </g>
    <circle cx="392" cy="290" r="8.5" fill="#E3B183" />

    <!-- Floating new job card -->
    <g class="auth-svg-float">
        <rect x="30" y="110" width="132" height="68" rx="18" fill="#FFFFFF" />
        <rect x="44" y="126" width="36" height="36" rx="12" fill="#FEF3C7" />
        <path d="M62 135C56.5 135 53 139 53 145V150L50.5 153H73.5L71 150V145C71 139 67.5 135 62 135Z" fill="#D97706" />
        <circle cx="62" cy="156" r="2.6" fill="#D97706" />
        <rect x="91" y="130" width="52" height="6" rx="3" fill="#CBD5E1" />
        <rect x="91" y="142" width="32" height="5" rx="2.5" fill="#E2E8F0" />
        <rect x="91" y="154" width="32" height="12" rx="6" fill="#CCFBF1" />
        <circle cx="98" cy="160" r="2.5" fill="#0F766E" />
        <rect x="103" y="158.5" width="13" height="3" rx="1.5" fill="#0F766E" fill-opacity=".65" />
    </g>

    <!-- Floating NID-verified pill -->
    <g class="auth-svg-float auth-svg-float-delay">
        <rect x="436" y="126" width="104" height="44" rx="22" fill="#FFFFFF" />
        <circle cx="458" cy="148" r="15" fill="#CCFBF1" />
        <path d="M458 140L465 143V148.5C465 152.6 462 155.5 458 157C454 155.5 451 152.6 451 148.5V143Z" fill="#0F766E" />
        <path d="M455.2 148.2L457.3 150.3L461 146.4" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
        <rect x="480" y="140" width="40" height="6" rx="3" fill="#CBD5E1" />
        <rect x="480" y="151" width="24" height="5" rx="2.5" fill="#E2E8F0" />
    </g>

    <!-- Floating payout card -->
    <g class="auth-svg-float">
        <rect x="414" y="332" width="116" height="66" rx="18" fill="#FFFFFF" />
        <rect x="428" y="346" width="36" height="36" rx="12" fill="#CCFBF1" />
        <path d="M441 370L451 360M451 360H443M451 360V368" stroke="#0F766E" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" />
        <rect x="474" y="351" width="40" height="6" rx="3" fill="#CBD5E1" />
        <rect x="474" y="363" width="26" height="5" rx="2.5" fill="#E2E8F0" />
        <rect x="474" y="376" width="28" height="10" rx="5" fill="#FEF3C7" />
        <circle cx="480" cy="381" r="2.2" fill="#D97706" />
        <rect x="485" y="379.8" width="11" height="2.6" rx="1.3" fill="#D97706" fill-opacity=".65" />
    </g>

    <!-- Sparkles -->
    <g class="auth-svg-twinkle" fill="#FCD34D">
        <path d="M0 -9Q1.2 -1.2 9 0Q1.2 1.2 0 9Q-1.2 1.2 -9 0Q-1.2 -1.2 0 -9Z" transform="translate(188 106)" />
        <path d="M0 -6Q.8 -.8 6 0Q.8 .8 0 6Q-.8 .8 -6 0Q-.8 -.8 0 -6Z" transform="translate(470 236)" fill="#5EEAD4" />
    </g>
    <circle cx="86" cy="232" r="4" fill="#5EEAD4" fill-opacity=".7" />
    <circle cx="534" cy="290" r="5" fill="#FCD34D" fill-opacity=".55" />
    <circle cx="486" cy="102" r="3" fill="#FFFFFF" fill-opacity=".5" />
</svg>
