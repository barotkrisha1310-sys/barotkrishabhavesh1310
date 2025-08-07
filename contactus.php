<?php
session_start();
?>

<html>

  <head>
    <title> Contact | Rakshak ' </title>
  </head>

  <link rel="stylesheet" type = "text/css" href ="css/contactus.css">
  <link rel="stylesheet" type = "text/css" href ="css/bootstrap.min.css">
  <script type="text/javascript" src="js/jquery.min.js"></script>
  <script type="text/javascript" src="js/bootstrap.min.js"></script>

  <body>


    <button onclick="topFunction()" id="myBtn" title="Go to top">
      <span class="glyphicon glyphicon-chevron-up"></span>
    </button>
  
    <script type="text/javascript">
      window.onscroll = function()
      {
        scrollFunction()
      };

      function scrollFunction(){
        if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
          document.getElementById("myBtn").style.display = "block";
        } else {
          document.getElementById("myBtn").style.display = "none";
        }
      }

      function topFunction() {
        document.body.scrollTop = 0;
        document.documentElement.scrollTop = 0;
      }
    </script>

    <nav class="navbar navbar-inverse navbar-fixed-top navigation-clean-search" role="navigation">
      <div class="container">
        <div class="navbar-header">
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#myNavbar">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
          <a class="navbar-brand" href="index.php">Rakshak '</a>
        </div>

        <div class="collapse navbar-collapse " id="myNavbar">
          <ul class="nav navbar-nav">
            <li><a href="index.php">Home</a></li>
            <li><a href="aboutus.php">About</a></li>
            <li class="active"><a href="contactus.php">Contact Us</a></li>
          </ul>

          <?php


if(isset($_SESSION['login_user1'])){

?>


          <ul class="nav navbar-nav navbar-right">
            <li><a href="#"><span class="glyphicon glyphicon-user"></span> Welcome <?php echo $_SESSION['login_user1']; ?> </a></li>
            <li><a href="myrakshak.php">Police CONTROL PANEL</a></li>
            <li><a href="logout_m.php"><span class="glyphicon glyphicon-log-out"></span> Log Out </a></li>
          </ul>
<?php
}
else {

  ?>

<ul class="nav navbar-nav navbar-right">
            <li><a href="#" class="dropdown-toggle active" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><span class="glyphicon glyphicon-user"></span> Sign Up <span class="caret"></span> </a>
                <ul class="dropdown-menu">
              <li> <a href="customersignup.php"> User Sign-up</a></li>
              <li> <a href="managersignup.php"> Police Sign-up</a></li>
            
            </ul>
            </li>

            <li><a href="#" class="dropdown-toggle active" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><span class="glyphicon glyphicon-log-in"></span> Login <span class="caret"></span></a>
              <ul class="dropdown-menu">
              <li> <a href="customerlogin.php"> User Login</a></li>
              <li> <a href="managerlogin.php"> Police Login</a></li>
              
            </ul>
            </li>
          </ul>

<?php
}
?>
        </div>

      </div>
    </nav>
    <br>
<?php

// Initialize arrays
if (!isset($_SESSION['contacts'])) {
    $_SESSION['contacts'] = [];
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newContact = [
        "name" => $_POST['name'],
        "number" => $_POST['number'],
        "category" => $_POST['category'], // Personal or Authority
        "type" => $_POST['type'],         // Mother, Police, etc.
        "priority" => $_POST['priority'],
        "location" => $_POST['location']
    ];
    $_SESSION['contacts'][] = $newContact;
}

// Handle delete
if (isset($_GET['delete'])) {
    $index = $_GET['delete'];
    unset($_SESSION['contacts'][$index]);
    $_SESSION['contacts'] = array_values($_SESSION['contacts']);
}

// Display contact card
function displayContact($contact, $index) {
    $priorityColor = $contact['priority'] === 'High' ? '#ff4d4d' : ($contact['priority'] === 'Medium' ? '#ffc107' : '#28a745');
    echo "<div class='contact-card' style='border-left: 8px solid $priorityColor'>";
    echo "<h3>" . htmlspecialchars($contact['name']) . "</h3>";
    echo "<p><strong>Number:</strong> " . htmlspecialchars($contact['number']) . "</p>";
    echo "<p><strong>Category:</strong> " . htmlspecialchars($contact['category']) . "</p>";
    echo "<p><strong>Type:</strong> " . htmlspecialchars($contact['type']) . "</p>";
    echo "<p><strong>Priority:</strong> " . htmlspecialchars($contact['priority']) . "</p>";
    echo "<p><strong>Location:</strong> " . htmlspecialchars($contact['location']) . "</p>";
    echo "<button onclick='sendAlert(\"" . $contact['number'] . "\", \"" . $contact['name'] . "\")'>🚨 Send Alert</button> ";
    echo "<a href='?delete=$index' class='delete-btn'>🗑 Delete</a>";
    echo "</div>";
}
?>

