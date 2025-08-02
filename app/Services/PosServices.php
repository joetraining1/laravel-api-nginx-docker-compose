<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use App\Models\Customers;
use App\Models\Users;


class PosServices {
    public function __construct(){
        
        $this->currentYear = Carbon::now()->year;
        $this->currentMonth = Carbon::now()->month;

    }

    /*
    *@param = $data: array
    *
    */
    public function recentYearsReportHandler($data){
        // rewrite this to a sanitazion logic
        $data->validate([
            'customer'  => 'nullable|string|max:100',
            'sales'     => 'nullable|string|max:100'
        ]);

        //checking the availabiliity of customer and sales string
        $customer = $data->customer ? $data->customer : null;
        $sales = $data->sales ? $data->sales : null;

        //extract current year
        $cy = $this->currentYear;

        //preparing arrays
        $years = array();
        $items = array();

        //prepping backward years in 3.
        for($i = $cy; $i >= $cy - 2; $i--){
            array_push($years, $i);
        }

        //sorting years
        $sortedYears = Arr::sort($years);

        //processing queries based on years
        foreach($sortedYears as $year){
            $q1 = DB::query()
                //provides numbering
                ->select(
                    DB::raw('ROW_NUMBER() OVER(ORDER BY bulan, months) AS "No."'))
                ->addSelect('months')

                //provides sum of sales
                ->addSelect([
                    "sells" => function($subQ) use($year, $data) {

                        //subquery for revenue
                        $subQ->selectRaw(
                            'COALESCE(CAST(SUM(soi.selling_prices * soi.quantities) 
                             AS DECIMAL(20,2)), 0)AS Revenue')
                            ->from('sales_order_items', 'soi')
                            ->whereIn('order_id', 

                                //subquery for prepping id from sales orders with the monthly condition
                                function($subQ2) use($year, $data) {
                                $subQ2->select('id')
                                ->from( 

                                    //extracting id from sales orders and applying filters of year, customer and sales
                                    function($subQ3) use($year, $data) {
                                    $subQ3->select('so.id')
                                    ->addSelect('so.created_at')
                                    ->from('sales_orders', 'so')
                                    ->join('customers', 'so.customer_id', '=', 'customers.id')
                                    ->join('sales', 'so.sales_id', '=', 'sales.id')
                                    ->join('users', 'sales.user_id', '=', 'users.id')
                                    ->whereRaw('YEAR(so.created_at) in (?)', [$year])
                                    ->when($data->has('customer') && $data->customer !== null, function($cQ) use($data){
                                        return $cQ->where('customers.customer_names', '=', $data->customer);})
                                    ->when($data->has('sales') && $data->sales !== null, function($cQ) use($data){
                                        return $cQ->where('users.user_names', '=', $data->sales);}); 
                                }, "grid")
                                ->whereRaw(
                                    'MONTHNAME(grid.created_at) in (months)');
                                }
                            );
                        }])
                //provides monthly restrictions
                ->from(
                    DB::table('sales_orders')
                    ->selectRaw(
                    'MONTHNAME(sales_orders.created_at) as months, 
                     MONTH(sales_orders.created_at) as bulan')
                ->groupByRaw('months, bulan')
                ->havingRaw('count(*) > 1')
                ->orderBy('bulan'), 'monthly')
                ->get();

            //prepping objects of year and data
            $objectTidy = [
                "year" => $year,
                "data" => $q1
            ];

            //push objects into items array
            array_push($items, $objectTidy);
        }

        return [
            'message'   => 'recent 3 years of sales.',
            'customer'  => $customer,
            'sales'     => $sales,
            'items'      => $items
        ];
    }

