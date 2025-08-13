<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Record Transaction - {{ $paymentApp->name }}</title>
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
                    <h1 class="text-xl font-semibold text-gray-900">Record Transaction</h1>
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
                <h2 class="text-2xl font-bold text-gray-900">Record Transaction</h2>
                <p class="text-gray-600">{{ $paymentApp->name }} - ငွေသွင်း/ငွေထုတ်</p>
            </div>

            <!-- Transaction Form -->
            <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
                <form method="POST" action="{{ route('transactions.store', $paymentApp->id) }}" class="space-y-6">
                    @csrf
                    
                    <!-- Bank Account Selection -->
                    <div>
                        <label for="bank_account_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Bank Account
                        </label>
                        <select id="bank_account_id" name="bank_account_id" required 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select a bank account</option>
                            @foreach($bankAccounts as $account)
                                <option value="{{ $account->id }}" {{ old('bank_account_id') == $account->id ? 'selected' : '' }}>
                                    {{ $account->label }} - {{ $account->account_no_phone }}
                                </option>
                            @endforeach
                        </select>
                        @error('bank_account_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Transaction Type -->
                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700 mb-2">
                            Transaction Type
                        </label>
                        <select id="type" name="type" required 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select transaction type</option>
                            <option value="deposit" {{ old('type') == 'deposit' ? 'selected' : '' }}>
                                ငွေသွင်း (Deposit) - Cash +, E-Money -
                            </option>
                            <option value="withdraw" {{ old('type') == 'withdraw' ? 'selected' : '' }}>
                                ငွေထုတ် (Withdraw) - Cash -, E-Money +
                            </option>
                        </select>
                        @error('type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Amount -->
                    <div>
                        <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">
                            Amount (MMK)
                        </label>
                        <input type="number" id="amount" name="amount" step="0.01" min="0.01" required
                               value="{{ old('amount') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Enter amount">
                        @error('amount')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Charge Amount -->
                    <div>
                        <label for="charge_amount" class="block text-sm font-medium text-gray-700 mb-2">
                            Charge Amount (MMK) - Optional
                        </label>
                        <input type="number" id="charge_amount" name="charge_amount" step="0.01" min="0"
                               value="{{ old('charge_amount') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Enter charge amount (optional)">
                        @error('charge_amount')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Reference -->
                    <div>
                        <label for="reference" class="block text-sm font-medium text-gray-700 mb-2">
                            Reference - Optional
                        </label>
                        <input type="text" id="reference" name="reference" 
                               value="{{ old('reference') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Enter reference (optional)">
                        @error('reference')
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
                            Record Transaction
                        </button>
                    </div>
                </form>
            </div>

            <!-- Accounting Effect Info -->
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h3 class="text-sm font-medium text-blue-800 mb-2">💡 Accounting Effect</h3>
                <div class="text-sm text-blue-700 space-y-1">
                    <p><strong>Deposit ("ငွေသွင်း"):</strong> Cash +amount, E-Money -amount</p>
                    <p><strong>Withdraw ("ငွေထုတ်"):</strong> Cash -amount, E-Money +amount</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
