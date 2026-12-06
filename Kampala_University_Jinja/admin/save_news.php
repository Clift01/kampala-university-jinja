<?php 
require '../config.php';
admin();
if($_SERVER['REQUEST_METHOD']!=='POST')
    exit('Method not allowed');
csrf();
$s=db()->
prepare('INSERT INTO news(title,body,published,published_at) VALUES(?,?,?,NOW())');$s->
execute([trim($_POST['title']??''),trim($_POST['body']??''),isset($_POST['published'])?1:0]);audit('add_news',$_POST['title']??'');header('Location: dashboard.php');