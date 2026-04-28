<?php

namespace App\Http\Controllers;

use App\Models\produk;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function customer(){
        $data_produk = produk::all();

        return view('pages.customer.DashboardCustomer',compact('data_produk'));
    }
}
