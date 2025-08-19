<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    //

    public function index()
    {
        $customers = DB::table('customers')->select('customerNumber', 'customerName', 'city')->where('customerNumber', ">=", '450');
        $data = $customers->get();

        return view("customers")->with("customers", $data);
    }

    public function getCustomer($id)
    {
        $customer = DB::table('customers')
            ->select('customerNumber', 'customerName', 'city')
            ->where("customerNumber", "=", $id)->first();
        return view("customer")->with("customer", $customer);
    }
}
