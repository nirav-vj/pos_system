@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="flex items-center justify-between mb-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Edit Category
            </h1>

            <p class="text-gray-500 text-sm">
                Update category details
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
            action="{{ route('categories.update', $category->id) }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-6"
        >

            @csrf
            @method('PUT')

            {{-- Name --}}
            <div>

                <label class="block mb-2 font-medium">
                    Category Name
                </label>

                <x-input
                    type="text"
                    name="name"
                    value="{{ old('name', $category->name) }}"
                    placeholder="Enter category name"
                />

                @error('name')
                    <p class="text-red-500 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            {{-- Current Image --}}
            @if($category->getFirstMediaUrl('categories'))

                <div>

                    <label class="block mb-2 font-medium">
                        Current Image
                    </label>

                    <img
                        src="{{ $category->getFirstMediaUrl('categories') }}"
                        class="w-24 h-24 rounded-lg object-cover"
                        alt="{{ $category->name }}"
                    >

                </div>

            @endif

            {{-- New Image --}}
            <div>

                <label class="block mb-2 font-medium">
                    New Image
                </label>

                <x-input
                    type="file"
                    name="image"
                />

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

                    <option value="1" {{ $category->status ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="0" {{ !$category->status ? 'selected' : '' }}>
                        Inactive
                    </option>

                </select>

            </div>

            <div>

                <x-button type="submit">
                    Update Category
                </x-button>

            </div>

        </form>

    </x-card>

</div>

@endsection