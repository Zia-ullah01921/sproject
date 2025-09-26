<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class UserController extends Controller
{
    public function userGet(){
        $response=Http::get('https://jsonplaceholder.typicode.com/users');
        $data=$response->json();
        return view ('user',['data'=>$data]);
        
    }
}
