<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ElectricityTransaction;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    /**
     * Get all transactions (with optional filters)
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $query = ElectricityTransaction::query();
        
        // Filter by authenticated user if not admin
        if ($request->user()) {
            $query->where('user_id', $request->user()->id);
        }
        
        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter by meter number
        if ($request->has('meter_number')) {
            $query->where('meter_number', $request->meter_number);
        }
        
        // Filter by date range
        if ($request->has('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->has('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }
        
        // Pagination
        $perPage = $request->get('per_page', 15);
        $transactions = $query->orderBy('created_at', 'desc')->paginate($perPage);
        
        return response()->json([
            'result' => 'SUCCESS',
            'message' => null,
            'data' => $transactions
        ], 200);
    }

    /**
     * Get a specific transaction by ID
     * 
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Request $request, $id)
    {
        $query = ElectricityTransaction::query();
        
        // Filter by authenticated user if not admin
        if ($request->user()) {
            $query->where('user_id', $request->user()->id);
        }
        
        $transaction = $query->findOrFail($id);
        
        return response()->json([
            'result' => 'SUCCESS',
            'message' => null,
            'data' => $transaction
        ], 200);
    }

    /**
     * Get transaction by transaction ID
     * 
     * @param Request $request
     * @param string $transactionId
     * @return \Illuminate\Http\JsonResponse
     */
    public function findByTransactionId(Request $request, $transactionId)
    {
        $query = ElectricityTransaction::where('transaction_id', $transactionId);
        
        // Filter by authenticated user if not admin
        if ($request->user()) {
            $query->where('user_id', $request->user()->id);
        }
        
        $transaction = $query->firstOrFail();
        
        return response()->json([
            'result' => 'SUCCESS',
            'message' => null,
            'data' => $transaction
        ], 200);
    }

    /**
     * Get transaction statistics
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function statistics(Request $request)
    {
        $query = ElectricityTransaction::query();
        
        // Filter by authenticated user if not admin
        if ($request->user()) {
            $query->where('user_id', $request->user()->id);
        }
        
        $stats = [
            'total_transactions' => $query->count(),
            'successful_transactions' => (clone $query)->where('status', 'success')->count(),
            'failed_transactions' => (clone $query)->where('status', 'failed')->count(),
            'pending_transactions' => (clone $query)->where('status', 'pending')->count(),
            'total_amount' => (clone $query)->where('status', 'success')->sum('amount'),
            'total_units' => (clone $query)->where('status', 'success')->sum('units'),
        ];
        
        return response()->json([
            'result' => 'SUCCESS',
            'message' => null,
            'data' => $stats
        ], 200);
    }
}

