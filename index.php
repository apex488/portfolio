<?php
include 'conn.php';
$msg = "";

if(isset($_POST['send'])){
    $name = trim($_POST['name']);
    $mail = trim($_POST['mail']);
    $phone = trim($_POST['phone']);
    $message = trim($_POST['message']);

    if(empty($name) || empty($mail) || empty($phone) || empty($message)){
        $msg = "<div class='alert warning'>⚠️ Please fill all fields!</div>";
    } 
    else {

        $query = "INSERT INTO userdata (name, mail, phone, message) 
                  VALUES ('$name', '$mail', '$phone', '$message')";
        $result = mysqli_query($connection, $query);

        if($result){

            $to = $mail;
            $subject = "Thank you for contacting us!";
            $body = "Dear $name,\n\nThank you for reaching out to us.\nWe have received your message and will get back to you soon.\n\nBest regards,\nYour Company Name";
            $headers = "From: noreply@yourdomain.com";

            if(mail($to, $subject, $body, $headers)){
                $msg = "<div class='alert success'>✅ Your data was sent successfully, and confirmation mail has been sent!</div>";
            } else {
                $msg = "<div class='alert warning'>✅ Data saved, but email not sent (mail server off).</div>";
            }

        } else {
            $msg = "<div class='alert error'>❌ Something went wrong, please try again!</div>";
        }
    }

    mysqli_close($connection);
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" integrity="sha512-c42qTSw/wPZ3/5LBzD+Bw5f7bSF2oxou6wEb+I/lqeaKV5FDIfMvvRp772y4jcJLKuGUOpbJMdg/BTl50fJYAw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
      <style>
    body { font-family: Arial, sans-serif; background-color: #f5f5f5; }

    .alert {
      width: 80%;
      margin: 15px auto;
      padding: 12px;
      text-align: center;
      border-radius: 8px;
      font-weight: bold;
      box-shadow: 0px 0px 10px rgba(0,0,0,0.2);
      animation: fadeIn 0.5s ease-in-out;
    }
    .success { background-color: #c8f7c5; color: #256d25; }
    .error { background-color: #ffb3b3; color: #7a0000; }
    .warning { background-color: #fff3cd; color: #856404; }

    @keyframes fadeIn {
      from {opacity: 0;}
      to {opacity: 1;}
    }
  </style>
</head>
<body>
    <!-- navbar start -->
    <header>
        <nav class="navbar navbar-expand-lg fixed-top default" id="navbar">
            <div class="container">
                <a class="navbar-brand" href="#">portfolio</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                    <span class="three navbar-toggler-icon "></span>
                </button>
                <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar"
                    aria-labelledby="offcanvasNavbarLabel">
                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title" id="offcanvasNavbarLabel">portfolio</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body">
                        <ul class="navbar-nav justify-content-end flex-grow-1 pe-5 ">
                            <li class="nav-item">
                                <a class="nav-link " aria-current="page" href="#home">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link " aria-current="page" href="#journey">journey</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link " aria-current="page" href="#services">services</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link " aria-current="page" href="#contact">contact</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
    </header>
    <!-- navbar end -->
    <!-- home section -->
    <section id="home">
        <div class="background-image">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <div class="text">
                            <h6>hello!</h6>
                            <span>i'm ubaid <span class="clr">ur</span></span>
                            <h1>rehman</h1>
                            <h5>web developer</h5>
                            <div class="but" onclick="document.getElementById('portfolio').scrollIntoView({ behavior: 'smooth' });">
                                <a class="btn" href="#portfolio">portfolio</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- home end -->
    <!-- aboutus start -->
    <section id="journey">
        <div class="bg-color">
                    <div class="container">
            <div class="dbg-color">
                <div class="row">
                    <div class="about-head">
                        <span>my journey</span>
                    </div>
                </div>
                <div class="row align-items-center animate">
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <div class="about-text text-center">
                            <span class="offset-1">email</span>
                            <h6 class="offset-1">madsyco2@gmail.com</h6>
                            <p class="offset-1">Web Developer with 1 year of training at Aptech Computer Education <br>
                                and 2 years of
                                professional experience at Leopards Courier Service, <br> specializing in MS Office
                                operations. Skilled in designing and <br> developing fully responsive static websites
                                using
                                HTML, CSS, and <br> JavaScript. Strong ability to create user-friendly, modern, and <br>
                                mobile-optimized solutions that meet client requirements and <br> business goals.</p>

                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <div class="about-img">
                            <img src="pics/ubaid.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>
    <!-- aboutus end -->
    <!-- services start -->
    <section id="services">
        <div class="sbg-color">
                    <div class="container">
            <div class="dsbg-color">
                <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <div class="isotope_button">
                            <button class="button_design" href="#" data-filter="*">all</button>
                            <button class="button_design" href="#" data-filter=".item-1">services</button>
                            <button class="button_design" href="#" data-filter=".item-2">using</button>
                            <button class="button_design" href="#" data-filter=".item-3">ms office</button>
                            <button class="button_design" href="#" data-filter=".item-4">learning</button>
                        </div>
                    </div>
                </div>
                <div class="row grid">
                    <div class=" col-sm-12 col-md-2 col-lg-2 grid_select item-1 item-2  ">
                        <a href="#">
                            <div class="img-item">
                                <img class="imagereveal" src="pics/html.png" alt="">
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2 grid_select item-1 item-2">
                        <a href="#">
                            <div class="img-item">
                                <img class="imagereveal" src="pics/css.png" alt="">
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2 grid_select item-3 item-1">
                        <a href="#">
                            <div class="img-item">
                                <img class="imagereveal" src="pics/word.png" alt="">
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2 grid_select item-1 item-2 item-4">
                        <a href="#">
                            <div class="img-item">
                                <img class="imagereveal" src="pics/jscript.png" alt="">
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2 grid_select item-3 item-1">
                        <a href="#">
                            <div class="img-item">
                                <img class="imagereveal" src="pics/excel.png" alt="">
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2 grid_select item-3 item-1">
                        <a href="#">
                            <div class="img-item">
                                <img class="imagereveal" src="pics/ppoint.png" alt="">
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2 grid_select item-1">
                        <a href="#">
                            <div class="img-item">
                                <img class="imagereveal" src="pics/jquery.png" alt="">
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2 grid_select item-1 item-2">
                        <a href="#">
                            <div class="img-item">
                                <img class="imagereveal" src="pics/bstrap.png" alt="">
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2 grid_select item-1 item-2">
                        <a href="#">
                            <div class="img-item">
                                <img class="imagereveal" src="pics/github.png" alt="">
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2 grid_select item-2 item-4">
                        <a href="#">
                            <div class="img-item">
                                <img class="imagereveal" src="pics/mysql.png" alt="">
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2 grid_select item-2 item-4">
                        <a href="#">
                            <div class="img-item">
                                <img class="imagereveal" src="pics/php.png" alt="">
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2 grid_select item-2">
                        <a href="#">
                            <div class="img-item">
                                <img class="imagereveal" src="pics/sass.png" alt="">
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2 grid_select item-4">
                        <a href="#">
                            <div class="img-item">
                                <img class="imagereveal" src="pics/cms.png" alt="">
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2 grid_select item-4">
                        <a href="#">
                            <div class="img-item">
                                <img class="imagereveal" src="pics/laravel.png" alt="">
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2 grid_select item-1 item-2">
                        <a href="#">
                            <div class="img-item">
                                <img class="imagereveal" src="pics/figma.png" alt="">
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>
    <!-- services end -->
    <!-- poprtfolio start -->
    <section id="portfolio">
        <div class="trebg">
            <div class="container">
                <div class="port-bg">
                 <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-12">
                    <div class="about-head ">
                        <span>portfolio</span>
                    </div>
                        <div class="slider">
                            <div class="items-group">
                                <div class="item">
                                    <div class="block">
                                        <span class="circleLight"></span>
                                        <div class="text">
                                            <h2>portfolio</h2>
                                            <p>This Portfolio Website is my third project, built for personal use — a reflection of creativity, design, and innovation.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="block">
                                        <span class="circleLight"></span>
                                        <div class="text">
                                            <h2>the james</h2>
                                            <p>This E-Commerce Shoes Website is my second project at Aptech Learning Institute — where design meets technology.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="block">
                                        <span class="circleLight"></span>
                                        <div class="text">
                                            <h2>the james</h2>
                                            <p>This E-Commerce Shoes Website is my second project at Aptech Learning Institute — where design meets technology.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="block">
                                        <span class="circleLight"></span>
                                        <div class="text">
                                            <h2>air supply</h2>
                                            <p>This Air Conditioner Website is my first project at Aptech Learning Institute — blending design, innovation, and technology.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="navigations">
                                <ul class="dots"></ul>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
            </div>
        </div>

    </section>
    <!-- poprtfolio end -->
    <!-- contact start -->
    <section id="contact">
        <div class="fourbg">
            <div class="container">
                <div class="cont-bg">
                                    <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <div class="about-head">
                            <span>contact us</span>
                        </div>
                    </div>

                </div>
                <div class="row mt-5 contactanimate">
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <div class="contact-text">
                            <h2>Let’s Collaborate</h2>
                            <p>If you have a project in mind or just want to collaborate, <br> feel free to get in
                                touch. I’d love to hear your ideas and <br> help bring them to life — let’s create
                                something <br> amazing together.</p>
                            <div class="add">
                                <h3>address</h3>
                                <h6>mehran town,korangi karchi</h6>
                            </div>
                            <div class="pho">
                                <h3>phone</h3>
                                <h6>92-3188948228</h6>
                            </div>
                            <div class="ema">
                                <h3>e-mail</h3>
                                <h6>madsyco2@gmail.com</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <div class="contact-bg justify-content-center">
                            <h1>contact form</h1>
                        
                            <?php if(!empty($msg)) echo $msg; ?>
                            <form id="contactForm" action="#" >
                                    
                                <div class="form-floating mb-3 mt-3">
                                    <input type="text" class="form-control" required id="floatingName" placeholder="Your Name"
                                        name="name">
                                    <label for="floatingName">your name</label>
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="tel" class="form-control" required id="floatingPhone" placeholder="Your Phone"
                                        name="phone">
                                    <label for="floatingPhone">your phone</label>
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="email" class="form-control" required id="floatingEmail" placeholder="Your Email"
                                        name="mail">
                                    <label for="floatingEmail">your email</label>
                                </div>

                                <div class="form-floating">
                                    <textarea class="form-control" required placeholder="Leave a comment here"
                                        id="floatingTextarea" name="message"></textarea>
                                    <label for="floatingTextarea">message</label>
                                </div>
                                <div class="submit">
                                <button class="btn" name="send" onclick="refresh()">Send</button>

                                </div>
                            </form>
                            <div id="msgBox" style="margin-top:20px;"></div>

                        </div>
                    </div>

                </div>
                </div>
            </div>
        </div>
    </section>
    <!-- contact end -->
     <!-- footer start -->
      <footer>
        <div class="footer-bg">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="footer-text">
                            <p>copyright © 2025 <span>Portfolio</span> . designed by <span>Ubaid-Ur-Rehman</span> .</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      </footer>



<script>
function handleSubmit(event) {
  event.preventDefault(); // form ko submit hone se rokta hai
    
}
</script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/4.0.1/noframework.waypoints.min.js" integrity="sha512-fHXRw0CXruAoINU11+hgqYvY/PcsOWzmj0QmcSOtjlJcqITbPyypc8cYpidjPurWpCnlB8VKfRwx6PIpASCUkQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="index.js"></script>
</body>

</html>
