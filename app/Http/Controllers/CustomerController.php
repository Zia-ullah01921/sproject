<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    public function home(){
        $customers=Customer::all();
        return view('home',compact('customers'));
        
    }

    public function customerSave(Request $request){
        $validated=$request->validate([
            'name'=>'required|string|min:5',
            'email'=>'required|email',
            'phone'=>'required|string',
            'skill'=>'required|array|min:2',
            'gender'=>'required|string',
            'age'=>'required|string',
            'city'=>'required|string|uppercase',
        ],[
            'name.min'=>'name required upto 5 latters',
        ]);
        $customer=new Customer();
        $customer->name=$request->name;
        $customer->email=$request->email;
        $customer->phone=$request->phone;
        $customer->skill=implode(',',$request->skill);
        $customer->gender=$request->gender;
        $customer->age=$request->age;
        $customer->city=$request->city;
        $customer->save();
        return redirect()->route('home')->with('success','customer save successfully');
        
    }
    public function customerDelete($id){
        $customer=Customer::find($id);
        $customer->delete();
        return redirect()->route('home')->with('danger','data deleted successfully');
        
    }
    public function customerEdit($id){
        $customer=Customer::find($id);
        return view('customer_edit',compact('customer'));
        
    }

    public function customerUpdate(Request $request,$id){
         $validated=$request->validate([
            'name'=>'required|string',
            'email'=>'required|email',
            'phone'=>'required|string',
            'skill'=>'required|array|min:2',
            'gender'=>'required|string',
            'age'=>'required|string',
            'city'=>'required|string|uppercase',
        ]);
        $customer=Customer::find($id);
        $customer->name=$request->name;
        $customer->email=$request->email;
        $customer->phone=$request->phone;
        $customer->skill=implode(',',$request->skill);
        $customer->gender=$request->gender;
        $customer->age=$request->age;
        $customer->city=$request->city;
        $customer->save();
        return redirect()->route('home')->with('primary','customer save successfully');
        
    }
    // yaha se api ke functions start hu gaye ge 
    public function getData(){
       return Customer::all();
        
    }

    public function datasave(Request $request){
         
       $rules=[
           'name'=>'required|string',
            'email'=>'required|email',
            'phone'=>'required|string',
            'skill'=>'required|array|min:2',
            'gender'=>'required|string',
            'age'=>'required|string',
            'city'=>'required|string|uppercase',
       ];
       $validation=Validator::make($request->all(),$rules);
       if ($validation->fails()) {
           return $validation->errors();
       }else{
        $customer=new Customer();
        $customer->name=$request->name;
        $customer->email=$request->email;
        $customer->phone=$request->phone;
        $customer->skill=implode(',',$request->skill);
        $customer->gender=$request->gender;
        $customer->age=$request->age;
        $customer->city=$request->city;
        if ($customer->save()) {
            return 'data save succesfully';
        }else{
            return 'data save successfully';
        }
       }
    }
    public function dataDelete($id){
        $customer=Customer::find($id);
        if ($customer->delete()) {
            return 'data delete successfully';
        }else{
            return 'try again data not deleted';
        }
        
    }

    public function dataUpdate(Request $request,$id){
        $rules=[
             'name'=>'required|string',
            'email'=>'required|email',
            'phone'=>'required|string',
            'skill'=>'required|array|min:2',
            'gender'=>'required|string',
            'age'=>'required|string',
            'city'=>'required|string|uppercase',
        ];
        $validation=validator::make($request->all(),$rules);
        if ($validation->fails()) {
            return $validation->errors();
        }else{
            $customer=Customer::find($id);
            $customer->name=$request->name;
            $customer->email=$request->email;
            $customer->phone=$request->phone;
            $customer->skill=implode(',',$request->skill);
            $customer->gender=$request->gender;
            $customer->age=$request->age;
            $customer->city=$request->city;
            if ($customer->save()) {
                return 'customer updated successfully';
            }else{
                return 'customer not updated';
            }
        }
    }
    // end api cruding functions 

    
}
