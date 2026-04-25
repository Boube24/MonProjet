<?php
$servername="localhost";
$username="root";
$password="";
$dbname="stage";


$conn= mysqli_connect($servername,$username,$password,$dbname);
if(!$conn){
  die("error ".mysqli_connect_error($conn));
    echo"connect";
}
// $sql="CREATE DATABASE IF NOT EXISTS stage";
$sql="CREATE TABLE  IF NOT EXISTS stageur(id INT AUTO_INCREMENT PRIMARY KEY,task varchar(255) NOT NULL,completed boolean default 0)";
// $sql="CREATE TABLE IF NOT EXISTS utilisateur (
//     id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
//     nom VARCHAR(100) NOT NULL,
//     email VARCHAR(150) NOT NULL UNIQUE,
//     mot_de_passe VARCHAR(255) NOT NULL,
//     completed BOOLEAN DEFAULT 0
// )";
if(mysqli_query($conn,$sql)){ 
  //  echo "table cree";
  
  }

else{
  echo "error".mysqli_error($conn);
}


?>