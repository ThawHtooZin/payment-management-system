<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Day Sheet - {{ $paymentApp->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('payment-apps.show', $paymentApp->id) }}" class="text-gray-500 hover:text-gray-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                    </a>
                    <h1 class="text-xl font-semibold text-gray-900">Edit Day Sheet</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">{{ Auth::user()->name }}</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        {{ ucfirst(Auth::user()->role->name) }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-500 hover:text-gray-700">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-2xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="px-4 py-6 sm:px-0">
            <!-- Header -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900">Edit Day Sheet Balances</h2>
                <p class="text-gray-600">{{ $paymentApp->name }} - {{ $todayDaySheet->date ?? now()->format('M d, Y') }}</p>
            </div>

            <!-- Day Sheet Edit Form -->
            <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
                <form method="POST" action="{{ route('day-sheets.update', $paymentApp->id) }}" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <!-- Opening Cash -->
                    <div>
                        <label for="opening_cash" class="block text-sm font-medium text-gray-700 mb-2">
                            Opening Cash (MMK)
                        </label>
                        <input type="number" id="opening_cash" name="opening_cash" step="0.01" min="0" required
                               value="{{ old('opening_cash', $todayDaySheet->opening_cash ?? 0) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Enter opening cash amount">
                        @error('opening_cash')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Opening E-Money -->
                    <div>
                        <label for="opening_emoney" class="block text-sm font-medium text-gray-700 mb-2">
                            Opening E-Money (MMK)
                        </label>
                        <input type="number" id="opening_emoney" name="opening_emoney" step="0.01" min="0" required
                               value="{{ old('opening_emoney', $todayDaySheet->opening_emoney ?? 0) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Enter opening e-money amount">
                        @error('opening_emoney')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Form Actions -->
                    <div class="flex justify-end space-x-3 pt-4">
                        <a href="{{ route('payment-apps.show', $paymentApp->id) }}" 
                           class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Update Opening Balances
                        </button>
                    </div>
                </form>
            </div>

            <!-- Information Box -->
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h3 class="text-sm font-medium text-blue-800 mb-2">💡 Balance Management</h3>
                <div class="text-sm text-blue-700 space-y-1">
                    <p><strong>Opening Balances:</strong> Set at the start of the day</p>
                    <p><strong>Closing Balances:</strong> Calculated automatically from transactions</p>
                    <p><strong>Day Closing:</strong> Use the "Close Day" button to finalize daily balances</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
