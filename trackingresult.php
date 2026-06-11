<?php
//ob_start();
session_start();
include("config.php"); 
?>
<!DOCTYPE html>
<html lang="en">

 <head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <meta name="viewport" content="width=1200">
    <link rel="shortcut icon" href="storage/app/public/photos/BAGTA55Dxaq1CDavj6GoFNeBVr5raeixhwk81H6X.png" type="image/x-icon">
    <!-- Title -->
    <title>Express Logistics</title>
	<meta name="description" content="Express Logistics">
    <meta name="author" content="Express Logistics">
    <meta name="keywords" content="Express Logistics">
    <!-- Favicon -->
    

    <!-- Stylesheet -->
    <link rel="stylesheet" href="temp/custom2/style.css">

</head>

<body>
    <!-- Preloader -->
    <div class="preloader d-flex align-items-center justify-content-center">
        <div class="lds-ellipsis">
            <div></div>
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>

    <!-- ##### Header Area Start ##### -->
    <header class="header-area">
        <!-- Top Header Area -->
        <div class="top-header-area">
            <div class="container h-100">
                <div class="row h-100 align-items-center">
                    <div class="col-12 d-flex justify-content-start ">
                        <!-- Logo Area -->
                        <div class="logo ">
                            <a href=""><img src="storage/app/public/photos/IqiTh1pseRL0rOK2sVdK42FpOt0dfOO7WWzkAR8w.png"  style="height:50px;" alt=""></a>
                        </div>
                      
                        <!-- Top Contact Info -->
                     <div   class=" col top-contact-info d-flex align-items-center justify-content-end pl-5 ml-5">
                        
                            <a href="#" data-toggle="tooltip" data-placement="bottom" title=""><img src="temp/custom2/img/core-img/placeholder.png" alt=""> <span>ammmmm, USA</span></a>
                            <a href="#" data-toggle="tooltip" data-placement="bottom" title="support"><img src="temp/custom2/img/core-img/message.png" alt=""> <span></span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navbar Area -->
       
                            <!-- Nav End -->
                        </div>

                        <!-- Contact -->
                        
                    </nav>
                </div>
            </div>
        </div>
    </header>
       <style>
       
       td{
           font-size: 22px
       }
   </style>

    <!-- ##### Header Area End ##### -->

    <!-- ##### Hero Area Start ##### -->
  
    
    <!-- ##### Header Area End ##### -->

    <!-- ##### Breadcrumb Area Start ##### -->
    <section class="breadcrumb-area bg-img bg-overlay jarallax" style="background-image:url(temp/custom2/img/bg-img/13.jpg);">
        <div class="container h-100">
            <div class="row h-100 align-items-center">
                <div class="col-12">
                    <div class="breadcrumb-content">
                        <h2>Tracking Result</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">                                
                                <li class="breadcrumb-item active" aria-current="page">Tracking page</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ##### Breadcrumb Area End ##### -->
	
        <!-- ##### Post Details Area Start ##### -->
    <section class="post-news-area section-padding-100-0">
	<div class="row">
                <div class="col-12">
                    <!-- Section Heading -->
                    <div class="section-heading text-center mb-100">
                        <div class="line"></div>
                        <h2>Tracking Result</h2>
                    </div>
                </div>
            </div>
            
             <?php

$trackingId = $_SESSION['id'] ?? '';
$result = $mysqlQuery_function("SELECT * FROM details WHERE id='" . $specialStrings($trackingId) . "'");
$rowrec = ($result && $mysqlRows_function($result) > 0) ? $e_get($result) : [];


	?>
    
    <?php

$resultr = $mysqlQuery_function("SELECT * FROM detailsz WHERE id='" . $specialStrings($trackingId) . "' ORDER BY `date_timex` DESC");
//$rowrec = mysql_fetch_array($result);


	?>
    
        <div class="container">
            <div class="row">
                
					 		 <div id='track_page' class=''>

				<div id='track_details_wrapper'>
					
					<br><br>


					<h5 class='track_headings'>A consignment was sent to you through Express Logistics, we recommend that you regularly keep track of your freight through our tracking system here. Feel free to contact us through our email in the contact page if you need any assistance of any kind.</h5>

					<h3 class='track_subheadings' style='text-align: center;'>Your consignment details are as stated below</h3>

