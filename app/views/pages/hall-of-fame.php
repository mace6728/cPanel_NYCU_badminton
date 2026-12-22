<?php
$title = '名人堂';
$people = data('hall-of-fame');
?>
        <div class="container">
<?php foreach ($people as $i => $p): ?>
<?php if ($i > 0): ?>
            <hr>
<?php endif; ?>
            <section class="grid-2">
                <img src="<?= e(asset('img/extraordinary/' . $p['photo'])) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
                <div class="tabs">
                    <div class="tab-list" role="tablist">
                        <button type="button" role="tab" data-tab="fame-<?= $i ?>-0">介紹</button>
<?php foreach (array_keys($p['tabs']) as $t => $label): ?>
                        <button type="button" role="tab" data-tab="fame-<?= $i ?>-<?= $t + 1 ?>"><?= e($label) ?></button>
<?php endforeach; ?>
                    </div>
                    <div class="tab-panel prose" id="fame-<?= $i ?>-0" role="tabpanel">
                        <h2 class="section-title"><?= e($p['name']) ?></h2>
                        <p class="muted"><?= e($p['summary']) ?></p>
<?php if (isset($p['highlight'])): ?>
                        <p><strong><?= e($p['highlight']) ?></strong></p>
<?php endif; ?>
                        <p><?= e($p['quote']) ?></p>
                    </div>
<?php foreach (array_values($p['tabs']) as $t => $lines): ?>
                    <div class="tab-panel prose" id="fame-<?= $i ?>-<?= $t + 1 ?>" role="tabpanel">
                        <ul>
<?php foreach ($lines as $line): ?>
                            <li><?= e($line) ?></li>
<?php endforeach; ?>
                        </ul>
                    </div>
<?php endforeach; ?>
                </div>
            </section>
<?php endforeach; ?>
        </div>
