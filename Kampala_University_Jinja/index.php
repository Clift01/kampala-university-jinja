<?php 
require 'config.php';
head('Home','Kampala University Jinja Campus: admissions, programmes, student services and campus news.');
?>
<section class="hero">
    <div class="hero-slides" aria-hidden="true">
        <img class="hero-slide is-active" src="<?=BASE?>/assets/bus.jpeg" alt="">
        <img class="hero-slide" src="<?=BASE?>/assets/com.jpeg" alt="">
        <img class="hero-slide" src="<?=BASE?>/assets/front.jpeg" alt="">
    </div>
    <div class="wrap">
        <label>KAMPALA UNIVERSITY · JINJA CAMPUS</label>
        <h1>Discover your potential.<br>
        <i>Shape your future.</i>
    </h1><p>A place to learn, grow, innovate and prepare for meaningful contribution to society.</p>
    <a class="btn" href="<?=BASE?>/admissions.php">Explore Admissions</a> 
    <a class="btn outline" href="<?=BASE?>/academics.php">Explore Programmes</a>
</div>
</section>
<section class="quick">
    <a href="<?=BASE?>/academics.php"><b>01</b><strong>Study Programmes</strong>
    <span>Explore academic pathways →</span>
</a>
<a href="<?=BASE?>/admissions.php"><b>02</b><strong>Apply to KU</strong>
<span>Admission information →</span></a>
<a href="<?=BASE?>/student-life.php"><b>03</b><strong>Student Experience</strong>
<span>Life on campus →</span></a>
<a href="<?=BASE?>/contact.php"><b>04</b><strong>Get in Touch</strong>
<span>Ask a question →</span></a>
</section>
<section class="section two">
    <div>
        <label>WELCOME TO KAMPALA UNIVERSITY</label>
        <h2>Education that opens <i>possibilities.</i></h2>
        <p>A leading public university in Jinja City, Uganda, offering quality education, research and innovation for societal transformation at the valley of the river Nile.</p>
        <a href="<?=BASE?>/about.php">Discover the campus →</a>
    </div>
    <div class="photo campus-gallery" aria-hidden="true">
        <img class="campus-gallery-slide is-active" src="<?=BASE?>/nile.jpeg" alt="">
        <img class="campus-gallery-slide" src="<?=BASE?>/block.jpg" alt="">
    </div>
</section>
<section class="section soft">
    <label>ACADEMIC OPPORTUNITIES</label>
    <h2>Find a programme that <i>moves you forward.</i></h2>
    <p>At Jinja Campus, we offer practical, industry-relevant programmes in science, technology, and business. Our students learn through hands-on laboratory work, internships, research projects, and entrepreneurship support, gaining the skills employers look for and the confidence to create their own opportunities. Explore our programmes, scholarships, and support services to find the path that fits your goals..</p>
    <div class="cards">
        <?php $r=[];
        try{
            $r=db()->
        query('SELECT title,award,description FROM programmes WHERE published=1 ORDER BY title LIMIT 3')->fetchAll();
        }
        catch(Throwable $e){

        } 
        if(!$r)$r=[['title'=>
        'Undergraduate Programmes','award'=>'Degree pathways','description'=>'Add approved undergraduate programme details.'],
        ['title'=>'Diploma Programmes','award'=>'Practical learning','description'=>'Add approved diploma programme details.'],
        ['title'=>'Certificate & Short Courses','award'=>'Skills development','description'=>'Add approved certificate and short-course details.']];
        foreach($r as $p):
        ?>
        <article class="programme-card">
                <label><?=e($p['award'])?></label>
                <h3><?=e($p['title'])?></h3>
                <p><?=e($p['description'])?></p>
            <a href="<?=BASE?>/academics.php">Learn more →</a>
        </article>
        <?php endforeach;?>
    </div>
</section>
<section class="section two">
    <div class="photo chapter-carousel" aria-hidden="true">
        <div class="chapter-carousel-track">
            <img class="chapter-carousel-image" src="<?=BASE?>/assets/com.jpeg" alt="">
            <img class="chapter-carousel-image chapter-carousel-logo" src="<?=BASE?>/assets/logo.png" alt="">
            <img class="chapter-carousel-image chapter-carousel-logo" src="<?=BASE?>/assets/logo1.png" alt="">
        </div>
    </div>
    <div>
        <h2>Student Success</h2>
        <p>Take the next step <i>with confidence.</i></p>
        <p>At Jinja Campus, your success is our priority. From your first day to graduation and beyond, we provide the guidance, resources, and community you need to learn well, stay well, and move confidently into your career.</p>

    </div>
</section>
<section class="cta">
    <h2>Ready to take your next step?</h2>
    <p>Explore admissions or contact the campus for verified information.</p>
    <a class="btn light" href="<?=BASE?>/admissions.php">Admissions information</a>
</section>
<?php foot();?>
