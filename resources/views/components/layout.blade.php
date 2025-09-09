<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="css/style.css"/>
    <script src="js/custom.js"></script>
    <style>
        .footer p {
            position: absolute;
            bottom: 0;
            background-color: skyblue;
            width: 100%;
            margin: 0;
            padding: 10px;
            text-align: center;
        }
        li {
            display: inline;
        }
        li a {
            text-decoration: none;
        }

    </style>
</head>
<body>
    <div>
        <div class="header">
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
            {{$main}}
        </div>
        <div class="footer">
    <p>Foooter page</p>
        </div>
    </div>
</body>
</html>