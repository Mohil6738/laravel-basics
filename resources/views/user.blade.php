<!-- <div>
<h1>User Form GET</h1>
 <form action="/user" method="get">
    <input type="text" name="user" placeholder="Enter Name">
    <br>
    <br>
     <input type="password" name="password" placeholder="Enter Password">
    <br>
    <br>
    <button>Submit</button>
 </form>


 <h1>User Form POST</h1>
 <form action="/user" method="post">
    @csrf
    <input type="text" name="user" placeholder="Enter Name">
    <br>
    <br>
     <input type="password" name="password" placeholder="Enter Password">
    <br>
    <br>
    <button>Submit</button>
 </form>

 <h1>User Form PUT</h1>
 <form action="/user" method="post">
    <input type="hidden" name="_method" value="put">
    @csrf
    <input type="text" name="user" placeholder="Enter Name">
    <br>
    <br>
     <input type="password" name="password" placeholder="Enter Password">
    <br>
    <br>
    <button>Submit</button>
 </form>


 <h1>User Form PATCH</h1>
 <form action="/user" method="post">
    <input type="hidden" name="_method" value="patch">
    @csrf
    <input type="text" name="user" placeholder="Enter Name">
    <br>
    <br>
     <input type="password" name="password" placeholder="Enter Password">
    <br>
    <br>
    <button>Submit</button>
 </form>


 <h1>User Form DELETE</h1>
 <form action="/user" method="post">
    <input type="hidden" name="_method" value="delete">
    @csrf
    <input type="text" name="user" placeholder="Enter Name">
    <br>
    <br>
     <input type="password" name="password" placeholder="Enter Password">
    <br>
    <br>
    <button>Submit</button>
 </form>
</div> -->
<div>
   @if(session('message'))
   <span class="success-message">{{session('message')}}</span>
   @endif
   @if(session('name'))
   <span class="success-message">{{session('name')}}</span>
   @endif
   {{session()->keep(['name'])}}
  
    <h1>user login</h1>
    <form action="user" method="post">
        @csrf
       <input type="text" name="name" placeholder="Enter the name">
       <br>
       <br>
       <input type="text" name="email" placeholder="Enter the email">
       <br>
       <br>
       <input type="password" name="password" placeholder="Enter the password">
       <br>
       <br>
        <button>submit</button>
    </form>
</div>
<style>
   .success-message {
      background-color: lightgreen;
      border-radius: 2px;
      padding: 2px 2px;
      margin-bottom: 10px;
      display: inline-block;
   }
</style>