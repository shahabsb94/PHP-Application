<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Application</title>

    <style>
        body{
            margin:0;
            padding:0;
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(135deg,#1e3c72,#2a5298);
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .container{
            background:white;
            padding:40px 60px;
            border-radius:12px;
            box-shadow:0 10px 25px rgba(0,0,0,0.2);
            text-align:center;
        }

        h1{
            color:#333;
            font-size:32px;
        }

        p{
            color:#666;
            font-size:18px;
            margin-top:10px;
        }
    </style>
</head>

<body>

<div class="container">

<?php
$name = "Syed Shahabuddin";
echo "<h1>Welcome $name</h1>";
echo "<p>This is your PHP application running...!</p>";
?>

</div>

</body>
</html>
