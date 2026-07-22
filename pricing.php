<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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

        .card{
          height : 100% !important;
        }
    </style>

<?php

include 'header.html';

?>

<div class="banner fst-italic" style="height: 500px; background-image: url(images/How\ often\ should\ you\ deep\ clean\ an\ office.jpg);background-size: cover; background-position: center; background-attachment: fixed;">
        <h1 style="position: relative; z-index: 1; font-size: 4em; font-weight: bolder;"> Pricing </h1>
        </div>

        <section class="px-3 py-5 text-light fst-italic" style="background-color: #000e39;">

    <div class="container">

    <!-- <h1 class="text-center">Cleaning Service Pricing</h1> -->
    <p class="text-center">Choose the package that fits your needs</p>
    <div class="row">
      <div class="col-sm-4">
        <div class="card">
          <div class="card-header bg-primary text-white">
            Basic Package
          </div>
          <div class="card-body">
            <h5 class="card-title text-primary">$50/cleaning</h5>
            <ul class="list-group list-group-flush">
              <li class="list-group-item">Living Room & Kitchen Cleaning</li>
              <li class="list-group-item">Bathroom Cleaning</li>
            </ul>
            <a href="#" class="btn btn-primary btn-block mt-3">Select Package</a>
          </div>
        </div>
      </div>
      <div class="col-sm-4">
        <div class="card">
          <div class="card-header bg-warning text-white">
            Standard Package
          </div>
          <div class="card-body">
            <h5 class="card-title text-warning">$80/cleaning</h5>
            <ul class="list-group list-group-flush">
              <li class="list-group-item">Living Room & Kitchen Cleaning</li>
              <li class="list-group-item">Bathroom Cleaning</li>
              <li class="list-group-item">Bedroom Cleaning</li>
            </ul>
            <a href="#" class="btn btn-warning btn-block mt-3">Select Package</a>
          </div>
        </div>
      </div>
      <div class="col-sm-4">
        <div class="card">
          <div class="card-header bg-danger text-white">
            Premium Package
          </div>
          <div class="card-body">
            <h5 class="card-title text-danger">$120/cleaning</h5>
            <ul class="list-group list-group-flush">
              <li class="list-group-item">Full House Cleaning</li>
              <li class="list-group-item">Deep Cleaning</li>
            </ul>
            <a href="#" class="btn btn-danger btn-block mt-3">Select Package</a>
</div>
</div>
</div>
        
      </div>

      <div class="banner rounded-3 bg-dark mt-5 d-flex flex-column justify-content-center align-items-center" style="height:500px; background-image: url(images/pexels-matilda-wormwood-4099467.jpg); background-size : cover;">

      <div class="w-100 text-center" style="position:relative; z-index:1;">
      <h1> 15% OFF FOR OUR CLIENTS </h1>

      <button class="btn btn-warning"> Request a service now!!!</button>
      </div>

      </div>

      </section>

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