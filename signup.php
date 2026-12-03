<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>test</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha512-Fo3rlrZj/k7ujTnHg4CGR2D7kSs0v4LLanw2qksYuRlEzO+tcaEPQogQ0KaoGN26/zrn20ImR1DfuLWnOo7aBA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
     <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Marcellus&display=swap" rel="stylesheet">
     <script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
    
    <link rel="stylesheet" href="signup.css">
    <title>Sign Up Page</title>
</head>

<body>
    <video autoplay muted loop id="myVideo">
        <source src="vids/mo.mp4" type="video/mp4">
      </video>

    <div class="container">
        <h2>WELCOME HSU-ALUMNI HERONS!</h2>
        <p2>"Tracking Success, One Alumni at a Time."</p2>
        <div class="blue-card">
            <img src="pics/oms.png" alt="OMS Logo">
        </div>
        <div class="teal-card"></div>
        <div class="white-card"></div>
        <div class="lapis-card">
            <h1>ALUMNI TRACKER SIGN UP</h1>
        <p>Create account with personal email</p>
        </div>
    </div>

    <div class="container1">
        <div class="azure-card">
            <form action="process_signup.php" method="POST">
                <div class="input-box">
                    <input type="text" name="username" placeholder="Username" required>
                </div>
                <div class="input-box">
                    <input type="email" name="email" placeholder="Email Address" required>
                </div>
                <div class="input-box">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <div class="input-box">
                    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                </div>
                
                <button type="submit" class="btn1" onclick="window.location.href='login1.php';">Back</button>
                <button type="submit" class="btn" onclick="window.location.href='login1.php';">Sign In</button>             
                

                <div class="error-message">
                    <?php 
                        if (isset($_GET['error'])) {
                            echo htmlspecialchars($_GET['error']);
                        }
                    ?>
                </div>
            </form>
        </div>
    </div>
</body>

</html>