<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with('product')->latest();

        // Apply filters
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('transaction_id', 'like', "%{$request->search}%")
                  ->orWhere('customer_name', 'like', "%{$request->search}%")
                  ->orWhere('customer_email', 'like', "%{$request->search}%");
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->date) {
            $query->whereDate('created_at', $request->date);
        }

        $transactions = $query->paginate(10);
        return view('transactions', compact('transactions'));
    }

    public function show($transaction_id)
    {
        $transaction = Transaction::with('product')->where('transaction_id', $transaction_id)->firstOrFail();
        return view('transaction_detail', compact('transaction'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,product_id',
            'quantity' => 'required|integer|min:1',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'nullable|string|max:20',
        ]);

        $product = Product::where('product_id', $request->product_id)->firstOrFail();
        
        // Check stock availability
        if ($product->qty < $request->quantity) {
            return back()->with('error', 'Not enough stock available.');
        }

        // Create transaction
        $transaction = Transaction::create([
            'transaction_id' => Transaction::generateTransactionId(),
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'unit_price' => $product->price,
            'total_amount' => $product->price * $request->quantity,
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'status' => 'pending'
        ]);

        // Update product quantity
        $product->qty -= $request->quantity;
        $product->save();

        return redirect()->route('transaction.view', $transaction->transaction_id)
                        ->with('success', 'Transaction created successfully.');
    }

    public function updateStatus(Request $request, $transaction_id)
    {
        $transaction = Transaction::where('transaction_id', $transaction_id)->firstOrFail();
        
        if ($request->status === 'cancelled' && $transaction->status === 'pending') {
            // Restore product quantity if cancelled
            $product = Product::where('product_id', $transaction->product_id)->first();
            $product->qty += $transaction->quantity;
            $product->save();
        }

        $transaction->status = $request->status;
        $transaction->save();

        return back()->with('success', 'Transaction status updated successfully.');
    }
    //
}
