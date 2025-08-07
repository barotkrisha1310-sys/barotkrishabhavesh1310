<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
  <title>Home | Rakshak</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/index.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      background: url('image.png') no-repeat center center fixed;
      background-size: cover;
      margin: 0;
      padding: 0;
      color: #fff;
    }

    /* Navbar Styling */
    .navbar {
      padding: 8px 0;
      font-size: 16px;
      background-color: rgba(0, 0, 0, 0.9);
      border: none;
    }

    .navbar-brand {
      font-weight: bold;
      font-size: 22px;
      color: #f2f2f2 !important;
    }

    .navbar-nav > li > a {
      color: #ddd !important;
    }

    .navbar-nav > li.active > a {
      color: #fff !important;
      background-color: transparent !important;
      font-weight: bold;
    }

    /* Tagline Banner */
    .tagline-banner {
      background-color: rgba(0, 0, 0, 0.85);
      padding: 15px;
      margin-top: 70px;
      text-align: center;
      font-size: 20px;
      font-weight: bold;
      font-style: italic;
      letter-spacing: 1px;
      border-top: 4px solid red;
      border-bottom: 4px solid red;
      text-shadow: 1px 1px #000;
    }

    /* SOS Section */
    .sos-section {
      text-align: center;
      margin-top: 60px;
    }

    .sos-button {
      width: 130px;
      height: 130px;
      background-color: red;
      color: white;
      border-radius: 50%;
      font-size: 22px;
      font-weight: bold;
      border: none;
      margin: 20px auto;
      display: flex;
      justify-content: center;
      align-items: center;
      cursor: pointer;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.4);
      transition: transform 0.2s ease-in-out;
    }

    .sos-button:hover {
      transform: scale(1.05);
    }

    .sos-instruction {
      font-size: 14px;
      color: #eee;
    }

    .overlay, .popup {
      display: none;
      position: fixed;
      z-index: 1000;
    }

    .overlay {
      top: 0; left: 0;
      width: 100%; height: 100%;
      background-color: rgba(0, 0, 0, 0.5);
    }

    .popup {
      top: 35%;
      left: 50%;
      transform: translate(-50%, -50%);
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      color: #000;
      width: 300px;
      text-align: center;
      box-shadow: 0 0 10px #000;
    }

    .popup h3 {
      color: red;
    }

    .btn {
      padding: 10px 20px;
      margin: 8px;
      border: none;
      border-radius: 4px;
      font-weight: bold;
      cursor: pointer;
    }

    .btn.send {
      background-color: red;
      color: white;
    }

    .btn.cancel {
      background-color: #ccc;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-inverse navbar-fixed-top">
    <div class="container">
      <div class="navbar-header">
        <a class="navbar-brand" href="#">Rakshak</a>
      </div>
      <div class="collapse navbar-collapse">
        <ul class="nav navbar-nav">
          <li class="active"><a href="index.php">Home</a></li>
          <li><a href="aboutus.php">About</a></li>
          <li><a href="contactus.php">Contact Us</a></li>
        </ul>
        <?php if(isset($_SESSION['login_user1'])) { ?>
        <ul class="nav navbar-nav navbar-right">
          <li><a href="#"><span class="glyphicon glyphicon-user"></span> Welcome <?php echo $_SESSION['login_user1']; ?></a></li>
          <li><a href="myrakshak.php">Police Panel</a></li>
          <li><a href="logout_m.php"><span class="glyphicon glyphicon-log-out"></span> Log Out</a></li>
        </ul>
        <?php } else if(isset($_SESSION['login_user2'])) { ?>
        
        <?php } else { ?>
        <ul class="nav navbar-nav navbar-right">
          <li class="dropdown"><a class="dropdown-toggle" data-toggle="dropdown" href="#"><span class="glyphicon glyphicon-user"></span> Sign Up <span class="caret"></span></a>
            <ul class="dropdown-menu">
              <li><a href="customersignup.php">User Sign-up</a></li>
              <li><a href="managersignup.php">Police Sign-up</a></li>
            </ul>
          </li>
          <li class="dropdown"><a class="dropdown-toggle" data-toggle="dropdown" href="#"><span class="glyphicon glyphicon-log-in"></span> Login <span class="caret"></span></a>
            <ul class="dropdown-menu">
              <li><a href="customerlogin.php">User Login</a></li>
              <li><a href="managerlogin.php">Police Login</a></li>
            </ul>
          </li>
        </ul>
        <?php } ?>
      </div>
    </div>
  </nav>

  <!-- Tagline Banner -->
  <div class="tagline-banner">
    "Your Safety, Our Priority"
  </div>

  <!-- SOS Section -->
  <div class="sos-section">
    <div class="sos-button" id="sosBtn">🔔<br>SOS</div>
    <div class="sos-instruction">Tap and hold for 3 seconds or click to send alert </div>

  </div>

  <!-- Overlay -->
  <div class="overlay" id="overlay"></div>

  <!-- Popup -->
  <div class="popup" id="popup">
    <h3>⚠️ Emergency Alert!</h3>
    <p>You are about to send an alert with your current location to emergency contacts.</p>
    <div>
      <button class="btn cancel" onclick="closePopup()">Cancel</button>
      <button class="btn send" onclick="sendAlert()">Send Alert</button>
    </div>
  </div>

  <script>
    const sosBtn = document.getElementById("sosBtn");
    const popup = document.getElementById("popup");
    const overlay = document.getElementById("overlay");
    let timer;

    sosBtn.addEventListener("mousedown", () => {
      timer = setTimeout(() => showPopup(), 3000);
    });

    sosBtn.addEventListener("mouseup", () => clearTimeout(timer));
    sosBtn.addEventListener("mouseleave", () => clearTimeout(timer));
    sosBtn.addEventListener("click", () => showPopup());

    function showPopup() {
      popup.style.display = "block";
      overlay.style.display = "block";
    }

    function closePopup() {
      popup.style.display = "none";
      overlay.style.display = "none";
    }

    function sendAlert() {
      popup.innerHTML = "<h3>✅ Alert Sent!</h3><p>Your emergency alert has been sent successfully.</p>";
      setTimeout(() => closePopup(), 2000);
    }
  </script>

  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
</body>
</html>