<center>
                                                      <img src="https://barcode.tec-it.com/barcode.ashx?data=<?php echo htmlspecialchars((string)($rowrec['tracknum'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>&code=Code128" alt="<?php echo htmlspecialchars((string)($rowrec['tracknum'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"><br>
                                                        
                                                    </center>
            <center><img src="temp/custom2/tracking-search.png" /></center>
      <center><h2><a href="printnow/201" class='btn btn-success display-1'>Print Shipping Invoice</a></h2></center>
      
      
      
     <!-- <div style="width: 70%"><iframe width="1126" height="397" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" id="gmap_canvas" src="https://maps.google.com/maps?width=1126&amp;height=397&amp;hl=en&amp;q=Lagos+(Tracking%20map)&amp;t=p&amp;z=12&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"></iframe><a href='https://maps-generator.com/'>Maps Generator</a></div>-->
	  
	  
	  <style>
table {
  border-collapse: collapse;
  border-spacing: 0;
  width: 100%;
  border: 1px solid #ddd;
}

th, td {
  text-align: left;
  padding: 8px;
  color: white;
  
}

tr:nth-child(even){background-color: #db8e0e}
</style>
 

<h4>Receiver's Details</h4>
 

<div style="overflow-x:auto;">
  <table>
    <tr style="background-color: #1b2142;">
      <th>Receiver's Name</th>
      <th>Address</th>
      <th>Destination Status</th>
      <th>Phone Number</th>
  
    </tr>
    <tr>
      <td><?php echo htmlspecialchars((string)($rowrec['receiver_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
      <td><?php echo htmlspecialchars((string)($rowrec['receiver_address'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
      <td><?php echo htmlspecialchars((string)($rowrec['statusxxx'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
      <td><?php echo htmlspecialchars((string)($rowrec['receiver_phone'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
 
    </tr>
 
 
  </table>
</div>
	  
<br>	  
	   
<h4>Sender's Details</h4>
<div style="overflow-x:auto;">
  <table>
    <tr style="background-color: #1b2142;">
      <th>Sender's Name</th>
      <th>Address</th>
      <th>Origin Status</th>
      <th>Phone Number</th>
  
    </tr>
    <tr>
      <td><?php echo htmlspecialchars((string)($rowrec['sender_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
      <td><?php echo htmlspecialchars((string)($rowrec['sender_address'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
      <td><?php echo htmlspecialchars((string)($rowrec['statusx'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td> 
      <td><?php echo htmlspecialchars((string)($rowrec['sender_phone'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
 
    </tr>
  </table>
</div> 
	  
<br>
<h4>Consignment's Details</h4>
<div style="overflow-x:auto;">
  <table>
    <tr style="background-color: #1b2142;">
      <th>Consignment No</th>
      <th>Package Weight</th>
      <th>Tracking Number</th>
	  <th>Status</th>
	  <th>Service Type</th>
	  <th>Delivery Mode</th>
	  <th>Delivery Completion</th>
  
    </tr>
    <tr>
      <td><?php echo htmlspecialchars((string)($rowrec['tracknum'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
      <td><?php echo htmlspecialchars((string)($rowrec['weight'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td> 
      <td><?php echo htmlspecialchars((string)($rowrec['tracknum'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
	  <td><?php echo htmlspecialchars((string)($rowrec['activity'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
	  <td><?php echo htmlspecialchars((string)($rowrec['service_type'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
	  <td>Air Freight</td>
	  <td>On process</td>
 
    </tr>
  </table>
</div>	 

  
				 <hr>



                 <div style="overflow-x:auto;">
                    <table>
                      <tr style="background-color: #1b2142;">
                        <th>Origin</th>
                        <th>Destination</th>
                        <th>Delivery Date/Time</th>
                        <th>Departure Date/Time</th>
                        <th>Shipment Items</th>
                        <th>Locations Cleared</th>
                        
                    
                      </tr>
                      <tr>
                        <td><?php echo htmlspecialchars((string)($rowrec['origin'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string)($rowrec['destination'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td> 
                        <td><?php echo htmlspecialchars((string)($rowrec['date_timexx'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string)($rowrec['date_time'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string)($rowrec['item'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string)($rowrec['cleared'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                        
                   
                      </tr>
                    </table>
                  </div>	 
                  
                    
                                   <hr>
     <h4 align="center">SAFETY DELIVERY GUARANTEE FROM THE COMPANY</h4>
                                   <hr>

					<div id='trackline_wrap'>
						<div id='grey_line'>
							<div id='startpoint'></div>

							<div id='endpoint'></div>

							<div id='movingline'></div>

							<div id='pointer_img'>
								<img src='temp/custom2/pointer2.png' />
								<span id="perc_count">00%</span>
							</div>
						</div>
					</div>
            <hr>
			  
 
				
				<div style="overflow-x:auto;">
					<table >
						<caption>Tracking Informations</caption>
						
							<tr style="background-color: #1b2142;">
								 <th>Status</th>
								<th></th>
                                <th>Location</th>  
								<th></th>
								<th>Date/Time</th>
							</tr>
						
                      <?php  
while ($resultr && ($rowr = $e_get($resultr))) 
{  
?>  
      
		<tr style="background-color: #db8e0e;">
						 
				<td class="track_dot display-5  " style='font-size: 17px;'><?php echo htmlspecialchars((string)($rowr['statusxx'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td> 
                <td class="display-5" style='font-size: 17px;'></td>  
                 <td class=" display-5 " style='font-size: 17px;'><?php echo htmlspecialchars((string)($rowr['location'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                <td class=" display-5" style='font-size: 17px;'></td> 
              
                <td class=" display-5" style='font-size: 17px;'><?php echo htmlspecialchars((string)($rowr['date_timex'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                
                </tr>
                <?php  
                };  
                ?> 
		<!--<tr style="background-color: #db8e0e;">
						 
				<td class="track_dot display-5  " style='font-size: 17px;'>
			      In Transit
                </td> 
                <td class="display-5" style='font-size: 17px;'> Top hils, Lagos </td>  
                 <td class=" display-5 " style='font-size: 17px;'> Nigeria</td>
                <td class=" display-5" style='font-size: 17px;'> Fri, Sep 22, 2023 9:40 AM</td> 
              
                <td class=" display-5" style='font-size: 17px;'>Make payment immdeilt</td>
                
                
		<tr style="background-color: #db8e0e;">
						 
				<td class="track_dot display-5  " style='font-size: 17px;'>
			      Invoiced
                </td> 
                <td class="display-5" style='font-size: 17px;'> Xam nasddd, London </td>  
                 <td class=" display-5 " style='font-size: 17px;'> Bahamas</td>
                <td class=" display-5" style='font-size: 17px;'> Wed, Sep 20, 2023 4:50 PM</td> 
              
                <td class=" display-5" style='font-size: 17px;'>custom held</td>-->
                
                                
                </table>							
				</div>
					<table class='col-s-12 col-m-12 col-12'>
					
					<tr style="background-color: #1b2142;" >
						<th>Comment</th>
					</tr>
				
					<tr>
                        
          
					<td>	<h3 class='text-center text-white'>Notice: <?php echo htmlspecialchars((string)($rowrec['activity'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></h3></td>
            
          
					</tr>
				</table>
				
				</div>
				<br/>
				<br/>
  

				<div id='vert_scroll_wrap'><p>Thanks for patronising us. Feel free to track your package anytime.</p></div>

			</div>

               
              </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ##### FAQ Area End ###### -->

     <!-- ##### Newsletter Area Start ###### -->
    <section class="newsletter-area section-padding-100 bg-img jarallax" style="background-image:url(temp/custom2/img/bg-img/6.jpg);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-sm-10 col-lg-8">
                    <div class="nl-content text-center">
                        <h2>WE PROVIDE INTERNATIONAL FREIGHT & Courier SERVICE WORLDWIDE</h2>
                        <a href="services" class="btn credit-btn box-shadow">Get our Service</a>
                        </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ##### Newsletter Area End ###### -->

    <!-- ##### Footer Area Start ##### -->
    
  
  


    
    <!-- ##### Footer Area Start ##### -->

    <!-- ##### All Javascript Script ##### -->
    <!-- jQuery-2.2.4 js -->
    <script src="temp/custom2/js/jquery/jquery-2.2.4.min.js"></script>
    <!-- Popper js -->
    <script src="temp/custom2/js/bootstrap/popper.min.js"></script>
    <!-- Bootstrap js -->
    <script src="temp/custom2/js/bootstrap/bootstrap.min.js"></script>
    <!-- All Plugins js -->
    <script src="temp/custom2/js/plugins/plugins.js"></script>
    <!-- Active js -->
    <script src="temp/custom2/js/active.js"></script>
</body>
<script type="text/javascript">

    $(document).ready(function() {

    	function indicator(){

    		$("#pointer_img").css({'left' : ''});
    		$("#pointer_img").css({'right' : ''});
    		$("#movingline").css({'width': '0%'});
    		
    		
    		
	    	var moving_guage = 90 ;
			var moving_guage2 = 90 ;


	    	// var moving_guage = 45;
	    	

			
			

			if(moving_guage > 100){
				moving_guage = 100;
			}

			if(moving_guage < 0){
				moving_guage = 0;
			}

			if(moving_guage2 > 98){
				moving_guage2 = 98;
			}

			if(moving_guage2 < 0){
				moving_guage2 = 0;
			}

			if(moving_guage2 > 50){
				moving_guage2 = 100 - moving_guage2 - 5;
				$("#pointer_img").css({'left' : ''});
				$("#pointer_img").animate({'right' : moving_guage2+'%'}, 5000);
			}else{
				$("#pointer_img").css({'right' : ''});
				$("#pointer_img").animate({'left' : moving_guage2+'%'},5000);
			}

			$("#movingline").animate({'width': moving_guage+'%'}, 5000);






			var perc_num = 0;
			var interval = 5000/moving_guage;

			var counterLoop = window.setInterval(function(){
				perc_num += 1;

				if(perc_num >= moving_guage){
					perc_num = 0;
					// $("#perc_count").text(perc_num + "%");
					clearInterval(counterLoop);
					window.setTimeout(function(){
			    		// countPerc();
					}, 2000)
				}else if(perc_num < 10){
					$("#perc_count").text("0" + perc_num + "%");
				}else{
					$("#perc_count").text(perc_num + 1 + "%");
				}

			}, interval)
    	}

    	indicator();

    	window.setInterval(function(){
    		indicator();
		}, 7000)



	});

</script>
    <script src="//code.tidio.co/ggsggsgggg.js" async></script>
        
    
    <!-- GetButton.io widget -->
    <!--<script type="text/javascript">
    (function () {
        var options = {
            whatsapp: "+18888885", // WhatsApp number
            call_to_action: "Message us", // Call to action
            button_color: "#FF6550", // Color of button
            position: "left", // Position may be 'right' or 'left'
        };
        var proto = 'https:', host = "getbutton.io", url = proto + '//static.' + host;
        var s = document.createElement('script'); s.type = 'text/javascript'; s.async = true; s.src = url + '/widget-send-button/js/init.js';
        s.onload = function () { WhWidgetSendButton.init(host, proto, options); };
        var x = document.getElementsByTagName('script')[0]; x.parentNode.insertBefore(s, x);
    })();
</script>-->
  
</html>