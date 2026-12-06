<?php 
require 'config.php';
$ok='';$err='';
$selectedProgramme=isset($_GET['programme'])&&is_string($_GET['programme'])?trim($_GET['programme']):'';
$requestedLevel=isset($_GET['level'])&&is_string($_GET['level'])?$_GET['level']:'';
$levels=['Certificate','Diploma','Undergraduate','Postgraduate','Short course'];
$selectedLevel=in_array($requestedLevel,$levels,true)?$requestedLevel:'Certificate';
if($_SERVER['REQUEST_METHOD']==='POST')
{
    csrf();
    if(!empty($_POST['website']))$ok='Thank you. Your enquiry has been received.';
    elseif(!limit('application',3,3600))$err='Too many submissions. Try later.';
    else{$n=trim($_POST['name']??'');
    $em=trim($_POST['email']??'');
    $ph=trim($_POST['phone']??'');
    $pr=trim($_POST['programme']??'');
    if(!$n||!filter_var($em,FILTER_VALIDATE_EMAIL)||!$ph||!$pr)$err='Complete all required fields using a valid email.';
    else{$s=db()->prepare('INSERT INTO applications(full_name,email,phone,programme,level,message,ip) VALUES(?,?,?,?,?,?,?)');$s->
    execute([$n,$em,$ph,$pr,$_POST['level']??'',trim($_POST['message']??''),$_SERVER['REMOTE_ADDR']??'']);
    $ok='Your enquiry was submitted. This is not an admission offer.';}}}head('Admissions','Admissions steps and online application enquiry for Kampala University Jinja Campus.');
    ?>
    <section class="subhero sliding-hero admissions-sliding-hero">
        <div class="sliding-hero-track" aria-hidden="true">
            <img src="lib2.jpeg" alt="">
            <img src="lib1.jpeg" alt="">
            <img src="lib.jpeg" alt="">
            <img src="lib2.jpeg" alt="">
            <img src="lib1.jpeg" alt="">
            <img src="lib.jpeg" alt="">
        </div>
        <div class="wrap">
            <label>JOIN OUR COMMUNITY</label>
            <h1>Admissions <i>information</i></h1>
            <p>Find out how to take the next step in your education.</p>
        </div>
    </section>
    <section class="section two">
        <div>
            <h2>How to apply</h2>
            <ol>
                <li>Explore programmes confirmed at your campus.</li>
                <li>Check official entry requirements and documents.</li>
                <li>Submit through the University's approved process.</li>
                <li>Follow up through official admissions contacts.</li>
            </ol>
            <div class="notice">Fees, deadlines, entry requirements and intake dates change. Publish only current, approved information.</div>
        </div>
        <div class="formbox">
            <h2>Admissions enquiry</h2>
            <p>This form records an enquiry; it is not a formal admission application or offer.</p>
            <?php if($ok): ?>
                <p class="success"><?= e($ok) ?></p>
            <?php endif; ?>
            <?php if($err): ?>
                <p class="error"><?= e($err) ?></p>
            <?php endif; ?>
            <form method="post">
                <input type="hidden" name="csrf" value="<?= e(token()) ?>">
                <div class="hp">
                    <input name="website" tabindex="-1">
                </div>
                <label>Full name *
                    <input name="name" required maxlength="150">
                </label>
                <label>Email *
                    <input type="email" name="email" required maxlength="190">
                </label>
                <label>Telephone *
                    <input name="phone" required maxlength="40">
                </label>
                <label>Programme of interest *
                    <input name="programme" required maxlength="190" value="<?=e($selectedProgramme)?>">
                </label>
                <label>Study level
                    <select name="level">
                        <?php foreach($levels as $level):?>
                            <option value="<?=e($level)?>" <?=$selectedLevel===$level?'selected':''?>><?=e($level)?></option>
                        <?php endforeach;?>
                    </select>
                </label>
                <label>Message
                    <textarea name="message" maxlength="2000"></textarea>
                </label>
                <button class="btn">Submit enquiry</button>
            </form>
        </div>
    </section>
    <?php foot(); ?>