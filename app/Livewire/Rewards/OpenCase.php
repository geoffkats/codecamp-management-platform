<?php

namespace App\Livewire\Rewards;

use App\Models\RewardCase;
use App\Services\RewardCaseService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class OpenCase extends Component
{
    public bool $visible = false;

    public ?int $justOpenedId = null;

    public function mount(): void
    {
        $hasSealed = RewardCase::query()
            ->where('user_id', Auth::id())
            ->where('status', 'sealed')
            ->exists();

        if ($hasSealed && ! session()->get('academy_case_popup')) {
            $this->visible = true;
            session(['academy_case_popup' => true]);
        }
    }

    public function show(): void
    {
        $this->justOpenedId = null;
        $this->visible = true;
    }

    public function hide(): void
    {
        $this->visible = false;
    }

    public function open(int $caseId): void
    {
        $case = RewardCase::query()
            ->where('user_id', Auth::id())
            ->where('status', 'sealed')
            ->findOrFail($caseId);

        $opened = app(RewardCaseService::class)->open($case);
        $this->justOpenedId = $opened->id;
        $this->visible = true;
    }

    public function render()
    {
        $sealed = RewardCase::query()
            ->where('user_id', Auth::id())
            ->where('status', 'sealed')
            ->latest()
            ->get();

        $revealed = $this->justOpenedId
            ? RewardCase::query()->where('user_id', Auth::id())->find($this->justOpenedId)
            : null;

        $focus = $this->visible ? ($revealed ?? $sealed->first()) : null;

        return view('livewire.rewards.open-case', [
            'sealed' => $sealed,
            'focus' => $focus,
        ]);
    }
}
