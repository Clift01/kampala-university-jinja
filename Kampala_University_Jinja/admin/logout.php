<?php 
require '../config.php';
if($_SERVER['REQUEST_METHOD']!=='POST')
    exit('Method not allowed');
csrf();
if(!empty($_SESSION['admin']))
    audit('logout');$_SESSION=[];
session_destroy();
header('Location: login.php');