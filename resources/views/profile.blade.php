<div>
    <h1>Profile page</h1>
    <h1></h1>
    @if(session('user'))
    <h1>Welcome, {{session('user')}}</h1>
    @else
    <h1>no users found in session <a href="login">Login</a></h1>
    @endif
    <a href="logout">Logout</a>
    {{(session('allData')['user'])}} <br>
    {{(session('allData')['password'])}}
    <!-- Simplicity is the consequence of refined emotions. - Jean D'Alembert -->
</div>
