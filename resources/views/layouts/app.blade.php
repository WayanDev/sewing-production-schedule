<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Sewing Schedule</title>

  <script src="https://cdn.tailwindcss.com"></script>

  <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.5.2/flowbite.min.css" rel="stylesheet" />

</head>
<body class="bg-gray-50">

  <!-- Navbar -->
  <nav class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 py-3">
      <div class="flex flex-wrap items-center justify-between">
        <a href="{{ route('schedules.index') }}" class="flex items-center">
          <span class="self-center text-xl font-semibold whitespace-nowrap text-gray-900">
            Sewing Schedule
          </span>
        </a>

        <!-- Hamburger button (mobile) -->
        <button
          data-collapse-toggle="navbar-default"
          type="button"
          class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200"
          aria-controls="navbar-default"
          aria-expanded="false"
        >
          <span class="sr-only">Open main menu</span>
          <svg class="w-5 h-5" aria-hidden="true" fill="none" viewBox="0 0 17 14">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M1 1h15M1 7h15M1 13h15"/>
          </svg>
        </button>

        <!-- Menu items -->
        <div class="hidden w-full md:block md:w-auto" id="navbar-default">
          <ul class="flex flex-col mt-4 md:flex-row md:space-x-2 md:mt-0 border border-gray-100 md:border-0 rounded-lg bg-gray-50 md:bg-white p-2 md:p-0">
            <li>
              <a href="{{ route('schedules.index') }}"
                class="block px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 md:hover:bg-gray-100">
                Schedules
              </a>
            </li>
            <li>
              <a href="{{ route('lines.index') }}"
                class="block px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 md:hover:bg-gray-100">
                Master Line
              </a>
            </li>
            <li>
              <a href="{{ route('orders.index') }}"
                class="block px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 md:hover:bg-gray-100">
                Master Order
              </a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </nav>

  <main class="max-w-7xl mx-auto px-4 py-6">
    {{-- Success Alert --}}
    @if(session('ok'))
      <div class="mb-4 flex items-start p-4 text-green-800 rounded-lg bg-green-50 border border-green-200" role="alert">
        <div class="text-sm font-medium">
          {{ session('ok') }}
        </div>
      </div>
    @endif

    {{-- Error Alert --}}
    @if($errors->any())
      <div class="mb-4 p-4 text-red-800 rounded-lg bg-red-50 border border-red-200" role="alert">
        <div class="font-semibold mb-2">Error</div>
        <ul class="list-disc ml-5 text-sm">
          @foreach($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    @yield('content')
  </main>

  <!-- Toast -->
  <div id="toast"
       class="fixed right-4 bottom-4 z-50 hidden items-center w-full max-w-xs p-4 text-gray-700 bg-white rounded-lg shadow border border-gray-200"
       role="alert">
    <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-blue-600 bg-blue-100 rounded-lg">
      <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
        <path d="M10 18a8 8 0 100-16 8 8 0 000 16zM9 9a1 1 0 112 0v5a1 1 0 11-2 0V9zm1-3a1.25 1.25 0 100 2.5A1.25 1.25 0 0010 6z"/>
      </svg>
    </div>
    <div id="toastMsg" class="ms-3 text-sm font-normal"></div>
    <button type="button"
            class="ms-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg p-1.5 hover:bg-gray-100 inline-flex items-center justify-center h-8 w-8"
            onclick="hideToast()"
            aria-label="Close">
      <svg class="w-3 h-3" viewBox="0 0 14 14" fill="none" aria-hidden="true">
        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M1 1l12 12M13 1L1 13"/>
      </svg>
    </button>
  </div>

  <script>
    const toastEl = document.getElementById('toast');
    const toastMsgEl = document.getElementById('toastMsg');

    function toast(msg) {
      toastMsgEl.textContent = msg;
      toastEl.classList.remove('hidden');
      toastEl.classList.add('flex');
      setTimeout(hideToast, 3500);
    }

    function hideToast() {
      toastEl.classList.add('hidden');
      toastEl.classList.remove('flex');
    }
  </script>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.5.2/flowbite.min.js"></script>
</body>
</html>