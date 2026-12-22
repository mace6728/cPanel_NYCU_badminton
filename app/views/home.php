<?php
$title = '國立陽明交通大學羽球隊 NYCU Badminton';
$description = '國立陽明交通大學羽球隊（交大羽球隊）官方網站 · NYCU Badminton · 最新消息';
$hero = ['heading' => '陽明交通大學羽球隊', 'tall' => true];
$latest = article_service()->list(limit: 5);
?>
        <div class="container home-grid">
            <section>
                <h2 class="bell-title"><span class="bell">🔔</span> 徵求校友會會員消息</h2>
                <a href="/alumni">點選瀏覽細節</a>

                <div class="news-list">
<?php foreach ($latest as $row) {
    partial('news_item', ['row' => $row]);
} ?>
                </div>
                <div class="pager"><a class="button" href="/news">更多消息 →</a></div>
            </section>

            <aside class="side-box">
                <img src="<?= e(asset('img/nctu.png')) ?>" alt="">
                <p><a href="/gallery">活動照片</a> · <a href="/results/open">比賽戰績</a> · <a href="/contact">聯絡我們</a></p>
            </aside>
        </div>
