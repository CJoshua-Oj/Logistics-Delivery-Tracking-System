<?php
ob_start();
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="user-scalable=no, initial-scale=1.0, maximum-scale=1.0">
  <link rel="shortcut icon" href="storage/app/public/photos/BAGTA55Dxaq1CDavj6GoFNeBVr5raeixhwk81H6X.png" type="image/x-icon">
  <meta name="author" content="">
  <meta name="description" content="Logistic, Delivery and Transportation ">
  <meta name="keywords" content="logistic, transportation, package, delivery, cargo, carousel, post, moving, courier, caring">
  <link href="temp/custom/css/style1.css" rel="stylesheet">
  <link href="temp/custom/css/main.css" rel="stylesheet">
  <link href="temp/custom/css/custom-style.css" rel="stylesheet">
</head>


<title>Express Logistics, Delivery and Transportation</title>
<body>
<div class="soft-transition"></div>
<!-- end soft-transition -->
<div class="transition-overlay"></div>
<!-- end transition-overlay -->
<main>

  <header class="full-header">
    <nav class="navbar navbar-default">
        <div class="top-bar">
        <div class="container">
            <div class="row">
            <div class="col-md-6 col-sm-6 hidden-xs"> </div>
            <!-- end col-6 -->
            <div class="col-md-3 col-sm-2 col-xs-4">
                <div id="google_translate_element"></div>
            </div>
            <!-- end col-3 -->
            <div class="col-md-3 col-sm-4 col-xs-8"> <span class="phone"><i class="ion-ios-telephone"></i>  +1855555 </span> </div>
            <!-- end col-3 --> 
            </div>
            <!-- end row --> 
        </div>
        <!-- end container --> 
        </div>
        <!-- end top-bar -->
        <div class="container">
        <div class="navbar-header">
            <div class="row">
            <div class="col-md-3 col-sm-4 col-xs-12">
                <button type="button" class="navbar-toggle toggle-menu menu-left push-body" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1"> <span class="sr-only">Toggle navigation</span> <span class="icon-bar"></span> <span class="icon-bar"></span> <span class="icon-bar"></span> </button>
                <a class="navbar-brand" href="index"><img src="storage/app/public/photos/IqiTh1pseRL0rOK2sVdK42FpOt0dfOO7WWzkAR8w.png" alt="Image"></a> </div>
            <!-- end col-5 -->
            <div class="col-md-3 col-sm-4 hidden-xs"> <i class="icon-global"></i>
                <h6>OPENING HOURS<br>
                <span>MON-FRI 07:00 - 18:00 </span></h6>
            </div>
            <!-- end col-2 -->
            <div class="col-md-3 col-sm-4 hidden-xs"> <i class="icon-map-pin"></i>
                <h6>OUR LOCATION<br>
                <span>aammm street, USA</span></h6>
            </div>
            <!-- end col-2 -->
            <div class="col-md-3 hidden-sm hidden-xs"> <i class="icon-chat"></i>
                <h6>QUICK SUPPORT<br>
                <span>info@aaaaa.com</span></h6>
            </div>
            <!-- end col-2 --> 
            </div>
            <!-- end row --> 
        </div>
        <!-- end navbar-header -->
        <div class="collapse navbar-collapse cbp-spmenu cbp-spmenu-vertical cbp-spmenu-left" id="bs-example-navbar-collapse-1">
            <ul class="nav navbar-nav main-menu">
            <li><a href="index" class="transition">HOME</a></li>
            <li><a href="track-order" class="transition">TRACK ORDER</a></li>
            <li><a href="request-quote" class="transition">REQUEST QUOTE</a></li>
            <li><a href="about" class="transition">ABOUT US</a></li>
            <li><a href="services" class="transition">SERVICES</a></li>
            <li><a href="contact" class="transition">CONTACT US</a></li>
            </ul>

            <ul class="nav navbar-nav social-nav visible-lg visible-xs">
            <li><a href="index#" data-toggle="tooltip" data-placement="top" title="Facebook"><i class="ion-social-facebook"></i></a></li>
            <li><a href="index#" data-toggle="tooltip" data-placement="top" title="Twitter"><i class="ion-social-twitter"></i></a></li>
            <li><a href="index#" data-toggle="tooltip" data-placement="top" title="Google+"><i class="ion-social-googleplus"></i></a></li>
            <li><a href="index#" data-toggle="tooltip" data-placement="top" title="Youtube"><i class="ion-social-youtube"></i></a></li>
            <li><a href="index#" data-toggle="tooltip" data-placement="top" title="Vimeo"><i class="ion-social-vimeo"></i></a></li>
            </ul>
        </div>
        <!-- end navbar-collapse --> 
        </div>
        <!-- end container --> 
        <div id="google_translate_element"></div>

        <script type="text/javascript">
        function googleTranslateElementInit() {
          new google.translate.TranslateElement({pageLanguage: 'en'}, 'google_translate_element');
        }
        </script>
        
        <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
    </nav>
    </header>

   

  <!-- end full-header -->
  <section class="slider">
    <div class="fixed-form">
      <div class="container">
        <h3>LOGISTICS</h3>
        <h5>Check your delivery easily & quickly</h5>
        
        <?php
