<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compact Responsive Footer</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
   
</head>
<body>
    <div class="footer">
        <div class="container">     
            <div class="row">                       
                <div class="col-lg-4 col-sm-6 col-xs-6">
                    <div class="single_footer">
                        <h4>Quick Links</h4>
                        <ul>
                            <li><a href="#"></a></li>
                            <li><a href="#">About Us</a></li>
                            <li><a href="#">Contact us</a></li>
                            <li><a href="#">Our Services</a></li>
                            <li><a href="#">Departments</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-xs-6">
                    <div class="single_footer single_footer_address">
                        <h4>Services</h4>
                        <ul>
                            <li><a href="#">Gallery</a></li>
                            <li><a href="#">management Team</a></li>
                            <li><a href="#">Login</a></li>
                            <li><a href="#">Memebers</a></li>
                            
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-12 col-xs-12">
                    <div class="single_footer single_footer_address">
                        <h4>Subscribe today</h4>
                        <div class="signup_form">                           
                            <form action="#" class="subscribe">
                                <input type="text" class="subscribe__input" placeholder="Enter Email Address">
                                <button type="button" class="subscribe__btn"><i class="fas fa-paper-plane"></i></button>
                            </form>
                        </div>
                    </div>
                    <div class="social_profile">
                        <ul>
                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                            <li><a href="#"><i class="fab fa-google-plus-g"></i></a></li>
                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                        </ul>
                    </div>                          
                </div>         
            </div>
            <div class="row">
                <div class="col-lg-12 col-sm-12 col-xs-12">
                    <p class="copyright">Copyright © 2025 <a href="#">FARS</a>.</p>
                </div>                 
            </div>                 
        </div>
    </div>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        h1, h2, h3, h4, h5, h6 {
            margin: 0;
            padding: 0;
        }
        
        a, a:hover, a:focus, a:active {
            text-decoration: none;
            outline: none;
        }
        
        a, a:active, a:focus {
            color: #333;
            text-decoration: none;
            transition: all 0.2s ease-in-out;
        }
        
        ul {
            margin: 0;
            padding: 0;
            list-style: none;
        }
        
        img {
            max-width: 100%;
            height: auto;
        }
        
        .footer {
            background: linear-gradient(135deg,rgb(5, 90, 55) 0%,rgb(4, 192, 104) 100%);
            padding: 30px 0 15px;
            width: 100%;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        .row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -15px;
            justify-content:center;
            
        }
        
        .col-lg-4, .col-md-4, .col-sm-6, .col-xs-6 {
            padding: 0 15px;
            width: 100%;
        }
        
        .single_footer {
            margin-bottom: 15px;
        }
        
        .single_footer h4 {
            color: #fff;
            margin-top: 0;
            margin-bottom: 10px;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 15px;
        }
        
        .single_footer h4::after {
            content: "";
            display: block;
            height: 2px;
            width: 25px;
            
            margin-top: 8px;
        }
        
        .single_footer p, .single_footer ul li, .single_footer_address ul li {
            color: #fff;
            font-size: 13px;
        }
        
        .single_footer ul li a {
            color: #fff;
            transition: all 0.3s ease;
            line-height: 24px;
            font-size: 13px;
            text-transform: capitalize;
            display: block;
        }
        
        .single_footer ul li a:hover {
            color:rgb(243, 227, 7);
            padding-left: 5px;
            font-weight:600;
        }
        
        /* Newsletter CSS */
        .subscribe {
            display: block;
            position: relative;
            margin-top: 8px;
            width: 100%;
        }
        
        .subscribe__input {
            background-color: #fff;
            border: none;
            border-radius: 5px;
            color: #333;
            display: block;
            font-size: 12px;
            height: 36px;
            padding: 0 40px 0 10px;
            width: 100%;
        }
        
        .subscribe__btn {
            background-color: transparent;
            border-radius: 0 5px 5px 0;
            color: #01c7e9;
            cursor: pointer;
            display: block;
            font-size: 14px;
            height: 36px;
            position: absolute;
            right: 0;
            top: 0;
            width: 36px;
            border: none;
        }
        
        .subscribe__btn:hover i {
            color:rgb(236, 202, 8);
        }
        
        /* Social Profile CSS */
        .social_profile {
            margin-top: 15px;
        }
        
        .social_profile ul {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        
        .social_profile ul li a {
            text-align: center;
            transition: all 0.3s ease;
            font-size: 13px;
            color: #fff;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            line-height: 30px;
            display: block;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .social_profile ul li a:hover {
            background:rgb(228, 169, 8);
            border-color:rgb(145, 7, 7);
            color: #fff;
        }
        
        /* Copyright */
        .copyright {
            margin-top: 20px;
            padding-top: 10px;
            color: #fff;
            font-size: 12px;
            border-top: 1px solid rgba(255, 255, 255, 0.4);
            text-align: center;
            width: 100%;
        }
        
        .copyright a {
            color: #01c7e9;
            transition: all 0.2s ease;
        }
        
        .copyright a:hover {
            color:rgb(7, 77, 44);
        }
        
        /* Responsive adjustments */
        @media (max-width: 767px) {
            .footer {
                padding: 20px 0 10px;
            }
            
            .col-xs-6 {
                width: 50%;
            }
            
            .single_footer {
                margin-bottom: 10px;
            }
            
            .single_footer h4 {
                font-size: 14px;
                margin-bottom: 8px;
            }
            
            .single_footer ul li a {
                line-height: 22px;
                font-size: 12px;
            }
            
            .social_profile {
                margin-top: 10px;
            }
            
            .copyright {
                margin-top: 15px;
                font-size: 11px;
            }
        }
        
        @media (min-width: 768px) {
            .col-md-4, .col-sm-6 {
                width: 33.333333%;
            }
            
            .footer {
                padding: 40px 0 20px;
            }
            
            .single_footer h4 {
                font-size: 16px;
            }
            
            .single_footer p, .single_footer ul li, .single_footer_address ul li {
                font-size: 14px;
            }
            
            .single_footer ul li a {
                line-height: 28px;
                font-size: 14px;
            }
            
            .subscribe__input {
                height: 40px;
                padding: 0 50px 0 12px;
                font-size: 13px;
            }
            
            .subscribe__btn {
                height: 40px;
                width: 40px;
                font-size: 16px;
            }
            
            .social_profile ul li a {
                width: 35px;
                height: 35px;
                line-height: 35px;
                font-size: 14px;
            }
        }
        
        @media (min-width: 992px) {
            .col-lg-4 {
                width: 33.333333%;
            }
            
            .footer {
                padding: 50px 0 25px;
            }
            
            .single_footer h4 {
                font-size: 18px;
            }
        }
    </style>
</body>
</html>