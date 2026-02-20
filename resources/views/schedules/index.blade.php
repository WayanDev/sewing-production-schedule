@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-4">
  <div>
    <h1 class="text-2xl font-semibold text-gray-900">Schedules</h1>
    <p class="text-sm text-gray-600">Kelola schedule produksi per sewing line.</p>
  </div>

  <a href="{{ route('schedules.create') }}"
     class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:ring-blue-300">
    + Create Schedule
  </a>
</div>

<!-- Filter Card -->
<div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4 mb-4">
  <form method="GET" action="{{ route('schedules.index') }}">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
      <div>
        <label for="line_id" class="block mb-2 text-sm font-medium text-gray-900">Line</label>
        <select id="line_id" name="line_id"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
          <option value="">All</option>
          @foreach($lines as $l)
            <option value="{{ $l->id }}" @selected(request('line_id')==$l->id)>
              {{ $l->code }} - {{ $l->name }}
            </option>
          @endforeach
        </select>
      </div>

      <div>
        <label for="order_id" class="block mb-2 text-sm font-medium text-gray-900">Order</label>
        <select id="order_id" name="order_id"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
          <option value="">All</option>
          @foreach($orders as $o)
            <option value="{{ $o->id }}" @selected(request('order_id')==$o->id)>
              {{ $o->order_no }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="flex gap-2">
        <button type="submit"
                class="w-full md:w-auto inline-flex justify-center items-center px-4 py-2 text-sm font-medium text-white bg-gray-900 rounded-lg hover:bg-black focus:ring-4 focus:ring-gray-300">
          Filter
        </button>

        <a href="{{ route('schedules.index') }}"
           class="w-full md:w-auto inline-flex justify-center items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:ring-4 focus:ring-gray-200">
          Reset
        </a>
      </div>
    </div>
  </form>
</div>

<!-- Table -->
<div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-sm text-left text-gray-700">
      <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
        <tr>
          <th scope="col" class="px-6 py-3">Line</th>
          <th scope="col" class="px-6 py-3">Order</th>
          <th scope="col" class="px-6 py-3">Start</th>
          <th scope="col" class="px-6 py-3">Finish</th>
          <th scope="col" class="px-6 py-3">Total Target</th>
          <th scope="col" class="px-6 py-3">Status</th>
          <th scope="col" class="px-6 py-3">Action</th>
        </tr>
      </thead>
      <tbody>
        @forelse($schedules as $s)
          <tr class="bg-white border-b border-gray-100 hover:bg-gray-50">
            <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
              {{ $s->line->code }}
            </td>
            <td class="px-6 py-4">{{ $s->order->order_no }}</td>
            <td class="px-6 py-4">{{ $s->start_date->toDateString() }}</td>
            <td class="px-6 py-4">{{ $s->finish_date->toDateString() }}</td>
            <td class="px-6 py-4">{{ $s->qty_total_target }}</td>
            <td class="px-6 py-4">
              @php
                $badge = match($s->status) {
                  'DONE' => 'bg-green-100 text-green-800',
                  'RUNNING' => 'bg-blue-100 text-blue-800',
                  default => 'bg-gray-100 text-gray-800',
                };
              @endphp
              <span class="text-xs font-medium px-2.5 py-0.5 rounded {{ $badge }}">
                {{ $s->status }}
              </span>
            </td>
            <td class="px-6 py-4">
              <a href="{{ route('schedules.show',$s->id) }}"
                 class="font-medium text-blue-600 hover:underline">
                Detail
              </a>
            </td>
          </tr>
        @empty
          <tr>
            <td class="px-6 py-6 text-center text-gray-500" colspan="7">
              Tidak ada data schedule.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection