<body>
       <head>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link href="views/res/style.css" rel="stylesheet">
        </head>
        <body>
        <div class="app-wrapper">            
              
            
<?php include 'views/nav.php'?>



    <style>
        .login-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .input-form {
            width: 100%;
            max-width: 400px;
            padding: 2rem;
            border-radius: 15px;

            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);

            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.25);

            color: #161622;
        }

        .input-form input {
            width: 100%;
            margin-bottom: 1rem;
            padding: 0.6rem;
            border-radius: 6px;
            border: none;
        }

        .input-form input[type="submit"] {
            background-color: #750000;
            color: white;
            font-weight: bold;
            transition: 0.3s;
        }

        .input-form input[type="submit"]:hover {
            background-color: #ff0000;
        }

        .alert-custom {
            background-color: #690000;
            padding: 0.5rem;
            border-radius: 5px;
            text-align: center;
            margin-bottom: 1rem;
        }
    </style>


<div class="jumbo_tron_3">



<div class="input-form">
    
            <form action="models/signup_account.php" method="post">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="example@gmail.com" required> 
                
                <label for="firstname">First Name</label>
                <input type="text" id="firstname" name="firstname" placeholder="example" required>
                
                <label for="email">Last Name</label>
                <input type="text" id="lastname" name="lastname" placeholder="example" required>
                
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="*********" required>
                
                <label for="cpassword">Confirm Password</label>
                <input type="password" id="cpassword" name="cpassword" placeholder="*********" required>
    
                <input type="submit" value="Register">
            </form>
        </div>
</div>
<?php include 'views/footer.php' ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>