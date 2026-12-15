<div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 space-y-6">

    @if(session('message'))
        <div class="flex items-center gap-3 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-xl text-green-800 dark:text-green-200 text-sm">
            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            {{ session('message') }}
        </div>
    @endif
    @if(session('error'))
        <div class="flex items-center gap-3 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl text-red-800 dark:text-red-200 text-sm">
            {{ session('error') }}
        </div>
    @endif

    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Daily Class Report</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Fill every class you taught on this page, then submit them all together.</p>
        </div>
        <button wire:click="save"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-orange-600 hover:bg-orange-700 text-white text-sm font-semibold rounded-xl transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Submit all classes
        </button>
    </div>

    @if($todaysReports->isNotEmpty())
        <div class="rounded-2xl border border-orange-200 bg-orange-50 p-4 dark:border-orange-900/50 dark:bg-orange-950/30">
            <p class="text-sm font-semibold text-orange-900 dark:text-orange-200">{{ $todaysReports->count() }} {{ \Illuminate\Support\Str::plural('class', $todaysReports->count()) }} already reported for {{ \Illuminate\Support\Carbon::parse($reportDate)->format('D j M') }}</p>
            <ul class="mt-2 space-y-1 text-sm text-orange-800 dark:text-orange-300">
                @foreach($todaysReports as $todayReport)
                    <li>{{ $todayReport->course?->title ?? 'Class' }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm p-6">
        <h2 class="text-sm font-bold uppercase tracking-widest text-gray-400 dark:text-gray-500 mb-4">Date</h2>
        <div class="max-w-xs">
            <input type="date" wire:model.live="reportDate"
                   class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-orange-500 focus:border-transparent" />
            @error('reportDate') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
        </div>
    </div>

    @foreach($classes as $index => $class)
        @php
            $classStudents = $studentLists[$index] ?? collect();
            $alreadyReported = $todaysReports->contains(fn ($report) => (int) $report->course_id === (int) ($class['courseId'] ?? 0));
            $present = collect($class['attendance'] ?? [])->where('status', 'present')->count();
            $late = collect($class['attendance'] ?? [])->where('status', 'late')->count();
            $absent = collect($class['attendance'] ?? [])->where('status', 'absent')->count();
        @endphp
        <section wire:key="class-report-{{ $index }}" class="space-y-6 rounded-3xl border-2 border-orange-100 dark:border-orange-900/40 p-4 sm:p-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">Class {{ $index + 1 }}</h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Course, attendance, and notes for this class.</p>
                </div>
                @if(count($classes) > 1)
                    <button type="button" wire:click="removeClass({{ $index }})"
                            class="text-xs font-semibold text-red-600 hover:text-red-700 dark:text-red-400">
                        Remove class
                    </button>
                @endif
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Course <span class="text-red-500">*</span></label>
                        <select wire:model.live="classes.{{ $index }}.courseId"
                                class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                            <option value="">Select a course…</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->title }}</option>
                            @endforeach
                        </select>
                        @if($courses->isEmpty())
                            <p class="mt-1 text-xs text-amber-600 dark:text-amber-400">No courses assigned yet. Ask an admin to give you course access from the Users menu.</p>
                        @endif
                        @error("classes.{$index}.courseId") <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Camp</label>
                        <select wire:model.live="classes.{{ $index }}.campId"
                                class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                            <option value="">No camp / General</option>
                            @foreach($camps as $camp)
                                <option value="{{ $camp->id }}">{{ $camp->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                @if($alreadyReported)
                    <p class="mt-3 text-sm text-amber-700 dark:text-amber-300">This course already has a report for this date. Submitting again updates that class report.</p>
                @endif
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm p-6 space-y-5">
                <h3 class="text-sm font-bold uppercase tracking-widest text-gray-400 dark:text-gray-500">Class Summary</h3>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">What was covered today?</label>
                    <textarea wire:model="classes.{{ $index }}.summary" rows="4"
                              placeholder="Describe the lesson content, topics covered, learning activities…"
                              class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-orange-500 focus:border-transparent resize-none"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Challenges</label>
                    <textarea wire:model="classes.{{ $index }}.challenges" rows="3"
                              placeholder="Any difficulties, slow progress, or areas where students struggled…"
                              class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-orange-500 focus:border-transparent resize-none"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">General issues / notes</label>
                    <textarea wire:model="classes.{{ $index }}.issuesText" rows="2"
                              placeholder="Facility issues, equipment problems, or other general notes…"
                              class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-orange-500 focus:border-transparent resize-none"></textarea>
                </div>
                <label class="flex items-center gap-3 cursor-pointer select-none">
                    <input type="checkbox" wire:model="classes.{{ $index }}.followUpRequired"
                           class="w-4 h-4 rounded border-gray-300 dark:border-gray-600 text-orange-600 focus:ring-orange-500" />
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">This report requires follow-up action</span>
                </label>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                <h3 class="text-sm font-bold uppercase tracking-widest text-gray-400 dark:text-gray-500">Pedagogical approaches applied today</h3>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1 mb-4">Tick each approach you used, then briefly say how.</p>
                <div class="space-y-3">
                    @foreach($approachOptions as $key => $option)
                        <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-700/40 space-y-2">
                            <label class="flex items-start gap-3 cursor-pointer select-none">
                                <input type="checkbox" wire:model.live="classes.{{ $index }}.approaches.{{ $key }}.used"
                                       class="mt-0.5 w-4 h-4 rounded border-gray-300 dark:border-gray-600 text-orange-600 focus:ring-orange-500" />
                                <span>
                                    <span class="block text-sm font-semibold text-gray-800 dark:text-gray-200">{{ $option['label'] }}</span>
                                    <span class="block text-xs text-gray-500 dark:text-gray-400">{{ $option['hint'] }}</span>
                                </span>
                            </label>
                            @if(!empty($class['approaches'][$key]['used']))
                                <div class="pl-7">
                                    <textarea wire:model="classes.{{ $index }}.approaches.{{ $key }}.description" rows="2"
                                              placeholder="How did you use this today?"
                                              class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-500 focus:border-transparent resize-none"></textarea>
                                    @error("classes.{$index}.approaches.{$key}.description")
                                        <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-bold uppercase tracking-widest text-gray-400 dark:text-gray-500">Attendance</h3>
                        @if(!empty($class['courseId']))
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Pre-filled from check-in records. Adjust any row before submitting.</p>
                        @endif
                    </div>
                    <div class="flex items-center gap-3">
                        @if(!empty($class['courseId']))
                            <span class="text-xs font-medium text-green-700 dark:text-green-400">{{ $present }} present</span>
                            <span class="text-xs font-medium text-amber-700 dark:text-amber-400">{{ $late }} late</span>
                            <span class="text-xs font-medium text-red-700 dark:text-red-400">{{ $absent }} absent</span>
                        @endif
                        <button type="button" wire:click="addAttendanceRow({{ $index }})"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-orange-600 dark:text-orange-400 hover:text-orange-700 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Add student
                        </button>
                    </div>
                </div>

                @if(empty($class['attendance']))
                    <p class="text-sm text-gray-400 dark:text-gray-500 text-center py-4">Select a course above to auto-fill attendance.</p>
                @else
                    <div class="space-y-2">
                        @foreach($class['attendance'] as $rowIndex => $row)
                            <div wire:key="attendance-{{ $index }}-{{ $rowIndex }}" class="grid grid-cols-12 gap-3 items-center p-3 bg-gray-50 dark:bg-gray-700/40 rounded-xl">
                                <div class="col-span-5">
                                    <select wire:model="classes.{{ $index }}.attendance.{{ $rowIndex }}.student_id"
                                            class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg px-2.5 py-2 text-sm focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                                        <option value="">{{ $classStudents->isNotEmpty() ? 'Select student…' : 'Select course first' }}</option>
                                        @foreach($classStudents as $student)
                                            <option value="{{ $student->id }}">{{ $student->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-span-3">
                                    <select wire:model="classes.{{ $index }}.attendance.{{ $rowIndex }}.status"
                                            class="w-full border rounded-lg px-2.5 py-2 text-sm focus:ring-2 focus:ring-orange-500 focus:border-transparent
                                            @if(($row['status'] ?? '') === 'present') border-green-300 dark:border-green-700 dark:bg-gray-700 dark:text-white
                                            @elseif(($row['status'] ?? '') === 'late') border-amber-300 dark:border-amber-700 dark:bg-gray-700 dark:text-white
                                            @elseif(($row['status'] ?? '') === 'absent') border-red-300 dark:border-red-700 dark:bg-gray-700 dark:text-white
                                            @else border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white @endif">
                                        <option value="present">Present</option>
                                        <option value="absent">Absent</option>
                                        <option value="late">Late</option>
                                    </select>
                                </div>
                                <div class="col-span-3">
                                    <input type="text" wire:model="classes.{{ $index }}.attendance.{{ $rowIndex }}.reason"
                                           placeholder="Reason (optional)"
                                           class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg px-2.5 py-2 text-sm focus:ring-2 focus:ring-orange-500 focus:border-transparent" />
                                </div>
                                <div class="col-span-1 flex justify-center">
                                    <button type="button" wire:click="removeAttendanceRow({{ $index }}, {{ $rowIndex }})"
                                            class="p-1.5 text-gray-400 hover:text-red-500 rounded-lg transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                <div class="flex items-center justify-between mb-1">
                    <h3 class="text-sm font-bold uppercase tracking-widest text-gray-400 dark:text-gray-500">Student Highlights</h3>
                    <button type="button" wire:click="addMentionRow({{ $index }})"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-orange-600 dark:text-orange-400 hover:text-orange-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Add highlight
                    </button>
                </div>
                <p class="text-xs text-gray-400 dark:text-gray-500 mb-4">Call out a student for recognition, improvement, or a concern.</p>
                <div class="space-y-2">
                    @foreach($class['mentions'] as $rowIndex => $mention)
                        <div wire:key="mention-{{ $index }}-{{ $rowIndex }}" class="grid grid-cols-12 gap-3 items-center p-3 bg-gray-50 dark:bg-gray-700/40 rounded-xl">
                            <div class="col-span-4">
                                <select wire:model="classes.{{ $index }}.mentions.{{ $rowIndex }}.mentionable_id"
                                        class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg px-2.5 py-2 text-sm focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                                    <option value="">Select student…</option>
                                    @foreach($classStudents as $student)
                                        <option value="{{ $student->id }}">{{ $student->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-span-3">
                                <select wire:model="classes.{{ $index }}.mentions.{{ $rowIndex }}.role"
                                        class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg px-2.5 py-2 text-sm focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                                    <option value="recognition">Recognition</option>
                                    <option value="improvement">Improvement</option>
                                    <option value="concern">Concern</option>
                                    <option value="absent_reason">Absence Note</option>
                                </select>
                            </div>
                            <div class="col-span-4">
                                <input type="text" wire:model="classes.{{ $index }}.mentions.{{ $rowIndex }}.note"
                                       placeholder="Brief note…"
                                       class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg px-2.5 py-2 text-sm focus:ring-2 focus:ring-orange-500 focus:border-transparent" />
                            </div>
                            <div class="col-span-1 flex justify-center">
                                <button type="button" wire:click="removeMentionRow({{ $index }}, {{ $rowIndex }})"
                                        class="p-1.5 text-gray-400 hover:text-red-500 rounded-lg transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                <div class="flex items-center justify-between mb-1">
                    <h3 class="text-sm font-bold uppercase tracking-widest text-gray-400 dark:text-gray-500">Flagged Issues</h3>
                    <button type="button" wire:click="addIssueRow({{ $index }})"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-orange-600 dark:text-orange-400 hover:text-orange-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Flag issue
                    </button>
                </div>
                <p class="text-xs text-gray-400 dark:text-gray-500 mb-4">Report equipment, facility, or urgent concerns that need admin attention.</p>
                <div class="space-y-3">
                    @foreach($class['issues'] as $rowIndex => $issue)
                        <div wire:key="issue-{{ $index }}-{{ $rowIndex }}" class="p-4 bg-gray-50 dark:bg-gray-700/40 rounded-xl space-y-3">
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1">Issue Title</label>
                                    <input type="text" wire:model="classes.{{ $index }}.issues.{{ $rowIndex }}.title"
                                           placeholder="e.g. Projector not working"
                                           class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg px-2.5 py-2 text-sm focus:ring-2 focus:ring-orange-500 focus:border-transparent" />
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1">Severity</label>
                                    <select wire:model="classes.{{ $index }}.issues.{{ $rowIndex }}.severity"
                                            class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg px-2.5 py-2 text-sm focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                                        <option value="normal">Normal</option>
                                        <option value="high">High</option>
                                        <option value="critical">Critical</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1">Assign to</label>
                                    <select wire:model="classes.{{ $index }}.issues.{{ $rowIndex }}.assigned_to"
                                            class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg px-2.5 py-2 text-sm focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                                        <option value="">Unassigned</option>
                                        @foreach($staff as $member)
                                            <option value="{{ $member->id }}">{{ $member->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="flex gap-3 items-start">
                                <div class="flex-1">
                                    <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1">Description</label>
                                    <input type="text" wire:model="classes.{{ $index }}.issues.{{ $rowIndex }}.description"
                                           placeholder="Describe the issue in detail…"
                                           class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg px-2.5 py-2 text-sm focus:ring-2 focus:ring-orange-500 focus:border-transparent" />
                                </div>
                                <button type="button" wire:click="removeIssueRow({{ $index }}, {{ $rowIndex }})"
                                        class="mt-5 p-2 text-gray-400 hover:text-red-500 rounded-lg transition-colors flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm p-6">
                <h3 class="text-sm font-bold uppercase tracking-widest text-gray-400 dark:text-gray-500 mb-4">Attachments <span class="font-normal normal-case text-gray-400">(optional)</span></h3>
                <input type="file" wire:model="classes.{{ $index }}.attachments" multiple
                       class="w-full text-sm text-gray-700 dark:text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-orange-50 dark:file:bg-orange-900/20 file:text-orange-700 dark:file:text-orange-400 hover:file:bg-orange-100 dark:hover:file:bg-orange-900/30 transition-colors" />
                @error("classes.{$index}.attachments.*") <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
            </div>
        </section>
    @endforeach

    <div class="flex flex-col-reverse gap-3 pb-8 sm:flex-row sm:items-center sm:justify-between">
        <button type="button" wire:click="addClass"
                class="inline-flex items-center justify-center gap-2 px-5 py-3 border border-orange-300 text-orange-700 dark:border-orange-700 dark:text-orange-300 font-semibold rounded-xl">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add another class
        </button>
        <button wire:click="save"
                class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-orange-600 hover:bg-orange-700 text-white font-bold rounded-xl transition-colors shadow-sm">
            Submit all classes
        </button>
    </div>

    @if($myReports->isNotEmpty())
        <section class="rounded-2xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
            <h2 class="border-b border-gray-100 px-5 py-4 text-sm font-bold text-gray-900 dark:border-gray-700 dark:text-white">My recent reports</h2>
            <ul class="divide-y divide-gray-100 dark:divide-gray-700">
                @foreach($myReports as $myReport)
                    <li>
                        <a href="{{ route('daily-reports.show', $myReport) }}" wire:navigate
                           class="flex items-center gap-3 px-5 py-3 text-sm hover:bg-gray-50 dark:hover:bg-gray-700/40">
                            <span class="w-20 shrink-0 font-semibold text-gray-900 dark:text-white">{{ $myReport->report_date->format('D j M') }}</span>
                            <span class="min-w-0 flex-1 truncate text-gray-600 dark:text-gray-300">{{ $myReport->course?->title ?? 'Class' }}</span>
                            @if($myReport->comments_count)
                                <span class="inline-flex items-center gap-1 rounded-full bg-orange-50 px-2 py-0.5 text-xs font-semibold text-orange-700 dark:bg-orange-900/30 dark:text-orange-300">
                                    <flux:icon.chat-bubble-left class="size-3.5" /> {{ $myReport->comments_count }}
                                </span>
                            @endif
                            <flux:icon.chevron-right class="size-4 text-gray-400" />
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
</div>
