<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Customer;
use App\Http\Controller\Controller;

class CustomerContorller extends Controller
{
    //

    public function index(){

        return Customer::latest()->get();
    }

    public function show($id){
        return Customer::findOrFail($id);
    }

    public function update(Request $request,$id){

        $customer = Customer::findOrFaile($id);
        $customer->update($request->all());
        
        return $customer;
    }

    public function destroy($id){

        Customer::destroy($id);

        return response()->json(['message' => 'deleted']);
    }


}
