<?php

if(isset($_POST['btn']))
{
    $name = $_POST['name'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $number = $_POST['number'];
    $message = $_POST['message'];

    $headers = "From: ".$name." <".$email.">" . "\r\n"; 
    $abc =  "Name : $name \n\n Address : $address  \n\n Mobile : $number \n\n Messgage : $message "; 
    $to ='info@jajbaworldschool.com';
    $sub ='From Feedback Page';
    
if(mail($to, $sub, $abc,  $headers ))
    {
        echo "<script>alert('You are Successfully Sent a Message we Will touch you Soon.!');</script>";
        echo "<script>location.replace('index.php');</script>";
    }
    else
    {
        echo "<script>alert('Sorry Not Successfully!');</script>";
        echo "<script>location.replace('feedback.php');</script>";
     
    } 

}


?>