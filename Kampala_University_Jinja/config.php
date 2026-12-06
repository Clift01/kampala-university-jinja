<?php
declare(strict_types=1);
define('BASE','/Kampala_University_Jinja'); define('DB_HOST','127.0.0.1'); define('DB_NAME','kampala_university'); define('DB_USER','root'); define('DB_PASS',''); define('APP_ENV','development');
date_default_timezone_set('Africa/Kampala');
if(session_status()!==PHP_SESSION_ACTIVE){ini_set('session.use_strict_mode','1');ini_set('session.cookie_httponly','1');ini_set('session.cookie_samesite','Lax');ini_set('session.cookie_secure',(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off')?'1':'0');session_start();}
header('X-Content-Type-Options: nosniff');header('X-Frame-Options: DENY');header('Referrer-Policy: strict-origin-when-cross-origin');header('Permissions-Policy: camera=(), microphone=(), geolocation=()');header("Content-Security-Policy: default-src 'self'; img-src 'self' https: data:; style-src 'self'; script-src 'self'; frame-ancestors 'none'; base-uri 'self'; form-action 'self'");
if(APP_ENV==='production'){ini_set('display_errors','0');ini_set('log_errors','1');}
function db():PDO{static $p=null;if(!$p){$p=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);}return $p;}
function e($s):string{return htmlspecialchars((string)$s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function token():string{if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf'];}
function csrf():void{if(!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')){http_response_code(403);exit('Session expired. Refresh and try again.');}}
function limit(string $k,int $n=5,int $seconds=900):bool{$now=time();$_SESSION['rl'][$k]=array_values(array_filter($_SESSION['rl'][$k]??[],fn($x)=>$x>$now-$seconds));if(count($_SESSION['rl'][$k])>=$n)return false;$_SESSION['rl'][$k][]=$now;return true;}
function admin():void{if(empty($_SESSION['admin'])){header('Location: '.BASE.'/admin/login.php');exit;}}
function audit(string $action,string $detail=''):void{if(!empty($_SESSION['admin'])){$s=db()->prepare('INSERT INTO audit_logs(admin_id,action,detail,ip) VALUES(?,?,?,?)');$s->execute([$_SESSION['admin'],$action,mb_substr($detail,0,400),$_SERVER['REMOTE_ADDR']??'']);}}
function head(string $title,string $desc='Kampala University Jinja Campus information and services.'):void{?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?=e($title)?> | Kampala University Jinja Campus</title>
    <meta name="description" content="<?=e($desc)?>">
    <meta name="robots" content="index,follow">
    <link rel="stylesheet" href="<?=BASE?>/style.css?v=<?=filemtime(__DIR__.'/style.css')?>">
</head>
<body>
    <div class="top">JINJA CAMPUS · UGANDA <span><a href="<?=BASE?>/admin/login.php">Staff Login</a>　<a href="<?=BASE?>/contact.php">Contact</a></span></div>
    <header>
        <a class="brand" href="<?=BASE?>/"><img src="<?=BASE?>/logo1.png" alt="Kampala University"></a>
        <button id="menu" aria-label="Toggle menu">☰</button>
        <nav id="nav">
            <a href="<?=BASE?>/">Home</a><a href="<?=BASE?>/about.php">About Us</a><a href="<?=BASE?>/academics.php">Academics</a>
            <a href="<?=BASE?>/admissions.php">Admissions</a><a href="<?=BASE?>/student-life.php">Student Life</a>
            <a href="<?=BASE?>/research.php">Research</a><a href="<?=BASE?>/news.php">News & Events</a>
            <a href="<?=BASE?>/contact.php">Contact</a><a class="apply" href="<?=BASE?>/admissions.php">Apply Now</a>
        </nav>
    </header>
    <main>
<?php }
function foot():void{?>
    </main>
    <footer>
        <div class="foot">
            <div><img class="footer-logo" src="<?=BASE?>/logo1.png" alt="Kampala University"><h3>KAMPALA UNIVERSITY · JINJA CAMPUS</h3><p>Learning, innovation and service. Replace all sample content with information approved by the University.</p></div>
            <div><h3>Explore</h3><a href="<?=BASE?>/about.php">About</a><a href="<?=BASE?>/academics.php">Academics</a><a href="<?=BASE?>/admissions.php">Admissions</a></div>
            <div><h3>Resources</h3><a href="<?=BASE?>/student-life.php">Student Life</a><a href="<?=BASE?>/research.php">Research</a><a href="<?=BASE?>/privacy.php">Privacy</a></div>
            <div><h3>Contact</h3><p>Telephone</p><a href="tel:0760847529">0760847529</a><p>Email</p><a href="mailto:info@ku.ac.ug">info@ku.ac.ug</a></div>
        </div>
        <p class="copy">© <?=date('Y')?> Kampala University Jinja Campus · Verify all details before launch.</p>
    </footer>
    <script src="<?=BASE?>/main.js?v=<?=filemtime(__DIR__.'/main.js')?>" defer></script>
</body>
</html>
<?php }
