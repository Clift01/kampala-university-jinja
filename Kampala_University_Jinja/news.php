<?php
require 'config.php';
head('News & Events','Latest approved news, announcements and events from Kampala University Jinja Campus.');

$news = [];
try {
    $news = db()->query('SELECT title,body,published_at FROM news WHERE published=1 ORDER BY published_at DESC LIMIT 30')->fetchAll();
} catch (Throwable $e) {
    error_log('Unable to load published news: '.$e->getMessage());
}
?>
<section class="subhero news-hero">
    <div class="news-hero-slides" aria-hidden="true">
        <img class="news-hero-slide is-active" src="<?=BASE?>/ball.jpeg" alt="">
        <img class="news-hero-slide" src="<?=BASE?>/men.jpeg" alt="">
        <img class="news-hero-slide" src="<?=BASE?>/galla.jpeg" alt="">
    </div>
    <div class="wrap">
        <label>CAMPUS UPDATES</label>
        <h1>News & <i>events</i></h1>
        <p>Announcements, campus stories and upcoming activities.</p>
    </div>
</section>
<section class="section">
    <div class="cards">
        <?php if ($news): ?>
            <?php foreach ($news as $item): ?>
                <article>
                    <label><?=e(date('d M Y',strtotime($item['published_at'])))?></label>
                    <h3><?=e($item['title'])?></h3>
                    <p><?=e(mb_strimwidth(strip_tags($item['body']),0,240,'…'))?></p>
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <article>
                <h3>University announcements</h3>
                <p>Approved announcements will appear here.</p>
            </article>
        <?php endif; ?>

        <article class="academic-calendar-card">
            <h3>Academic calendar</h3>
            <div class="calendar-widget" data-calendar>
                <div class="calendar-header">
                    <button class="calendar-nav" type="button" data-calendar-prev aria-label="Previous month">&lsaquo;</button>
                    <h4 data-calendar-month aria-live="polite"></h4>
                    <button class="calendar-nav" type="button" data-calendar-next aria-label="Next month">&rsaquo;</button>
                </div>
                <div class="calendar-grid calendar-weekdays" aria-hidden="true">
                    <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span>
                </div>
                <div class="calendar-grid calendar-days" data-calendar-days aria-label="Calendar dates"></div>
            </div>
            
        </article>

        <article class="campus-events-card">
            <div class="campus-event-gallery" aria-hidden="true">
                <img class="campus-event-slide is-active" src="<?=BASE?>/ball.jpeg" alt="">
                <img class="campus-event-slide" src="<?=BASE?>/galla.jpeg" alt="">
                <img class="campus-event-slide" src="<?=BASE?>/men.jpeg" alt="">
                <img class="campus-event-slide" src="<?=BASE?>/music.jpeg" alt="">
                <img class="campus-event-slide" src="<?=BASE?>/grad.jpeg" alt="">
            </div>
            <h3>Campus events</h3>
            <p>Campus activities, sports and celebrations.</p>
        </article>
    </div>
</section>
<?php foot(); ?>
