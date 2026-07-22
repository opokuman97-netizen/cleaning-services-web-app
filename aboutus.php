<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body>

    <style>

        .banner{
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
        }

        .banner::before{
            position: absolute;
            left: 0%;
            top: 0%;
            content: "";
            height: 100%;
            width: 100%;
            background-color: #000e396e;
        }
    </style>
    
    <?php

    include 'header.html';

    ?>

    <div>
        <div class="banner fst-italic" style="height: 500px; background-image: url(images/How\ often\ should\ you\ deep\ clean\ an\ office.jpg);background-size: cover; background-position: center; background-attachment: fixed;">
        <h1 style="position: relative; z-index: 1; font-size: 4em; font-weight: bolder;"> About Us </h1>
        </div>

        <section class="p-3 text-light fst-italic" style="background-color: #000e39;">

            <p>We are a professional online cleaning service dedicated to providing our customers with top-notch cleaning services. Our team is composed of experienced and highly trained cleaners who are committed to delivering high-quality services to meet your needs.</p>

            <p>We offer a wide range of cleaning services including regular cleaning, office cleaning, move-in/move-out cleaning, house cleaning, bathroom cleaning, and outdoor cleaning. Our goal is to make your life easier by taking care of all your cleaning needs.</p>

            <p>We understand that every customer has unique needs, which is why we offer customized cleaning plans to suit your specific requirements. Our team is available to answer any questions you may have and to schedule your cleaning service at a time that is convenient for you.</p>

            <p class="text-warning">Thank you for choosing our online cleaning service. We are committed to providing you with the best cleaning experience possible.</p>

        </section>

        <!-- <div class="row">
          <div class="col-md-6">
            <p class="text-primary">We are a professional online cleaning service dedicated to providing our customers with top-notch cleaning services. Our team is composed of experienced and highly trained cleaners who are committed to delivering high-quality services to meet your needs.</p>
          </div>
          <div class="col-md-6">
            <p class="text-primary">We offer a wide range of cleaning services including regular cleaning, office cleaning, move-in/move-out cleaning, house cleaning, bathroom cleaning, and outdoor cleaning. Our goal is to make your life easier by taking care of all your cleaning needs.</p>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <p class="text-primary">We understand that every customer has unique needs, which is why we offer customized cleaning plans to suit your specific requirements. Our team is available to answer any questions you may have and to schedule your cleaning service at a time that is convenient for you.</p>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <p class="text-warning">Thank you for choosing our online cleaning service. We are committed to providing you with the best cleaning experience possible.</p>
          </div>
        </div> -->
      </div>

      <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true"
    style="background-color: #0826804b;">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Login</h1>
          <button type="button" class="btn-close" id="login-btn-close" data-bs-dismiss="modal"
            aria-label="Close"></button>
        </div>
        <form action="login.php" method="post">
          <div class="modal-body">
            <div class="form-group">
              <input type="text" class="form-control" placeholder="Email" name="email" required />
            </div>

            <div class="form-group mt-3">
              <input type="password" class="form-control" placeholder="Password" name="password" required />
            </div>
          </div>
          <div class="modal-footer" style="flex-direction: column;">
            <!-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button> -->
            <button type="submit" class="btn btn-dark">Login</button>
            <p class="">New here? <a href="javascript:void(0)"
                onclick="document.getElementById('login-btn-close').click();document.getElementById('registerButton').click();">Click
                here to register</a> </p>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true"
    style="background-color: #0826804b;">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Register</h1>
          <button type="button" class="btn-close" id="login-btn-close" data-bs-dismiss="modal"
            aria-label="Close"></button>
        </div>
        <form action="register.php" method="post">
          <div class="modal-body">
          <div class="form-group">
          <label for="name">Name:</label>
          <input type="text" class="form-control" id="name" name="name" placeholder="Enter your full name" required>
        </div>
        <div class="form-group mt-3">
          <label for="email">Email:</label>
          <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
        </div>
        <div class="form-group mt-3">
          <label for="phone">Phone:</label>
          <input type="tel" class="form-control" id="phone" name="phone" placeholder="Enter your phone number" required>
        </div>
        <div class="form-group mt-3">
          <label for="password">Password:</label>
          <input type="password" class="form-control" id="password" name="password" placeholder="Enter a strong password" required>
        </div>
          </div>
          <div class="modal-footer" style="flex-direction: column;">
            <!-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button> -->
            <button type="submit" class="btn btn-dark">Register</button>
            <p class="">Already have an account? <a href="javascript:void(0)"
                onclick="document.getElementById('login-btn-close').click();document.getElementById('loginButton').click();">Login</a>
            </p>
          </div>
        </form>
      </div>
    </div>
  </div>
    
</body>
</html>