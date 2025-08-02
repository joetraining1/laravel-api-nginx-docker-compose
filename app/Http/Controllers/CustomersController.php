<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customers;

class CustomersController extends Controller
{
    public function __construct(){

    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_names' => 'required|string|max:100',
            'customer_address' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
        ]);

        try{
            $find = Customers::where('customer_phone', '=', $request->customer_phone)->get();
            
            if($find->count() > 0){
                return response()->json([
                    'message' => 'phone numbers already registered.',
                    'code' => 400,
                ], 400);
            }

            // print_r($request->all());
            $add = Customers::create([
                "customer_names" => $request->customer_names,
                "customer_address" => $request->customer_address,
                "customer_phone" => $request->customer_phone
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
                ], 200);
            } else {
                return response()->json([
                    'status' => 'fail.',
                    "update" => false,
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
