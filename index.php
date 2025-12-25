<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web based First Aid Delivery System for Enhanced Emergency</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
   
</head>
<body>
    <div class="content-wrapper">
        <?php require 'nav.php' ?>

        <!-- Your page content here -->
        <div>
            <?php require 'livesearch.php' ?>
        </div>
<div class="center-txt">
<div> <h2>Who We Are</h2><br>
We are a team of passionate professionals, including emergency medical experts, technologists, and safety advocates, dedicated to creating solutions that make a difference. With years of experience in emergency response and healthcare, we understand the challenges people face during crises. That's why we've developed a cutting-edge system that combines advanced technology with
 practical first aid knowledge to provide real-time guidance and support when it matters most.</div>
<div>
<h2> Our First Aid Response System</h2><br>
 Our system is designed to be intuitive, reliable, and accessible to everyone.<br> Key features include:<br>

Step-by-step instructions first aid treatments for wide range of emergencies.

 Notify emergency services and designated contacts with just one touch.

 Store critical medical information for quick access during emergencies

Connect with a network of trained Medical personeels in your area.
Allows user's to text a health personnel in emergency situation.

</div>
<div> <h2>Why Choose Us?</h2><br>
 We leverage the latest technology to deliver smart, user-friendly solutions.

 Our system is built on proven medical practices and guidelines.

 We care deeply about the well-being of our users and are committed to making a positive impact.

Accessibility: Our tools are designed to be inclusive and easy to use, regardless of age or technical skill.</div>
</div>
        <div class="center-txt">
            <!-- Your content sections here -->
        </div>

        <center>
            <div id="txt1">First Aid Response System</div>
            <img src="img/cd.png" alt="" id="imgx"> 
        </center>

        <!-- Scroll to top button -->
        <div class="scroll-to-top" id="scrollToTop">
            <i class="fas fa-arrow-up"></i>
        </div>
    </div>

    <!-- Desktop Footer -->
    <div class="desktop-footer">
        <?php require 'footer.php'; ?>
    </div>

    <!-- Mobile Footer -->
    <div class="mobile-footer">
        <div class="mobile-footer-content">
            <div class="mobile-footer-item">
                <a href="index.php">
                    <i class="fa-solid fa-house"></i><br>
                    Home
                </a>
            </div>
            <div class="mobile-footer-item">
                <a href="#">
                    <i class="fa-solid fa-right-to-bracket"></i><br>
                    Gallery
                </a>
            </div>
            <div class="mobile-footer-item">
                <a href="#">
                    <i class="fa-solid fa-gift"></i><br>
                    Department
                </a>
            </div>
            <div class="mobile-footer-item mobile-footer-more">
                <button id="btnx">
                    <i class="fa-solid fa-ellipsis"></i><br>
                    More
                </button>
                <div class="mobile-footer-data">
                    
                    <hr class="new">
                    <div><i class="fa-solid fa-briefcase"></i> <a href="chat.php">Chat</a></div>
                    <hr class="new">
                    <div><i class="fa-solid fa-money-bill"></i> <a href="#"></a>Team</div>
                    <hr class="new">
                    <div><i class="fa-solid fa-briefcase"></i> <a href="chat.php">Doctors</a></div>
                    <hr class="new">
                    <div><i class="fa-solid fa-circle-arrow-left"></i> Logout</div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Toggle more menu
            $('#btnx').click(function(e) {
                e.stopPropagation();
                $('.mobile-footer-data').toggle();
            });
            
            // Close menu when clicking elsewhere
            $(document).click(function() {
                $('.mobile-footer-data').hide();
            });
            
            // Prevent menu from closing when clicking inside it
            $('.mobile-footer-data').click(function(e) {
                e.stopPropagation();
            });
            
            // Scroll to top functionality
            $(window).scroll(function() {
                if ($(this).scrollTop() > 300) {
                    $('#scrollToTop').addClass('visible');
                } else {
                    $('#scrollToTop').removeClass('visible');
                }
            });
            
            $('#scrollToTop').click(function() {
                $('html, body').animate({scrollTop: 0}, 'smooth');
            });
        });
    </script>
     <style>
        /* Base Styles */
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .content-wrapper {
            flex: 1;
            padding-bottom: 20px; /* Space above footer */
        }
        #txt1{
            font-size:5rem;
         
  color:rgb(2, 58, 68);
  font-family: arial;
  font-weight: bold;
  margin: 10vh;
        }

        /* Scroll to top button */
        .scroll-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background-color: #007bff;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 1000;
        }
        .scroll-to-top.visible {
            opacity: 1;
            visibility: visible;
        }
        .scroll-to-top:hover {
            background-color: #0056b3;
        }

        /* Footer Styles */
        .desktop-footer {
            background:rgb(248, 250, 250);
            padding: 20px 0;
            text-align: center;
            margin-top: auto; /* Pushes footer to bottom */
        }
        
        .mobile-footer {
            display: none;
            position: fixed;
            bottom: 0;
            width: 100%;
            background: #fff;
            padding: 10px 0;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
            z-index: 100;
        }
        
        .mobile-footer-content {
            display: flex;
            justify-content: space-around;
            align-items: center;
        }
        
        .mobile-footer-item {
            text-align: center;
            color: #0cb4df;
            font-weight: 600;
            font-size: 0.9rem;
            flex: 1;
        }
        
        .mobile-footer-item a {
            text-decoration: none;
            color: inherit;
            display: block;
        }
        
        .mobile-footer-item i {
            font-size: 1.2rem;
            margin-bottom: 3px;
        }
        
        .mobile-footer-more {
            position: relative;
        }
        
        .mobile-footer-data {
            display: none;
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            width: 200px;
            background:rgb(6, 139, 73);
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 10px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.15);
            z-index: 101;
        }
        
        .mobile-footer-data div {
            padding: 8px 5px;
            color: white;
            font-size: 0.95rem;
        }
        
        .mobile-footer-data a {
            color: white;
            text-decoration: none;
            display: block;
        }
        
        .mobile-footer-data i {
            margin-right: 8px;
            width: 20px;
            text-align: center;
        }
        
        hr.new {
            margin: 5px 0;
            border: 0;
            height: 1px;
            background-color: rgba(255,255,255,0.3);
        }
        
        #btnx {
            background: none;
            border: none;
            color: inherit;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            padding: 0;
        }

        /* Responsive Styles */
        @media only screen and (max-width: 768px) {
            .mobile-footer {
                display: block;
            }
            
            .desktop-footer {
                display: none;
            }
            
            body {
                padding-bottom: 70px;
            }
            #txt1{
                font-size:1.5rem;
  color:rgb(2, 58, 68);
  font-family: arial;
  font-weight: bold;
  margin: 10vh;
        }
        }
        
        @media only screen and (max-width: 480px) {
            .mobile-footer-item {
                font-size: 0.8rem;
            }
            
            .mobile-footer-item i {
                font-size: 1.1rem;
            }
            
            .mobile-footer-data {
                width: 180px;
                font-size: 0.85rem;
            }
        }
    </style>
</body>
</html>