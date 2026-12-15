<?php

namespace App\Livewire\Admin\DailyReports;

use App\Models\CodeCamp;
use App\Models\Course;
use App\Models\DailyReport;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
class Index extends Component
{
    use WithPagination;

    public $date;
    public $courseId;
    #[Url(as: 'camp')]
    public $campId;
    public $instructorId;
    public $status;

    public function mount(): void
    {
        // Ensure only admin/supervisor enter
        $user = Auth::user();
        if (!(method_exists($user, 'hasRole') && ($user->hasRole('admin') || $user->hasRole('supervisor')))) {
            abort(403);
        }
    }

    public function updating($field): void
    {
        if (in_array($field, ['date', 'courseId', 'campId', 'instructorId', 'status'], true)) {
            $this->resetPage();
        }
    }

    public function render()
    {
        $query = DailyReport::with(['course:id,title', 'instructor:id,name', 'camp:id,name'])
            ->withCount('comments')
            ->addSelect([
                'classes_that_day' => DailyReport::query()
                    ->from('daily_reports as day_classes')
                    ->selectRaw('count(*)')
                    ->whereColumn('day_classes.instructor_id', 'daily_reports.instructor_id')
                    ->whereColumn('day_classes.report_date', 'daily_reports.report_date'),
            ])
            ->orderByDesc('report_date')
            ->orderBy('instructor_id')
            ->orderByDesc('submitted_at');

        if ($this->date) {
            $query->whereDate('report_date', $this->date);
        }
        if ($this->courseId) {
            $query->where('course_id', $this->courseId);
        }
        if ($this->campId) {
            $query->where('camp_id', $this->campId);
        }
        if ($this->instructorId) {
            $query->where('instructor_id', $this->instructorId);
        }
        if ($this->status) {
            $query->where('status', $this->status);
        }

        return view('livewire.admin.daily-reports.index', [
            'reports'     => $query->paginate(15),
            'courses'     => Course::orderBy('title')->get(['id', 'title']),
            'camps'       => CodeCamp::orderByDesc('start_date')->get(['id', 'name']),
            'instructors' => User::whereHas('roles', function ($q) {
                $q->whereIn('name', ['teacher', 'ict_teacher'])->orWhere('name', 'instructor');
            })->orderBy('name')->get(['id', 'name']),
        ]);
    }
}
