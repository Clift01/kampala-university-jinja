<?php
 require '../config.php';if(!empty($_SESSION['admin']))
 {
    header('Location: dashboard.php');
    exit;
    }
    $err='';if($_SERVER['REQUEST_METHOD']==='POST')
    {
        csrf();if(!limit('adminlogin',5,900))
        $err='Too many attempts. Wait 15 minutes.';
        else{
            $s=db()->prepare('SELECT id,username,password_hash FROM admins WHERE username=?');$s->
            execute([trim($_POST['username']??'')]);$a=$s->
            fetch();if($a&&password_verify($_POST['password']??'',$a['password_hash'])){session_regenerate_id(true);$_SESSION['admin']=$a['id'];$_SESSION['admin_name']=$a['username'];audit('login');header('Location: dashboard.php');exit;}else $err='Invalid username or password.';}}head('Administrator Login','Secure administrator access.');?>
            <section class="section">
                <div class="formbox narrow">
                    <label>RESTRICTED ACCESS</label>
                    <h1>Administrator login</h1>
                    <?php if($err):?>
                        <p class="error"><?=e($err)?></p>
                        <?php 
                    endif;?>
                    <form method="post">
                        <input type="hidden" name="csrf" value="<?=e(token())?>">
                        <label>Username<input name="username" required autocomplete="username"></label>
                        <label>Password<input type="password" name="password" required autocomplete="current-password"></label>
                        <button class="btn">Sign in securely</button>
                    </form>
                    <p>For authorised staff only. Use HTTPS and MFA in production.</p>
                </div>
            </section>
            <?php foot();?>