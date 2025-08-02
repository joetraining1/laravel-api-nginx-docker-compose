<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SalesOrders;
use App\Models\SalesOrderItems;
use App\Models\Products;

class SalesOrderItemsController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'quantities' => 'required|numeric|digits_between:1,5',
            'order_id' => 'required|numeric|digits_between:1,8',
            'product_id' => 'required|numeric|digits_between:1,8',
        ]);

        try{
            $order = SalesOrders::find($request->order_id);
            $product = Products::find($request->product_id);
            
            if(!$order){
                return response()->json([
                    'message' => 'order not found.',
                    'code' => 400,
                ], 400);
            }

            if(!$product){
                return response()->json([
                    'message' => 'product not found.',
                    'code' => 400,
                ], 400);
            }

            if(!$order && !$product){
                return response()->json([
                    'message' => 'both order and product not found.',
                    'code' => 400,
                ], 400);
            }

            // print_r($request->all());
            $add = SalesOrderItems::create([
                "quantities" => $request->quantities,
                "order_id" => $order->id,
                "product_id" => $product->id,
                "production_prices" => $product->production_prices,
                "selling_prices" => $product->selling_prices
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
                    // 'data' => $request->all(),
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
