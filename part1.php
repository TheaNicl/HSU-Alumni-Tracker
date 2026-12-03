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

    <link rel="stylesheet" href="part1.css">
</head>
<body>
<!--header section start-->
<header>
    <div class="title">
        <img src="pics/logo.png" alt="Logo"> 
        <div class="title-text">
        HIGHER SCHOOL NG UMAK - ALUMNI TRACKER
        </div>
      </div>
      <input type="checkbox" id="menuToggle">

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
</header>
<!--header section ends-->

<!--home section start-->

<section class="home" id="home">
     
    <div class="content">
         <h1>THE STORY OF</h1>
        <h2>HSU -  ALUMNI TRACKER</h2><br>

        <a href="#next-section" class="arrow">
            <i class='fas fa-chevron-down'></i>
          </a>
        </div>
</section>

<!--home section ends-->

<section id="next-section" class="about-section">
    <div class="about-header">
      <h1 class="about-title">ABOUT</h1>
      <h2 class="about-subtitle">CITE - HIGHER SCHOOL NG UMAK</h2>
    </div>
    <div class="about-content">
      <div class="about-logo">
        <img src="pics/HSULOG.png" alt="HSU Logo">
      </div>
      <div class="about-text">
        <h3 class="about-greeting">Welcome to the home of the Great Brave Heron!</h3>
        <p>
          HSU provides a wide range of academic programs that incorporate the 
          development of competencies and character through a series of 
          well-established and innovative teaching strategies and learner 
          support system. Beyond the academic programs, the establishment 
          of student organizations accredited by the university were designed 
          to form activities that will promote and enhance both hard skills 
          and soft skills of the learners. HSU is a place where learning is 
          best achieved by effective application and display of academic
          competencies and core values acquired inside and outside its 
          classroom.
        </p>
      </div>
    </div>
</section>

<section class="section">
  <div class="slider">
    <div class="slidee">
      <input type="radio" name="radio-btn" id="radio1">
      <input type="radio" name="radio-btn" id="radio2">

      <div class="st first">
        <img src="pics/SCROLL (2).png" alt="">
      </div>

      <div class="st">
        <img src="pics/SCROLL.png " alt="">
        <video class="carousel-video" controls autoplay>
           <source src="vids/demo.mp4" type="video/mp4">
        </video>
      </div>

      <div class="nav-auto">
        <div class="a-b1"></div>
        <div class="a-b2"></div>
      </div>
    </div>

       <div class="nav-m">
          <label for="radio1" class="m-btn"></label>
          <label for="radio2" class="m-btn"></label>
          
        </div>
     </div>


    <script type="text/javascript">
    var counter=1;
    setInterval(function(){
        document.getElementById('radio' + counter).checked=true;
        counter++;
        if(counter > 3){
            counter =1;
        }
    },5000);
    </script>

  <div class="button-group">
    <a href="index.php" class="btn-primary">HOME</a>
    <a href="login1.php" class="btn-secondary">LOG IN</a>
  </div>
</section>

<div class="footer_info">
  <div class="foot-logo">
    <img src="pics/logo.png" alt="Logo"> 
  </div>
  <div class="footer_width end">
    
    <H1>HSU<br>ALUMNI TRACKER<br></H1><br>
    <H2>© 2024 ALUMNI TRACKER<BR>
      All rights reserved.</H2>

  </div>

  <div class="footer_width email">
    <H1>QUESTION?</H1><br><br>
  <h2>Should there be any concerns or further questions, Get in touch to Hsu Office or to our email:</h2>
  <br><H3>HSU@UMAK.EDU.PH/<br> HSU.ALUMNITRACKER@gmail.com</H3>
  </div>

  <div class="footer_width contact">
    <H1>CONTACT US!</H1>
  <H2>Developers:</H2><br>
  <h3>AIUNA TUAZON<br>@aiuna.tuazon@umak.edu.ph<br>
      <br>ALTHEA MANUEL<br>@althea.manuel@umak.edu.ph<br>
      <br>ADIAN DARNAYLA<br>@adian.darnayla@umak.edu.ph<br></h3>
  </div>

  </div>
</div>




</body>
</html>