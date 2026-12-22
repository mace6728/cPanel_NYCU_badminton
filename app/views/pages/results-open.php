<?php
$title = '公開組比賽戰績';
$hero = ['image' => 'img/competiotion_bg.jpg'];
$results = data('results-open');
$groups = ['男生組' => $results['men'], '女生組' => $results['women']];
?>
        <div class="container">
            <h2 class="section-title">團體賽</h2>
            <div class="grid" style="--min: 300px">
<?php foreach ($results['teams'] as $team): ?>
                <div class="card result-card <?= e($team['gender']) ?>">
                    <h3 class="result-title"><?= e($team['title']) ?></h3>
                    <details class="collapsible">
                        <summary>完整參賽名單<span class="chevron"></span></summary>
                        <div class="roster">
<?php foreach ($team['roster'] as $line): ?>
                            <p><?= e($line) ?></p>
<?php endforeach; ?>
                        </div>
                    </details>
                </div>
<?php endforeach; ?>
            </div>

<?php foreach ($groups as $heading => $people): ?>
            <h2 class="section-title"><?= e($heading) ?></h2>
            <div class="grid" style="--min: 260px">
<?php foreach ($people as $person): ?>
                <div class="card person result-card">
                    <img src="<?= e(asset($person['photo'])) ?>" alt="<?= e($person['name']) ?>" loading="lazy">
                    <div class="card-body">
                        <p class="name"><?= e($person['name']) ?></p>
                        <p class="muted"><?= e($person['year'] . ' ' . $person['department']) ?></p>
                    </div>
<?php if ($person['awards']): ?>
                    <details class="collapsible">
                        <summary>完整獎項<span class="chevron"></span></summary>
                        <div class="roster">
<?php foreach ($person['awards'] as $award): ?>
                            <p><?= e($award) ?></p>
<?php endforeach; ?>
                        </div>
                    </details>
<?php endif; ?>
                </div>
<?php endforeach; ?>
            </div>
<?php endforeach; ?>
        </div>
