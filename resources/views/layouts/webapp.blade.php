<!DOCTYPE html>
<html lang="zxx">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Foodfrenzy</title>
    <!--fivicon icon-->
    <link rel="icon" href="assets/img/logo1.png">

    <!-- Stylesheet -->
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/magnific.min.css">
    <link rel="stylesheet" href="assets/css/jquery-ui.min.css">
    <link rel="stylesheet" href="assets/css/nice-select.min.css">
    <link rel="stylesheet" href="assets/css/owl.min.css">
    <link rel="stylesheet" href="assets/css/slick-slide.min.css">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/css/remixicon/remixicon.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">

    <!--Google Fonts-->
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@300;400;500;600;700;800&family=Bebas+Neue&family=Satisfy&family=Quattrocento:wght@400;700&display=swap" rel="stylesheet">

@stack('css_lib')

    @yield('css_custom')

</head>
<body class='sc5'>
   

    



 <!-- navbar start -->
 <header class="navbar-area">
        <nav class="navbar navbar-expand-lg">
            <div class="container nav-container">
                <div class="responsive-mobile-menu">
                    <button class="menu toggle-btn d-block d-lg-none" data-target="#themefie_main_menu" 
                    aria-expanded="false" aria-label="Toggle navigation">
                        <span class="icon-left"></span>
                        <span class="icon-right"></span>
                    </button>
                </div>
                <div class="collapse navbar-collapse" id="themefie_main_menu">
                    <ul class="navbar-nav menu-open">
                        <li class="current-menu-item">
                            <a href="home">HOME</a>
                           
                        </li>
                        
                        
                        <li>
                            <a href="about">ABOUT US</a>
                        </li>
                        
                        <li>
                            <a href="contact">CONTACTS</a>
                        </li>
                    </ul>
                </div>
                <div class="logo">
                    <a class="main-logo" href="home"><img src="assets/img/logo2.png" height="95px;"width="200px;" alt="img"></a>
                </div>
                <div class="nav-right-part nav-right-part-mobile">
                    <ul>
                        
                    <li class="phone-contact"><i class="ri-phone-fill float-start"></i>
                           +19123456789
                            </li>
                        
                    </ul>
                </div>
                <div class="nav-right-part nav-right-part-desktop">                    
                    <ul>
                        <li class="phone-contact"><i class="ri-phone-fill float-start"></i>
                            +91123456789
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <!-- navbar end -->
  
  
  
  
   @yield('content')
  
  
  
    
 <!-- footer area start -->
 <footer class="footer-area pd-top-100">
        <div class="footer-inner padding-top-100 padding-bottom-65">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-sm-6">
                        <div class="footer-widget widget">
                            
                            <ul class="contact_info_list">
                                <li class="single-info-item">
                                    <img src="assets/img/icon/location.png" alt="icon">
                                    <div class="details">
                                    Ground Floor, House No 779, Madhuban Road, Dayalband, Bilaspur, Chhattisgarh - 495001
                                    </div>
                                </li>
                                <li class="single-info-item">
                                    <img src="assets/img/icon/envelope.png" alt="icon">
                                    <div class="details">
                                    info@foodfrenzy.co.in 
                                    </div>
                                </li>
                                <li class="single-info-item">
                                    <img src="assets/img/icon/phone.png" alt="icon">
                                    <div class="details">
                                        +91123456789
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="footer-widget widget widget_link">
                            <h4 class="widget-title">POLICIES</h4>
                           <ul>
                                <li>
                            <a href="privacy">PRIVACY POLICY</a>
                        </li>
                        <li>
                            <a href="guidelinespolicies">GUIDELINES & POLICIES</a>
                        </li>
                        <li>
                            <a href="apipolicy">API POLICY</a>
                        </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="footer-widget widget widget_link">
                            <h4 class="widget-title">LINKS</h4>
                            <ul>
                            <li>
                            <a href="termsofservice">TERMS OF SERVICE</a>
                        </li>
                        <li>
                            <a href="onlineordering">ONLINE ORDERING</a>
                        </li>
                        <li>
                            <a href="csrpolicy">CSR POLICY</a>
                        </li>
                        
                                <li> <span></span></li>
                            </ul>
                        </div>
                    </div>
                   <div class="col-lg-3 col-sm-6">
                        <div class="footer-widget widget widget_instagram_feeds">
                            <h4 class="widget-title">DOWNLOAD NOW</h4>
                            <a class="main-logo" href="home"><img src="assets/img/logo2.png"height="200px;"width="210px;" alt="img"></a><br><br>
                            <a href="https://play.google.com/store/apps/details?id=com.foodfrenzy.user"target="blank" title="foodfrenzy"><img src="https://www.freepnglogos.com/uploads/play-store-logo-png/google-play-store-logo-keyword-the-amazon-insider-podcast-6.png" width="215" alt="google play store logo keyword the amazon insider podcast" /></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 text-md-start text-center">
                        <div class="copyright-area">
                            <p>© 2021 foodfrenzy developed by softwebian </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <ul class="social-area text-md-end text-center mt-md-0 mt-2">
                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li> 
                            <li><a href="#"><i class="fab fa-twitter"></i></a></li> 
                            <li><a href="#"><i class="fab fa-behance"></i></a></li> 
                            <li><a href="#"><i class="fab fa-google-plus-g"></i></a></li> 
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- footer area end -->    

    <!-- back-to-top end -->
    <div class="back-to-top">
        <span class="back-top"><i class="fas fa-angle-double-up"></i></span>
    </div>

    

    <!-- all plugins here -->
    <script src="assets/js/jquery.3.6.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/imageloded.min.js"></script>
    <script src="assets/js/counterup.js"></script>
    <script src="assets/js/waypoint.js"></script>
    <script src="assets/js/magnific.min.js"></script>
    <script src="assets/js/isotope.pkgd.min.js"></script>
    <script src="assets/js/jquery-ui.min.js"></script>
    <script src="assets/js/nice-select.min.js"></script>
    <script src="assets/js/fontawesome.min.js"></script>
    <script src="assets/js/owl.min.js"></script>
    <script src="assets/js/slick-slider.min.js"></script>
    <script src="assets/js/wow.min.js"></script>
    <script src="assets/js/tweenmax.min.js"></script>
    <!-- main js  -->
    <script src="assets/js/main.js"></script>
</body>
</html>