<?php
$title = '隊長介紹';
$hero = ['image' => 'img/players.jpg'];
$teams = data('captains');
?>
        <div class="container tabs">
            <h2 class="section-title center">歷年隊長</h2>
            <div class="tab-list" role="tablist">
<?php foreach ($teams as $key => $team): ?>
                <button type="button" role="tab" data-tab="captains-<?= e($key) ?>"><?= e($team['label']) ?></button>
<?php endforeach; ?>
            </div>
<?php foreach ($teams as $key => $team): ?>
            <section class="tab-panel" id="captains-<?= e($key) ?>" role="tabpanel">
                <div class="grid" style="--min: 220px">
<?php foreach ($team['people'] as $p): ?>
                    <div class="card person">
                        <img src="<?= e(asset($team['folder'] . '/' . ($p['photo'] ?? 'people.png'))) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
                        <div class="card-body">
                            <p><?= e($p['year']) ?>學年度</p>
                            <p><?= e($p['dept']) ?></p>
                            <p class="name"><?= e($p['name']) ?></p>
                        </div>
                    </div>
<?php endforeach; ?>
                </div>
            </section>
<?php endforeach; ?>
        </div>
