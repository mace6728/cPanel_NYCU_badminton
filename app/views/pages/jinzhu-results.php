<?php
$title = '勁竹盃歷年成績';
$description = '國立陽明交通大學羽球隊 · 交大羽球隊 · NYCU Badminton · 勁竹盃歷年成績';
?>
        <div class="container">
<?php foreach (data('jinzhu-results') as $division): ?>
            <div class="table-wrap">
                <table class="table <?= e($division['class']) ?>">
                    <caption><?= e($division['title']) ?></caption>
                    <thead>
                        <tr><th>屆數</th><th>年份</th><th>冠軍</th><th>亞軍</th><th>季軍</th><th>殿軍</th></tr>
                    </thead>
                    <tbody>
<?php foreach ($division['rows'] as $row): ?>
                        <tr><?php foreach ($row as $cell): ?><td><?= e((string) $cell) ?></td><?php endforeach; ?></tr>
<?php endforeach; ?>
                    </tbody>
                </table>
            </div>
<?php endforeach; ?>
        </div>
