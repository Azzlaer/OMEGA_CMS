<?php
use Omega\Core\Security;

$e = [Security::class, 'e'];
$downloads = $downloads ?? [];
$clientKey = null;
foreach ($downloads as $key=>$download) {
    $category = mb_strtolower(trim((string)($download['category'] ?? '')));
    if (in_array($category, ['cliente','cliente completo','client','full client'], true)) {
        $clientKey = $key;
        break;
    }
}
$client = $clientKey === null ? null : $downloads[$clientKey];
if ($clientKey !== null) {
    unset($downloads[$clientKey]);
}
?>
<section class="page-hero skynet-download-hero">
    <div class="container">
        <p class="eyebrow"><?= $e($appName) ?> · <?= $e($serverVersion) ?></p>
        <h1>Descargas</h1>
        <p>Cliente, parches y herramientas oficiales del servidor.</p>
    </div>
</section>

<section class="section skynet-section skynet-downloads">
    <div class="container">
        <?php if ($client): ?>
            <div class="skynet-download-feature">
                <article class="download-card">
                    <p class="eyebrow">Cliente completo</p>
                    <h2><?= $e($client['title']) ?></h2>
                    <?php if (!empty($client['description'])): ?><p><?= $e($client['description']) ?></p><?php endif; ?>
                    <a class="btn btn-primary" target="_blank" rel="noopener noreferrer" href="<?= $e($client['url']) ?>">
                        <?= $e($client['button_label'] ?: 'Descargar cliente') ?>
                    </a>
                </article>
                <aside class="skynet-install-steps">
                    <h2>Cómo empezar</h2>
                    <ol>
                        <li>Descarga el cliente completo.</li>
                        <li>Descomprime los archivos o ejecuta el instalador incluido.</li>
                        <li>Abre el juego e inicia sesión con tu cuenta.</li>
                    </ol>
                    <a href="<?= empty($loggedAccount) ? '/register' : '/account' ?>"><?= empty($loggedAccount) ? 'Crear cuenta' : 'Mi cuenta' ?></a>
                </aside>
            </div>
        <?php endif; ?>
        <?php if ($downloads): ?>
            <h2 class="skynet-download-list-title"><?= $client ? 'Otras descargas' : 'Descargas disponibles' ?></h2>
            <div class="download-grid">
                <?php foreach ($downloads as $download): ?>
                    <article class="download-card">
                        <p class="eyebrow"><?= $e($download['category'] ?: 'Descarga') ?></p>
                        <h3><?= $e($download['title']) ?></h3>
                        <?php if (!empty($download['description'])): ?><p><?= $e($download['description']) ?></p><?php endif; ?>
                        <a class="btn btn-ghost" target="_blank" rel="noopener noreferrer" href="<?= $e($download['url']) ?>">
                            <?= $e($download['button_label'] ?: 'Descargar') ?>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php elseif (!$client): ?>
            <div class="empty-state">
                <h2>No hay descargas disponibles</h2>
                <p>Los enlaces oficiales aparecerán aquí cuando se publiquen.</p>
            </div>
        <?php endif; ?>
        <div class="skynet-resource-links"><a href="/guides">Ver guías</a></div>
    </div>
</section>
