<div>
    <!-- Knowing is not enough; we must apply. Being willing is not enough; we must do. - Leonardo da Vinci -->
     <h1>Edit Student Data </h1>
     <form action="/edit-student/{{$data->id}}" method="post">
        @csrf
        <input type="hidden" name="_method" value="PUT">
        <input type="text" name="name" value="{{$data->name}}" placeholder="enter name">
        <br>
        <br>
        <input type="text" name="email" value="{{$data->email}}" placeholder="enter email">
        <br>
        <br>
        <input type="text" name="phone" value="{{$data->phone}}" placeholder="enter phone number">
        <br>
        <br>
        <button>Update</button>
        <a href="/list">Cancel</a>
     </form>
</div>
