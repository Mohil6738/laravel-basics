<div>
    <h1>users list</h1>
    

    

        <!-- {{print_r($users)}} -->
    
    <!-- When there is no desire, all things are at peace. - Laozi -->
     <!-- <table border="1">
        <tr>
            <td>Name</td>
            <td>Email</td>
            <td>Phone no</td>

        </tr>
        @foreach($users as $user)
         <tr>
            <td>{{$user->name}}</td>
            <td>{{$user->email}}</td>
            <td>{{$user->phone}} </td>

        </tr>
        @endforeach
     </table> -->

     <table border="1">
        <tr>
            <td>Name</td>
            <td>Email</td>
            <td>Phone</td>
        </tr>
        @foreach($responses as $response)
        <tr>
            <td>{{$respone->name}}</td>
            <td>{{$respone->email}}</td>
            <td>{{$respone->phone}}</td>
        </tr>
        @endforeach
     </table>
</div>
