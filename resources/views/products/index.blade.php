@extends('layouts.app')

@section('content')

<div class="flex items-center justify-between mb-6">

    <div>

        <h1 class="text-2xl font-bold text-gray-800">
            Products
        </h1>

        <p class="text-gray-500 text-sm">
            Manage all products
        </p>

    </div>

    <a href="{{ route('products.create') }}">

        <x-button>
            + Add Product
        </x-button>

    </a>

</div>

<x-card>

    <x-table>

        <thead class="bg-gray-100">

            <tr>

                <th class="p-4 text-left">
                    Image
                </th>

                <th class="p-4 text-left">
                    Product
                </th>

                <th class="p-4 text-left">
                    Category
                </th>

                <th class="p-4 text-left">
                    Supplier
                </th>

                <th class="p-4 text-left">
                    Brand
                </th>

                <th class="p-4 text-left">
                    Unit
                </th>

                <th class="p-4 text-left">
                    Price
                </th>

                <th class="p-4 text-left">
                    Status
                </th>

                <th class="p-4 text-left">
                    Action
                </th>

            </tr>

        </thead>

        <tbody>

            @forelse($products as $product)

                <tr class="border-t">

                    {{-- Image --}}
                    <td class="p-4">

                        @if($product->getFirstMediaUrl('products'))

                            <img
                                src="{{ $product->getFirstMediaUrl('products') }}"
                                class="w-12 h-12 rounded-lg object-cover"
                                alt="{{ $product->name }}"
                            >

                        @endif

                    </td>

                    {{-- Product --}}
                    <td class="p-4">

                        <div class="font-semibold text-gray-800">
                            {{ $product->name }}
                        </div>

                        <div class="text-sm text-gray-500">
                            SKU: {{ $product->sku }}
                        </div>

                    </td>

                    {{-- Category --}}
                    <td class="p-4">
                        {{ $product->category->name }}
                    </td>

                    {{-- Supplier --}}
                    <td class="p-4">
                        {{ $product->supplier?->name ?? '-' }}
                    </td>

                    {{-- Brand --}}
                    <td class="p-4">

                        {{ $product->brand?->name ?? '-' }}

                    </td>

                    {{-- Unit --}}
                    <td class="p-4">
                        {{ $product->unit->short_name }}
                    </td>

                    {{-- Price --}}
                    <td class="p-4">

                        <div>
                            ₹{{ number_format($product->selling_price, 2) }}
                        </div>

                        <div class="text-sm text-gray-500">
                            Cost: ₹{{ number_format($product->cost_price, 2) }}
                        </div>

                    </td>

                    {{-- Status --}}
                    <td class="p-4">

                        @if($product->status)

                            <span class="px-3 py-1 bg-green-100 text-green-600 rounded-full text-sm">
                                Active
                            </span>

                        @else

                            <span class="px-3 py-1 bg-red-100 text-red-600 rounded-full text-sm">
                                Inactive
                            </span>

                        @endif

                    </td>

                    {{-- Action --}}
                    <td class="p-4">

                        <div class="flex gap-2">

                            <a href="{{ route('products.edit', $product->id) }}">

                                <x-button>
                                    Edit
                                </x-button>

                            </a>

                            <div x-data="{ openDeleteModal: false }">

                                <button
                                    @click="openDeleteModal = true"
                                    class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition"
                                >
                                    Delete
                                </button>

                                <div
                                    x-show="openDeleteModal"
                                    class="fixed inset-0 flex items-center justify-center bg-black/50 z-50"
                                    style="display: none;"
                                >

                                    <div
                                        @click.away="openDeleteModal = false"
                                        class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6"
                                    >

                                        <h2 class="text-xl font-bold text-gray-800 mb-3">
                                            Delete Product
                                        </h2>

                                        <p class="text-gray-500 mb-6">
                                            Are you sure you want to delete this product?
                                        </p>

                                        <div class="flex justify-end gap-3">

                                            <button
                                                @click="openDeleteModal = false"
                                                class="px-4 py-2 border rounded-lg"
                                            >
                                                Cancel
                                            </button>

                                            <form
                                                action="{{ route('products.destroy', $product->id) }}"
                                                method="POST"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600"
                                                >
                                                    Delete
                                                </button>

                                            </form>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="8" class="p-6 text-center text-gray-500">
                        No Products Found
                    </td>

                </tr>

            @endforelse

        </tbody>

    </x-table>

    <div class="mt-5">
        {{ $products->links() }}
    </div>

</x-card>

@endsection