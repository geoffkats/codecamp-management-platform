<div class="space-y-4">
    @foreach($cases as $case)
        <section class="overflow-hidden rounded-3xl bg-orange-600 text-white shadow-sm" wire:key="case-{{ $case->id }}">
            <div class="flex flex-col items-center gap-4 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
                <div class="text-center sm:text-left">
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
                    <button type="button" wire:click="open({{ $case->id }})" wire:loading.attr="disabled" class="flex shrink-0 flex-col items-center gap-2">
                        <img src="{{ asset('images/academy-case.png') }}" alt="Code Academy case" class="h-36 w-36 object-contain">
                        <span class="rounded-2xl bg-white px-5 py-2 text-sm font-black text-orange-700">
                            <span wire:loading.remove wire:target="open">Open case</span>
                            <span wire:loading wire:target="open">Opening…</span>
                        </span>
                    </button>
                @else
                    <div class="shrink-0 rounded-2xl bg-orange-700 px-5 py-3 text-center">
                        <p class="text-2xl font-black">+{{ number_format($case->xp_amount ?? 0) }}</p>
                        <p class="text-[10px] font-bold uppercase tracking-wide text-orange-100">XP</p>
                    </div>
                @endif
            </div>
        </section>
    @endforeach
</div>
