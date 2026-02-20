<?php

namespace App\Services;

use App\Models\Schedule;
use App\Models\ScheduleDay;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ScheduleService
{
  public function createSchedule(array $data): Schedule
  {
    return DB::transaction(function () use ($data) {
      $start = Carbon::parse($data['start_date'])->startOfDay();
      $finish = Carbon::parse($data['finish_date'])->startOfDay();

      if ($finish->lt($start)) {
        throw ValidationException::withMessages([
          'finish_date' => 'Finish date tidak boleh lebih kecil dari start date.'
        ]);
      }

      $this->assertNoOverlap($data['line_id'], $start, $finish);

      $schedule = Schedule::create([
        'order_id' => $data['order_id'],
        'line_id' => $data['line_id'],
        'start_date' => $start->toDateString(),
        'finish_date' => $finish->toDateString(),
        'qty_total_target' => (int)$data['qty_total_target'],
        'status' => 'PLANNED',
      ]);

      $this->generateDailyTargets($schedule);

      return $schedule->load(['line','order','days']);
    });
  }


  public function generateDailyTargets(Schedule $schedule): void
  {
    $start = Carbon::parse($schedule->start_date)->startOfDay();
    $finish = Carbon::parse($schedule->finish_date)->startOfDay();

    $daysCount = (int) $start->diffInDays($finish) + 1; 
    if ($daysCount <= 0) return;

    $total = (int) $schedule->qty_total_target;
    $base = intdiv($total, $daysCount);

    $rows = [];
    $cursor = $start->copy();

    for ($i = 0; $i < $daysCount; $i++) {
      $target = $base;

      if ($i === $daysCount - 1) {
        $target = $total - ($base * ($daysCount - 1));
      }

      $rows[] = [
        'schedule_id' => $schedule->id,
        'work_date' => $cursor->toDateString(),
        'target_qty' => $target,
        'actual_qty' => 0,
        'created_at' => now(),
        'updated_at' => now(),
      ];

      $cursor->addDay();
    }

    ScheduleDay::where('schedule_id', $schedule->id)->delete();
    ScheduleDay::insert($rows);
  }

  public function recordActual(int $scheduleId, string $workDate, int $actualQty): array
  {
    return DB::transaction(function () use ($scheduleId, $workDate, $actualQty) {
      $schedule = Schedule::whereKey($scheduleId)->lockForUpdate()->firstOrFail();

      $date = Carbon::parse($workDate)->startOfDay()->toDateString();
      $actualQty = max(0, (int)$actualQty);

      $day = ScheduleDay::where('schedule_id', $scheduleId)
        ->where('work_date', $date)
        ->lockForUpdate()
        ->first();

      if (!$day) {
        throw ValidationException::withMessages([
          'work_date' => 'Tanggal aktual tidak ditemukan pada range schedule ini.'
        ]);
      }

      $oldFinish = Carbon::parse($schedule->finish_date)->toDateString();

      $day->actual_qty = $actualQty;
      $day->save();

      $gap = (int)$day->target_qty - (int)$day->actual_qty;
      $extendedDays = 0;

      if ($gap > 0) {
        $extendedDays = $this->pushGapToNextDay($schedule, Carbon::parse($date), $gap);
      }

      $newFinish = Carbon::parse($schedule->finish_date)->toDateString();

      return [
        'schedule_id' => $schedule->id,
        'old_finish' => $oldFinish,
        'new_finish' => $newFinish,
        'extended_days' => $extendedDays,
      ];
    });
  }

  private function pushGapToNextDay(Schedule $schedule, Carbon $workDate, int $gap): int
  {
    $extended = 0;
    $nextDate = $workDate->copy()->addDay()->toDateString();

    $nextDay = ScheduleDay::where('schedule_id', $schedule->id)
      ->where('work_date', $nextDate)
      ->lockForUpdate()
      ->first();

    if ($nextDay) {
      $nextDay->target_qty = (int)$nextDay->target_qty + $gap;
      $nextDay->save();
      return 0;
    }

    $oldFinish = Carbon::parse($schedule->finish_date)->startOfDay();
    $newFinish = $oldFinish->copy()->addDay();

    $schedule->finish_date = $newFinish->toDateString();
    $schedule->save();

    ScheduleDay::create([
      'schedule_id' => $schedule->id,
      'work_date' => $nextDate,
      'target_qty' => $gap,
      'actual_qty' => 0,
    ]);

    $extended++;
    $this->shiftNextSchedules($schedule->line_id, $schedule->id, $oldFinish, 1);
    return $extended;
  }

  public function shiftNextSchedules(int $lineId, int $currentScheduleId, Carbon $oldFinish, int $shiftDays): void
  {
    if ($shiftDays <= 0) return;

    $targets = Schedule::where('line_id', $lineId)
      ->where('id', '!=', $currentScheduleId)
      ->whereDate('start_date', '>', $oldFinish->toDateString())
      ->orderBy('start_date')
      ->lockForUpdate()
      ->get();

    foreach ($targets as $sch) {
        $schStart = Carbon::parse($sch->start_date)->addDays($shiftDays);
        $schFinish = Carbon::parse($sch->finish_date)->addDays($shiftDays);

        $sch->start_date = $schStart->toDateString();
        $sch->finish_date = $schFinish->toDateString();
        $sch->save();

        $big = 3650; 
        ScheduleDay::where('schedule_id', $sch->id)->update([
        'work_date' => DB::raw("DATE_ADD(work_date, INTERVAL {$big} DAY)"),
        'updated_at' => now(),
        ]);

        ScheduleDay::where('schedule_id', $sch->id)->update([
        'work_date' => DB::raw("DATE_SUB(work_date, INTERVAL " . ($big - $shiftDays) . " DAY)"),
        'updated_at' => now(),
        ]);
    }
  }

  public function assertNoOverlap(int $lineId, Carbon $start, Carbon $finish, ?int $ignoreScheduleId = null): void
  {
    $q = Schedule::where('line_id', $lineId);
    if ($ignoreScheduleId) $q->where('id', '!=', $ignoreScheduleId);

    $exists = $q->where(function ($w) use ($start, $finish) {
      $w->whereBetween('start_date', [$start->toDateString(), $finish->toDateString()])
        ->orWhereBetween('finish_date', [$start->toDateString(), $finish->toDateString()])
        ->orWhere(function ($x) use ($start, $finish) {
          $x->whereDate('start_date', '<=', $start->toDateString())
            ->whereDate('finish_date', '>=', $finish->toDateString());
        });
    })->exists();

    if ($exists) {
      throw ValidationException::withMessages([
        'line_id' => 'Tanggal schedule overlap dengan schedule lain pada line yang sama.'
      ]);
    }
  }

  public function getScheduleDays(int $scheduleId): array
  {
    $schedule = Schedule::with(['line','order'])->findOrFail($scheduleId);
    $days = ScheduleDay::where('schedule_id', $scheduleId)->orderBy('work_date')->get();

    return [
      'schedule' => $schedule,
      'days' => $days,
    ];
  }
}