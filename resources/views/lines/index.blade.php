@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-4">
  <div>
    <h1 class="text-2xl font-semibold text-gray-900">Master Line</h1>
    <p class="text-sm text-gray-600">Kelola daftar sewing line.</p>
  </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
  <!-- Form Add -->
  <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
    <h2 class="text-lg font-semibold text-gray-900 mb-4">Add Line</h2>

    <form method="POST" action="{{ route('lines.store') }}" class="space-y-4">
      @csrf

      <div>
        <label class="block mb-2 text-sm font-medium text-gray-900">Code</label>
        <input name="code" required value="{{ old('code') }}"
               class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
               placeholder="contoh: L1">
      </div>

      <div>
        <label class="block mb-2 text-sm font-medium text-gray-900">Name</label>
        <input name="name" required value="{{ old('name') }}"
               class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
               placeholder="contoh: LINE 1">
      </div>

      <div class="flex items-center">
        <input id="is_active_add" type="checkbox" name="is_active" value="1"
               class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500"
               @checked(old('is_active', 1))>
        <label for="is_active_add" class="ms-2 text-sm font-medium text-gray-900">Active</label>
      </div>

      <button type="submit"
              class="w-full inline-flex justify-center items-center px-4 py-2.5 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:ring-blue-300">
        Add Line
      </button>
    </form>
  </div>

  <!-- Table -->
  <div class="lg:col-span-2 bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
      <h2 class="text-lg font-semibold text-gray-900">Line List</h2>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-sm text-left text-gray-700">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
          <tr>
            <th class="px-6 py-3">Code</th>
            <th class="px-6 py-3">Name</th>
            <th class="px-6 py-3">Active</th>
            <th class="px-6 py-3">Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($lines as $l)
            <tr class="bg-white border-b border-gray-100 hover:bg-gray-50"
                data-id="{{ $l->id }}"
                data-code="{{ $l->code }}"
                data-name="{{ $l->name }}"
                data-active="{{ $l->is_active ? 1 : 0 }}">
              <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">{{ $l->code }}</td>
              <td class="px-6 py-4">{{ $l->name }}</td>
              <td class="px-6 py-4">
                @if($l->is_active)
                  <span class="text-xs font-medium px-2.5 py-0.5 rounded bg-green-100 text-green-800">Yes</span>
                @else
                  <span class="text-xs font-medium px-2.5 py-0.5 rounded bg-gray-100 text-gray-800">No</span>
                @endif
              </td>
              <td class="px-6 py-4 flex gap-2">
                <button type="button"
                        class="btnEdit inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:ring-blue-300"
                        data-modal-target="modalEditLine" data-modal-toggle="modalEditLine">
                  Edit
                </button>
                <button type="button"
                        class="btnDelete inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-red-700 rounded-lg hover:bg-red-800 focus:ring-4 focus:ring-red-300"
                        data-modal-target="modalDeleteLine" data-modal-toggle="modalDeleteLine">
                  Delete
                </button>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="px-6 py-6 text-center text-gray-500">Belum ada line.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Edit Line -->
