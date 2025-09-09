<!-- <h1>{{__('welcome.aboutPage')}}</h1>
<h3>This is about page</h3> -->
<!-- <a href="/about">About Page</a>
<h3>Last URL :{{URL::previous()}}</h3> -->


<x-layout>
    <x-slot name="title">About Page</x-slot>
    <x-slot name="main">
         <div>
            <h1 class="heading">About Page heading </h1>
            <h3>Subheading for about page</h3>
            <p>dummy paragraph for about page</p>
        </div>
    </x-slot>
</x-layout>