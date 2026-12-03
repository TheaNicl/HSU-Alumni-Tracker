<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Marcellus&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Marcellus&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="login1.css">
    <title>Login Page</title>
</head>
<body>
        <video autoplay loop muted playsinline>
            <source src="vids/bg.mp4" type="video/mp4">
        </video>

        <div class="container">
             <img src="pics/oms.png" alt="OMS Logo">
        <div class="title-text">
        <ul>
        <h1>WELCOME HSU-ALUMNI HERONS!</h1>
        <h2>"Tracking Success, One Alumni at a Time."</h2>
        </ul>
      </div>
    </div>

    <div class="card">
    <img src="pics/sign.png" alt="card">
    <h1>ALUMNI TRACKER LOG IN</h1>
    </div>

    <div class="container1">
    <div class="azure-card">
        <form action="process_login1.php" method="POST">
            <div class="input-box">
                <input type="email" name="email" placeholder="Email Address" required>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <div class="button-class">
                <button class="btn" type="submit" onclick="location.href='starta.php'" >Login</button>
                <button class="btn1" type="button" onclick="location.href='signup.php'">Sign Up</button>
            </div>
            <div class="error-message">
                <?php if (isset($_GET['error'])) echo htmlspecialchars($_GET['error']); ?>
                <?php if (isset($_GET['message'])) echo "<p>" . htmlspecialchars($_GET['message']) . "</p>"; ?>
            </div>
        </form>
    </div>
</div>

            
</body>
</html>