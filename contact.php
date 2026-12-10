<?php
//Variables that hold the values the visitor typed
$name = $email = $message = "";
//Variables that hold an error message for each field
$nameError = $emailError = $messageError = "";
//false until contact form is sent successfully
$success = false;
//function that cleans up user input
function test_input(string $data) {
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}




//only run the validation code when the form is submitted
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


    //Save to the data base
    //only runs when the submit button is pressed
    if (isset($_POST['submit']) && $nameError == "" && $emailError == "" && $messageError == "") {
        $conn = new mysqli("localhost", "root", "", "turath");
//connect to the DB mySQL
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

//Escape special characters like '
$Safename = $conn->real_escape_string($_POST['name']);
$Safeemail = $conn->real_escape_string($_POST['email']);
$Safemessage = $conn->real_escape_string($_POST['message']);

        $sql = "INSERT INTO contact (name, email, message) VALUES ('$Safename', '$Safeemail', '$Safemessage')";
    
//run query() and it returns true when the insert is succeeds
        if ($conn->query($sql) === TRUE) {
            $success = true;
            echo "<script>alert('New Contact form was sent successfully');</script>";
        } else {
            echo "Error: your message could not be sent. " . $conn->error;
        }

        //close the connection to database
        $conn->close();
    }
}
?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Contact | Saudi Travel Guide</title>
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    </head>

    <body>
     <header>
        <a href="index.html" ><img src="images/logo.svg" alt="Turath" class="logo"></a>
        <nav class="navLinks">
            <a href="index.html">Home</a>
            <div class="dropdownheader">
                <a href="landmarks.html">Landmark</a>
                <ul class="dropdown">
                    <li><a href="landmark-articles.html">Articles</a></li>
                    <li><a href="landmarkevent.html">Events</a></li>
                    <li><a href="gallery.html">Gallery</a></li>
                </ul>
            </div>
            <a href="recommendations.html">Recommendations</a>
            <a href="contact.php" class="active">Contact</a>
        </nav>
        <a href="account.php" class="navAccount" >
            <img src="images/account-icon.svg" alt="account icon" class="accountIcon">
            <span>Account</span>
        </a>
    </header>     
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

      <!--the form sends data back to this same page becasuenof action and method post -->
    <form class="contactForm" action="contact.php" method="post" novalidate >
      
      <label for="name">Your Name: </label> 
      <br>
      <input type="text" id="name" required class="input" placeholder="Full Name" name="name">
        
    <!--Error message--> 
        <span class="error"> <?php echo $nameError; ?> </span>
       <br>

      <label for="email">Email Address: </label> 
      <br>
      <input type="text" id="email" class="input" required placeholder="Email Address" name="email">
      <span class="error"> <?php echo $emailError; ?> </span>
      <br> 
      <label for="message">Your Message: </label>
       <br> <br>
      <textarea id="message" placeholder="Your Message" required class="input" name="message"></textarea> 
      <span class="error"> <?php echo $messageError; ?> </span>
      <br>
      <button type="submit" class="submitButton" name="submit">Submit -> </button>

        <!-- Thank you message show only after a successful submit -->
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
                        <li><a href="contact.php">Contact Us</a></li>
                        <li><a href="account.php">Your Account</a></li>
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
