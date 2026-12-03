<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width", initial-scale="1.0">
    <title></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha512-Fo3rlrZj/k7ujTnHg4CGR2D7kSs0v4LLanw2qksYuRlEzO+tcaEPQogQ0KaoGN26/zrn20ImR1DfuLWnOo7aBA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Marcellus&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="index.css">
</head>
<body>
    <video id="videoBG" poster="poster.png" autoplay muted loop>
        <source src="vids/introv1.mp4" type="video/mp4">
    </video>

    <div class="title">
      <img src="logo.png" alt="Logo"> 
      <div class="title-text">
        <ul>
        HIGHER SCHOOL NG UMAK - ALUMNI TRACKER
        </ul>
      </div>
    </div>
    <div>
        <h1> WELCOME TO</h1>
        <h2> HSU ALUMNI</h2>
        <h3> TRACKER</h3>
      </div>

        <input type="checkbox" id="menuToggle">


        <label for="menuToggle" class="toggle">
          <span class="common top_line"></span>
          <span class="common middle_line"></span>
          <span class="common bottom_line"></span>
        </label>
      

        <div class="slide">
          <ul>
            <br><br>
            <li><a href="admins.php"><i class="fa fa-user"></i>HSU OFFICE</a></li>
            <li><a href="document.php"><i class="fa fa-file"></i> DOCUMENTS</a></li>
            <li><a href="application.php"><i class="fa fa-id-card" ></i> ALUMNI ID</a></li>

            <div class="bottom-text">
                <li><a href="index.php"><i class="fa fa-power-off"></i> LOG OUT</a></li>
              </div>
           
            </ul>
        </div>
    

            <div class="navbar">
                <ul>
                    <li><a href="index.php"> Home</a></li>
                    <li><a href="part1.php"> About</a></li>
                    <li><a href="login1.php"> Log In</a></li>
                    <li><a href="signup.php"> Sign Up </a></li>
                </ul>
            </div>

            <div class="content">
              <a href="part1.php" class="button">LEARN MORE</a>
        </div>   
    </div>   
</body>
</html>
