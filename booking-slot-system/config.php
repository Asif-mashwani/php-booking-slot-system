<?php
$conn = mysqli_connect("localhost","root","","clinic");
if(!$conn){
  die("DB Connection Failed");
}
session_start();
?>
