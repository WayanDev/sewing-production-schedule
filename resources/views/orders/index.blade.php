@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-4">
  <div>
    <h1 class="text-2xl font-semibold text-gray-900">Master Order</h1>
    <p class="text-sm text-gray-600">Kelola data order produksi.</p>
  </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
  <!-- Form Add -->
  <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
    <h2 class="text-lg font-semibold text-gray-900 mb-4">Add Order</h2>

    <form method="POST" action="{{ route('orders.store') }}" class="space-y-4">
      @csrf

      <div>
        <label class="block mb-2 text-sm font-medium text-gray-900">Order No</label>
        <input name="order_no" required value="{{ old('order_no') }}"
               class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
               placeholder="contoh: PO-001">
      </div>

      <div>
        <label class="block mb-2 text-sm font-medium text-gray-900">Style</label>
        <input name="style" value="{{ old('style') }}"
               class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
      </div>

      <div>
        <label class="block mb-2 text-sm font-medium text-gray-900">Customer</label>
        <input name="customer" value="{{ old('customer') }}"
               class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
      </div>

      <div>
        <label class="block mb-2 text-sm font-medium text-gray-900">Qty Order</label>
        <input type="number" name="qty_order" min="0" value="{{ old('qty_order') }}"
               class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
      </div>

      <div>
        <label class="block mb-2 text-sm font-medium text-gray-900">Due Date</label>
        <input type="date" name="due_date" value="{{ old('due_date') }}"
               class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
      </div>

      <button type="submit"
              class="w-full inline-flex justify-center items-center px-4 py-2.5 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:ring-blue-300">
        Add Order
      </button>
    </form>
  </div>

  <!-- Table -->
  <div class="lg:col-span-2 bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
      <h2 class="text-lg font-semibold text-gray-900">Order List</h2>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-sm text-left text-gray-700">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
          <tr>
            <th class="px-6 py-3">Order No</th>
            <th class="px-6 py-3">Style</th>
            <th class="px-6 py-3">Customer</th>
            <th class="px-6 py-3">Qty</th>
            <th class="px-6 py-3">Due</th>
            <th class="px-6 py-3">Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($orders as $o)
            <tr class="bg-white border-b border-gray-100 hover:bg-gray-50"
                data-id="{{ $o->id }}"
                data-order_no="{{ $o->order_no }}"
                data-style="{{ $o->style }}"
                data-customer="{{ $o->customer }}"
                data-qty_order="{{ $o->qty_order }}"
                data-due_date="{{ $o->due_date }}">
              <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">{{ $o->order_no }}</td>
              <td class="px-6 py-4">{{ $o->style }}</td>
              <td class="px-6 py-4">{{ $o->customer }}</td>
              <td class="px-6 py-4">{{ $o->qty_order }}</td>
              <td class="px-6 py-4">{{ $o->due_date }}</td>
              <td class="px-6 py-4 flex gap-2">
                <button type="button"
                        class="btnEditOrder inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:ring-blue-300"
                        data-modal-target="modalEditOrder" data-modal-toggle="modalEditOrder">
                  Edit
                </button>
                <button type="button"
                        class="btnDeleteOrder inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-red-700 rounded-lg hover:bg-red-800 focus:ring-4 focus:ring-red-300"
                        data-modal-target="modalDeleteOrder" data-modal-toggle="modalDeleteOrder">
                  Delete
                </button>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="px-6 py-6 text-center text-gray-500">Belum ada order.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Edit Order -->
