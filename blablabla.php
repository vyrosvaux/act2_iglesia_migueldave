<?php

//Vyros

/* 
Name: Miguel Dave R. Iglesia
Age: 18
Address: Calumpit Bulacan
Course: Bachelor of Science in Information Systems
School: Bulacan Polytechnic College
*/


$me = [
    "name" => "Miguel Dave R. Iglesia",
    "age" => 18,
    "address" => "Calumpit Bulacan",
    "hobbies" => "Sleeping",
    "course" => "Bachelor of Science in Information Systems",
    "school" => "Bulacan Polytechnic College",

];

echo "<h1>My Basic Information</h1>";
echo "<hr>";
echo "<p> <b><i>Name:</i></b> " . $me["name"] . "</p>";
echo "<p> <b><i>Age:</i></b> " . $me["age"] . "</p>";
echo "<p> <b><i>Address:</i></b> " . $me["address"] . "</p>";
echo "<p> <b><i>Hobbies:</i></b> " . $me["hobbies"] . "</p>";
echo "<p> <b><i>Course:</i></b> " . $me["course"] . "</p>";
echo "<p> <b><i>School:</i></b> " . $me["school"] . "</p>"; 
echo "<br>";
print "Hi! My name is " . $me["name"] . ", currently studying " . $me["course"] . " at " . $me["school"] . ".";

?>