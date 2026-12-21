<div class="ccase-root {{ ($sealed->isEmpty() && ! $focus) ? 'ccase-root-off' : '' }}">
    <style>
        .ccase-root { display: inline-flex; align-items: center; }
        .ccase-root-off { display: none; }
        .ccase-chip {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 52px;
            padding: 4px 14px 4px 4px;
            border: 0;
            border-radius: 999px;
            background: #fff;
            color: #c2410c;
            font-weight: 800;
            letter-spacing: .04em;
            text-transform: uppercase;
            font-size: 12px;
            cursor: pointer;
            box-shadow: 0 8px 18px rgba(0, 0, 0, .18);
        }
        .ccase-chip img { width: 44px; height: 44px; object-fit: contain; animation: ccase-bob 2.4s ease-in-out infinite; }
        .ccase-chip-dot {
            position: absolute;
            top: 6px;
            right: 8px;
            width: 10px;
            height: 10px;
            border-radius: 999px;
            background: #facc15;
            box-shadow: 0 0 0 4px rgba(250, 204, 21, .35);
        }
        .ccase-overlay {
            position: fixed;
            inset: 0;
            z-index: 80;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(12, 6, 24, .78);
        }
        .ccase-modal {
            position: relative;
            width: min(440px, 100%);
            overflow: hidden;
            border-radius: 28px;
            background: #ea580c;
            color: #fff;
            text-align: center;
            padding: 28px 24px 22px;
            box-shadow: 0 30px 70px rgba(0, 0, 0, .45);
            animation: ccase-in .38s cubic-bezier(.2, .8, .2, 1);
        }
        .ccase-close {
            position: absolute;
            top: 14px;
            right: 14px;
            width: 36px;
            height: 36px;
            border: 0;
            border-radius: 999px;
            background: rgba(255, 255, 255, .18);
            color: #fff;
            font-size: 20px;
            line-height: 1;
            cursor: pointer;
        }
        .ccase-kicker {
            margin: 0;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .22em;
            text-transform: uppercase;
            color: #ffedd5;
        }
        .ccase-title {
            margin: 8px 0 0;
            font-size: 28px;
            line-height: 1.15;
            font-weight: 900;
        }
        .ccase-copy {
            margin: 10px auto 0;
            max-width: 340px;
            font-size: 14px;
            line-height: 1.45;
            color: #ffedd5;
        }
        .ccase-stage {
            position: relative;
            height: 210px;
            margin-top: 8px;
        }
        .ccase-stage img {
            position: relative;
            z-index: 1;
            display: block;
            width: 190px;
            height: 190px;
            margin: 0 auto;
            object-fit: contain;
            animation: ccase-bob 2.2s ease-in-out infinite;
            filter: drop-shadow(0 18px 0 rgba(124, 45, 18, .28));
        }
        .ccase-glow {
            position: absolute;
            left: 50%;
            bottom: 18px;
            width: 140px;
            height: 22px;
            transform: translateX(-50%);
            border-radius: 999px;
            background: #9a3412;
            opacity: .45;
        }
        .ccase-spark {
            position: absolute;
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: #fde68a;
            animation: ccase-spark 1.8s ease-in-out infinite;
        }
        .ccase-spark:nth-child(1) { top: 28px; left: 54px; }
        .ccase-spark:nth-child(2) { top: 18px; right: 70px; animation-delay: .3s; background: #fff; }
        .ccase-spark:nth-child(3) { top: 78px; left: 36px; animation-delay: .6s; }
        .ccase-spark:nth-child(4) { top: 64px; right: 34px; animation-delay: .15s; background: #fff; }
        .ccase-spark:nth-child(5) { bottom: 46px; left: 78px; animation-delay: .45s; }
        .ccase-spark:nth-child(6) { bottom: 58px; right: 84px; animation-delay: .75s; background: #fff; }
        .ccase-open {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 180px;
            height: 52px;
            margin-top: 4px;
            border: 0;
            border-radius: 999px;
            background: #fff;
            color: #c2410c;
            font-size: 16px;
            font-weight: 900;
            cursor: pointer;
            box-shadow: 0 10px 0 #9a3412;
        }
        .ccase-open:active { transform: translateY(4px); box-shadow: 0 6px 0 #9a3412; }
        .ccase-score {
            margin: 18px 0 0;
            font-size: 64px;
            line-height: .9;
            font-weight: 900;
            animation: ccase-pop .45s cubic-bezier(.2, .8, .2, 1);
        }
        .ccase-score span {
            display: block;
            margin-top: 6px;
            font-size: 13px;
            letter-spacing: .18em;
            color: #ffedd5;
        }
        .ccase-boost {
            display: inline-block;
            margin-top: 14px;
            padding: 6px 12px;
            border-radius: 999px;
            background: #9a3412;
            font-size: 13px;
            font-weight: 800;
        }
        @keyframes ccase-in {
            from { transform: translateY(18px) scale(.94); opacity: 0; }
            to { transform: none; opacity: 1; }
        }
        @keyframes ccase-bob {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }
        @keyframes ccase-spark {
            0%, 100% { transform: translateY(0) scale(1); opacity: .4; }
            50% { transform: translateY(-10px) scale(1.4); opacity: 1; }
        }
        @keyframes ccase-pop {
            from { transform: scale(.6); opacity: 0; }
            to { transform: none; opacity: 1; }
        }
        @media (prefers-reduced-motion: reduce) {
            .ccase-chip img, .ccase-stage img, .ccase-spark, .ccase-modal, .ccase-score { animation: none; }
        }
    </style>

    @if($sealed->isNotEmpty())
        <button type="button" class="ccase-chip" wire:click="show">
            <img src="{{ asset('images/academy-case.png') }}" alt="">
            <span>Case</span>
            <span class="ccase-chip-dot"></span>
        </button>
    @endif

    @if($focus)
        @teleport('body')
            <div class="ccase-overlay" wire:click.self="hide" wire:keydown.escape.window="hide">
                <div class="ccase-modal" role="dialog" aria-modal="true" aria-labelledby="ccase-title">
                    <button type="button" class="ccase-close" wire:click="hide" aria-label="Close">×</button>

                    @if($focus->isOpen())
                        <p class="ccase-kicker">Code Academy case</p>
                        <h2 id="ccase-title" class="ccase-title">
                            {{ $focus->reward_type === 'advice' ? 'A tip for the next win' : 'You opened it' }}
                        </h2>
                        <p class="ccase-score">
                            +{{ number_format($focus->xp_amount ?? 0) }}
                            <span>XP</span>
                        </p>
                        @if($focus->reward_type === 'multiplier' && $focus->multiplier)
                            <p class="ccase-boost">{{ rtrim(rtrim(number_format((float) $focus->multiplier, 2), '0'), '.') }}x boost for 24 hours</p>
                        @endif
                        <p class="ccase-copy">{{ $focus->message }}</p>
                        <button type="button" class="ccase-open" wire:click="hide">Let's go</button>
                    @else
                        <p class="ccase-kicker">Code Academy case</p>
                        <h2 id="ccase-title" class="ccase-title">Thank you for being a good student.</h2>
                        <div class="ccase-stage">
                            <span class="ccase-spark"></span>
                            <span class="ccase-spark"></span>
                            <span class="ccase-spark"></span>
                            <span class="ccase-spark"></span>
                            <span class="ccase-spark"></span>
                            <span class="ccase-spark"></span>
                            <span class="ccase-glow"></span>
                            <img src="{{ asset('images/academy-case.png') }}" alt="Code Academy case">
                        </div>
                        <p class="ccase-copy">Here is a reward. Open the case. Most of them are XP. A few are a small boost or advice on how to win the next one.</p>
                        <button type="button" class="ccase-open" wire:click="open({{ $focus->id }})" wire:loading.attr="disabled" wire:target="open">
                            <span wire:loading.remove wire:target="open">Open case</span>
                            <span wire:loading wire:target="open">Opening…</span>
                        </button>
                    @endif
                </div>
            </div>
        @endteleport
    @endif
</div>
