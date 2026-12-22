<?php
$title = '一般組比賽戰績';
$hero = ['image' => 'img/competiotion_bg.jpg'];
?>
        <div class="container">
            <h2 class="section-title">大專盃/大運會/全大運戰績</h2>
            <div class="grid-2">
<?php foreach (data('results-general') as $result): ?>
                <div class="card result-card <?= e($result['gender']) ?>">
                    <h3 class="result-title"><?= e($result['title']) ?></h3>
                    <details class="collapsible">
                        <summary>完整參賽名單<span class="chevron"></span></summary>
                        <div class="roster">
<?php foreach ($result['roster'] as $line): ?>
                            <p><?= e($line) ?></p>
<?php endforeach; ?>
                        </div>
                    </details>
                </div>
<?php endforeach; ?>
            </div>
        </div>
