<?php
  ob_start();
  session_start();
  include("../inc/database_connection.php");
  include("../inc/functions.php");
  include("../inc/CSRF_Protect.php");
  $csrf = new CSRF_Protect();
  $error_message = '';
  $success_message = '';
  $error_message1 = '';
  $success_message1 = '';

  // Check if the user is logged in or not
  if(!isset($_SESSION['user'])) {
    header('location: login.php');
    exit;
  }
?>
<!DOCTYPE html>
<html lang="en">


<!-- index.html  21 Nov 2019 03:44:50 GMT -->
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Admin Dashboard</title>
  <!-- General CSS Files -->
  <link rel="stylesheet" href="../assets/css/app.min.css">
  <!-- Template CSS -->
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/components.css">
  <!-- Custom style CSS -->
  <link rel="stylesheet" href="../assets/css/custom.css">
  <link rel='shortcut icon' type='image/x-icon' href='assets/img/favicon.ico' />
  <style>
    .form-group label {
      font-weight: bold !important;
      font-size: initial !important;
     }
  </style>
</head>

<body>
 <!--  <div class="loader"></div>  -->
  <div id="app">
    <div class="main-wrapper main-wrapper-1">
      <div class="navbar-bg"></div>
      <nav class="navbar navbar-expand-lg main-navbar sticky">
        <div class="form-inline mr-auto">
          <ul class="navbar-nav mr-3">
            <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg
                  collapse-btn"> <i data-feather="align-justify"></i></a></li>
            <li><a href="#" class="nav-link nav-link-lg fullscreen-btn">
                <i data-feather="maximize"></i>
              </a></li>
         
          </ul>
        </div>
        <ul class="navbar-nav navbar-right">
         
          <li class="dropdown"><a href="#" data-toggle="dropdown"
              class="nav-link dropdown-toggle nav-link-lg nav-link-user"> <img alt="image" src="assets/img/user.png"
                class="user-img-radious-style"> <span class="d-sm-none d-lg-inline-block"></span></a>
            <div class="dropdown-menu dropdown-menu-right pullDown">
              <div class="dropdown-title">Hello Sarah Smith</div>
              <a href="profile.html" class="dropdown-item has-icon"> <i class="far
                    fa-user"></i> Profile
              </a>
              <div class="dropdown-divider"></div>
              <a href="auth-login.html" class="dropdown-item has-icon text-danger"> <i class="fas fa-sign-out-alt"></i>
                Logout
              </a>
            </div>
          </li>
        </ul>
      </nav>
      <div class="main-sidebar sidebar-style-2">
        <aside id="sidebar-wrapper">
          <div class="sidebar-brand">
            <a href="index.php"> <img alt="image" src="../assets/img/logo.png" class="header-logo" /> <span
                class="logo-name">Admin Panel</span>
            </a>
          </div>
          <ul class="sidebar-menu">
            <li class="menu-header">Main</li>
            <li class="dropdown active">
              <a href="index.html" class="nav-link"><i data-feather="monitor"></i><span>Dashboard</span></a>
            </li>
            <li class="dropdown">
              <a href="#" class="menu-toggle nav-link has-dropdown"><i
                  data-feather="briefcase"></i><span>Settings</span></a>
              <ul class="dropdown-menu">
                <li><a class="nav-link" href="contact.php">Contact</a></li>
                <li><a class="nav-link" href="settings_footer.php">Footer</a></li>
                <li><a class="nav-link" href="logo.php">Logo</a></li>

              </ul>
            </li>
          <li><a class="nav-link" href="slider.php"><i data-feather="briefcase"></i>Slider</a></li>
           <li><a class="nav-link" href="blog.php"><i data-feather="briefcase"></i>Blog</a></li>   
            
          

            
        
           
          
          </ul>
        </aside>
      </div>
      <!-- Main Content -->