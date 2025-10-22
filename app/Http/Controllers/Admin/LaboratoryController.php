<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\ControllerHelpers;
use App\Http\Controllers\Traits\CrudOperations;
use App\Models\ComputerLaboratory;
use App\Models\LaboratoryReservation;
use App\Models\LaboratoryScheduleOverride;
use App\Models\LaboratorySchedule;
use App\Models\AcademicTerm;
use App\Models\Ruser;
use App\Services\ScheduleOverrideService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Mail\ScheduleOverrideNotification;
use App\Mail\LaboratoryReservationStatusChanged;


class LaboratoryController extends Controller
{
    use ControllerHelpers, CrudOperations;

    protected $overrideService;

    public function __construct(ScheduleOverrideService $overrideService)
    {
        $this->overrideService = $overrideService;
    }

    protected function getRoutePrefix(): string
    {
        return 'admin.laboratory';
    }

    protected function getViewPrefix(): string
    {
        return 'admin.laboratory';
    }

    protected function getStoreValidationRules(): array
    {
        return [
            'name' => 'required|string|unique:computer_laboratories,name',
            'room_number' => 'required|string',
            'building' => 'required|string',
            'capacity' => 'required|integer|min:1',
            'number_of_computers' => 'required|integer|min:1',
            'status' => 'required|in:available,in_use,under_maintenance,reserved',
            'require_faci_req_form' => 'boolean',
        ];
    }

    protected function getUpdateValidationRules($model): array
    {
        return [
            'name' => 'required|string|unique:computer_laboratories,name,' . $model->id,
            'room_number' => 'required|string',
            'building' => 'required|string',
            'capacity' => 'required|integer|min:1',
            'number_of_computers' => 'required|integer|min:1',
            'status' => 'required|in:available,in_use,under_maintenance,reserved',
            'require_faci_req_form' => 'boolean',
        ];
    }

    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $perPage = in_array($perPage, [5, 10, 15, 25, 50, 100]) ? $perPage : 10;

        $laboratories = ComputerLaboratory::orderBy('building')
            ->orderBy('room_number')
            ->paginate($perPage);

