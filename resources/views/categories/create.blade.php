    @extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="flex items-center justify-between mb-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Add Category
            </h1>

            <p class="text-gray-500 text-sm">
                Create new category
            </p>
        </div>

        <a href="{{ route('categories.index') }}">
            <x-button>
                Back
            </x-button>
        </a>

    </div>

    <x-card>

        <form
            action="{{ route('categories.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-6"
        >

            @csrf

            {{-- Name --}}
            <div>

                <label class="block mb-2 font-medium">
                    Category Name
                </label>

                <x-input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Enter category name"
                />

                @error('name')
                    <p class="text-red-500 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            {{-- Image --}}
            <div>

                <label class="block mb-2 font-medium">
                    Category Image
                </label>

                <x-input
                    type="file"
                    name="image"
                />

                @error('image')
                    <p class="text-red-500 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            {{-- Status --}}
            <div>

                <label class="block mb-2 font-medium">
                    Status
                </label>

                <select
                    name="status"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2"
                >
                    <option value="1">
                        Active
                    </option>

                    <option value="0">
                        Inactive
                    </option>
                </select>

            </div>

            <div>

                <x-button type="submit">
                    Save Category
                </x-button>

            </div>

        </form>

    </x-card>

</div>

@endsection