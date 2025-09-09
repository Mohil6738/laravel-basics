<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    function queries()
    {
        // $results = DB::table('users')->get(); // all the data from users table is come
        // $results = DB::table('users')->where('phone', '1234')->get(); // whose phone no is 1234 only those members were displayed
        // $results = DB::table('users')->first(); // first data is come
        // $results = [$results]; // make array because one result is not an array that,s why we make variable in array then return 
        // return view('users', ['users'=>$results]);
        // return $results;
        // return "queries are areived";

        // insert the data in database
        //  $results = DB::table('users')->insert([ 
        //     'name'=>'tony',
        //     'email'=>"tony@gmail.com",
        //     'phone'=>'8904562347',

        //  ]);
        //  if($results) {
        //     return "data is inserted";
        //  } else {
        //     return "data is not inserted"; 
        //  }

        //update the data in database 
        //   $results = DB::table('users')->where('name','tony')->update([   
        //     'phone'=>'13456789',
        //     'email'=>'mohil@11119gmial.com'
        //   ]); 

        //  if($results) {
        //     return "data is updated";
        //  } else {
        //     return "data is not updated"; 
        //  }

        //. delete the data from database
        //   $results = DB::table('users')->where('name','mohil')->delete(); 

        //  if($results) {
        //     return "data is deleted";
        //  } else {
        //     return "data is not deleted"; 
        //  }

        // on the basis of id
        // $id = 2; 

        // $results = DB::table('users')
        //     ->where('id', $id)
        //     ->update([
        //         'phone' => '13456789',
        //         'email' => 'mohil@11119gmial.com'
        //     ]);

        // if ($results) {
        //     return "Data is updated";
        // } else {
        //     return "Data is not updated";
        // }

        DB::table('users')->updateOrInsert(
    ['id' => 3],
    ['phone' => '13456789', 'email' => 'mohil@11119gmial.com']
);
    }
}
