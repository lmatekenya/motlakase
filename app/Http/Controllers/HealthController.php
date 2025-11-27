<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HealthController extends Controller
{
    /**
     * Health check endpoint
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function health()
    {
        return response()->json([
            'status' => 'healthy',
            'timestamp' => now()->toIso8601String(),
            'service' => 'Blueprint Electricity API',
            'version' => '1.0.0'
        ], 200);
    }

    /**
     * API status and information
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function status()
    {
        try {
            // Check database connection
            DB::connection()->getPdo();
            $dbStatus = 'connected';
        } catch (\Exception $e) {
            $dbStatus = 'disconnected';
        }

        return response()->json([
            'result' => 'SUCCESS',
            'message' => null,
            'data' => [
                'api_status' => 'operational',
                'database_status' => $dbStatus,
                'timestamp' => now()->toIso8601String(),
                'endpoints' => [
                    'authentication' => [
                        'POST /api/auth/login',
                        'POST /api/auth/logout',
                        'GET /api/auth/me',
                        'POST /api/auth/refresh-token',
                    ],
                    'electricity' => [
                        'POST /api/electricity/verify-customer',
                        'POST /api/electricity/purchase',
                        'POST /api/electricity/purchase-production',
                    ],
                    'system' => [
                        'GET /api/health',
                        'GET /api/status',
                    ]
                ]
            ]
        ], 200);
    }
}

