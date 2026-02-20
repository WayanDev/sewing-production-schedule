@extends('layouts.app')

@section('content')
<div class="flex items-start justify-between gap-4 mb-4">
  <div>
    <h1 class="text-2xl font-semibold text-gray-900">Schedule Detail</h1>
    <p class="text-sm text-gray-600">Kelola target harian & aktual output.</p>
  </div>
  <a href="{{ route('schedules.index') }}"
     class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:ring-4 focus:ring-gray-200">
    Back
  </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
  <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
    <div class="text-sm text-gray-500">Line</div>
    <div class="font-semibold text-gray-900">{{ $schedule->line->code }} - {{ $schedule->line->name }}</div>
  </div>
  <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
    <div class="text-sm text-gray-500">Order</div>
    <div class="font-semibold text-gray-900">{{ $schedule->order->order_no }}</div>
  </div>
  <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
    <div class="text-sm text-gray-500">Start</div>
    <div class="font-semibold text-gray-900">{{ $schedule->start_date->toDateString() }}</div>
  </div>
  <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
    <div class="text-sm text-gray-500">Finish</div>
    <div class="font-semibold text-gray-900"><span id="finishDate">{{ $schedule->finish_date->toDateString() }}</span></div>
  </div>
</div>

<div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
  <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
    <div>
      <div class="text-sm text-gray-500">Total Target</div>
      <div class="text-lg font-semibold text-gray-900">{{ $schedule->qty_total_target }}</div>
    </div>
  </div>

  <div id="wrap" class="relative">
    <div id="overlay" class="hidden absolute inset-0 bg-white/70 backdrop-blur-[1px] z-10">
      <div class="h-full w-full flex items-center justify-center">
        <div class="flex items-center gap-3">
          <svg class="w-5 h-5 animate-spin text-blue-600" viewBox="0 0 24 24" fill="none">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
          </svg>
          <span class="text-sm font-medium text-gray-700">Processing...</span>
        </div>
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-sm text-left text-gray-700" id="daysTable">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
          <tr>
            <th class="px-6 py-3">Date</th>
            <th class="px-6 py-3">Target</th>
            <th class="px-6 py-3">Actual</th>
            <th class="px-6 py-3">Gap</th>
            <th class="px-6 py-3">Input Actual</th>
            <th class="px-6 py-3">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($days as $d)
            @php $gap = $d->target_qty - $d->actual_qty; @endphp
            <tr class="bg-white border-b border-gray-100 hover:bg-gray-50" data-date="{{ $d->work_date->toDateString() }}">
              <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                {{ $d->work_date->toDateString() }}
              </td>
              <td class="px-6 py-4 t">{{ $d->target_qty }}</td>
              <td class="px-6 py-4 a">{{ $d->actual_qty }}</td>
              <td class="px-6 py-4 g">
                <span class="text-xs font-medium px-2.5 py-0.5 rounded {{ $gap > 0 ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                  {{ $gap }}
                </span>
              </td>
              <td class="px-6 py-4">
                <input type="number" min="0" class="actualInput bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-36 p-2.5"
                       value="{{ $d->actual_qty }}">
              </td>
              <td class="px-6 py-4">
                <button class="saveBtn inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:ring-blue-300">
                  Save
                </button>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
  const scheduleId = {{ $schedule->id }};
  const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
  const overlay = document.getElementById('overlay');
  const finishDateEl = document.getElementById('finishDate');

  function setLoading(on){
    overlay.classList.toggle('hidden', !on);
  }

  function bindButtons(){
    document.querySelectorAll('.saveBtn').forEach(btn => {
      btn.onclick = async (ev) => {
        const tr = ev.target.closest('tr');
        const workDate = tr.dataset.date;
        const val = tr.querySelector('.actualInput').value;
        await postActual(workDate, parseInt(val || '0', 10));
      }
    });
  }

  async function reloadDays(){
    const res = await fetch(`/schedules/${scheduleId}/days`, { headers: { 'Accept': 'application/json' } });
    const data = await res.json();

    const finish = (data.schedule.finish_date ?? '').toString().substring(0,10);
    if (finish) finishDateEl.textContent = finish;

    const tbody = document.querySelector('#daysTable tbody');
    tbody.innerHTML = '';

    data.days.forEach(d => {
      const workDate = d.work_date.toString().substring(0,10);
      const target = parseInt(d.target_qty, 10);
      const actual = parseInt(d.actual_qty, 10);
      const gap = target - actual;

      const gapBadge = gap > 0
        ? 'bg-red-100 text-red-800'
        : 'bg-green-100 text-green-800';

      const tr = document.createElement('tr');
      tr.className = 'bg-white border-b border-gray-100 hover:bg-gray-50';
      tr.dataset.date = workDate;
      tr.innerHTML = `
        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">${workDate}</td>
        <td class="px-6 py-4 t">${target}</td>
        <td class="px-6 py-4 a">${actual}</td>
        <td class="px-6 py-4 g">
          <span class="text-xs font-medium px-2.5 py-0.5 rounded ${gapBadge}">${gap}</span>
        </td>
        <td class="px-6 py-4">
          <input type="number" min="0"
            class="actualInput bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-36 p-2.5"
            value="${actual}">
        </td>
        <td class="px-6 py-4">
          <button class="saveBtn inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:ring-blue-300">
            Save
          </button>
        </td>
      `;
      tbody.appendChild(tr);
    });

    bindButtons();
  }

  async function postActual(workDate, actualQty){
    setLoading(true);
    try {
      const res = await fetch(`/schedules/${scheduleId}/actual`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrf,
          'Accept': 'application/json',
        },
        body: JSON.stringify({ work_date: workDate, actual_qty: actualQty })
      });

      const data = await res.json();
      if(!res.ok){
        throw new Error(data.message || 'Gagal menyimpan');
      }

      toast(data.message);
      await reloadDays();
    } catch (e) {
      toast(e.message);
    } finally {
      setLoading(false);
    }
  }

  bindButtons();
</script>
@endsection