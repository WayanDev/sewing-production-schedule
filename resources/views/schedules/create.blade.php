@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-4">
  <div>
    <h1 class="text-2xl font-semibold text-gray-900">Create Schedule</h1>
    <p class="text-sm text-gray-600">Buat schedule produksi untuk sewing line.</p>
  </div>
  <a href="{{ route('schedules.index') }}"
     class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:ring-4 focus:ring-gray-200">
    Back
  </a>
</div>

<div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
  <form method="POST" action="{{ route('schedules.store') }}" class="space-y-4">
    @csrf

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="block mb-2 text-sm font-medium text-gray-900">Order</label>
        <select name="order_id" required
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
          <option value="">-- pilih --</option>
          @foreach($orders as $o)
            <option value="{{ $o->id }}" @selected(old('order_id')==$o->id)>{{ $o->order_no }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="block mb-2 text-sm font-medium text-gray-900">Line</label>
        <select name="line_id" required
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
          <option value="">-- pilih --</option>
          @foreach($lines as $l)
            <option value="{{ $l->id }}" @selected(old('line_id')==$l->id)>{{ $l->code }} - {{ $l->name }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="block mb-2 text-sm font-medium text-gray-900">Start Sewing</label>
        <input type="date" name="start_date" required value="{{ old('start_date') }}"
               class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
      </div>

      <div>
        <label class="block mb-2 text-sm font-medium text-gray-900">Finish Sewing</label>
        <input type="date" name="finish_date" required value="{{ old('finish_date') }}"
               class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
      </div>

      <div class="md:col-span-2">
        <label class="block mb-2 text-sm font-medium text-gray-900">Qty Total Target</label>
        <input type="number" name="qty_total_target" min="1" required value="{{ old('qty_total_target') }}"
               placeholder="contoh: 100"
               class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
      </div>
    </div>

    <div class="flex items-center gap-2 pt-2">
      <button type="submit"
              class="inline-flex items-center px-5 py-2.5 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:ring-blue-300">
        Create
      </button>

      <a href="{{ route('schedules.index') }}"
         class="inline-flex items-center px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:ring-4 focus:ring-gray-200">
        Cancel
      </a>
    </div>
  </form>
</div>
@endsection