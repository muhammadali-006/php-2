<?php
// function bnaigey
function checkCotingAge(){
    $name = $_POST['full_name'];
    $birthYear = $_POST['birth_year'];

    $currentYear = 2026;
    $age = $currentYear - $birthYear;

    if ($age >= 18){
        // green access message
        echo"<h2 style='color:green;'>Verification Successful for $name</h2>";
    }else{
        //red alert message
        echo"<h2 style='color: red;'>Access-Denied: Under 18 for $name</h2>";

    }
}
    //function call
    checkCotingAge();
?>