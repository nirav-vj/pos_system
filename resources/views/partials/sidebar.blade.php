<div class="w-64 bg-white shadow-lg min-h-screen">

    <div class="p-5 border-b">
        <h1 class="text-2xl font-bold">POS SYSTEM</h1>
    </div>

    <ul class="p-4 space-y-2">
        
        <li>
            <a href="{{ route('dashboard') }}" class="block p-3 rounded-lg hover:bg-gray-100">
                Dashboard
            </a>
        </li>

        <li>
            <a href="{{ route('products.index') }}" class="block p-3 rounded-lg hover:bg-gray-100">
                Products
            </a>
        </li>

        <li>
            <a href="{{ route('categories.index') }}" class="block p-3 rounded-lg hover:bg-gray-100">
                Categories
            </a>
        </li>

        <li>
            <a href="{{ route('units.index') }}" class="block p-3 rounded-lg hover:bg-gray-100">
                Units
            </a>
        </li>

        <li>
            <a href="{{ route('brands.index') }}" class="block p-3 rounded-lg hover:bg-gray-100">
                Brands
            </a>
        </li>

        <li>
            <a href="{{ route('customers.index') }}" class="block p-3 rounded-lg hover:bg-gray-100">
                Customers
            </a>
        </li>

        <li>
            <a href="{{ route('suppliers.index') }}" class="block p-3 rounded-lg hover:bg-gray-100">
                Suppliers
            </a>
        </li>

        <li>
            <a href="{{ route('purchases.index') }}" class="block p-3 rounded-lg hover:bg-gray-100">
                Purchases
            </a>
        </li>

        <li>
            <a href="{{ route('sales.index') }}" class="block p-3 rounded-lg hover:bg-gray-100">
                Sales
            </a>
        </li>

        {{-- Reports --}}
        <div class="mt-6">

            <p class="px-4 mb-2 text-xs font-semibold text-gray-400 uppercase">
                Reports
            </p>

            <div class="space-y-1">

                <a
                    href="{{ route('reports.sales') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-100"
                >
                    Sales Report
                </a>

                <a
                    href="{{ route('reports.purchases') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-100"
                >
                    Purchase Report
                </a>

                <a
                    href="{{ route('reports.stock') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-100"
                >
                    Stock Report
                </a>

                <a
                    href="{{ route('reports.profit') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-100"
                >
                    Profit Report
                </a>

            </div>

        </div>

        <li>
            <a href="{{ route('expense-categories.index') }}" class="block p-3 rounded-lg hover:bg-gray-100">
                Expense Categories
            </a>
        </li>

        <li>
            <a href="{{ route('expenses.index') }}" class="block p-3 rounded-lg hover:bg-gray-100">
                Expenses
            </a>
        </li>


    </ul>

</div>