    public function monthlyReportHandler($data){
        // rewrite this to a sanitazion logic

        $cy = $this->currentYear;

        try{
            //prepping monthly restrictions
            $months = DB::table('sales_targets')
            ->selectRaw('MONTH(sales_targets.active_date) months, 
                MONTHNAME(sales_targets.active_date) bulan')
            ->groupByRaw('months, bulan')
            ->havingRaw('COUNT(*) > 1')
            ->orderBy('months');

            //extracting sum of sales targets
            $targetQ = DB::query()
                ->select('SUMYEAR.bulan')
                ->addSelect(["Target" => function($target) use($cy, $data){
                    $target->from('sales_targets')
                        ->join('sales', 'sales_targets.sales_id', '=', 'sales.id')
                        ->join('users', 'sales.user_id', '=', 'users.id')
                        ->selectRaw('COALESCE(CAST(SUM(sales_targets.amount) AS DECIMAL (20,2)), 0)')
                        ->when(!$data->year, function($yC) use($cy){
                            return $yC->whereRaw('YEAR(sales_targets.active_date) IN (?)', [$cy]);
                        })
                        ->when($data->has('year') && $data->year !== null, function($yC) use($data){
                            return $yC->whereRaw('YEAR(sales_targets.active_date) IN (?)', [$data->year]);
                        })
                        ->whereRaw('MONTH(sales_targets.active_date) IN (SUMYEAR.months)')
                        ->when($data->sales, function($sales) use($data) {
                            return $sales->whereRaw('users.user_names = ?', [$data->sales]);
                        })
                        ;}])
                ->fromSub($months, 'SUMYEAR')
                ->get();

            //extracting sum of revenues.
            $revenueQ = DB::query()
                ->select('SUMYEAR.bulan')
                ->addSelect(["Revenue" => function($revenue) use($cy, $data){
                    $revenue->from('sales_order_items')
                        ->selectRaw('COALESCE(CAST(SUM(sales_order_items.selling_prices * quantities) AS DECIMAL (20,2)), 0)')
                        ->join('sales_orders', 'sales_order_items.order_id', '=', 'sales_orders.id')
                        ->join('sales', 'sales_orders.sales_id', '=', 'sales.id')
                        ->join('users', 'sales.user_id', '=', 'users.id')
                        ->when(!$data->year, function($yC) use($cy){
                            return $yC->whereRaw('YEAR(sales_orders.created_at) IN (?)', [$cy]);
                        })
                        ->when($data->has('year') && $data->year !== null, function($yC) use($data){
                            return $yC->whereRaw('YEAR(sales_orders.created_at) IN (?)', [$data->year]);
                        })
                        ->when($data->sales, function($sales) use($data) {
                            return $sales->whereRaw('users.user_names = ?', [$data->sales]);
                        })
                        ->whereRaw('MONTH(sales_orders.created_at) IN (months)');}])
                ->fromSub($months, 'SUMYEAR')
                ->get();

            //extracting sum of incomes
            $incomeQ = DB::query()
                ->select('SUMYEAR.bulan')
                ->addSelect(["Income" => function($income) use($cy, $data){
                    $income->from('sales_order_items')
                        ->selectRaw('COALESCE(CAST(
                            SUM(sales_order_items.selling_prices * sales_order_items.quantities) 
                            - SUM(sales_order_items.production_prices * sales_order_items.quantities)
                            AS DECIMAL (20,2)), 0)')
                        ->join('sales_orders', 'sales_order_items.order_id', '=', 'sales_orders.id')
                        ->join('sales', 'sales_orders.sales_id', '=', 'sales.id')
                        ->join('users', 'sales.user_id', '=', 'users.id')
                        ->when($data->year === null, function($yC) use($cy){
                            return $yC->whereRaw('YEAR(sales_orders.created_at) IN (?)', [$cy]);
                        })
                        ->when($data->has('year') && $data->year !== null, function($yC) use($data){
                            return $yC->whereRaw('YEAR(sales_orders.created_at) IN (?)', [$data->year]);
                        })
                        ->when($data->sales, function($sales) use($data) {
                            return $sales->whereRaw('users.user_names = ?', [$data->sales]);
                        })
                        ->whereRaw('MONTH(sales_orders.created_at) IN (months)');}])
                ->fromSub($months, 'SUMYEAR')
                ->get();

            //tidiying objecst for response
            $tidy = [
                [
                    "name" => "Target",
                    "data" => $targetQ
                ],
                [
                    "name" => "Revenue",
                    "data" => $revenueQ
                ],
                [
                    "name" => "Income",
                    "data" => $incomeQ
                ]
            ];

            return [
                'message'   => 'Monthly Reports of sales.',
                'sales'     => $data->sales ? $data->sales : null,
                'year'      => $data->year ? $data->year : $cy,
                'items'     => $tidy
            ];
        }catch(\Exception $exc){
            return [
                "sales" => $data->sales,
                "err" => $exc
            ];
        }
    }

