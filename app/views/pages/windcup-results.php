<?php
$title = '風城盃歷年成績';
$description = '國立陽明交通大學羽球隊 · 交大羽球隊 · NYCU Badminton · 風城盃歷年成績';
?>
        <div class="container">
<?php foreach (data('windcup-results') as $division => $years): ?>
            <div class="table-wrap">
                <table class="table">
                    <caption><?= e($division) ?></caption>
                    <thead>
                        <tr><th>組別或年份</th><th>冠軍</th><th>亞軍</th><th>季軍</th><th>殿軍</th></tr>
                    </thead>
<?php foreach ($years as $year => $events): ?>
                    <tbody>
                        <tr><th colspan="5"><?= e((string) $year) ?></th></tr>
<?php foreach ($events as $event => $places): ?>
                        <tr><td><?= e($event) ?></td><?php foreach ($places as $place): ?><td><?= e($place) ?></td><?php endforeach; ?></tr>
<?php endforeach; ?>
                    </tbody>
<?php endforeach; ?>
                </table>
            </div>
<?php endforeach; ?>
        </div>
