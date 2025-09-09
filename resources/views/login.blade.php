<!-- <x-layout>
    <x-slot name="title">Login page</x-slot>
    <x-slot name="main">
<div>
    <h1 id="heading" class="heading">Login page</h1>
    <form action="login" method="post">
        @csrf
        <input type="text" name="user" placeholder="Enter your name">
        <br>
        <br>
        <input type="password" name="password" placeholder="Enter your password">
        <br>
        <br>
        <button onclick="changeColour()">Login</button>
    </form>
   </x-slot>
</x-layout>
</div> -->


@extends('layout')
@section('title', 'This is login page')
@section('main')
<div class="main">
    <h1>User Login </h1>
    <form action="" method="get">
        <input type="text" placeholder="enter name">
        <br>
        <br>
         <input type="password" placeholder="enter password">
        <br>
        <br>
        <button>Login</button>
    </form>
</div>
@endsection

