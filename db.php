<?php
    $con = mysqli_connect("localhost","root","","turath");

    
    if (!$con){
        die("Connection failed: ". mysqli_connect_error());
    }

    