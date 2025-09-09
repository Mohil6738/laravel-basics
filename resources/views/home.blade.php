<h1>home page</h1>
<!-- <a href="/">Welcome page</a>
<a href="/about/mohil">about page</a> -->

<!-- <a href="/about">About Page</a> -->
<!-- <h3>{{URL::current()}}</h3> -->
 <!-- <h3>{{url()->current()}}</h3>  -->


<!-- <h3>{{URL::full()}}</h3> -->
<!-- <h3>{{url()->full()}}</h3> -->

<!-- <h1>{{__('welcome.aboutPage')}}</h1>
<h3>This is about page</h3> -->
<!-- <a href="/about">About Page</a>
<h3>Last URL :{{URL::previous()}}</h3> -->


<!-- <x-layout>
    <x-slot name="title">Home page</x-slot>
    <x-slot name="main">
         <div>
            <h1 class="heading">home Page heading </h1>
            <h3>Subheading for home page</h3>
            <p>dummy paragraph for home page</p>
        </div>
    </x-slot>
</x-layout> -->
@extends('layout')
@section('title', 'This is home page')
@section('main')
<div class="main">
    <h1>User home page </h1>
    <h3>sub heading for home page</h3>
</div>
@endsection
