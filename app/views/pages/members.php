<?php
$title = '球員介紹';
$hero = ['image' => 'img/players.jpg'];
$roster = data('members');
$teams = ['male' => '男生組', 'female' => '女生組'];
?>
        <div class="container grid-2">
<?php foreach ($teams as $key => $label): ?>
            <div class="table-wrap">
                <table class="table <?= $key ?>">
                    <caption class="center"><?= e($label) ?></caption>
                    <thead>
                        <tr><th>級數</th><th>姓名</th><th>系所</th></tr>
                    </thead>
                    <tbody>
<?php foreach ($roster[$key] as $row): ?>
                        <tr<?= !empty($row[3]) ? ' class="is-captain"' : '' ?>><td><?= e($row[0]) ?></td><td><?= e($row[1]) ?></td><td><?= e($row[2]) ?></td></tr>
<?php endforeach; ?>
                    </tbody>
                </table>
            </div>
<?php endforeach; ?>
        </div>