<div id="modalEditLine" tabindex="-1" aria-hidden="true"
     class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full inset-0 h-[calc(100%-1rem)] max-h-full">
  <div class="relative p-4 w-full max-w-lg max-h-full">
    <div class="relative bg-white rounded-lg shadow border border-gray-200">
      <div class="flex items-center justify-between p-4 border-b border-gray-200 rounded-t">
        <h3 class="text-lg font-semibold text-gray-900">Edit Line</h3>
        <button type="button" class="text-gray-400 hover:bg-gray-100 hover:text-gray-900 rounded-lg text-sm w-8 h-8 inline-flex justify-center items-center"
                data-modal-hide="modalEditLine">
          <svg class="w-3 h-3" viewBox="0 0 14 14" fill="none">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1l12 12M13 1L1 13"/>
          </svg>
        </button>
      </div>

      <div class="p-4 space-y-4">
        <input type="hidden" id="editLineId">

        <div>
          <label class="block mb-2 text-sm font-medium text-gray-900">Code</label>
          <input id="editLineCode"
                 class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
        </div>

        <div>
          <label class="block mb-2 text-sm font-medium text-gray-900">Name</label>
          <input id="editLineName"
                 class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
        </div>

        <div class="flex items-center">
          <input id="editLineActive" type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
          <label for="editLineActive" class="ms-2 text-sm font-medium text-gray-900">Active</label>
        </div>

        <div id="editLineError" class="hidden text-sm text-red-600"></div>
      </div>

      <div class="flex items-center justify-end gap-2 p-4 border-t border-gray-200">
        <button type="button"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50"
                data-modal-hide="modalEditLine">
          Cancel
        </button>
        <button type="button" id="btnSaveLine"
                class="px-4 py-2 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:ring-blue-300">
          Save
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Delete Line -->
<div id="modalDeleteLine" tabindex="-1" aria-hidden="true"
     class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full inset-0 h-[calc(100%-1rem)] max-h-full">
  <div class="relative p-4 w-full max-w-md max-h-full">
    <div class="relative bg-white rounded-lg shadow border border-gray-200">
      <div class="p-4 text-center">
        <input type="hidden" id="deleteLineId">
        <svg class="mx-auto mb-3 text-gray-400 w-12 h-12" viewBox="0 0 20 20" fill="currentColor">
          <path fill-rule="evenodd" d="M8.257 3.099c.366-.446.91-.699 1.486-.699h.514c.576 0 1.12.253 1.486.699l.394.48H16a1 1 0 110 2h-.5l-1.1 11A2 2 0 0112.41 19H7.59a2 2 0 01-1.99-1.421L4.5 5H4a1 1 0 110-2h3.863l.394-.48z" clip-rule="evenodd"/>
        </svg>
        <h3 class="mb-2 text-lg font-semibold text-gray-900">Hapus Line?</h3>
        <p class="mb-4 text-sm text-gray-500" id="deleteLineText"></p>

        <div class="flex items-center justify-center gap-2">
          <button data-modal-hide="modalDeleteLine" type="button"
                  class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
            Cancel
          </button>
          <button type="button" id="btnConfirmDeleteLine"
                  class="px-4 py-2 text-sm font-medium text-white bg-red-700 rounded-lg hover:bg-red-800 focus:ring-4 focus:ring-red-300">
            Yes, Delete
          </button>
        </div>

        <div id="deleteLineError" class="hidden mt-3 text-sm text-red-600"></div>
      </div>
    </div>
  </div>
</div>

<script>
  const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

  const editLineId = document.getElementById('editLineId');
  const editLineCode = document.getElementById('editLineCode');
  const editLineName = document.getElementById('editLineName');
  const editLineActive = document.getElementById('editLineActive');
  const editLineError = document.getElementById('editLineError');

  const deleteLineId = document.getElementById('deleteLineId');
  const deleteLineText = document.getElementById('deleteLineText');
  const deleteLineError = document.getElementById('deleteLineError');

  function showErr(el, msg){
    el.textContent = msg;
    el.classList.remove('hidden');
  }
  function hideErr(el){
    el.textContent = '';
    el.classList.add('hidden');
  }

  document.querySelectorAll('.btnEdit').forEach(btn => {
    btn.addEventListener('click', (e) => {
      hideErr(editLineError);
      const tr = e.target.closest('tr');
      editLineId.value = tr.dataset.id;
      editLineCode.value = tr.dataset.code;
      editLineName.value = tr.dataset.name;
      editLineActive.checked = tr.dataset.active === '1';
    });
  });

  document.getElementById('btnSaveLine').addEventListener('click', async () => {
    hideErr(editLineError);
    const id = editLineId.value;

    try {
      const res = await fetch(`/lines/${id}`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrf,
          'Accept': 'application/json'
        },
        body: JSON.stringify({
          _method: 'PUT',
          code: editLineCode.value.trim(),
          name: editLineName.value.trim(),
          is_active: editLineActive.checked ? 1 : 0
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
      showErr(editLineError, err.message);
    }
  });

  document.querySelectorAll('.btnDelete').forEach(btn => {
    btn.addEventListener('click', (e) => {
      hideErr(deleteLineError);
      const tr = e.target.closest('tr');
      deleteLineId.value = tr.dataset.id;
      deleteLineText.textContent = `Line ${tr.dataset.code} - ${tr.dataset.name} akan dihapus.`;
    });
  });

  document.getElementById('btnConfirmDeleteLine').addEventListener('click', async () => {
    hideErr(deleteLineError);
    const id = deleteLineId.value;

    try {
      const res = await fetch(`/lines/${id}`, {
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
      showErr(deleteLineError, err.message);
    }
  });
</script>
@endsection