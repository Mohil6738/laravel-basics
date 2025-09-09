<div>
    <h1>students list</h1>
    <!-- {{print_r($students)}} -->
      <table border="1">
        <tr>
            <td>name</td>
            <td>email</td>
            <td>batch</td>
        </tr>
        @foreach($students as $student)
        <tr>
            <td>{{$student->name}}</td>
            <td>{{$student->email}}</td>
            <td>{{$student->batch}}</td>
        </tr>
        @endforeach
      </table>
    
    <!-- The only way to do great work is to love what you do. - Steve Jobs -->
</div>
