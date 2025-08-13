<?php

namespace App\Http\Controllers;

use App\Models\PaymentApp;
use App\Models\Transaction;
use App\Models\DaySheet;
use App\Models\BankAccount;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class PaymentAppController extends Controller
{
    /**
     * Show payment app details with transactions.
     */
    public function show($id): View
    {
        $paymentApp = PaymentApp::with(['bankAccounts.daySheets.transactions'])->findOrFail($id);
        $bankAccounts = $paymentApp->bankAccounts;
        
        // Get today's day sheet for opening balances
        $today = now()->toDateString();
        $todayDaySheet = DaySheet::where('date', $today)
            ->whereIn('bank_account_id', $bankAccounts->pluck('id'))
            ->first();
        
        // Get transactions for this payment app
        $transactions = Transaction::whereIn('bank_account_id', $bankAccounts->pluck('id'))
            ->with(['bankAccount', 'daySheet', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('payment-apps.show', compact('paymentApp', 'bankAccounts', 'todayDaySheet', 'transactions'));
    }

    /**
     * Show the create transaction form.
     */
    public function createTransaction($id): View
    {
        $paymentApp = PaymentApp::with('bankAccounts')->findOrFail($id);
        $bankAccounts = $paymentApp->bankAccounts;
        
        return view('transactions.create', compact('paymentApp', 'bankAccounts'));
    }

    /**
     * Store a new transaction.
     */
    public function storeTransaction(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'bank_account_id' => 'required|exists:bank_accounts,id',
            'type' => 'required|in:deposit,withdraw',
            'amount' => 'required|numeric|min:0.01',
            'charge_amount' => 'nullable|numeric|min:0',
            'reference' => 'nullable|string|max:255',
        ]);

        $paymentApp = PaymentApp::findOrFail($id);
        $bankAccount = BankAccount::findOrFail($request->bank_account_id);
        
        // Ensure the bank account belongs to this payment app
        if ($bankAccount->payment_app_id != $paymentApp->id) {
            abort(403, 'Unauthorized bank account for this payment app.');
        }

        // Get or create today's day sheet
        $today = now()->toDateString();
        $daySheet = DaySheet::firstOrCreate(
            ['bank_account_id' => $bankAccount->id, 'date' => $today],
            [
                'opening_cash' => 0,
                'opening_emoney' => 0,
                'closing_cash' => 0,
                'closing_emoney' => 0,
                'status' => 'open'
            ]
        );

        // Create the transaction
        $transaction = Transaction::create([
            'day_sheet_id' => $daySheet->id,
            'bank_account_id' => $bankAccount->id,
            'type' => $request->type,
            'amount' => $request->amount,
            'charge_amount' => $request->charge_amount ?? 0,
            'reference' => $request->reference,
            'created_by' => Auth::id(),
        ]);

        // Update day sheet balances based on transaction type
        if ($request->type === 'deposit') {
            // deposit: cash +amount, emoney -amount
            $daySheet->increment('closing_cash', $request->amount);
            $daySheet->decrement('closing_emoney', $request->amount);
        } else {
            // withdraw: cash -amount, emoney +amount
            $daySheet->decrement('closing_cash', $request->amount);
            $daySheet->increment('closing_emoney', $request->amount);
        }

        return redirect()->route('payment-apps.show', $id)
            ->with('success', 'Transaction recorded successfully!');
    }

    /**
     * Show the edit day sheet form.
     */
    public function editDaySheet($id): View
    {
        $paymentApp = PaymentApp::with('bankAccounts')->findOrFail($id);
        $bankAccounts = $paymentApp->bankAccounts;
        
        // Get today's day sheet for editing
        $today = now()->toDateString();
        $todayDaySheet = DaySheet::where('date', $today)
            ->whereIn('bank_account_id', $bankAccounts->pluck('id'))
            ->first();
        
        // If no day sheet exists, create a default one
        if (!$todayDaySheet) {
            $todayDaySheet = new DaySheet([
                'date' => $today,
                'opening_cash' => 0,
                'opening_emoney' => 0,
                'closing_cash' => 0,
                'closing_emoney' => 0,
                'status' => 'open'
            ]);
        }
        
        return view('day-sheets.edit', compact('paymentApp', 'bankAccounts', 'todayDaySheet'));
    }

    /**
     * Update the day sheet opening balances.
     */
    public function updateDaySheet(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'opening_cash' => 'required|numeric|min:0',
            'opening_emoney' => 'required|numeric|min:0',
        ]);

        $paymentApp = PaymentApp::with('bankAccounts')->findOrFail($id);
        $bankAccounts = $paymentApp->bankAccounts;
        
        // Get today's day sheet
        $today = now()->toDateString();
        $daySheet = DaySheet::where('date', $today)
            ->whereIn('bank_account_id', $bankAccounts->pluck('id'))
            ->first();
        
        if ($daySheet) {
            // Update existing day sheet opening balances only
            $daySheet->update([
                'opening_cash' => $request->opening_cash,
                'opening_emoney' => $request->opening_emoney,
            ]);
            
            // Recalculate closing balances based on transactions
            $this->recalculateClosingBalances($daySheet);
        } else {
            // Create new day sheet for the first bank account
            $firstBankAccount = $bankAccounts->first();
            if ($firstBankAccount) {
                DaySheet::create([
                    'bank_account_id' => $firstBankAccount->id,
                    'date' => $today,
                    'opening_cash' => $request->opening_cash,
                    'opening_emoney' => $request->opening_emoney,
                    'closing_cash' => $request->opening_cash, // Initially same as opening
                    'closing_emoney' => $request->opening_emoney, // Initially same as opening
                    'status' => 'open'
                ]);
            }
        }

        return redirect()->route('payment-apps.show', $id)
            ->with('success', 'Opening balances updated successfully!');
    }

    /**
     * Close the day sheet and calculate final balances.
     */
    public function closeDay($id): RedirectResponse
    {
        $paymentApp = PaymentApp::with('bankAccounts')->findOrFail($id);
        $bankAccounts = $paymentApp->bankAccounts;
        
        // Get today's day sheet
        $today = now()->toDateString();
        $daySheet = DaySheet::where('date', $today)
            ->whereIn('bank_account_id', $bankAccounts->pluck('id'))
            ->first();
        
        if ($daySheet) {
            // Recalculate closing balances based on all transactions
            $this->recalculateClosingBalances($daySheet);
            
            // Mark day sheet as closed
            $daySheet->update(['status' => 'closed']);
            
            return redirect()->route('payment-apps.show', $id)
                ->with('success', 'Day closed successfully! Final balances calculated.');
        }

        return redirect()->route('payment-apps.show', $id)
            ->with('error', 'No day sheet found to close.');
    }

    /**
     * Recalculate closing balances based on transactions.
     */
    private function recalculateClosingBalances(DaySheet $daySheet): void
    {
        // Get all transactions for this day sheet
        $transactions = Transaction::where('day_sheet_id', $daySheet->id)->get();
        
        // Start with opening balances
        $closingCash = $daySheet->opening_cash;
        $closingEmoney = $daySheet->opening_emoney;
        
        // Calculate based on transactions
        foreach ($transactions as $transaction) {
            if ($transaction->type === 'deposit') {
                // deposit: cash +amount, emoney -amount
                $closingCash += $transaction->amount;
                $closingEmoney -= $transaction->amount;
            } else {
                // withdraw: cash -amount, emoney +amount
                $closingCash -= $transaction->amount;
                $closingEmoney += $transaction->amount;
            }
        }
        
        // Update closing balances
        $daySheet->update([
            'closing_cash' => $closingCash,
            'closing_emoney' => $closingEmoney,
        ]);
    }
}
