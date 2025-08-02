<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SalesOrders;
use App\Models\Customers;
use App\Models\Sales;
use Illuminate\Support\Str;

class SalesOrdersController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|numeric|digits_between:1,8',
            'sales_id' => 'required|numeric|digits_between:1,8',
        ]);

        try{
            $customer = Customers::find($request->customer_id);
            $sales = Sales::find($request->sales_id);
            
            if(!$customer){
                return response()->json([
                    'message' => 'customer not found.',
                    'code' => 400,
                ], 400);
            }

            if(!$sales){
                return response()->json([
                    'message' => 'sales not found.',
                    'code' => 400,
                ], 400);
            }

            if(!$customer && !$sales){
                return response()->json([
                    'message' => 'both customer and sales not found.',
                    'code' => 400,
                ], 400);
            }

            // print_r($request->all());
            $add = SalesOrders::create([
                "reference_number" => 'INV'.Str::random(17),
                "customer_id" => $request->customer_id,
                "sales_id" => $request->sales_id
            ]);

            if ($add){
                return response()->json([
                    'status' => 'success',
                    "created" => true,
                    'code' => 201,
                    'data' => $add
                ], 201);
            } else {
                return response()->json([
                    'status' => 'fail.',
                    "created" => false,
                    'code' => 400,
                ], 400);
            }

        } catch (\Exception $exc){
                return response()->json([
                    'status' => 'fail',
                    'data' => $request->all(),
                    'code' => 500
                ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'customer_names' => 'nullable|string|max:100',
            'customer_address' => 'nullable|string|max:255',
            'customer_phone' => 'nullable|string|max:20'
        ]);

        try{
            $find = Customers::find($id);

            if ($find){
                $find->customer_names = $request->customer_names ? $request->customer_names : $find->customer_names;
                $find->customer_address = $request->customer_address ? $request->customer_address : $find->customer_address;
                $find->customer_phone = $request->customer_phone ? $request->customer_phone : $find->customer_phone;
                $find->save();

                return response()->json([
                    'status' => 'success',
                    "update" => true,
                    'code' => 200,
                    'data' => $find
                ]);
            } else {
                return response()->json([
                    'status' => 'fail.',
                    "update" => false,
                    'code' => 400,
                ]);
            }
        } catch (\Exception $exc){
                return response()->json([
                    'status' => 'fail',
                    'code' => 500
                ]);
        }
    }
}
