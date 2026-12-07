<?php
use Omega\Core\Security;
use Omega\GameServer\Drivers\MuEmu097kKayito\CharacterClass;

$e = [Security::class, 'e'];
$news = $news ?? [];
$topReset = $topReset ?? [];
$topGuilds = $topGuilds ?? [];
$nameRenderer = $nameRenderer ?? null;
$online = $stats['online'] ?? null;
$heroMedia = $heroMedia ?? [];
$hasHeroMedia = !empty($heroMedia['enabled']) && !empty($heroMedia['url']);
?>
<section class="skynet-hero<?= $hasHeroMedia ? ' has-media' : '' ?>"
    <?php if ($hasHeroMedia): ?>style="--skynet-hero-height:<?= (int)$heroMedia['height'] ?>px"<?php endif; ?>>
    <?php if ($hasHeroMedia): ?>
        <?php require __DIR__.'/hero_media.php'; ?>
    <?php endif; ?>
    <div class="container skynet-hero-inner">
        <p class="eyebrow">MU Online clásico · <?= $e($serverVersion) ?></p>
        <h1><?= $e($appName) ?></h1>
        <p class="skynet-hero-tagline">Tu historia empieza en Lorencia.</p>
        <p class="skynet-hero-copy">Reúne a tu clan, domina los eventos y escala el ranking de resets.</p>
        <div class="skynet-actions">
            <a class="btn btn-primary" href="/downloads">Descargar cliente</a>
            <a class="btn btn-ghost" href="<?= empty($loggedAccount) ? '/register' : '/account' ?>">
                <?= empty($loggedAccount) ? 'Crear cuenta' : 'Mi cuenta' ?>
            </a>
        </div>
    </div>
</section>

<div class="skynet-status">
    <div class="container skynet-status-inner">
        <a href="/online" class="skynet-population<?= $online === null ? ' is-unavailable' : '' ?>">
            <?= $online === null ? 'Conectados: dato no disponible' : number_format((int)$online).' jugadores conectados' ?>
        </a>
        <?php if (($expRate ?? '') !== ''): ?><span>EXP <strong><?= $e($expRate) ?></strong></span><?php endif; ?>
        <?php if (($dropRate ?? '') !== ''): ?><span>Drop <strong><?= $e($dropRate) ?></strong></span><?php endif; ?>
        <a class="skynet-status-info" href="/info">Información del servidor</a>
    </div>
</div>

<section class="section skynet-section">
    <div class="container">
        <div class="section-heading">
            <h2>Competencia</h2>
            <a href="/rankings">Ver rankings</a>
        </div>
        <div class="ranking-columns skynet-rankings">
            <article class="ranking-card">
                <div class="ranking-card-head"><h3>Top resets</h3><a href="/rankings?type=reset">Tabla completa</a></div>
                <?php if (!$topReset): ?><p class="skynet-empty">Todavía no hay posiciones disponibles.</p><?php endif; ?>
                <?php foreach ($topReset as $i=>$char): ?>
                    <a class="rank-row" href="/character/<?= rawurlencode((string)$char['Name']) ?>">
                        <span class="rank-pos"><?= $i+1 ?></span>
                        <span class="rank-name"><?= $nameRenderer
                            ? $nameRenderer->render((string)$char['Name'], ['area'=>'home-ranking','class'=>(int)$char['Class']])
                            : $e($char['Name']) ?>
                            <small><?= $e(CharacterClass::name((int)$char['Class'])) ?></small>
                        </span>
                        <strong><?= number_format((int)$char['ResetCount']) ?> <small>resets</small></strong>
                    </a>
                <?php endforeach; ?>
            </article>
            <article class="ranking-card">
                <div class="ranking-card-head"><h3>Top clanes</h3><a href="/rankings?type=guilds&amp;sort=score">Tabla completa</a></div>
                <?php if (!$topGuilds): ?><p class="skynet-empty">Todavía no hay clanes en el ranking.</p><?php endif; ?>
                <?php foreach ($topGuilds as $i=>$guild): ?>
                    <a class="rank-row" href="/rankings?type=guilds&amp;sort=score&amp;q=<?= rawurlencode((string)$guild['G_Name']) ?>">
                        <span class="rank-pos"><?= $i+1 ?></span>
                        <span class="rank-name"><?= $e($guild['G_Name']) ?><small>Líder: <?= $e($guild['G_Master']) ?></small></span>
                        <strong><?= number_format((int)$guild['G_Score']) ?> <small>pts</small></strong>
                    </a>
                <?php endforeach; ?>
            </article>
        </div>
    </div>
</section>

<section class="section skynet-section skynet-updates">
    <div class="container">
        <div class="section-heading">
            <h2>Novedades</h2>
            <a href="/news">Ver noticias</a>
        </div>
        <?php if (!$news): ?>
            <p class="skynet-empty">Todavía no hay noticias publicadas.</p>
        <?php else: ?>
            <div class="skynet-news">
                <?php foreach ($news as $n): ?>
                    <?php
                    $date = strtotime((string)($n['published_at'] ?: $n['created_at']));
                    $summary = $n['summary'] ?: mb_strimwidth(trim(strip_tags((string)$n['content'])), 0, 150, '…');
                    ?>
                    <article class="skynet-news-card<?= !empty($n['featured']) ? ' is-featured' : '' ?>">
                        <div class="skynet-news-meta">
                            <span><?= $e($n['category'] ?: 'Noticia') ?></span>
                            <?php if ($date !== false): ?><time datetime="<?= date('Y-m-d', $date) ?>"><?= date('d/m/Y', $date) ?></time><?php endif; ?>
                        </div>
                        <h3><a href="/news/<?= rawurlencode((string)$n['slug']) ?>"><?= $e($n['title']) ?></a></h3>
                        <?php if ($summary !== ''): ?><p><?= $e($summary) ?></p><?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <div class="skynet-resource-links">
            <a href="/guides">Guías para empezar</a>
            <a href="/changelog">Historial de cambios</a>
        </div>
    </div>
</section>
