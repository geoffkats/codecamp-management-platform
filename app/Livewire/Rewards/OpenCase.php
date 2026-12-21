<?php

namespace App\Livewire\Rewards;

use App\Models\RewardCase;
use App\Services\RewardCaseService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class OpenCase extends Component
{
    public function open(int $caseId): void
    {
        $case = RewardCase::query()
            ->where('user_id', Auth::id())
            ->where('status', 'sealed')
            ->findOrFail($caseId);

        app(RewardCaseService::class)->open($case);
    }

    public function render()
    {
        $cases = RewardCase::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('livewire.rewards.open-case', [
            'cases' => $cases,
        ]);
    }
}
