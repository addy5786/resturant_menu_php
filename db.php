<?php 
$conn=new mysqli("localhost","root","","restaurant_db");
session_start();

if(!$conn){
    echo "not connected";
}