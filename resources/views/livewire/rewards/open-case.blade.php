<div>
    @foreach($cases as $case)
        <section class="overflow-hidden rounded-3xl text-white shadow-sm" style="background: linear-gradient(135deg, #7c2d12 0%, #ea580c 42%, #1e3a8a 100%);" wire:key="case-{{ $case->id }}">
            <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-orange-100">Code Academy case</p>
                    @if($case->isOpen())
                        <h2 class="mt-1 text-xl font-black">{{ $case->reward_type === 'advice' ? 'A tip for the next win' : 'You opened it' }}</h2>
                        <p class="mt-2 max-w-xl text-sm text-orange-50">{{ $case->message }}</p>
                    @else
                        <h2 class="mt-1 text-xl font-black">Thank you for being a good student.</h2>
                        <p class="mt-2 max-w-xl text-sm text-orange-50">Here is a reward. Open the case. Most of them are XP. A few are a small boost or advice on how to win the next one.</p>
                    @endif
                </div>
                @if(! $case->isOpen())
                    <button type="button" wire:click="open({{ $case->id }})" wire:loading.attr="disabled" class="inline-flex shrink-0 items-center justify-center rounded-2xl bg-white px-5 py-3 text-sm font-black text-orange-700 shadow">
                        <span wire:loading.remove wire:target="open">Open case</span>
                        <span wire:loading wire:target="open">Opening…</span>
                    </button>
                @else
                    <div class="shrink-0 rounded-2xl bg-white/15 px-4 py-3 text-center">
                        <p class="text-2xl font-black">+{{ number_format($case->xp_amount ?? 0) }}</p>
                        <p class="text-[10px] font-bold uppercase tracking-wide text-orange-100">XP</p>
                    </div>
                @endif
            </div>
        </section>
    @endforeach
</div>
