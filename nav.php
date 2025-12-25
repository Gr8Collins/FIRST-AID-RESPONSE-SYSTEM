<!DOCTYPE html>
<!-- Created By CodingNepal - www.codingnepalweb.com -->
<html lang="en" dir="ltr">
  <head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  </head>
<body>
  <nav>
    <div class="navbar">
      <i class='bx bx-menu'></i>
      <div class="logo"><a href="#"><img src="img/p.png" width="40%"></a></div>
      <div class="nav-links">
        <div class="sidebar-logo">
          <span class="logo-name"><img src="img/p.png" width="40%"></span>
          <i class='bx bx-x' ></i>
        </div>
        <ul class="links">
          <li><a href="#" style="color: #FFD700;">HOME</a></li>
          <li><a href="chat.php">Contact A Professional</a></li>
          <li>
            <a href="response.php">Quick Response Search</a>
          </li>
          <li><a href="chatbot.php">Emergency Chatbot</a></li>
          <li>
            <a href="#">Register</a>
            <i class='bx bxs-chevron-down js-arrow arrow'></i>
            <ul class="js-sub-menu sub-menu">
              <li><a href="reg.php">Register As A Doctor</a></li>
              <li><a href="user_register.php">Register As A User</a></li>
            </ul>
          </li>
          <li>
            <a href="#">Login</a>
            <i class='bx bxs-chevron-down frameworks-arrow arrow'></i>
            <ul class="frameworks-sub-menu sub-menu">
              <li><a href="login.php">Login As Doctor</a></li>
              <li><a href="user_login.php">Login As A User</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <script src="script.js"></script>
  <script>
    // sidebar open close js code
    let navLinks = document.querySelector(".nav-links");
    let menuOpenBtn = document.querySelector(".navbar .bx-menu");
    let menuCloseBtn = document.querySelector(".nav-links .bx-x");
    menuOpenBtn.onclick = function() {
      navLinks.style.left = "0";
    }
    menuCloseBtn.onclick = function() {
      navLinks.style.left = "-100%";
    }

    // sidebar submenu open close js code
    let htmlcssArrow = document.querySelector(".htmlcss-arrow");
    htmlcssArrow.onclick = function() {
      navLinks.classList.toggle("show1");
    }
    let jsArrow = document.querySelector(".js-arrow");
    jsArrow.onclick = function() {
      navLinks.classList.toggle("show3");
    }
    let frameworksArrow = document.querySelector(".frameworks-arrow");
    frameworksArrow.onclick = function() {
      navLinks.classList.toggle("show4");
    }
  </script>
  <style>
    /* Googlefont Poppins CDN Link */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap');
    *{
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }
    body{
      min-height: 100vh;
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    }
    a{
      font-family:sans-serif;
    }
    nav{
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 70px;
      background: linear-gradient(135deg,rgb(5, 90, 55) 0%,rgb(4, 192, 104) 100%);
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
      z-index: 99;
      transition: all 0.3s ease;
    }
   
    nav .navbar{
      height: 100%;
      max-width: 1250px;
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin: auto;
      padding: 0 20px;
    }
    .navbar .logo a{
      font-size: 30px;
      color: #fff;
      text-decoration: none;
      font-weight: 600;
    }
    nav .navbar .nav-links{
      line-height: 70px;
      height: 100%;
    }
    nav .navbar .links{
      display: flex;
    }
    nav .navbar .links li{
      position: relative;
      display: flex;
      align-items: center;
      justify-content: space-between;
      list-style: none;
      padding: 0 14px;
    }
    nav .navbar .links li a{
      height: 100%;
      text-decoration: none;
      white-space: nowrap;
      color: #fff;
      font-size: 15px;
      font-weight: 900;
      font-family:sans-serif;
      transition: all 0.3s ease;
      padding: 5px 10px;
      border-radius: 4px;
    }
    nav .navbar .links li a:hover{
      background: rgba(255, 255, 255, 0.2);
      transform: translateY(-2px);
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
    .links li:hover .htmlcss-arrow,
    .links li:hover .js-arrow,
    .links li:hover .frameworks-arrow{
      transform: rotate(180deg);
    }

    nav .navbar .links li .arrow{
      height: 100%;
      width: 22px;
      line-height: 70px;
      text-align: center;
      display: inline-block;
      color: #fff;
      transition: all 0.3s ease;
    }
    nav .navbar .links li .sub-menu{
      position: absolute;
      top: 70px;
      left: 0;
      line-height: 40px;
      background: linear-gradient(135deg,rgb(5, 90, 55) 0%,rgb(4, 192, 104) 100%);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
      border-radius: 0 0 8px 8px;
      display: none;
      z-index: 2;
      width: 200px;
      transition: all 0.4s ease;
    }
    nav .navbar .links li:hover .htmlCss-sub-menu,
    nav .navbar .links li:hover .js-sub-menu,
    nav .navbar .links li:hover .frameworks-sub-menu{
      display: block;
      animation: fadeIn 0.5s ease;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .navbar .links li .sub-menu li{
      padding: 0 22px;
      border-bottom: 1px solid rgba(255,255,255,0.1);
      transition: all 0.3s ease;
    }
    .navbar .links li .sub-menu li:hover {
      background: rgba(255, 255, 255, 0.1);
    }
    .navbar .links li .sub-menu a{
      color: #fff;
      font-size: 15px;
      font-weight: 500;
      font-family:sans-serif;
    }
    .navbar .nav-links .sidebar-logo{
      display: none;
    }
    .navbar .bx-menu{
      display: none;
      color: #fff;
      font-size: 28px;
      cursor: pointer;
    }
    @media (max-width: 920px) {
      nav .navbar{
        max-width: 100%;
        padding: 0 20px;
      }
      nav .navbar .logo a{
        font-size: 25px;
      }
      nav .navbar .links li{
        padding: 0 10px;
      }
      nav .navbar .links li a{
        font-size: 14px;
      }
    }
    @media (max-width: 800px) {
      .navbar .bx-menu{
        display: block;
      }
      nav .navbar .nav-links{
        position: fixed;
        top: 0;
        left: -100%;
        display: block;
        max-width: 270px;
        width: 100%;
        background: linear-gradient(135deg,rgb(5, 90, 55) 0%,rgb(4, 192, 104) 100%);
        line-height: 40px;
        padding: 20px;
        box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
        transition: all 0.5s ease;
        z-index: 1000;
      }
      .navbar .nav-links .sidebar-logo{
        display: flex;
        align-items: center;
        justify-content: space-between;
      }
      .sidebar-logo .logo-name{
        font-size: 25px;
        color: #fff;
      }
      .sidebar-logo i,
      .navbar .bx-menu{
        font-size: 25px;
        color: #fff;
      }
      nav .navbar .links{
        display: block;
        margin-top: 20px;
      }
      nav .navbar .links li .arrow{
        line-height: 40px;
      }
      nav .navbar .links li{
        display: block;
      }
      nav .navbar .links li .sub-menu{
        position: relative;
        top: 0;
        box-shadow: none;
        display: none;
        margin-left: 20px;
        width: calc(100% - 20px);
        background: rgba(255, 255, 255, 0.1);
      }
      nav .navbar .links li .sub-menu li{
        border-bottom: none;
      }
      .navbar .links li .sub-menu .more-sub-menu{
        display: none;
        position: relative;
        left: 0;
      }
      .navbar .links li .sub-menu .more-sub-menu li{
        display: flex;
        align-items: center;
        justify-content: space-between;
      }
      .links li:hover .htmlcss-arrow,
      .links li:hover .js-arrow,
      .links li:hover .frameworks-arrow{
        transform: rotate(0deg);
      }
      .navbar .links li .sub-menu .more-sub-menu{
        display: none;
      }
      .navbar .links li .sub-menu .more span{
        display: flex;
        align-items: center;
      }
      .links li .sub-menu .more:hover .more-sub-menu{
        display: none;
      }
      /* Show submenus when their parent nav-links class is active */
      .navbar .nav-links.show1 .links .htmlCss-sub-menu,
      .navbar .nav-links.show3 .links .js-sub-menu,
      .navbar .nav-links.show4 .links .frameworks-sub-menu{
        display: block;
      }
      .navbar .nav-links.show1 .links .htmlcss-arrow,
      .navbar .nav-links.show3 .links .js-arrow,
      .navbar .nav-links.show4 .links .frameworks-arrow{
        transform: rotate(180deg);
      }
    }
    @media (max-width: 370px) {
      nav .navbar .nav-links{
        max-width: 100%;
      }
    }
  </style>
</body>
</html>