include("config.php");

	//if(isset($_SESSION[id]))
	//{
		//header("Location: tracking.php");
	//}

	if(isset($_POST[submit]))
	{
	$result = mysql_query("SELECT * FROM details where tracknum='$_POST[tracknum]'");

if(mysql_num_rows($result) == 1)
{
		
		while($row = mysql_fetch_array($result))
		{
			$_SESSION[id] =  $row[id];
		}
	
	header("Location: trackingresult");
	/* print   "<script>
               window.open('tracking.php', '_newtab');
	        </script>"; */
}
else
{
	$logres = "Please enter your valid Tracking Number";
}


}
?>

                <form method="POST" action="index">
            <p align="center"><font color="#FF0000"><b><?php echo $logres; ?></b></font></p>
          <input type="text" name="tracknum" autocomplete="off" value="" placeholder="Enter your Tracking Number">
          &nbsp;
          <button type="submit" name="submit">TRACK ORDER</button>
        </form>
      </div>
      <!-- end container --> 
    </div>
    <!-- end fixed-form -->
    <div class="main-slider">
      <div class="slide1"> </div>
      <!-- end slider1 -->
      <div class="slide2"> </div>
      <!-- end slider2 -->
      <div class="slide3"> </div>
      <!-- end slider3 --> 
    </div>
  </section>
  <!-- end slider -->
  <section class="featured-services">
    <div class="container">
      <div class="row">
        <div class="col-md-5">
          <div class="left-side">
            <h3 class="section-title"><span>01</span>PACKING & STORAGE</h3>
            <p>Bringing you industry-specific expertise; whatever you’re shipping, wherever you’re shipping it. </p>
            <ul>
              <li>We deliver a professional, efficient service. </li>
              <li>Tailored to the specific needs of your business.</li>
              <li>Our services are designed around you.</li>
            </ul>
          </div>
          <!-- end left-side --> 
        </div>
        <!-- end col-5 -->
        <div class="col-md-7">
          <div class="right-side">
            <div class="service-box">
              <figure><img src="temp/custom/images/icon01.png" alt="Image">
                <figcaption>SEA SHIPPING</figcaption>
              </figure>
              <div class="desc"> It’s as easy as possible to use our sea shipping services for your business.</div>
              <!-- end desc --> 
            </div>
            <!-- end service-box -->
            <div class="service-box spacing">
              <figure><img src="temp/custom/images/icon02.png" alt="Image">
                <figcaption>AIR SHIPPING</figcaption>
              </figure>
              <div class="desc"> Air Shipments services are for you, whether you’ve shipped with us for years or completely new.</div>
              <!-- end desc --> 
            </div>
            <!-- end service-box -->
            <div class="service-box">
              <figure><img src="temp/custom/images/icon03.png" alt="Image">
                <figcaption>LAND SHIPPING</figcaption>
              </figure>
              <div class="desc">Our land shipping service is proven for everyone who wants a success delivery services. For further information, please get in touch. </div>
              <!-- end desc --> 
            </div>
            <!-- end service-box --> 
          </div>
          <!-- end right-side --> 
        </div>
        <!-- end col-7 --> 
      </div>
      <!-- end row --> 
    </div>
    <!-- end container --> 
  </section>
  <!-- end featured-services -->
  <section class="contact">
    <div class="container">
      <div class="row">

        <!-- end col-12 -->
        <div class="col-md-12 col-sm-12">

                        <div class="request-area bg-simage padding-bottom-120 padding-top-120" style="padding-top:120px;padding-bottom:120px;background-image: url(temp/custom/assets/img/bg/06.html)">
                            <div class="container">
                                <div class="row no-gutters">
                                    <div class="col-lg-6">
                                        <div class="left-content-area">
                                            <div class="request-img" style="background-image: url(temp/custom/img/01.png);"></div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6" style="color:#fff">
                                        <div class="righti-content-area">
                                            <div class="request-page-form-wrap">
                                                <div class="section-title white">
                         
	<?php

