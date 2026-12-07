<?php /* Génère le graphique SVG des heures prévues par matière. */ ?>
<!-- Chaque barre représente la part du temps consacrée à une matière. -->
<svg id="study-chart" class="study-chart" viewBox="0 0 360 <?= max(80, count($chartTotals) * 43 + 10) ?>" role="img" aria-label="Pourcentage du temps de révision par matière">
    <?php $chartIndex = 0; $chartColors = ['#3678e5', '#8659d9', '#ec9c42', '#30a887', '#e16e89', '#45a7bf', '#8190a8']; ?>
    <!-- Chaque matière produit son libellé, son pourcentage et sa barre proportionnelle. -->
    <?php foreach ($chartTotals as $name => $distribution): $y = 30 + $chartIndex * 43; $color = $chartColors[$chartIndex % count($chartColors)]; ?>
        <text x="0" y="<?= $y ?>" class="chart-label"><?= e(mb_strlen($name) > 23 ? mb_substr($name, 0, 20) . '…' : $name) ?></text>
        <text x="350" y="<?= $y ?>" text-anchor="end" class="chart-percent"><?= e((string) $distribution['percentage']) ?>%</text>
        <rect x="0" y="<?= $y + 9 ?>" width="350" height="12" rx="6" class="chart-track"></rect>
        <rect x="0" y="<?= $y + 9 ?>" width="<?= 350 * $distribution['percentage'] / 100 ?>" height="12" rx="6" fill="<?= e($color) ?>"></rect>
    <?php $chartIndex++; endforeach; ?>
</svg>
<ul id="chart-legend" class="chart-legend">
    <!-- La légende reprend les couleurs et les heures du graphique ci-dessus. -->
    <?php $chartIndex = 0; foreach ($chartTotals as $name => $distribution): ?>
        <li><span class="legend-dot" style="background-color:<?= e($chartColors[$chartIndex % count($chartColors)]) ?>"></span><span><?= e($name) ?> · <?= e((string) $distribution['hours']) ?> h</span></li>
    <?php $chartIndex++; endforeach; ?>
</ul>