    public function currentMonthReportHandler($data){
        //need to separate date month from year

        $cy = $this->currentYear;
        $cm = $this->currentMonth;
        $cmn = Carbon::now()->englishMonth;

        $date = 'March 2025';
        $bom = '';

        if($data->has('month') && $data->month !== null){
            $bom = explode(' ', $data->month);
        }

        try{

            $qT = DB::table('sales')
                ->selectRaw('users.user_names as staff')
                ->addSelect(DB::raw('SUM(sales_targets.amount) AS target'))
                ->addSelect(["revenue" => function($sumQ) use($data, $cy, $cm, $cmn, $bom){
                    return $sumQ->selectRaw('(SUM(sales_order_items.selling_prices * quantities))')
                                ->from('sales_order_items')
                                ->join('sales_orders', 'sales_order_items.order_id', '=', 'sales_orders.id')
                                ->whereRaw('sales_orders.sales_id in (sales.id)')
                                ->when($data->has('month') && $data->month !== null, function($dY) use($data, $bom){
                                    return $dY->whereRaw('YEAR(sales_orders.created_at) in (?)', [$bom[1]])
                                              ->whereRaw('MONTHNAME(sales_orders.created_at) in (?)', [$bom[0]]);})
                                ->when(!$data->month, function($dY) use($data, $cy, $cm, $cmn){
                                    return $dY->whereRaw('YEAR(sales_orders.created_at) in (?)', [$cy])
                                              ->whereRaw('MONTHNAME(sales_orders.created_at) in (?)', [$cmn]);
                                });
                }])
                ->join('users', 'sales.user_id', '=', 'users.id')
                ->join('sales_targets', 'sales.id', '=', 'sales_targets.sales_id')
                ->when($data->has('month') && $data->month !== null, function($dY) use($data, $bom){
                    return $dY->whereRaw('YEAR(sales_targets.active_date) in (?)', [$bom[1]])
                              ->whereRaw('MONTHNAME(sales_targets.active_date) in (?)', [$bom[0]]);})
                ->when(!$data->month, function($dY) use($data, $cy, $cm, $cmn){
                    return $dY->whereRaw('YEAR(sales_targets.active_date) in (?)', [$cy])
                              ->whereRaw('MONTHNAME(sales_targets.active_date) in (?)', [$cmn]);
                })
                ->groupBy('sales.id');

            $q3 = DB::query()
                ->select('staff')
                ->addSelect('revenue')
                ->addSelect(DB::raw('(case	
                    when revenue < 1000000 then CONCAT(TRUNCATE(revenue/1000, 2), "k")
                    when revenue < 1000000000 then CONCAT(TRUNCATE(revenue/1000000, 2), "M")
                    when revenue < 1000000000000 then CONCAT(TRUNCATE(revenue/1000000000, 2), "B")
                    ELSE "You Are Rich"END) AS "revenue_abbreviation"'))
                ->addSelect('target')
                ->addSelect(DB::raw('(case	
                    when target < 1000000 then CONCAT(TRUNCATE(target/1000, 2), "k")
                    when target < 1000000000 then CONCAT(TRUNCATE(target/1000000, 2), "M")
                    when target < 1000000000000 then CONCAT(TRUNCATE(target/1000000000, 2), "B")
                    ELSE "You Are Rich"END) AS "target_abbreviation"'))
                ->addSelect(DB::raw('CONCAT(TRUNCATE(revenue / target * 100, 2), "%") as percentage'))
                ->when($data->has('is_underperform') && $data->is_underperform === true, 
                    function($cQ) use($data) {
                        return $cQ->whereRaw('revenue < target'); 
                })
                ->when($data->has('is_underperform') && $data->is_underperform === false, 
                    function($cQ) use($data) {
                        return $cQ->whereRaw('revenue >= target'); 
                })
                ->fromSub($qT, 'monthly_sales')
                ->get();

            $items = array();

            foreach($q3 as $item){
                $tidy = [
                    "sales" => $item->staff,
                    "revenue" => [
                        "amount" => $item->revenue,
                        "abbreviation" => $item->revenue_abbreviation,
                    ],
                    "target" => [
                        "amount" => $item->target,
                        "abbreviation" => $item->target_abbreviation
                    ],
                    "percentage" => $item->percentage
                ];
    
                array_push($items, $tidy);
            }
        
            return [
                'message'   => 'This month report of sales.',
                'is_underperform'   => $data->is_underperform === null ? null : ($data->is_underperform ? true : false),
                'month'   => $data->month ? $data->month : $cy.' '.$cmn,
                'data'      => $items
            ];

        }catch(\Exception $exc){
            return [
                'message' => 'error on database',
                'error' => $exc
            ];
        }
    }
}