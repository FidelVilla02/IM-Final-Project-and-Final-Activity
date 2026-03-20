<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


     <link href="views/res/style.css" rel="stylesheet">

    <title>Login</title>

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
</head>

<body>

<div class="app-wrapper">

<?php include 'views/nav.php'?>

<div class="jumbo_tron_4 login-wrapper">

    <div class="input-form">
        <form action="models/login_account.php" method="POST">

            <h2 class="text-center mb-4">Login</h2>

            <?php if(isset($_GET['err'])) { ?>
                <div class="alert-custom">
                    Invalid Email or Password
                </div>
            <?php } ?>

            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" 
                   class="form-control mb-3" 
                   placeholder="example@gmail.com" required>

            <label for="password" class="form-label">Password</label>
            <input type="password" id="password" name="password" 
                   class="form-control mb-3" 
                   placeholder="*******" required>

            <button type="submit" class="btn w-100 custom-btn">
                Login
            </button>

        </form>
    </div>

</div>

<?php include 'views/footer.php'?>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>