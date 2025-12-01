<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Task management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    

<header class="header">
    <div class="container">
        <a href="{{ url('/') }}" style="text-decoration: none">
            <div class="logo">
                <h1>TaskFlow Pro</h1>
            </div>
        </a>
        <nav class="nav">
            <a href="{{ route('login') }}" class="nav-link">Login</a>
            <a href="{{ route('register') }}" class="nav-link">Register</a>
        </nav>
    </div>
</header>