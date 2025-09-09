<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UsersController;
use App\Http\Middleware\AgeCheck;
use App\Http\Middleware\CountryCheck;
use function PHPUnit\Framework\returnValueMap;


Route::get('/home', function () {
    return view('home'); // Or your controller method
})->name('home');


Route::middleware('SetLang')->group(function () {
    Route::get('/', function () {
    return view('welcome');
});
// Route::get('about/{lang}', function($lang) {
//     App::setlocale($lang);
//     return view('about');
// });
Route::view('about', 'about');

Route::get('setlang/{lang}', function($lang) {
    Session::put('lang', $lang);
    return redirect('/');
});
});

Route::view('add', 'add-student');
Route::post('add',[StudentController::class, 'add']);
Route::get('list',[StudentController::class, 'list']);
Route::get('delete/{id}',[StudentController::class, 'delete']);
Route::get('edit/{id}',[StudentController::class, 'edit']);
Route::put('edit-student/{id}',[StudentController::class, 'update']);
Route::get('search',[StudentController::class, 'search']);
Route::post('delete-multi',[StudentController::class, 'deleteMultiple']);



// Route::view('upload', 'upload');
Route::view('login', 'login');
Route::view('admin', 'admin');

// Route::post('upload', [UploadController::class, 'upload']);

// Route::view('user', 'user');
// Route::post('user', [UserController::class, 'addUser']);
// Route::view('profile', 'profile');
// Route::post('login', [UserController::class, 'login']);
// Route::get('logout', [UserController::class, 'logout']);
//Route methods
// Route::view('form', 'user'); //for viewing the form for processing the routes methods
// Route::post('user', [UserController::class, 'login']);
// Route::get('user',[UserController::class, 'getUser']);
// Route::post('user',[UserController::class, 'getUser']);
// Route::put('user',[UserController::class, 'getUser']);
// Route::patch('user',[UserController::class, 'getUser']);
// Route::delete('user',[UserController::class, 'getUser']);

//Route any method - we create a single routes for very routes
// Route::any('user', [UserController::class, 'routeAny']);

//Route match function - is used for routes which we want  for same controller points and another routes for another controller
// Route::match(['get', 'post'], 'user', [UserController::class, 'routeMatch1']);
// Route::match(['put', 'patch', 'delete'], 'user', [UserController::class, 'routeMatch2']);

// Route::get('user', [UserController::class, 'queries']);

// Route::get('users', [UsersController::class, 'queries']);

// Route::get('users', [UserController::class, 'getUser']);
// Route::get('/students', [StudentController::class, 'getStudents']);
// Route::get('users', [UserController::class, 'users']);

// Route::get('/home', function () {
//     return view('home');
// });

// Route::get('/about', function () {
//     return view('about');
// });

// Route::view('student/home', 'home');
// Route::get('student/show', [HomeController::class, 'show']);
// Route::get('student/add', [HomeController::class, 'add']);

//routes with prefix
// Route::prefix('students')->group(function () {
//     Route::view('/home', 'home');
//     Route::get('/show', [HomeController::class, 'show']);
//     Route::get('/add', [HomeController::class, 'add']);
// });

// with prefix
// Route::prefix('students/India')->group(function () {
//     Route::view('/home', 'home');
//     Route::get('/show', [HomeController::class, 'show']);
//     Route::get('/add', [HomeController::class, 'add']);
// });

// Route::get('show', [StudentController::class, 'show']);
// Route::get('add', [StudentController::class, 'add']);
// Route::get('delete', [StudentController::class, 'delete']);


// routes with controller with grouping with anonymous function
// Route::controller(StudentController::class)->group(function () {
//     Route::get('show',  'show');
//     Route::get('add', 'add');
//     Route::get('delete', 'delete');
// Route::get('about/{name}', 'about');
// });

// Route::get('about/{name}',[StudentController::class, 'about']);


// Route::view('home', 'home')->middleware('check1'); //group middlewares


// Route::view('about', 'about')->middleware(CountryCheck::class);  //route middlewares
// Route::view('home', 'home')->middleware(AgeCheck::class, CountryCheck::class);

// Route::view('contact', 'about');
// Route::view('list', 'about');

// Route::middleware('check1')->group(function () { //group middlewares
//     Route::view('about', 'about');
//     Route::view('contact', 'about');
//     Route::view('list', 'about');
//     Route::view('home', 'about');
// });

// Route::view('about/{name}','about');

// Route::view('home/profile/user', 'home')->name('home'); // if routes are long then we give name
// Route::view('home/profile/{name}', 'home')->name('user');

// Route::get('show',[HomeController::class,'show']);
// Route::get('user',[HomeController::class,'user']);



// //dynamic urls
// Route::get('about/{name}', function($name) {
    
//     return view('about', ['name' => $name]);
// });
// Route::view('/home','home');

// //redirect method
// Route::redirect('/home','/');