<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <style>
        .footer p {
            position: absolute;
            bottom: 0;
            width: 100%;
            text-align: center;
            background-color: skyblue;
            margin: 0;
            padding: 10px;
        }
        .main {
            margin-top: 100px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div>
         <ul>
                <li>
                    <a href="">Home </a>
                </li>
                <li>
                    <a href="">About </a>
                </li>
                 <li>
                    <a href="">Login </a>
                </li>
                 <li>
                    <a href="">Contact </a>
                </li>
            </ul>
    </div>
    <div>
        @section('main')
        @show
    </div>
     <div class="footer">
    <p>Foooter page</p>
        </div>
</body>
</html>