ini_set('error_reporting', E_NONE); //Stops server errors

if($_POST["submit"] == "Send")    //These are the variable declared in my form at the bottom of this page
{
	$email = $_POST["email"];
	
	if($email == "")
	{
		echo '<div style="text-align:center; color:red">Pls enter email</div>';
	}
	else
	{
$put_company_email_address_here = "info@aaaaa.com";
$put_name_of_company_here = "Express Logistics";
$receiver_this_is_the_email_address_that_will_receive_the_email = "info@aaaaa.com";
$mailSubject = "Cargo Enquiry";
$mailMessage = '
Dear Express Logistics,

This is an email to you dated '.date('m/d/Y').' and at '.date('g:i A').'!


Email:  '.$email.'
';


mail($receiver_this_is_the_email_address_that_will_receive_the_email, $mailSubject, $mailMessage,
    "From: \"$put_name_of_company_here\" <$put_company_email_address_here>\r\n".
     "X-Mailer: PHP/" . phpversion());


   echo '<div style="text-align:center; color:white">Message sent successfully.</div>';
	}

}

?>
                                                    <h4 class="title" style="color:#fff">REQUEST A FREE QUOTE </h4>
                                                </div>
                                                <p style="color:#fff;margin-bottom:20px;">
                                                                                                    </p>
                                       <form  class="request-page-form" novalidate action="index" method="post">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                        <label class="text-white">Fright Type</label>
                                                            <select class="form-control" name="fright_type" required="" id="f-type">
                                                                <option value="">-- Select Type</option>
                                                                <option value="Air Freight">Air Freight</option>
                                                                <option value="Ocean Freight">Ocean Freight</option>
                                                                <option value="Road Freight">Road Freight</option>                                            
                                                            </select>
                                                            <div class="select-arrow"></div>
                                                            <div class="select-arrow"></div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                            <label class="text-white">Email Address</label>
                                                                <input type="email" name="email" placeholder="Email" class="form-control" required aria-required="true" value="<?php echo $email; ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                            <label class="text-white">Departure Country</label>
                                                                <input type="text" name="departure_country" placeholder="Country of Departure" class="form-control" required aria-required="true">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                            <label class="text-white">Total Weight (KG)</label>
                                                                <input type="text" name="weight" placeholder="Total Weight" class="form-control" required aria-required="true">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                            <label class="text-white">Recipient's Country</label>
                                                                <input type="text" name="recipient_country" placeholder="Recipient Country" class="form-control" required aria-required="true">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                            <label class="text-white">Expected Delivery Date</label>
                                                                <input type="date" name="expected_delivery_date" class="form-control" required aria-required="true">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                         <input type="submit" name="submit" value="Send" class="submit-btn">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

        <!-- end col-4 --> 
      </div>
      <!-- end row --> 
    </div>
    <!-- end container --> 
  </section>
  <!-- end calculate-shipping -->
  <section class="steps-features">
    <div class="container">
      <div class="row spacing">
        <div class="col-md-4 col-sm-4 spacing">
          <div class="step-box bg-1"> <span>01</span>
            <h3>PACKING </h3>
            <h5>STORAGES</h5>
            <a href="privacy#">READ MORE</a> </div>
          <!-- end step-box --> 
        </div>
        <!-- end col-4 -->
        <div class="col-md-4 col-sm-4 spacing">
          <div class="step-box bg-2 featured"> <span>02</span>
            <h3>LANDING</h3>
            <h5>FEATURES</h5>
            <a href="privacy#">READ MORE</a> </div>
          <!-- end step-box --> 
        </div>
        <!-- end col-4 -->
        <div class="col-md-4 col-sm-4 spacing">
          <div class="step-box bg-3"> <span>03</span>
            <h3>DELIVERY</h3>
            <h5>SERVICES</h5>
            <a href="privacy#">READ MORE</a> </div>
          <!-- end step-box --> 
        </div>
        <!-- end col-4 --> 
      </div>
      <!-- end row --> 
    </div>
    <!-- end container --> 
  </section>
  <!-- end steps-features -->
  <section class="testimonials">
    <div class="container">
      <div class="row">
        <div class="col-xs-12">
          <div class="content-carousel">
            <div>
              <figure><img src="temp/custom/images/testimonial-head1.png" alt="Image"></figure>
              <blockquote>Express Logistics is a world leader in global container shipping and a company offering global service with local knowledge. Express Logistics also provides integrated network of road, rail and sea transport resources which stretches across the globe.</blockquote>
              <i class="ion-android-hangout"></i>
              <h4>Steve H.</h4>
              <small>Jewelry Stores</small> </div>
            <!-- end div -->
            <div>
              <figure><img src="temp/custom/images/testimonial-head2.png" alt="Image"></figure>
              <blockquote>Express Logistics is a global organisation operating a network of over 480 offices in 150 countries, employing a team of over 24,000 dedicated individuals. We have an established fleet of 480 container vessels with intake capacity</blockquote>
              <i class="ion-android-hangout"></i>
              <h4>Jessica C.</h4>
              <small>Apple Inc</small> </div>
            <!-- end div -->
            <div>
              <figure><img src="temp/custom/images/testimonial-head3.png" alt="Image"></figure>
              <blockquote>The sea freight offering is complemented by our integrated warehousing and haulage services, which enable offering a true door-to-door service. As a company, we believe in operating as independent national carriers, this means we are able to offer a global delivery service.</blockquote>
              <i class="ion-android-hangout"></i>
              <h4>Chris N.</h4>
              <small>Digital Power</small> </div>
            <!-- end div --> 
          </div>
          <!-- end content-carousel --> 
        </div>
        <!-- end col-12 --> 
      </div>
      <!-- end row --> 
    </div>
    <!-- end container --> 
  </section>
  <!-- end testimonials -->
  <section class="latest-news">
    <div class="container">
      <div class="row spacing">
        <div class="col-xs-12 spacing">
          <h3 class="section-title"><span>03</span>LATEST NEWS</h3>
        </div>
        <!-- end col-12 -->
        <div class="col-md-4 col-sm-6 spacing">
          <div class="news-box">
            <figure><img src="temp/custom/images/news1.jpg" alt="Image"><span class="date">02/OCT</span></figure>
            <div class="news-caption">
              <h4>Social and demographic information</h4>
              <p>There are no hidden costs associated with our transportation services</p>
              <a href="privacy#">READ MORE</a> </div>
            <!-- end news-caption --> 
          </div>
          <!-- end news-box --> 
        </div>
        <!-- end col-4 -->
        <div class="col-md-4 col-sm-6 hidden-xs spacing">
          <div class="news-box">
            <div class="news-caption">
              <h4>Team member to discuss our meeting</h4>
              <p>Offers you peace-of-mind that we’ll be on-hand to help whenever you need us.</p>
              <a href="privacy#">READ MORE</a> </div>
            <!-- end news-caption -->
            <figure><img src="temp/custom/images/news2.jpg" alt="Image"><span class="date">02/OCT</span></figure>
          </div>
          <!-- end news-box --> 
        </div>
        <!-- end col-4 -->
        <div class="col-md-4 hidden-sm spacing">
          <div class="news-box">
            <figure><img src="temp/custom/images/news3.jpg" alt="Image"><span class="date">02/OCT</span></figure>
            <div class="news-caption">
              <h4>Financial Institutions changes control</h4>
              <p>As a company, we believe in operating as independent national carriers.</p>
              <a href="privacy#">READ MORE</a> </div>
            <!-- end news-caption --> 
          </div>
          <!-- end news-box --> 
        </div>
        <!-- end col-4 --> 
      </div>
      <!-- end row --> 
    </div>
    <!-- end container --> 
  </section>
  <!-- end latest-news -->
  <section class="clients">
    <div class="container">
      <div class="row">
        <div class="col-xs-12">
          <ul>
            <li>
              <figure>
                <h5><img src="temp/custom/images/logo1.jpg" alt="Image"></h5>
              </figure>
            </li>
            <li>
              <figure>
                <h5><img src="temp/custom/images/logo2.jpg" alt="Image"></h5>
              </figure>
            </li>
            <li>
              <figure>
                <h5><img src="temp/custom/images/logo3.jpg" alt="Image"></h5>
              </figure>
            </li>
            <li>
              <figure>
                <h5><img src="temp/custom/images/logo4.jpg" alt="Image"></h5>
              </figure>
            </li>
            <li>
              <figure>
                <h5><img src="temp/custom/images/logo5.jpg" alt="Image"></h5>
              </figure>
            </li>
            <li>
              <figure>
                <h5><img src="temp/custom/images/logo6.jpg" alt="Image"></h5>
              </figure>
            </li>
          </ul>
        </div>
        <!-- end col-12 --> 
      </div>
      <!-- end row --> 
    </div>
    <!-- end container --> 
  </section>


  <section class="about-intro parent">
    <div class="left-side">
      <div class="content-box">
        <h3 class="section-title"><span>04</span>ABOUT Express Logistics</h3>
        <p>We have trained, experienced experts available for our full range of services including refering, out-of-gauge, breakbulk and each of our trade services – each operating in our business. This gives us the ability to uphold the personal service we’re globally recognised</p>
        <div class="fun-facts">
          <h5>FUN FACTS</h5>
          <div class="fun-box"> <i class="ion-trophy"></i> <span class="title">AWARDS</span> <span class="plus">+</span><b class="counter">1.246</b> </div>
          <!-- end fun-box -->
          <div class="fun-box"> <i class="ion-umbrella"></i> <span class="title">CARRIED PACKAGE</span><span class="plus">+</span><b class="counter">2.638</b> </div>
          <!-- end fun-box --> 
        </div>
        <!-- end fun-facts --> 
      </div>
      <!-- end content-box --> 
    </div>

    <!-- end left-side -->
    <div class="right-side" data-stellar-background-ratio="0.5">
      <div class="overlay parent text-center">
        <div>LOGISTIC</div>
      </div>
    </div>
    <!-- end left-side --> 
  </section>
  <!-- end about-intro -->
  

