<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    //
    // function users() {
    //     return "users function";
    //     return DB::select('select * from users');
    //     $users = DB::select('select * from users');
    //     return view('users', ['users'=>$users]);
    // } 
    // function getUser() {
    //     $response = Http::get('https://jsonplaceholder.typicode.com/users/1');
    //     $response =  $response->body();
    //     return view('users',['users'=>json_decode($response)]);
    //     // return "user get function";
    // }
    // function queries() {
    // $response = User::all();
    // $response = User::get();
    // $response = User::where('phone', '1234')->first();
    // $response = [$response];
    // $response = User::find(2); // with id
    // $response = User::where('id', '6')->get();
    // $response = User::where('email', 'mohil@11119gmial.com')->get();
    // $response = User::select('name','email','batch')->get();

    //insert the data
    // $response = User::insert([
    //     "name"=>"Ram",
    //     "email"=>"ram@gmail.com",
    //     "phone"=>"8902347656"
    // ]);
    // if($response) {
    //     return "data is inserted";
    // } else {
    //     return "data is not inserted";
    // }

    // update the data in database
    //  $response = User::where('name', 'raghav')->update([
    //     'phone'=>'9999'
    //  ]);
    // if($response) {
    //     return "data is updated";
    // } else {
    //     return "data is not updated";
    // }

    //delete the data in database
    // $response = User::where('id', '9')->delete();
    // if($response) {
    //     return "data is deleted";
    // } else {
    //     return "data is not deleted";
    // }

    // $id = 6;
    // $response = User::where('id',$id)->update([
    //     "name"=>"rudr",
    //     "phone"=>"123456"
    // ]);
    // if($response) {
    //     return "data is updated";
    // } else {
    //     return "data is not updated";
    // }




    // return view('users', ['responses'=>[$response]]);
    // return $response;
    // return "queries";

    // function getUser(Request $req) {
    //     return $req;
    // return "get route method";
    // }

    // function routeAny(Request $req){
    //     return $req;
    //     return "any function called";
    // }

    // function routeMatch1() {
    //     return "routeMatch1";
    // }
    //  function routeMatch2() {
    //     return "routeMatch2";
    // }
    // function login(Request $req)
    // {
    //     echo "Request method is" . $req->method();
    //     echo "<br>";
    //     echo "Request path is " . $req->path();
    //     echo "<br>";
    //     echo "Request URL is" . $req->url();
    //     echo "<br>";
    //     echo "name is" . $req->input('name');
    //     echo "<br>";
    //     print_r($req->input());
    //     echo "<br>";
    //     print_r($req->collect());
    //     echo "<br>";
    //     echo "IP is" . $req->ip();
    //     echo "<br>";

    //     if($req->isMethod('post')) {
    //         echo "execute the code for POST request";
    //     }else{
    //         echo "execute the code for other request";
    //     }

    //     return $req;

    // }

    // function login(Request $req) {
    //     // return "login function calls";
    //     $req->session()->put('user', $req->input('user'));
    //     $req->session()->put('allData', $req->input());
    //     // echo session('user');
    //     // return $req->input('user');
    //     return redirect('profile');
    // }
    // function logout() {
    //     session()->pull('user');
    //      return redirect('profile');
    // }

    function addUser(Request $request) {
        // return "user is added";
        //your db code
        $request->session()->flash('message', 'user has been addded successfully');
        $request->session()->flash('name', 'mohil');
        return redirect('user');
    }
}
