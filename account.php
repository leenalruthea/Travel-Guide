<?php 


    session_start();

    // get the connection from db.php
    // stops the page if the file is missing
    require("db.php"); 

    // when the Log out button (POST form) is submitted, clear all session data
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
    $interests = $_POST["interests"] ?? [];

    $error ="";
    $success ="";
        // Run the validation only when the form was submitted
        if (isset($_POST['register'])){ 
            if( $username === "" ) {
                $error ="Name is required.";
            } 

            elseif (strlen($username) > 50) {
                $error = "Name must be 50 characters or less.";
            }
        
            elseif( $email === "" ) {
                $error ="Email is required.";
            }

            elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                $error = "Please enter a valid email address.";
            } 

            elseif( $password === "" ) {
                $error = "Password is required.";
            }

            elseif (strlen($password) < 8) {
                $error = "Password must be at least 8 characters.";
            }

            elseif( $confirmpassword === "" ) {
                $error ="Confirm password is required.";
            }

            elseif ( $password !== $confirmpassword ){
                $error = "Passwords do not match.";
            } 

            elseif (empty($interests)) {
                $error = "Please select at least one interest.";
            }

            else {
                // check if the email is already registered
                $checkSql = "SELECT email FROM users WHERE email = '$email' ";
                $checkResult = mysqli_query($con, $checkSql);
                if (mysqli_fetch_array($checkResult)) {
                    $error = "Email is already registered.";
                }

                else {
                    // use password_hash() to create a new password hash using a strong one-way hashing algorithm to enhance security 
                    // https://www.php.net/manual/en/function.password-hash.php
                    $hashPassword = password_hash($password, PASSWORD_DEFAULT); 
                    $interestsText = implode(", ", $interests); // to convert array into text 
                    
                    // add new user into users table in database
                    $sql = "INSERT INTO users (username, email, password, region, interests) 
                            VALUES ('$username', '$email', '$hashPassword', '$region', '$interestsText')";
                    $result = mysqli_query($con, $sql);
                    if ($result === true){
                        // All checks passed: store the user's data in the session 
                        $_SESSION['hasAccount'] = true;
                        $_SESSION['username'] = $username;
                        $_SESSION['email'] = $email;
                        $_SESSION['region'] = $region;
                        $_SESSION['interests'] = $interests;    
                        $success ="Your account was created successfully";
                    }
                    else { 
                        $error = "Could not create your account.";
                    }
                }
            }    
       }
    
    // login an existing user
    if (isset($_POST['login'])) {
        $loginSql = "SELECT * FROM users WHERE email ='$email'";
        $loginResult = mysqli_query($con, $loginSql);
        $row = mysqli_fetch_array($loginResult, MYSQLI_ASSOC);

        // password_verify() verifies that the given hash matches the given password.
        // https://www.php.net/manual/en/function.password-verify.php
        if ($row && password_verify($password, $row["password"])) {
            $_SESSION["hasAccount"] = true;
            $_SESSION["username"] = $row['username'];
            $_SESSION["email"] = $row["email"];
            $_SESSION["region"] = $row["region"];
            $_SESSION["interests"] = explode(", ", $row["interests"]);
        }
        else {
            $error = "Wrong email or password.";
        }
    }
        $displayName = $_SESSION['username'] ?? "Guest";
        $displayEmail = $_SESSION['email'] ?? "";
        $displayRegion = $_SESSION['region'] ?? ""; 
        $displayInterests = $_SESSION['interests'] ?? [];
        $tripRegion = $_SESSION['region'] ?? "Saudi Arabia";
        // Associative array for every region
        $regionArray = array("Riyadh" => "boulevard,diriyah","Makkah" =>"shafii,makkah", "Madinah" => "prophet,alula","Al-Qassim" =>"qassim,shnanah",
                            "Eastern Province" => "eastern", "Asir" =>"asir", "Tabuk" => "neom", "Hail" => "hail", "Jazan" => "jazan", "Najran" => "najran",
                            "Al Jouf" => "aljouf", "Al Bahah" => "albaha", "Northern Borders" => "northern" );
        if (isset($_SESSION["hasAccount"]) && isset($regionArray[$displayRegion])) {
            $exploreLink = "gallery.html?region=" . $regionArray[$displayRegion] ;
        }
        else {
            $exploreLink = "gallery.html" ;
        }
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
    <script src="js/main.js" defer></script>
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
            <a href="contact.php">Contact</a>
        </nav>
        <a href="account.php" class="navAccount accountActive" onclick="accountPopup(event)">
            <img src="images/account-icon.svg" alt="account icon" class="accountIcon">
            <span>Account</span>
        </a>
    </header>
    <section class="account">
        <?php if (!isset($_SESSION['hasAccount']) ) { ?>
        <dialog class="popup" id="signupPopup">
            <button type="button" onclick="closeDialog()" class="closePopup">×</button>
            <form action="account.php" method="post" id="registerForm" <?php if (isset($_POST['login'])) { echo 'style="display:none"'; } ?>>
                <h3 class="formLabel">Create your account</h3>
                <table>
                    <tr>
                        <!-- keep the name and email after an error -->
                        <td><label for="username">Name: </label></td>
                        <td><input type="text" id="username" name="username" required maxlength="50" placeholder="Your Name" value="<?php echo $username; ?>"></td>
                    </tr>
                    <tr>
                        <td><label for="email">Email: </label></td>
                        <td><input type="email" id="email" name="email" required maxlength="100" placeholder="example@example.com" value="<?php echo $email; ?>"></td>
                    </tr>
                    <tr>
                        <td><label for="password">Password: </label></td>
                        <td><input type="password" id="password" name="password" required minlength="8" placeholder="********"></td>
                    </tr>
                    <tr>
                        <td><label for="confirmpassword">Confirm password: </label></td>
                        <td><input type="password" id="confirmpassword" name="confirmpassword" required minlength="8" placeholder="********"> </td>
                    </tr>
                    <tr>
                        <td><label for="regionSelect">Home region: </label></td>
                        <td><select name="region" id="regionSelect">
                            <option value="Riyadh">Riyadh</option>
                            <option value="Makkah">Makkah</option>
                            <option value="Madinah">Madinah</option>
                            <option value="Al-Qassim">Al-Qassim</option>
                            <option value="Eastern Province">Eastern Province</option>
                            <option value="Asir">Asir</option>
                            <option value="Tabuk">Tabuk</option>
                            <option value="Hail">Hail</option>
                            <option value="Northern Borders">Northern Borders</option>
                            <option value="Jazan">Jazan</option>
                            <option value="Najran">Najran</option>
                            <option value="Al Bahah">Al Bahah</option>
                            <option value="Al Jouf">Al Jouf</option>
                        </select></td>
                    </tr>
                    <tr>
                        <td><label>Interests:</label></td>
                        <td>
                            <div class="interestGroup">
                                <label><input type="checkbox" name="interests[]" value="History"> History</label>
                                <label><input type="checkbox" name="interests[]" value="Nature"> Nature</label>
                                <label><input type="checkbox" name="interests[]" value="Food"> Food</label>
                                <label><input type="checkbox" name="interests[]" value="Adventure"> Adventure</label>
                                <label><input type="checkbox" name="interests[]" value="Art"> Art</label>
                                <label><input type="checkbox" name="interests[]" value="Culture"> Culture</label>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><input type="submit" value="Create account" name="register"></td>
                    </tr>
                </table> 
                <div class="switchForm">
                    <button type="button" onclick="showLogin()" id="loginButton">Already have an account? <span>Log in</span> </button>
                </div>
            </form>
            <form action="account.php" method="post" id="loginForm" <?php if (isset($_POST['login'])) { echo 'style="display:block"'; } ?>>
                <h3 class="formLabel">Log in to your account</h3>    
                <table>
                    <tr>
                        <!-- keep the email after an error -->
                        <td><label for="loginEmail">Enter your email: </label></td>
                        <td><input type="email" id="loginEmail" name="email" required placeholder="example@example.com"  value="<?php echo $email; ?>"></td>
                    </tr>
                    <tr>
                        <td><label for="loginPassword">Enter your password: </label></td>
                        <td><input type="password" id="loginPassword" name="password" required minlength="8" placeholder="********"></td>
                    </tr>
                    <tr>
                        <td><input type="submit" value="Log in" name="login"></td>
                    </tr>
                </table>
                <div class="switchForm">
                    <button type="button" onclick="showRegister()" id="registerButton">Don't have an account? <span>Sign up</span></button>
                </div>
            </form>
            <p class="formError"><?php echo  $error; ?></p>
        </dialog>
        <?php } ?>
       <div class="accountTop">
            <p class="t1">Your Personal Guide</p>
            <!-- show "Welcome back" only for logged in users -->
            <?php  if ($success != "") { ?>
            <h1 class="name">Welcome, <span id="name"><?php echo $displayName; ?></span></h1>
            <p class="success"><?php echo $success; ?></p>
            <?php }
            elseif (isset($_SESSION['hasAccount'])) { ?>
                <h1 class="name">Welcome back, <span id="name"><?php echo $displayName; ?></span></h1> 
            <?php  } 
            else { ?>
                <h1 class="name">Welcome, <span id="name"><?php echo $displayName; ?></span></h1> 
            <?php } ?>
       </div> 
        
       <div class="accountBottom">
            <div class="profileInfo">
                <p class="t1">Email: </p>
                <p id="userEmail"> <?php echo $displayEmail ?></p>
                <p class="t1">Home region: </p>
                <p id="userRegion"><?php echo $displayRegion ?></p>
                <p class="t1">Interests: </p>
                <p id="userInterests"><?php echo implode(", ", $displayInterests); ?></p>
                <?php if (isset($_SESSION['hasAccount']) ) { ?>
                <form action="account.php" method="post" class="logoutForm" >
                    <button type="submit" name="logout" class="logout"> Log out </button>
                </form>
                <?php } 
                else { ?>
                <div class="logoutForm">
                    <button type="button" onclick="signupPopup.showModal()" class="logout">Sign up / Log in</button>
                </div>
                <?php }?>
            </div>    
       </div>
        

       <div class="nextTrip">
            <h2 class="nextTripTitle">Planning a trip in <span id="region"><?php echo $tripRegion ?></span>?</h2>
            <a href="<?php echo $exploreLink; ?>" class="exploreBtn">Explore your region → </a> 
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