<footer class="dark-footer">
    <div class="footer-content">
      <div class="container">
        <div class="row">
          <div class="col-md-4 col-sm-6">
            <h4 class="title"><span>01</span>ABOUT US</h4>
            <p>You can use the icons above to access more information about our credentials, providing solutions in a host of specific industries. However, these are far from the only industries that we have proudly served.</p>
            <ul class="social-media">
              <li><a href="privacy#"><i class="ion-social-facebook"></i></a></li>
              <li><a href="privacy#"><i class="ion-social-twitter"></i></a></li>
              <li><a href="privacy#"><i class="ion-social-googleplus"></i></a></li>
              <li><a href="privacy#"><i class="ion-social-youtube"></i></a></li>
              <li><a href="privacy#"><i class="ion-social-vimeo"></i></a></li>
            </ul>
          </div>
          <!-- end col-5 -->
          <div class="col-md-2 col-sm-3 col-xs-6">
            <h4 class="title"><span>02</span>SERVICES</h4>
            <ul class="footer-menu">
              <li><a href="services">Ocean Freight</a></li>
              <li><a href="services">Storage</a></li>
              <li><a href="services">Package Security</a></li>
              <li><a href="services">Air Freight</a></li>
              <li><a href="services">Warehousing</a></li>
            </ul>
          </div>
          <!-- end col-2 -->
          <div class="col-md-2 col-sm-3 col-xs-6">
            <h4 class="title"><span>03</span>QUICK LINKS</h4>
            <ul class="footer-menu">
              <li><a href="about">About Us</a></li>
              <li><a href="contact">Contact Us</a></li>
              <li><a href="services">Services</a></li>
              <li><a href="privacy">Privacy Policy</a></li>
              <li><a href="terms">Terms and Conditions</a></li>
            </ul>
          </div>
          <!-- end col-2 -->
          <!-- end col-2 --> 
        </div>
        <!-- end row -->
        <div class="row middle-bar">
          <div class="col-lg-4 col-md-3 hidden-sm hidden-xs"> <img src="storage/app/public/photos/IqiTh1pseRL0rOK2sVdK42FpOt0dfOO7WWzkAR8w.png" alt="Image" class="logo">
            <h4>INTERNATIONAL LOGISTIC</h4>
          </div>
          <!-- end col-4 -->
          <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <h3>MOBILE APP</h3>
            <p>Download our mobile applications from Google Play and Apple Store.</p>
          </div>
          <!-- end col-4 -->
          <div class="col-lg-4 col-sm-6 col-md-5 col-xs-12">
            <ul>
              <li><img src="temp/custom/images/icon-appstore.png" alt="Image"></li>
              <li><img src="temp/custom/images/icon-googleplay.png" alt="Image"></li>
            </ul>
            <i class="icon-mobile responsive-icon"></i> <a rel='nofollow' href='privacy' ><img src='https://chart.googleapis.com/chart?cht=qr&amp;chl=www.themezinho.net&amp;chs=90x90' alt=''></a> </div>
          <!-- end col-4 --> 
        </div>
        <!-- end row --> 
      </div>
      <!-- end container --> 
    </div>
    <!-- end footer-content -->
    <div class="sub-footer">
      <div class="container"> <span class="copyright">Copyright ©  , Express Logistics | LOGISTICS  </span></div>
      <!-- end container --> 
    </div>
    <!-- end sub-footer --> 
  </footer>

  </main>

  <!--Start of Tawk.to Script-->
