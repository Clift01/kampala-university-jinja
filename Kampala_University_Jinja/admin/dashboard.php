<?php 
require '../config.php';admin();head('Admin Dashboard','Website administration dashboard.');?>
<section class="section">
    <div class="wrap">
        <div class="adminhead">
            <div>
                <label>WEBSITE MANAGEMENT</label>
                    <h1>Welcome, <?=e($_SESSION['admin_name'])?></h1>
            </div>
            <form method="post" action="logout.php">
                <input type="hidden" name="csrf" value="<?=e(token())?>">
                <button class="btn">Log out</button>
            </form>
        </div>
        <div class="cards"><?php foreach(['programmes'=>'Programmes','news'=>'News posts','applications'=>'Applications','enquiries'=>'Enquiries'] as $t=>$label):$c=(int)db()->query("SELECT COUNT(*) FROM `$t`")->fetchColumn();?>
        <article>
            <label><?=e($label)?></label>
            <h2><?=$c?></h2>
        </article><?php endforeach;?>
    </div>
    <div class="cards adminforms">
        <article>
            <h2>Add programme</h2>
            <form method="post" action="save_programme.php">
                <input type="hidden" name="csrf" value="<?=e(token())?>">
                <label>Title<input name="title" required></label>
                <label>Award / level<input name="award" required></label>
                <label>Duration<input name="duration"></label>
                <label>Description<textarea name="description" required></textarea></label>
                <label><input type="checkbox" name="published" value="1"> Publish</label>
                <button class="btn">Save programme</button>
            </form>
        </article>
        <article><h2>Publish news</h2>
        <form method="post" action="save_news.php">
            <input type="hidden" name="csrf" value="<?=e(token())?>">
            <label>Title<input name="title" required></label>
            <label>Content<textarea name="body" required></textarea></label>
            <label><input type="checkbox" name="published" value="1"> Publish</label>
            <button class="btn">Save news</button>
        </form>
    </article>
</div>
<article>
    <h2>Recent applications</h2>
    <div class="scroll">
        <table><tr><th>Name</th><th>Email</th><th>Programme</th><th>Date</th></tr>
        <?php 
        foreach(db()->
        query('SELECT full_name,email,programme,created_at FROM applications ORDER BY id DESC LIMIT 20') as $a):?><tr><td><?=e($a['full_name'])?></td><td><?=e($a['email'])?></td><td><?=e($a['programme'])?></td><td><?=e($a['created_at'])?></td></tr><?php endforeach;?></table>
    </div>
</article>
<article><h2>Recent enquiries</h2>
    <div class="scroll">
        <table><tr><th>Name</th><th>Email</th><th>Subject</th><th>Date</th></tr>
            <?php 
            foreach(db()->
            query('SELECT name,email,subject,created_at FROM enquiries ORDER BY id DESC LIMIT 20') as $a):?><tr><td><?=e($a['name'])?></td><td><?=e($a['email'])?></td><td><?=e($a['subject'])?></td><td><?=e($a['created_at'])?></td></tr><?php endforeach;?>
        </table>
    </div>
</article>
</div>
</section>
<?php foot();?>