<?php 


    session_start();
    //when the Log out button (POST form) is submitted, clear all session data
    if (isset($_POST['logout'])) {
        session_unset();
        // redirect to the same page to start fresh
        header("Location: account.php");
        exit;
    }
    
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmpassword = $_POST["confirmpassword"] ?? "";
    $region = $_POST["region"] ?? "";
    $error ="";
    
        // Run the validation only when the form was submitted
        if ($_SERVER["REQUEST_METHOD"] === "POST"){ 
            if( $username === "" ) {
                $error ="Error: Name is required!";
            } 
        
            elseif( $email === "" ) {
                $error ="Error: email is required!";
            }

            elseif( $password === "" ) {
                $error = "Error: password is required!";
            }

            elseif( $confirmpassword === "" ) {
                $error ="Error: confirmpassword is required!";
            }

            elseif ( $password !== $confirmpassword ){
                $error = "confirmed password must match password";
            } 
            
            else {
                // All checks passed: store the user's data in the session 
                $_SESSION['hasAccount'] = true;
                $_SESSION['username'] = $username;
                $_SESSION['email'] = $email;
                $_SESSION['region'] = $region;
            }
        
       }

        $displayName = $_SESSION['username'] ?? "Guest";
        $displayEmail = $_SESSION['email'] ?? "";
        $displayRegion = $_SESSION['region'] ?? ""; 
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account | Saudi Travel Guide</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- External Google Font (Playfair, DM Sans) -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    <script src="main.js" defer></script>
</head>

<body>
    <header>
        <a href="index.html" class="logo">Turath</a>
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
            <a href="Contact.html">Contact</a>
        </nav>
        <a href="account.php" class="navAccount accountActive" onclick="accountPopup(event)">
            <img src="images/account-icon.svg" alt="account icon" class="accountIcon">
            <span>Account</span>
        </a>
    </header>
    <section class="account">
        <?php if (!isset($_SESSION['hasAccount']) ) { ?>
        <dialog class="popup" id="signupPopup">
            <button type="button" onclick="closeDialog()">×</button>
            <form action="account.php" method="post">
                <table>
                    <tr>
                        <td><label for="username">Enter your name: </label></td>
                        <td><input type="text" id="username" name="username" required></td>
                    </tr>
                    <tr>
                        <td><label for="email">Enter you email: </label></td>
                        <td><input type="email" id="email" name="email" required></td>
                    </tr>
                    <tr>
                        <td><label for="password">Enter your password: </label></td>
                        <td><input type="password" id="password" name="password" required minlength="8"></td>
                    </tr>
                    <tr>
                        <td><label for="confirmpassword">Confirm your password: </label></td>
                        <td><input type="password" id="confirmpassword" name="confirmpassword" required minlength="8"> </td>
                    </tr>
                    <tr>
                        <td><label for="region">Home region: </label></td>
                        <td><select id="region" name="region">
                            <option value="Arras">Arras</option>
                            <option value="Riyadh">Riyadh</option>
                            <option value="AlUla">AlUla</option>
                            <option value="Makkah">Makkah</option>
                            <option value="Jeddah">Jeddah</option>
                        </select></td>
                    </tr>
                    <tr>
                        <td><input type="submit" value="Submit"></td>
                    </tr>
                </table> 
            </form>
            <p class="formError"><?php echo  $error; ?></p>
        </dialog>
        <?php } ?>
       <div class="accountTop">
            <p class="t1">Your Personal Guide</p>
            <h1 class="name">Welcome back, <span id="name"><?php echo $displayName; ?></span></h1>
       </div> 
       <div class="accountBottom">
            <div class="accountLeft">
                <div class="profileInfo">
                    <p class="t1">Email: </p>
                    <p id="userEmail"> <?php echo $displayEmail ?></p>
                    <p class="t1">Home Region: </p>
                    <p id="userRegion"><?php echo $displayRegion ?></p>
                    <p class="t1">Interests: </p>
                    <p id="userInterests"></p>
                    <form action="account.php" method="post">
                        <button type="submit" name="logout" class="logout"> Log out </button>
                    </form>
                </div>
            </div>
            <div class="accountRight">
                <div class="wishlist">
                    <p class="t1">Your Collection</p>
                    <div class="wishlistHeader">
                        <h2 class="wishlistTitle">Wishlists</h2>
                        <a href="landmarks.html" class="edit">Explore more → </a>
                    </div>
                    <div id="wishlistGrid" class="wishlistGrid">
                        <div class="wishlistCard">
                            <img src="#" alt="pic">
                            <h4 class="wtitle">alula</h4>
                        </div>
                    </div>
                </div>
            </div>
       </div>
    </section>
    <footer>
        <div class="footerTop">
            <div class="footerLeft">
                <a href="index.html" class="logo">Turath</a>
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
                        <li><a href="Contact.html">Contact Us</a></li>
                        <li><a href="account.php">Your Account</a></li>
                    </ul>
                </div>

            </div>
        </div>

        <div class="footerBottom">
            <p>© 2026 Turath Guide</p>
            <p>IT271 project</p>
            <div class="lang">
                <button type="button" onclick="">English</button>
                <button type="button" onclick="">العربية</button>
            </div>
        </div>
    </footer>
</body>
</html>