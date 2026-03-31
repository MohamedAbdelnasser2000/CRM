<!DOCTYPE html>

<!--
 // WEBSITE: https://themefisher.com
 // TWITTER: https://twitter.com/themefisher
 // FACEBOOK: https://www.facebook.com/themefisher
 // GITHUB: https://github.com/themefisher/
-->

<html lang="en">
<head>

  <!-- Basic Page Needs
  ================================================== -->
  <meta charset="utf-8">
  <title>Aviato | E-commerce template</title>

  <!-- Mobile Specific Metas
  ================================================== -->
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="description" content="Construction Html5 Template">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <meta name="author" content="Themefisher">
  <meta name="generator" content="Themefisher Constra HTML Template v1.0">
  
  <!-- theme meta -->
  <meta name="theme-name" content="aviato" />
  
  <!-- Favicon -->
  <link rel="shortcut icon" type="image/x-icon" href="images/favicon.png" />
  
  <!-- Themefisher Icon font -->
  <link rel="stylesheet" href="../dist/plugins/themefisher-font/style.css">
  <!-- bootstrap.min css -->
  <link rel="stylesheet" href="../dist/plugins/bootstrap/css/bootstrap.min.css">
  
  <!-- Animate css -->
  <link rel="stylesheet" href="../dist/plugins/animate/animate.css">
  <!-- Slick Carousel -->
  <link rel="stylesheet" href="../dist/plugins/slick/slick.css">
  <link rel="stylesheet" href="../dist/plugins/slick/slick-theme.css">
  
  <!-- Main Stylesheet -->
  <link rel="stylesheet" href="../dist/css/TAMstyle.css">

</head>
<style>
body {
    margin: 0;
    min-height: 100vh;

    background-image: url("../dist/img/loginbackground.png");
    background-size: cover;        /* تغطي الشاشة بالكامل */
    background-position: center;   /* في المنتصف */
    background-repeat: no-repeat;  /* بدون تكرار */
}
.account {
    min-height: 100vh;            /* طول الشاشة بالكامل */
    display: flex;
    justify-content: center;      /* توسيط أفقي */
    align-items: center;          /* توسيط رأسي */
}

.account .block {
    background-color: rgba(0, 0, 0, 0.5);
    border: 1px solid #dedede;
    padding: 30px;
    width: 100%;
    max-width: auto;             /* عرض مناسب للفورم */
}

</style>

<body id="body">

<section class="signin-page account">
  <div class="container">
    <div class="row">
      <div class="col-md-6 col-md-offset-3">
        <div class="block text-center">
          <a class="logo" href="index.html">
            <img src="../dist/img/logo.png" style="max-width: 160px;" alt="">
          </a>
          <h2 class="text-center" style="color: #fff;">Welcome Back</h2>
          <form class="text-left clearfix" action="{{ route('admin.login', ['locale' => app()->getLocale()]) }}" method="post">
            @csrf
            <div class="form-group">
              <input type="email" name="email" class="form-control"  placeholder="Email">
            </div>
            <div class="form-group">
              <input type="password" name="password" class="form-control" placeholder="Password">
            </div>
            <div class="text-center">
              <button type="submit" class="btn btn-main text-center" >Login</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

    <!-- Main jQuery -->
    <script src="../dist/plugins/jquery/dist/jquery.min.js"></script>
    <!-- Bootstrap 3.1 -->
    <script src="../dist/plugins/bootstrap/js/bootstrap.min.js"></script>
    <!-- Bootstrap Touchpin -->
    <script src="../dist/plugins/bootstrap-touchspin/dist/jquery.bootstrap-touchspin.min.js"></script>
    <!-- Instagram Feed Js -->
    <script src="../dist/plugins/instafeed/instafeed.min.js"></script>
    <!-- Video Lightbox Plugin -->
    <script src="../dist/plugins/ekko-lightbox/dist/ekko-lightbox.min.js"></script>
    <!-- Count Down Js -->
    <script src="../dist/plugins/syo-timer/build/jquery.syotimer.min.js"></script>

    <!-- slick Carousel -->
    <script src="../dist/plugins/slick/slick.min.js"></script>
    <script src="../dist/plugins/slick/slick-animation.min.js"></script>

    <!-- Google Mapl -->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCC72vZw-6tGqFyRhhg5CkF2fqfILn2Tsw"></script>
    <script type="text/javascript" src="../dist/plugins/google-map/gmap.js"></script>

    <!-- Main Js File -->
    <script src="../dist/js/TAMscript.js"></script>
    


  </body>
  </html>
