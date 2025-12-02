<?php
if(isset($_POST['btn']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $class = $_POST['class'];
    $location = $_POST['location'];
    $message = $_POST['message'];

    $headers = "From: ".$name." <".$email.">" . "\r\n";  
	$abc =  "Name : $name \n\n Location : $location  \n\n Messgage : $message "; 
    $to ='info@jajbaworldschool.com';
    $sub ='From Registration Page';
    
if(mail($to, $sub, $abc,  $headers ))
     {
        echo "<script>alert('You are Successfully Sent a Message we Will touch you Soon.!');</script>";
        echo "<script>location.replace('index.php');</script>";
     }
 else
    {
        echo "<script>alert('Sorry Not Successfully!');</script>";
        echo "<script>location.replace('index.php');</script>";
     
    } 
}


?>