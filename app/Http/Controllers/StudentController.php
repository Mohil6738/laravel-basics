<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
//   function show() {
//     return "list of students";
//   }
//   function add() {
//     return "students are added";
//   }
//   function delete() {
//     return "list of deleted students";
//   }
  // function about($name) {
  //   return $name;
  // }
  // function getStudents() {
  //   $data = new \App\Models\Student;
  //   echo $data->testFun();
  //   $students= \App\Models\Student::all();
  //   // return $students;
  //   // return "test function";
  //   return view('students',['students'=>$students]);
  // }

  // function add(Request $request) {
  //   $student = new Student();
    
  //   $student->name=$request->name;
  //   $student->email=$request->email;
  //   $student->phone=$request->phone;
  //   $student->save();
  //   if($student) {
  //    return redirect('list');
  //   } else {
  //     return "Addition Failed";
  //   }
  // }

  // function list() {
  //    $studentData = Student::paginate(10);
  //   return view('list-students', ['students'=> $studentData]) ;
  // }
  // function delete($id) {
  //  $isDeleted = Student::destroy($id);
  //  if($isDeleted) {
  //    return redirect('list');
  //  }
  // }
  // function edit($id) {
  //   $student = Student::find($id);
  //   return view('edit', ['data'=>$student]);
  // }
  // function update(Request $request, $id) {
  //   $student = Student::find($id);
  //   $student->name=$request->name; 
  //   $student->email=$request->email; 
  //   $student->phone=$request->phone; 
  //   if($student->save()) {
  //     return redirect('list');
  //   } else {
  //     return "update operatio failed";
  //   }
    
  // }
  // function search(Request $request) {
  //   $searchData = Student::where('name', 'like', "%$request->search%")->get();
  //   return view('list-students', ['students'=>$searchData, 'search'=>$request->search]);
  // }
  // function deleteMultiple(Request $request) {
  //   $result = Student::destroy($request->ids);
  //   if($result) {
  //     return redirect('list');
  //   } else {
  //     return "result data will not deleted ";
  //   }
  // }


  
}