<!DOCTYPE html>
<html>
<head>
   
    <style>
        body { font-family: 'Segoe UI'; background: #f4f6f8; padding: 20px; }
        h2 { color: #d62828; }
        .form-container { background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px #ccc; margin-bottom: 30px; }
        .form-container input, .form-container select { width: 100%; padding: 10px; margin-top: 8px; margin-bottom: 16px; border: 1px solid #ccc; border-radius: 4px; }
        .form-container button { background: #003049; color: white; padding: 10px 16px; border: none; border-radius: 4px; cursor: pointer; }
        .form-container button:hover { background: #002030; }
        .contact-card { background: #fff; border-radius: 10px; padding: 15px; margin-bottom: 15px; box-shadow: 2px 2px 8px rgba(0,0,0,0.1); transition: 0.3s; }
        .contact-card:hover { transform: scale(1.02); }
        .contact-card h3 { margin-top: 0; color: #003049; }
        .contact-card button { background: #d62828; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; }
        .contact-card button:hover { background: #a61c1c; }
        .delete-btn { background: #6c757d; color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; margin-left: 10px; }
        .delete-btn:hover { background: #495057; }
        #searchBar { width: 100%; padding: 10px; margin-bottom: 20px; border-radius: 6px; border: 1px solid #ccc; }
    </style>
    <script>
        function sendAlert(number, name) {
            const msg = 🚨 Emergency Alert sent to ${name} (${number});
            alert(msg);
        }

        function filterContacts() {
            const input = document.getElementById("searchBar").value.toLowerCase();
            const cards = document.getElementsByClassName("contact-card");
            for (let card of cards) {
                card.style.display = card.innerText.toLowerCase().includes(input) ? "block" : "none";
            }
        }
    </script>
</head>
<body>
   <!-- Header -->
    <!-- Tailwind Navbar Matching index.php -->
<header class="fixed top-0 left-0 w-full z-50 bg-black bg-opacity-90 shadow text-white">
  <div class="container mx-auto flex justify-between items-center px-4 py-3">
   
    <nav class="hidden md:flex space-x-6 text-sm font-medium">
      <a href="index.php" class="hover:text-red-400">Home</a>
      <a href="aboutus.php" class="hover:text-red-400">About</a>
      <a href="contactus.php" class="hover:text-red-400">Contact Us</a>
    </nav>
    <div class="hidden md:flex space-x-4 items-center text-sm font-medium">
      <?php if(isset($_SESSION['login_user1'])) { ?>
        <span class="text-white">👤 Welcome <?php echo $_SESSION['login_user1']; ?></span>
        <a href="myrakshak.php" class="hover:text-red-400">Police Panel</a>
        <a href="logout_m.php" class="hover:text-red-400">Log Out</a>
      <?php } else { ?>
        <div class="relative group">
          <button class="hover:text-red-400">Sign Up ▼</button>
          <div class="absolute hidden group-hover:block bg-white text-black mt-1 rounded shadow-lg">
            <a href="customersignup.php" class="block px-4 py-2 hover:bg-gray-200">User Sign-up</a>
            <a href="managersignup.php" class="block px-4 py-2 hover:bg-gray-200">Police Sign-up</a>
          </div>
        </div>
        <div class="relative group">
          <button class="hover:text-red-400">Login ▼</button>
          <div class="absolute hidden group-hover:block bg-white text-black mt-1 rounded shadow-lg">
            <a href="customerlogin.php" class="block px-4 py-2 hover:bg-gray-200">User Login</a>
            <a href="managerlogin.php" class="block px-4 py-2 hover:bg-gray-200">Police Login</a>
          </div>
        </div>
      <?php } ?>
    </div>
    <div class="md:hidden">
      <button id="mobileMenuBtn">
        <i class="fas fa-bars text-xl"></i>
      </button>
    </div>
  </div>

    <h2>🚨 Rakshaak – Smart Emergency Contact Manager</h2>

    <div class="form-container">
        <h3>Add New Contact</h3>
        <form method="POST">
            <label>Name:</label>
            <input type="text" name="name" required>

            <label>Phone Number:</label>
            <input type="text" name="number" required>

            <label>Category:</label>
            <select name="category" required>
                <option value="Personal">Personal</option>
                <option value="Authority">Authority</option>
            </select>

            <label>Type:</label>
            <select name="type" required>
                <option value="Mother">Mother</option>
                <option value="Friend">Friend</option>
                <option value="Police">Police</option>
                <option value="Helpline">Helpline</option>
                <option value="Medical">Medical</option>
                <option value="Emergency">Emergency</option>
            </select>

            <label>Priority:</label>
            <select name="priority" required>
                <option value="High">High</option>
                <option value="Medium">Medium</option>
                <option value="Low">Low</option>
            </select>

            <label>Location:</label>
            <input type="text" name="location" required>

            <button type="submit">➕ Add Contact</button>
        </form>
    </div>

    <input type="text" id="searchBar" onkeyup="filterContacts()" placeholder="🔍 Search contacts by name, type, or location...">

    <h3>📇 All Contacts</h3>
    <?php
    if (count($_SESSION['contacts']) === 0) {
        echo "<p>No contacts added yet.</p>";
    } else {
        foreach ($_SESSION['contacts'] as $index => $contact) {
            displayContact($contact, $index);
        }
    }
    ?>

</body>
</html>
   
     </body>

  
</html>