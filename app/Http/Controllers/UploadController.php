<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UploadController extends Controller
{
    function upload(Request $request) {
        // $path=$request->file('file')->store('public');
        $path=$request->file('file')->storeAs('public', 'mohil1.png');
        // $path = $request->file('file')->move(public_path('uploads'), $request->file('file')->getClientOriginalName());
        $fileNameArray=explode("/", $path);
        $fileName=$fileNameArray[1];
        return view('display', ['path'=>$fileName]);
        // return $path;
        // return $request;
//         function upload(Request $request) {
//     $fileName = $request->file('file')->getClientOriginalName();
//     $request->file('file')->move(public_path('uploads'), $fileName);
//     return view('display', ['path' => 'uploads/' . $fileName]);
}

    }

