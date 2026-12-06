<?php 
require '../config.php';
admin();
if($_SERVER['REQUEST_METHOD']!=='POST')
    exit('Method not allowed');
csrf();$s=db()->
prepare('INSERT INTO programmes(title,award,duration,description,published) VALUES(?,?,?,?,?)');$s->
execute([trim($_POST['title']??''),trim($_POST['award']??''),trim($_POST['duration']??''),trim($_POST['description']??''),isset($_POST['published'])?1:0]);
audit('add_programme',$_POST['title']??'');
header('Location: dashboard.php');