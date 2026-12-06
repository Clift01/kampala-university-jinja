<?php
require 'config.php';head('About Us','Learn about Kampala University Jinja Campus, its mission, values and student experience.');?>
<section class="subhero about-hero">
    <div class="wrap"><label>WHO WE ARE</label>
        <h1>About <i>Kampala University</i></h1>
        <p> Learning, leadership and service.</p>
    </div>
</section>
<section class="section content">
    <h2>Our campus</h2>
    <p>Kampala University Jinja Campus is located in Jinja, eastern Uganda, near the source of the River Nile. As part of Kampala University, the campus provides learning opportunities in science, technology and business.</p>
    <p><b>Our history:</b> Established in 1999, Jinja Campus has grown as part of the University’s presence in eastern Uganda.</p>
    <p><b>Learning and student life:</b> Students have access to lecture halls, science and computer laboratories, a library, ICT facilities and workshops. Campus services and activities support students’ learning and wellbeing.</p>
    <p><b>Our role:</b> Jinja Campus contributes to the University’s work in education, research and community engagement, serving students and communities in the region.</p>

    <h2>Vision</h2>
    <p>A centre of excellence in science, technology and business for national development.</p>
    <h2>Mission</h2>
    <p>To educate, innovate and empower through science, technology and business.</p>

    <h2>Our values</h2>
    <div class="cards">
        <article>
            <h3>Academic excellence</h3>
            <p>We value high-quality teaching, learning and scholarship.</p>
        </article>
        <article>
            <h3>Integrity</h3>
            <p>We act with transparency, responsibility and respect.</p>
        </article>
        <article>
            <h3>Innovation</h3>
            <p>We encourage creativity, research and practical problem-solving.</p>
        </article>
    </div>

    <h2>Leadership &amp; governance</h2>
    <p>Campus leadership supports academic activities, administration and student services in line with Kampala University’s policies and priorities.</p>
    <div class="leader-profile-list">
        <article class="leader-profile-card">
            <img src="<?=BASE?>/chancellor.jpeg?v=<?=filemtime(__DIR__.'/chancellor.jpeg')?>" alt="Chancellor Prof Mondo Kagonyera">
            <div>
                <p>Chancellor</p>
                <h3>Prof Mondo Kagonyera</h3>
            </div>
        </article>
        <article class="leader-profile-card">
            <img src="<?=BASE?>/vc.jpg?v=<?=filemtime(__DIR__.'/vc.jpg')?>" alt="Vice Chancellor Badru Dungu Kateregga">
            <div>
                <p>Vice Chancellor</p>
                <h3>Badru Dungu Kateregga</h3>
            </div>
        </article>
    </div>
</section>

<?php foot();?>