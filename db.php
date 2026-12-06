<?php
    $con = mysqli_connect("localhost","root","","turath");

    // stop the page if the connection fails
    if (!$con){
        die("Connection failed: ". mysqli_connect_error());
    }

    