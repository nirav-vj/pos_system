<div class="bg-white shadow-sm px-6 py-4 flex justify-between items-center">

    <h2 class="text-xl font-semibold">
        Dashboard
    </h2>

    <div class="flex items-center gap-4">

        <span>
            {{ auth()->user()->name }}
        </span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button class="text-red-500">
                Logout
            </button>
        </form>

    </div>

</div>