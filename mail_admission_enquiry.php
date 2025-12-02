<?php
if(isset($_POST['btn']))
{
$name = $_POST['name'];
$email = $_POST['email'];
$class = $_POST['class'];
$number = $_POST['number'];
$location = $_POST['location'];

$headers = "From: ".$name." <".$email.">" . "\r\n";  
$abc =  "Name : $name \n\n Mobile : $number  \n\n Location : $location ";
$to ='info@jajbaworldschool.com';
$sub ='From Admission Enquiry Page';

if(mail($to, $sub, $abc,  $headers ))
{
    echo "<script>alert('You are Successfully Sent a Message we Will touch you Soon.!');</script>";
    echo "<script>location.replace('index.php');</script>";
}
else
{
    echo "<script>alert('Sorry Not Successfully!');</script>";
    echo "<script>location.replace('admission-enquiry.php');</script>";
 
} 
}



?>
