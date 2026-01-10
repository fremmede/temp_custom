<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\Admin\DashboardInterface;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    private $dashboard;

    public function __construct(DashboardInterface $dashboard)
    {
        $this->dashboard = $dashboard;
    }

public function index()
{
    try {
        if (settingHelper('purchase_code') == '' && !config('app.demo_mode')) {
            return view('admin.dashboard');
        }

        if (settingHelper('purchase_code') && !config('app.demo_mode')) {
            // ✅ OBTENER install_token del .env
            $install_token = env('INSTALL_TOKEN');

            $validation = validate_purchase_code_for_access(
                settingHelper('purchase_code'),
                $_SERVER['SERVER_NAME'] ?? null
            );
            
            if (!$validation['success']) {
                return response()->view('errors.505', [
                    'error_message' => $validation['message'],
                    'error_type' => 'license_validation_failed'
                ], 505);
            }
        }

        $data = $this->dashboard->index();
        return view('admin.dashboard', $data);
        
    } catch (\Exception $e) {
        \Log::error('Dashboard error: ' . $e->getMessage());
        abort(500, 'Dashboard temporarily unavailable');
    }
}

    protected function orderStatistics($report_type){
        try{
            return $this->dashboard->orderStatistics($report_type, false);
        } catch (\Exception $e){
            return $e->getMessage();
        }
    }

    protected function orderState($report_type){
        try{
            return $this->dashboard->orderState($report_type, false);
        } catch (\Exception $e){
            return $e->getMessage();
        }
    }

    protected function salesByCategory($report_type){
        try{
            return $this->dashboard->salesByCategory($report_type, false);
        } catch (\Exception $e){
            return $e->getMessage();
        }
    }

    protected function salesState($report_type){
        try{
            return $this->dashboard->salesState($report_type, false);
        } catch (\Exception $e){
            return $e->getMessage();
        }
    }

    protected function topProducts($report_type){
        try{
            return $this->dashboard->topProducts($report_type, false);
        } catch (\Exception $e){
            return $e->getMessage();
        }
    }
}
