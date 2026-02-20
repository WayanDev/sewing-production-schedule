<?php

namespace App\Http\Controllers;

use App\Http\Requests\RecordActualRequest;
use App\Http\Requests\StoreScheduleRequest;
use App\Models\Line;
use App\Models\Order;
use App\Models\Schedule;
use App\Services\ScheduleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class ScheduleController extends Controller
{
    public function __construct(
        private readonly ScheduleService $service
    ) {}

    public function index(Request $request): View
    {
        $lines = Line::query()->orderBy('code')->get();
        $orders = Order::query()->orderBy('order_no')->get();
        $schedulesQuery = Schedule::query()->with(['line:id,code,name', 'order:id,order_no'])->orderBy('line_id')->orderBy('start_date');

        if ($request->filled('line_id')) {
            $schedulesQuery->where('line_id', (int) $request->input('line_id'));
        }
        if ($request->filled('order_id')) {
            $schedulesQuery->where('order_id', (int) $request->input('order_id'));
        }
        $schedules = $schedulesQuery->get();
        return view('schedules.index', compact('lines', 'orders', 'schedules'));
    }

    public function create(): View
    {
        $lines = Line::query()->where('is_active', true)->orderBy('code')->get();
        $orders = Order::query()->orderBy('order_no')->get();
        return view('schedules.create', compact('lines', 'orders'));
    }

    public function store(StoreScheduleRequest $request)
    {
        $schedule = $this->service->createSchedule($request->validated());
        return redirect()
            ->route('schedules.show', $schedule)
            ->with('ok', 'Schedule berhasil dibuat');
    }

    public function show(Schedule $schedule): View
    {
        $schedule->load(['line', 'order']);
        $days = $schedule->days()->orderBy('work_date')->get();
        return view('schedules.show', [
            'schedule' => $schedule,
            'days' => $days,
        ]);
    }

    public function days(Schedule $schedule): JsonResponse
    {
        $schedule->load(['line', 'order']);
        $days = $schedule->days()->orderBy('work_date')
            ->get(['id', 'schedule_id', 'work_date', 'target_qty', 'actual_qty', 'updated_at']);
        return response()->json([
            'schedule' => $schedule,
            'days' => $days,
        ]);
    }

    public function recordActual(RecordActualRequest $request, Schedule $schedule): JsonResponse
    {
        $payload = $request->validated();
        try {
            $result = $this->service->recordActual(
                scheduleId: (int) $schedule->id,
                workDate: (string) $payload['work_date'],
                actualQty: (int) $payload['actual_qty'],
            );
            return response()->json([
                'message' => $result['extended_days'] > 0
                    ? "Aktual tersimpan. Schedule extend {$result['extended_days']} hari (finish {$result['old_finish']} -> {$result['new_finish']}). Schedule setelahnya ikut mundur."
                    : "Aktual tersimpan. Tidak ada extend.",
                'meta' => $result,
            ], 200);
        } catch (Throwable $e) {
            report($e);
            return response()->json([
                'message' => $e->getMessage() ?: 'Terjadi error saat menyimpan actual.',
            ], 422);
        }
    }
}