        return view($this->getViewPrefix() . '.index', compact('laboratories'));
    }

    public function create()
    {
        return view($this->getViewPrefix() . '.create');
    }

    public function store(Request $request)
    {
        return $this->handleStore($request, ComputerLaboratory::class);
    }

    public function edit(ComputerLaboratory $laboratory)
    {
        return view($this->getViewPrefix() . '.edit', compact('laboratory'));
    }

    public function update(Request $request, ComputerLaboratory $laboratory)
    {
        return $this->handleUpdate($request, $laboratory);
    }

    public function destroy(ComputerLaboratory $laboratory)
    {
        return $this->handleDestroy($laboratory);
    }

    public function updateStatus(Request $request, ComputerLaboratory $laboratory)
    {
        $validated = $this->validateRequest($request, [
            'status' => 'required|in:available,in_use,under_maintenance,reserved',
        ]);

        $laboratory->update(['status' => $validated['status']]);

        return redirect()->route('admin.laboratory.index')
            ->with('success', 'Laboratory status updated successfully.');
    }

    /**
     * Show laboratory reservation requests for admin approval
     */
    public function reservations(Request $request)
    {
        // Get per_page parameter with validation
        $perPage = $request->get('per_page', 10);
        $allowedPerPage = [5, 10, 15, 25, 50, 100];
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        // Combine pending and recent requests into a single paginated collection
        $reservations = LaboratoryReservation::with(['user', 'laboratory', 'approvedBy', 'rejectedBy'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();

        // Get recent schedule overrides
        $recentOverrides = LaboratoryScheduleOverride::with(['laboratory', 'originalSchedule', 'createdBy', 'requestedBy'])
            ->where('override_date', '>=', now()->subDays(30))
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $pendingCount = LaboratoryReservation::pending()->count();
        $approvedTodayCount = LaboratoryReservation::approved()
            ->whereDate('updated_at', today())
            ->count();
        $rejectedTodayCount = LaboratoryReservation::rejected()
            ->whereDate('updated_at', today())
            ->count();

        // Count active overrides
        $activeOverridesCount = LaboratoryScheduleOverride::active()
            ->where('override_date', '>=', today())
            ->count();

        return view('admin.laboratory.reservations', compact(
            'reservations',
            'recentOverrides',
            'pendingCount',
            'approvedTodayCount',
            'rejectedTodayCount',
            'activeOverridesCount',
            'perPage'
        ));
    }

    /**
     * Approve a laboratory reservation request
     */
    public function approveRequest(Request $request, LaboratoryReservation $reservation)
    {
        if ($reservation->status !== LaboratoryReservation::STATUS_PENDING) {
            return redirect()->back()->with('error', 'This request has already been processed.');
        }

        $previousStatus = $reservation->status;
        $adminUser = auth('admin')->user();

        $reservation->update([
            'status' => LaboratoryReservation::STATUS_APPROVED,
            'approved_at' => now(),
            'approved_by' => auth('admin')->id()
        ]);

        // Send email notification to user
        try {
            Mail::to($reservation->user->email)->send(
                new LaboratoryReservationStatusChanged($reservation, $previousStatus)
            );
        } catch (\Exception $e) {
            Log::error('Failed to send laboratory reservation approval email: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Reservation request approved successfully.');
    }

    /**
     * Reject a laboratory reservation request
     */
    public function rejectRequest(Request $request, LaboratoryReservation $reservation)
    {
        $validated = $this->validateRequest($request, [
            'rejection_reason' => 'required|string|max:500'
        ]);

        if ($reservation->status !== LaboratoryReservation::STATUS_PENDING) {
            return redirect()->back()->with('error', 'This request has already been processed.');
        }

        $previousStatus = $reservation->status;
        $adminUser = auth('admin')->user();

        $reservation->update([
            'status' => LaboratoryReservation::STATUS_REJECTED,
            'rejection_reason' => $validated['rejection_reason'],
            'rejected_at' => now(),
            'rejected_by' => auth('admin')->id()
        ]);

        // Send email notification to user
        try {
            Mail::to($reservation->user->email)->send(
                new LaboratoryReservationStatusChanged($reservation, $previousStatus)
            );
        } catch (\Exception $e) {
            Log::error('Failed to send laboratory reservation rejection email: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Reservation request rejected.');
    }

    /**
     * Show edit form for a reservation
     */
    public function editReservation(LaboratoryReservation $reservation)
    {
        $reservation->load(['user', 'laboratory']);
        
        $laboratories = ComputerLaboratory::orderBy('building')
                                         ->orderBy('room_number')
                                         ->get();

        $currentTerm = AcademicTerm::where('is_current', true)->first();

        return view('admin.laboratory.edit-reservation', compact(
            'reservation', 
            'laboratories', 
            'currentTerm'
        ));
    }

    /**
     * Update a reservation with admin changes
     */
    public function updateReservation(Request $request, LaboratoryReservation $reservation)
    {
        $validated = $this->validateRequest($request, [
            'laboratory_id' => 'required|exists:computer_laboratories,id',
            'reservation_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'purpose' => 'required|string|max:500',
            'num_students' => 'required|integer|min:1',
            'course_code' => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:100',
            'section' => 'nullable|string|max:20',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        // Validate capacity
        $laboratory = ComputerLaboratory::find($validated['laboratory_id']);
        if ($validated['num_students'] > $laboratory->capacity) {
            return redirect()->back()
                ->withInput()
                ->with('error', "Number of students cannot exceed laboratory capacity ({$laboratory->capacity}).");
        }

        // Store original values for notification
        $originalData = [
            'laboratory_name' => $reservation->laboratory->name,
            'reservation_date' => $reservation->reservation_date,
            'start_time' => $reservation->start_time,
            'end_time' => $reservation->end_time,
        ];

        // Update reservation
        $reservation->update([
            'laboratory_id' => $validated['laboratory_id'],
            'reservation_date' => $validated['reservation_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'purpose' => $validated['purpose'],
            'num_students' => $validated['num_students'],
            'course_code' => $validated['course_code'],
            'subject' => $validated['subject'],
            'section' => $validated['section'],
            'admin_notes' => $validated['admin_notes'],
            'modified_by' => auth('admin')->id(),
            'modified_at' => now(),
        ]);

        // Send notification to user about the changes
        $hasChanges = (
            $originalData['laboratory_name'] !== $laboratory->name ||
            $originalData['reservation_date']->format('Y-m-d') !== $validated['reservation_date'] ||
            $originalData['start_time'] !== $validated['start_time'] ||
            $originalData['end_time'] !== $validated['end_time']
        );

        if ($hasChanges) {
            // TODO: Send email notification about the changes
            // Mail::to($reservation->user->email)->send(
            //     new \App\Mail\ReservationModifiedNotification($reservation, $originalData)
            // );
        }

        return redirect()->route('admin.laboratory.reservations')
            ->with('success', 'Reservation updated successfully.');
    }

    /**
     * Cancel a reservation (admin action)
     */
    public function cancelReservation(Request $request, LaboratoryReservation $reservation)
    {
        $validated = $this->validateRequest($request, [
            'cancellation_reason' => 'required|string|max:500'
        ]);

        if ($reservation->status === LaboratoryReservation::STATUS_CANCELLED) {
            return redirect()->back()->with('error', 'This reservation is already cancelled.');
        }

        $reservation->update([
            'status' => LaboratoryReservation::STATUS_CANCELLED,
            'cancellation_reason' => $validated['cancellation_reason'],
            'cancelled_at' => now(),
            'cancelled_by' => auth('admin')->id()
        ]);

        // TODO: Send notification to user
        // Mail::to($reservation->user->email)->send(
        //     new \App\Mail\ReservationCancelledNotification($reservation)
        // );

        return redirect()->back()->with('success', 'Reservation cancelled successfully.');
    }

    /**
     * Show schedule overrides management
     */
    /**
     * Display schedule overrides with search functionality
     */
    public function scheduleOverrides(Request $request)
    {
        // Get per_page parameter with validation
        $perPage = $request->get('per_page', 10);
        $allowedPerPage = [5, 10, 15, 25, 50, 100];
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        // Get sorting parameters (keeping server-side sorting for initial load)
        $sortBy = $request->get('sort', 'override_date');
        $sortDirection = $request->get('direction', 'desc');

        // Validate sort parameters
        $allowedSorts = ['id', 'override_date', 'override_type', 'created_at', 'laboratory_name'];
        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'override_date';
        }

        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }

        // Build query with proper eager loading
        $query = LaboratoryScheduleOverride::with([
                'laboratory:id,name,building,room_number',
                'originalSchedule:id,subject_name,instructor_name,start_time,end_time,section',
                'createdBy:id,name',
                'requestedBy:id,name,email',
                'academicTerm:id,name'
            ])
            ->select([
                'id', 'laboratory_id', 'laboratory_schedule_id', 'academic_term_id',
                'override_date', 'override_type', 'new_start_time', 'new_end_time',
                'new_subject_name', 'new_instructor_name', 'reason', 'created_by',
                'requested_by', 'expires_at', 'is_active', 'created_at'
            ]);

        // Apply sorting
        if ($sortBy === 'laboratory_name') {
            $query->join('computer_laboratories', 'laboratory_schedule_overrides.laboratory_id', '=', 'computer_laboratories.id')
                  ->orderBy('computer_laboratories.name', $sortDirection)
                  ->select('laboratory_schedule_overrides.*'); // Ensure we only select override columns
        } else {
            $query->orderBy($sortBy, $sortDirection);
        }

        // Add secondary sort for consistency
        if ($sortBy !== 'created_at') {
            $query->orderBy('created_at', 'desc');
        }

        // Paginate (keeping pagination for performance)
        $overrides = $query->paginate($perPage)->withQueryString(); // Preserve sort parameters in pagination

        return view('admin.laboratory.schedule-overrides', compact(
            'overrides',
            'sortBy',
            'sortDirection',
            'perPage'
        ));
    }



    /**
     * Show form to create schedule override
     */
    public function createScheduleOverride(Request $request)
    {
        $laboratories = ComputerLaboratory::orderBy('building')
                                         ->orderBy('room_number')
                                         ->get();

        $users = Ruser::orderBy('name')->get();

        $currentTerm = AcademicTerm::where('is_current', true)->first();

        // If coming from calendar with specific date and lab
        $selectedDate = $request->get('date');
        $selectedLaboratory = $request->get('laboratory_id');
        $selectedSchedule = $request->get('schedule_id');
        $requestedBy = $request->get('requested_by');

        $schedule = null;
        if ($selectedSchedule) {
            $schedule = LaboratorySchedule::find($selectedSchedule);
        }

        return view('admin.laboratory.create-override', compact(
            'laboratories', 
            'users',
            'currentTerm', 
            'selectedDate', 
            'selectedLaboratory', 
            'schedule',
            'requestedBy'
        ));
    }

    /**
     * Store schedule override
     */
    public function storeScheduleOverride(Request $request)
    {
        $validated = $request->validate([
            'laboratory_id' => 'required|exists:computer_laboratories,id',
            'laboratory_schedule_id' => 'nullable|exists:laboratory_schedules,id',
            'laboratory_reservation_id' => 'nullable|exists:laboratory_reservations,id',
            'override_date' => 'required|date|after_or_equal:today',
            'override_type' => 'required|in:cancel,reschedule,replace',
            'new_start_time' => 'required_unless:override_type,cancel|date_format:H:i',
            'new_end_time' => 'required_unless:override_type,cancel|date_format:H:i|after:new_start_time',
            'new_subject_code' => 'nullable|string|max:20',
            'new_subject_name' => 'required_if:override_type,replace|nullable|string|max:100',
            'new_instructor_name' => 'required_if:override_type,replace|nullable|string|max:100',
            'new_section' => 'required_if:override_type,replace|nullable|string|max:20',
            'new_notes' => 'nullable|string',
            'reason' => 'required|string|max:500',
            'requested_by' => 'nullable|exists:rusers,id',
            'expires_at' => 'nullable|date|after:override_date',
        ]);

        // Ensure either a schedule or reservation is selected
        if (empty($validated['laboratory_schedule_id']) && empty($validated['laboratory_reservation_id'])) {
            throw ValidationException::withMessages([
                'laboratory_schedule_id' => 'You must select either a regular schedule or a reservation to override.',
            ]);
        }

        // Ensure only one is selected
        if (!empty($validated['laboratory_schedule_id']) && !empty($validated['laboratory_reservation_id'])) {
            throw ValidationException::withMessages([
                'laboratory_schedule_id' => 'You can only override one schedule or reservation at a time.',
            ]);
        }

        // Get current term
        $currentTerm = AcademicTerm::where('is_current', true)->first();
        if (!$currentTerm) {
            throw ValidationException::withMessages([
                'override_date' => 'No current academic term is set.',
            ]);
        }

        $validated['academic_term_id'] = $currentTerm->id;
        $validated['created_by'] = auth('admin')->id();

        try {
            $override = $this->overrideService->createOverride($validated);

            // Handle notifications based on what was overridden
            if (!empty($validated['laboratory_reservation_id'])) {
                // If a reservation was overridden, notify the reservation owner
                $overriddenReservation = LaboratoryReservation::with('user')->find($validated['laboratory_reservation_id']);
                if ($overriddenReservation) {
                    Mail::to($overriddenReservation->user->email)->send(
                        new ScheduleOverrideNotification($override, [$overriddenReservation], $overriddenReservation->user)
                    );
                }
            } else {
                // If a regular schedule was overridden, find and notify affected reservation users
                $affectedReservations = LaboratoryReservation::where('laboratory_id', $validated['laboratory_id'])
                    ->whereDate('reservation_date', $validated['override_date'])
                    ->where('status', 'approved')
                    ->with('user')
                    ->get();

                // Send notifications to affected users
                foreach ($affectedReservations as $reservation) {
                    Mail::to($reservation->user->email)->send(
                        new ScheduleOverrideNotification($override, [$reservation], $reservation->user)
                    );
                }
            }

            return redirect()->route('admin.laboratory.schedule-overrides')
                           ->with('success', 'Schedule override created successfully.');
        } catch (\InvalidArgumentException $e) {
            throw ValidationException::withMessages([
                'override_date' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Deactivate schedule override
     */
    public function deactivateScheduleOverride(LaboratoryScheduleOverride $override)
    {
        $this->overrideService->deactivateOverride($override);

        return redirect()->back()
                       ->with('success', 'Schedule override deactivated successfully.');
    }

    /**
     * AJAX endpoint to get schedules and reservations for a specific laboratory and date
     */
    public function getSchedulesForDate(Request $request)
    {
        $request->validate([
            'laboratory_id' => 'required|exists:computer_laboratories,id',
            'date' => 'required|date',
        ]);

        $date = Carbon::parse($request->date);
        $dayOfWeek = $date->dayOfWeek;

        $currentTerm = AcademicTerm::where('is_current', true)->first();
        if (!$currentTerm) {
            return response()->json(['schedules' => []]);
        }

        // Get regular schedules for the day
        $regularSchedules = LaboratorySchedule::where('laboratory_id', $request->laboratory_id)
            ->where('academic_term_id', $currentTerm->id)
            ->where('day_of_week', $dayOfWeek)
            ->get();

        // Get approved reservations for the specific date
        $reservations = LaboratoryReservation::with(['user'])
            ->where('laboratory_id', $request->laboratory_id)
            ->whereDate('reservation_date', $date->format('Y-m-d'))
            ->where('status', 'approved')
            ->get();

        // Combine both into a unified schedule list
        $allSchedules = collect();

        // Add regular schedules
        foreach ($regularSchedules as $schedule) {
            $allSchedules->push([
                'id' => $schedule->id,
                'type' => 'regular_schedule',
                'schedule_id' => $schedule->id,
                'reservation_id' => null,
                'subject_name' => $schedule->subject_name,
                'instructor_name' => $schedule->instructor_name,
                'section' => $schedule->section,
                'time_range' => $schedule->time_range,
                'start_time' => $schedule->start_time->format('H:i'),
                'end_time' => $schedule->end_time->format('H:i'),
                'schedule_type_label' => 'Regular Class',
                'details' => $schedule->subject_code . ' - ' . $schedule->subject_name
            ]);
        }

        // Add reservations as overrideable schedules
        foreach ($reservations as $reservation) {
            $startTime = Carbon::parse($reservation->start_time);
            $endTime = Carbon::parse($reservation->end_time);
            
            $allSchedules->push([
                'id' => 'reservation_' . $reservation->id,
                'type' => 'reservation',
                'schedule_id' => null,
                'reservation_id' => $reservation->id,
                'subject_name' => $reservation->subject ?? $reservation->purpose,
                'instructor_name' => $reservation->user->name,
                'section' => $reservation->section ?? 'Reservation',
                'time_range' => $startTime->format('H:i') . ' - ' . $endTime->format('H:i'),
                'start_time' => $startTime->format('H:i'),
                'end_time' => $endTime->format('H:i'),
                'schedule_type_label' => 'Laboratory Reservation',
                'details' => ($reservation->course_code ?? 'Reservation') . ' - ' . ($reservation->subject ?? $reservation->purpose) . ' (Requested by: ' . $reservation->user->name . ')'
            ]);
        }

        // Sort by start time
        $sortedSchedules = $allSchedules->sortBy('start_time');

        return response()->json([
            'schedules' => $sortedSchedules->values()->toArray()
        ]);
    }

    /**
     * Get reservation details for modal view
     */
    public function getReservationDetails(LaboratoryReservation $reservation)
    {
        $reservation->load(['user', 'laboratory', 'approvedBy', 'rejectedBy']);
        
        return response()->json([
            'id' => $reservation->id,
            'user' => [
                'name' => $reservation->user->name,
                'email' => $reservation->user->email,
            ],
            'laboratory' => [
                'name' => $reservation->laboratory->name,
                'building' => $reservation->laboratory->building,
                'room_number' => $reservation->laboratory->room_number,
                'capacity' => $reservation->laboratory->capacity,
            ],
            'reservation_date' => $reservation->reservation_date ? $reservation->reservation_date->format('M d, Y') : 'N/A',
            'start_time' => $reservation->start_time ? \Carbon\Carbon::parse($reservation->start_time)->format('H:i') : 'N/A',
            'end_time' => $reservation->end_time ? \Carbon\Carbon::parse($reservation->end_time)->format('H:i') : 'N/A',
            'purpose' => $reservation->purpose,
            'num_students' => $reservation->num_students,
            'course_code' => $reservation->course_code,
            'subject' => $reservation->subject,
            'section' => $reservation->section,
            'status' => $reservation->status,
            'is_recurring' => $reservation->is_recurring,
            'recurrence_pattern' => $reservation->recurrence_pattern,
            'recurrence_end_date' => $reservation->recurrence_end_date ? $reservation->recurrence_end_date->format('M d, Y') : null,
            'rejection_reason' => $reservation->rejection_reason,
            'created_at' => $reservation->created_at->format('M d, Y H:i'),
            'approved_at' => $reservation->approved_at ? $reservation->approved_at->format('M d, Y H:i') : null,
            'rejected_at' => $reservation->rejected_at ? $reservation->rejected_at->format('M d, Y H:i') : null,
            'approved_by_name' => $reservation->approvedBy ? $reservation->approvedBy->name : null,
            'rejected_by_name' => $reservation->rejectedBy ? $reservation->rejectedBy->name : null,

        ]);
    }

    /**
     * Get schedule override details for modal view
     */
    public function getScheduleOverrideDetails(LaboratoryScheduleOverride $override)
    {
        $override->load(['laboratory', 'createdBy', 'originalSchedule']);
        
        return response()->json([
            'id' => $override->id,
            'laboratory' => [
                'name' => $override->laboratory->name,
                'building' => $override->laboratory->building,
                'room_number' => $override->laboratory->room_number,
                'capacity' => $override->laboratory->capacity,
            ],
            'override_date' => $override->override_date ? $override->override_date->format('M d, Y') : 'N/A',
            'override_type' => $override->override_type,
            'override_type_name' => $override->override_type_name,
            'original_start_time' => $override->originalSchedule && $override->originalSchedule->start_time ? 
                \Carbon\Carbon::parse($override->originalSchedule->start_time)->format('H:i') : 'N/A',
            'original_end_time' => $override->originalSchedule && $override->originalSchedule->end_time ? 
                \Carbon\Carbon::parse($override->originalSchedule->end_time)->format('H:i') : 'N/A',
            'new_start_time' => $override->new_start_time ? \Carbon\Carbon::parse($override->new_start_time)->format('H:i') : 'N/A',
            'new_end_time' => $override->new_end_time ? \Carbon\Carbon::parse($override->new_end_time)->format('H:i') : 'N/A',
            'new_subject_code' => $override->new_subject_code,
            'new_subject_name' => $override->new_subject_name,
            'new_instructor_name' => $override->new_instructor_name,
            'new_section' => $override->new_section,
            'reason' => $override->reason,
            'is_active' => $override->is_active,
            'created_by_name' => $override->createdBy ? $override->createdBy->name : 'N/A',
            'created_at' => $override->created_at->format('M d, Y H:i'),
            'updated_at' => $override->updated_at->format('M d, Y H:i'),
        ]);
    }
}