<?php

$name = $email = $message = "";
$nameError = $emailError = $messageError = "";
$success = false;

function test_input(string $data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}
//Form Validation 
//with the help of w3school
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["name"])) {
        $nameError = "Name is required";
    } else {
        $name = test_input($_POST["name"]);
        if (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
            $nameError = "Name must be letters";
        }
    }

    if (empty($_POST["email"])) {
        $emailError = "Email is required";
    } elseif (!filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)) {
        $emailError = "Invalid email format";
    } else {
        $email = test_input($_POST["email"]);
    }

    if (empty($_POST["message"])) {
        $messageError = "Message is required";
    } else {
        $message = test_input($_POST["message"]);
    }
}

if(isset($_POST['submit'])) {
if(empty($_POST['name']) || empty($_POST['email']) || empty($_POST['message'])) {
    echo "Please fill in all fields."; } else {
        $conn = new mysqli("localhost", "root", "", "turath");
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
     $name= $_POST['name'];
     $email= $_POST['email'];
     $message= $_POST['message'];

     $sql = " INSERT INTO contact (name, email, message) VALUES ('$name', '$email', '$message')";
     if ($conn->query($sql) === TRUE) {
        echo "New Contact form was sent successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
    }
    $conn->close();
}
}

?>




<!DOCTYPE html>
<html>
    <head>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    </head>

    <body>
     <header>
        <a href="index.html" ><img src="images/logo.svg" alt="Turath" class="logo"></a>
        <nav class="navLinks">
            <a href="index.html" class="active">Home</a>
            <div class="dropdownheader">
                <a href="landmarks.html">Landmark</a>
                <ul class="dropdown">
                    <li><a href="landmark-articles.html">Articles</a></li>
                    <li><a href="landmarkevent.html">Events</a></li>
                    <li><a href="gallery.html">Gallery</a></li>
                </ul>
            </div>
            <a href="recommendations.html">Recommendations</a>
            <a href="contact.php">Contact</a>
        </nav>
        <a href="account.php" class="navAccount" >
            <img src="images/account-icon.svg" alt="account icon" class="accountIcon">
            <span>Account</span>
        </a>
    </header>
     <hr>
<br> <br>


     <p id="get">GET IN TOUCH</p>


<section class="contact">
  <h2 class="sectionTitle">We’d love to hear from you.</h2>
  <p class="quis">Questions, corrections, or a place we should know about? Our cultural guide team is here to help.</p>
  <div class="sectionContent">
    <div class="contactInfoContainer">
    <ul class="contactInfoList"> 

      <li class="contactInfo">
        <i class="fa-solid fa-location-crosshairs"></i>   
        <p>12345 AlRass, AlQassim Saudi Arabia 016333</p>
      </li>
<hr>
        <li class="contactInfo">
        <i class="fa-regular fa-envelope"></i>
        <p>+966 5012345678</p>
      </li>
<hr>
         <li class="contactInfo">
        <i class="fa-solid fa-phone"></i>
        <p>TouristGuideSA@gmail.com</p>
      </li>

      </li>
    </ul>
    </div>
    <form class="contactForm" action="contact.php" method="post" >
      
      <label for="name">Your Name: </label> 
      <br>
      <input type="text" id="name" required class="input" placeholder="Full Name" name="name">
      <span class="error"> <?php echo $nameError; ?> </span>
       <br>

      <label for="email">Email Address: </label> 
      <br>
      <input type="email" id="email" class="input" required placeholder="Email Address" name="email">
      <span class="error"> <?php echo $emailError; ?> </span>
      <br> 
      <label for="message">Your Message: </label>
       <br> <br>
      <textarea id="message" placeholder="Your Message" required class="input" name="message"></textarea> 
      <span class="error"> <?php echo $messageError; ?> </span>
      <br>
      <button type="submit" class="submitButton" name="submit">Submit -> </button>

      <?php if ($success) { ?>
  <p id="whensub">Your message was sent! Thank you for contacting us.</p>
<?php } ?>


    </form>
  </div>
</section>


   <footer>
        <div class="footerTop">
            <div class="footerLeft">
                <a href="index.html" ><img src="images/white-logo.svg" alt="Turath" class="logo"></a>
                <p>Your guide to the landmarks of Saudi Arabia.</p>
            </div>
            <div class="footerRight">
                <div>
                    <h4 class="ftitle">Explore</h4>
                    <ul>
                        <li><a href="landmarks.html">Landmark</a></li>
                        <li><a href="landmarkevent.html">Events</a></li>
                        <li><a href="gallery.html">Gallery</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="ftitle">Plan</h4>
                    <ul>
                        <li><a href="recommendations.html">Recommendations</a></li>
                        <li><a href="Contact.php">Contact Us</a></li>
                        <li><a href="account.html">Your Account</a></li>
                    </ul>
                </div>

            </div>
        </div>

        <div class="footerBottom">
            <p>© 2026 Turath Guide</p>
            <p>IT271 project</p>
        </div>
    </footer>

    
    </body>
</html>
