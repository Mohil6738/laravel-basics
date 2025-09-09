<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    // protected $table = "students"; // use this in a model if table or migration is not plural and use another name of migration

    function testFun() {
        return "this is a dummy function";
    }
     protected $fillable = [
        'name',
        'email',
        'password',
        'batch'
        
    ];
    

    //accessors in laravel - are methods which was written in model / when we get data from database it simply modifies in ui /not change in database
    function getNameAttribute($val) {
        return ucfirst($val);
    }

    function getPhoneAttribute($val) {
        return "=91-".$val;
    }

    //mutators in laravel - are those when we store data in database but from storing the data and submit to database we can modify them
    function setNameAttribute($val) {
       $this->attributes['name']=ucfirst($val);
    }
    function setPhoneAttribute($val) {
        $this->attributes['phone']="+91-".$val;
    }
}
