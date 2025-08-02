<?php

namespace App\Http\Controllers;

use App\Models\c;
use Illuminate\Http\Request;
use App\Services\PosServices;

class PosController extends Controller
{
    public function __construct(PosServices $posService)
    {
        $this->posService = $posService;
    }

    public function recentYearsReport(Request $request)
    {
        $request->validate([
            'customer' => 'nullable|string|max:100',
            'sales' => 'nullable|string|max:100',
        ]);

        try{
            $add = $this->posService->recentYearsReportHandler($request);

            if ($add){
                return response()->json([
                    'status' => 'success',
                    'code' => 200,
                    'data' => $add,
                ], 200);
            } else {
                return response()->json([
                    'status' => 'fail.',
                    'code' => 400,
                ], 400);
            }

        } catch (\Exception $exc){
                return response()->json([
                    'status' => 'fail',
                    'message' => $exc,
                    'code' => 500
                ], 500);
        }
    } 

    public function monthlyReport(Request $request)
    {
        $request->validate([
            'sales' => 'nullable|string|max:100',
            'year' => 'nullable|numeric|digits_between:1,4'
        ]);

        try{
            $add = $this->posService->monthlyReportHandler($request);

            if ($add){
                return response()->json([
                    'status' => 'success',
                    'code' => 200,
                    'data' => $add
                ], 200);
            } else {
                return response()->json([
                    'status' => 'fail.',
                    'code' => 400,
                ], 400);
            }
        } catch (\Exception $exc){
                return response()->json([
                    'status' => 'fail',
                    'err' => $exc,
                    'code' => 500
                ], 500);
        }
    }

    public function currentMonthReportHandler(Request $request)
    {
        $request->validate([
            'month' => 'nullable|string|max:30',
            'isUnderPerform' => 'nullable|boolean',
        ]);

        try{
            $add = $this->posService->currentMonthReportHandler($request);

            if ($add){
                return response()->json([
                    'status' => 'success',
                    'code' => 200,
                    'data' => $add
                ], 200);
            } else {
                return response()->json([
                    'status' => 'fail.',
                    'code' => 400,
                ], 400);
            }
        } catch (\Exception $exc){
                return response()->json([
                    'status' => 'fail',
                    'code' => 500
                ], 500);
        }
    }
}
