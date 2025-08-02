<?php

namespace App;

use App\Models\Customers;
use App\Models\Sales;
use App\Services\PosServices;
use App\Models\Users;


class PosPreconditionClass
{
    /**
     * Create a new class instance.
     */
    public function __construct(Customers $customer, 
                                Sales $sales, 
                                PosServices $posService)
    {
        $this->customer = $customer;
        $this->sales = $sales;
        $this->posService = $posService;
    }

    /*
    * @param $data = array
    *
    * @return = json
    *
    */
    public function PosPreconditionHandler($data){
        $customer = Customers::where('customer_names', $data->customers);

        if(!$customer){
            return [
                "message" => "customer data is not available."
            ];
        }

        $sales = Users::where('user_names', $data->sales);

        if(!$sales){
            return [
                "message" => "sales data is not available."
            ];
        }

        $add = $this->posService->recentYearsReportHandler($request);

        return $add;
    }

}
