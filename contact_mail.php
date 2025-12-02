<?php
$name = $_POST['name'];
$email = $_POST['email'];
$phone_number = $_POST['phone_number'];
$msg_subject = $_POST['msg_subject'];
$message = $_POST['message'];

$headers = "From: ".$name." <".$email.">" . "\r\n"; 

$abc =  "Name : $name \n\n Mobile : $phone_number  \n\n Messgage : $message "; 
$to ='info@jajbaworldschool.com';
$sub ='From Contact Us Page';

if(mail($to, $sub, $abc,  $headers ))  
{
echo "success";
}
else
{

echo 'Not Send';
} 
?>