<!--Start of Tawk.to Script-->

<!--End of Tawk.to Script-->


<script type="text/javascript" src="https://translate.google.com/translate_a/elementa0d8.js?cb=googleTranslateElementInit"></script>
<script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({pageLanguage: 'en'}, 'google_translate_element');
}
</script>

<!-- JS FILES --> 
<script src="temp/custom/js/jquery.min.js"></script> 
<script src="temp/custom/js/bootstrap.min.js"></script> 
<script src="temp/custom/js/bootstrap-select.js"></script> 
<script src="temp/custom/js/bootstrap-datepicker.js"></script> 
<script src="temp/custom/js/jquery.counterup.min.js"></script> 
<script src="temp/custom/js/jquery.stellar.js"></script> 
<script src="temp/custom/js/jquery.validate.min.js"></script> 
<script src="temp/custom/js/jquery.form.js"></script> 
<script src="temp/custom/js/contact-form.js"></script> 
<script src="temp/custom/js/jquery.fancybox.js"></script> 
<script src="temp/custom/js/waypoints.min.js"></script> 
<script src="temp/custom/js/slick.js"></script> 
<script src="temp/custom/js/masonry.min.js"></script> 
<script src="temp/custom/js/scripts.js"></script>
  <!-- end footer --> 

    <script src="https://code.tidio.co/ggsggsgggg.js" async></script>
        
    
    <!-- GetButton.io widget -->
    <script type="text/javascript">
    (function () {
        var options = {
            whatsapp: "+1888888888", // WhatsApp number
            call_to_action: "Message us", // Call to action
            button_color: "#FF6550", // Color of button
            position: "left", // Position may be 'right' or 'left'
        };
        var proto = 'https:', host = "getbutton.io", url = proto + '//static.' + host;
        var s = document.createElement('script'); s.type = 'text/javascript'; s.async = true; s.src = url + '/widget-send-button/js/init.js';
        s.onload = function () { WhWidgetSendButton.init(host, proto, options); };
        var x = document.getElementsByTagName('script')[0]; x.parentNode.insertBefore(s, x);
    })();
</script>
  </body>



</html>