<div id="modalEditOrder" tabindex="-1" aria-hidden="true"
     class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full inset-0 h-[calc(100%-1rem)] max-h-full">
  <div class="relative p-4 w-full max-w-lg max-h-full">
    <div class="relative bg-white rounded-lg shadow border border-gray-200">
      <div class="flex items-center justify-between p-4 border-b border-gray-200 rounded-t">
        <h3 class="text-lg font-semibold text-gray-900">Edit Order</h3>
        <button type="button" class="text-gray-400 hover:bg-gray-100 hover:text-gray-900 rounded-lg text-sm w-8 h-8 inline-flex justify-center items-center"
                data-modal-hide="modalEditOrder">
          <svg class="w-3 h-3" viewBox="0 0 14 14" fill="none">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1l12 12M13 1L1 13"/>
          </svg>
        </button>
      </div>

      <div class="p-4 space-y-4">
        <input type="hidden" id="editOrderId">

        <div>
          <label class="block mb-2 text-sm font-medium text-gray-900">Order No</label>
          <input id="editOrderNo"
                 class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
        </div>

        <div>
          <label class="block mb-2 text-sm font-medium text-gray-900">Style</label>
          <input id="editOrderStyle"
                 class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
        </div>

        <div>
          <label class="block mb-2 text-sm font-medium text-gray-900">Customer</label>
          <input id="editOrderCustomer"
                 class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block mb-2 text-sm font-medium text-gray-900">Qty Order</label>
            <input type="number" min="0" id="editOrderQty"
                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
          </div>
          <div>
            <label class="block mb-2 text-sm font-medium text-gray-900">Due Date</label>
            <input type="date" id="editOrderDue"
                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
          </div>
        </div>

        <div id="editOrderError" class="hidden text-sm text-red-600"></div>
      </div>

      <div class="flex items-center justify-end gap-2 p-4 border-t border-gray-200">
        <button type="button"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50"
                data-modal-hide="modalEditOrder">
          Cancel
        </button>
        <button type="button" id="btnSaveOrder"
                class="px-4 py-2 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:ring-blue-300">
          Save
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Delete Order -->
<div id="modalDeleteOrder" tabindex="-1" aria-hidden="true"
     class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full inset-0 h-[calc(100%-1rem)] max-h-full">
  <div class="relative p-4 w-full max-w-md max-h-full">
    <div class="relative bg-white rounded-lg shadow border border-gray-200">
      <div class="p-4 text-center">
        <input type="hidden" id="deleteOrderId">
        <h3 class="mb-2 text-lg font-semibold text-gray-900">Hapus Order?</h3>
        <p class="mb-4 text-sm text-gray-500" id="deleteOrderText"></p>

        <div class="flex items-center justify-center gap-2">
          <button data-modal-hide="modalDeleteOrder" type="button"
                  class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
            Cancel
          </button>
          <button type="button" id="btnConfirmDeleteOrder"
                  class="px-4 py-2 text-sm font-medium text-white bg-red-700 rounded-lg hover:bg-red-800 focus:ring-4 focus:ring-red-300">
            Yes, Delete
          </button>
        </div>

        <div id="deleteOrderError" class="hidden mt-3 text-sm text-red-600"></div>
      </div>
    </div>
  </div>
</div>

<script>
  const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

  const editOrderId = document.getElementById('editOrderId');
  const editOrderNo = document.getElementById('editOrderNo');
  const editOrderStyle = document.getElementById('editOrderStyle');
  const editOrderCustomer = document.getElementById('editOrderCustomer');
  const editOrderQty = document.getElementById('editOrderQty');
  const editOrderDue = document.getElementById('editOrderDue');
  const editOrderError = document.getElementById('editOrderError');

  const deleteOrderId = document.getElementById('deleteOrderId');
  const deleteOrderText = document.getElementById('deleteOrderText');
  const deleteOrderError = document.getElementById('deleteOrderError');

  function showErr(el, msg){ el.textContent = msg; el.classList.remove('hidden'); }
  function hideErr(el){ el.textContent = ''; el.classList.add('hidden'); }

  document.querySelectorAll('.btnEditOrder').forEach(btn => {
    btn.addEventListener('click', (e) => {
      hideErr(editOrderError);
      const tr = e.target.closest('tr');

      editOrderId.value = tr.dataset.id;
      editOrderNo.value = tr.dataset.order_no || '';
      editOrderStyle.value = tr.dataset.style || '';
      editOrderCustomer.value = tr.dataset.customer || '';
      editOrderQty.value = tr.dataset.qty_order || '';
      editOrderDue.value = (tr.dataset.due_date || '').toString().substring(0,10);
    });
  });

  document.getElementById('btnSaveOrder').addEventListener('click', async () => {
    hideErr(editOrderError);
    const id = editOrderId.value;

    try {
      const res = await fetch(`/orders/${id}`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrf,
          'Accept': 'application/json'
        },
        body: JSON.stringify({
          _method: 'PUT',
          order_no: editOrderNo.value.trim(),
          style: editOrderStyle.value.trim(),
          customer: editOrderCustomer.value.trim(),
          qty_order: editOrderQty.value === '' ? null : parseInt(editOrderQty.value, 10),
          due_date: editOrderDue.value || null,
        })
      });

      const data = await res.json();
      if(!res.ok){
        const msg = data?.message || 'Gagal update';
        throw new Error(msg);
      }

      toast(data.message || 'Updated');
      window.location.reload();
    } catch (err) {
      showErr(editOrderError, err.message);
    }
  });

  document.querySelectorAll('.btnDeleteOrder').forEach(btn => {
    btn.addEventListener('click', (e) => {
      hideErr(deleteOrderError);
      const tr = e.target.closest('tr');
      deleteOrderId.value = tr.dataset.id;
      deleteOrderText.textContent = `Order ${tr.dataset.order_no} akan dihapus.`;
    });
  });

  document.getElementById('btnConfirmDeleteOrder').addEventListener('click', async () => {
    hideErr(deleteOrderError);
    const id = deleteOrderId.value;

    try {
      const res = await fetch(`/orders/${id}`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrf,
          'Accept': 'application/json'
        },
        body: JSON.stringify({ _method: 'DELETE' })
      });

      const data = await res.json();
      if(!res.ok){
        const msg = data?.message || 'Gagal delete';
        throw new Error(msg);
      }

      toast(data.message || 'Deleted');
      window.location.reload();
    } catch (err) {
      showErr(deleteOrderError, err.message);
    }
  });
</script>
@endsection