<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <title>New Users</title>
    <style>
        body{
            padding-top: 70px;
        }
        .container.form-register{
            max-width: 400px;
            matgin: 0 auto;
        }
        .navbar-nav .nav-link {
            color: black;
            opacity: 1;
            position: relative;
            transition: opacity 0.2s ease;
            text-decoration: none;
        }
        .navbar-nav .nav-link:before {
            content: "";
            position: absolute;
            width: 100%;
            height: 2px;
            bottom: -2px;
            left: 0;
            background-color: black;
            visibility: hidden;
            transform: scaleX(0);
            transition: visibility 0s linear 0.2s ease;
        }
        .navbar-nav .nav-link:hover:before{
            visibility: visible;
            transform: scaleX(1);
            transition-delay: 0s;
        }
    </style>
</head>
<body>
    <?php
    include('./menu.html');
    ?>
    <div class="container form-register">
        <div class="card p-4">
            <h1 class="text-center mb-4">
                User Register
            </h1>
            <form action="" method="post">
                <div class="form-group">
                    <label for="username"> User </label>
                    <input type="text" class="form-control" id="username" placeholder="Add username" required>
                </div>
                <div class="form-group">
                    <label for="username"> Password </label>
                    <input type="text" class="form-control" id="password" placeholder="Add password" required>
                    <input type="hidden" class="form-control" id="type" name="type" value="support" required>
                </div>
            </form>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            document.addeventListener("DOMContentLoaded", function(){
                const navbarCollapse= document.getElementById('navbarNav');
                const body=document.body;
                navbarCollapse.addEventListener('Show.bs.collapse', function(){
                    body.classList.add('openMenu');
                });
                navbarCollapse.addEventListener('hidden.bs.collapse', function(){
                    body.classList.remove('openMenu');
                });
            });
        </script>
    </div>
</body>