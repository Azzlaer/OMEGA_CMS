<?php
use Omega\Core\Security;
$e = [Security::class, 'e'];
$title = $title ?? 'SkynetMU';
$active = $active ?? 'home';
$body = $body ?? '';
$appName = $appName ?? 'SkynetMU';
$serverVersion = $serverVersion ?? '0.97k';
$loggedAccount = $loggedAccount ?? null;
$isAdmin = $isAdmin ?? false;
$moduleHeadHtml = $moduleHeadHtml ?? '';
$moduleZones=$moduleZones??[];
$moduleZone=static fn(string $key): string => (string)($moduleZones[$key]??'');
$monetization=$monetization??null;
$monetizationContext=$monetizationContext??['enabled'=>false,'settings'=>[],'showConsent'=>false];
$renderAd=static function(string $key) use($monetization,$monetizationContext): string {
    return $monetization ? $monetization->renderPlacement($key,$monetizationContext) : '';
};

$design=$design??[];
$ds=$design['settings']??[];
$dsPage=$design['page']??[];
$dsHero=$design['hero']??[];
$hasHeaderMedia = $active !== 'home' && !empty($dsHero['enabled']) && !empty($dsHero['url']);
$navItems = [
    'home'=>['/','Inicio'],
    'news'=>['/news','Noticias'],
    'rankings'=>['/rankings','Rankings'],
    'guides'=>['/guides','Guías'],
    'downloads'=>['/downloads','Descargas'],
];

$cssVars=[
    '--bg'=>(string)($ds['theme_bg']??'#090b0f'),
    '--panel'=>(string)($ds['theme_panel']??'#141820'),
    '--text'=>(string)($ds['theme_text']??'#f4f0e8'),
    '--line'=>(string)($ds['theme_border']??'#282f3b'),
    '--gold'=>(string)($ds['theme_accent']??'#5096f3'),
    '--gold2'=>(string)($ds['theme_accent2']??'#a4cbff'),
    '--omega-radius'=>((int)($ds['theme_radius']??10)).'px',
];
$cssVarText='';
foreach($cssVars as $k=>$v){ $cssVarText.=$k.':'.$v.';'; }

$pageUrls=$dsPage['urls']??[];
$pageUrl=(string)($pageUrls[0]??'');
$pageOverlay=max(0,min(90,(int)($dsPage['overlay']??46)));
$pagePosition=(string)($dsPage['position']??'center center');
$pageBlur=max(0,min(12,(int)($dsPage['blur']??0)));
$pageFixed=!empty($dsPage['fixed']);

?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#090b0f">
<title><?= $e($title) ?> · <?= $e($appName) ?></title>
<meta name="description" content="<?= $e($appName) ?> - Comunidad MU Online clásica <?= $e($serverVersion) ?>">
<link rel="stylesheet" href="/public/assets/css/omega.css?v=274">
<link rel="stylesheet" href="/public/assets/css/skynet.css?v=1">
<script defer src="/public/assets/js/omega.js?v=242"></script>
<?= $moduleHeadHtml ?>
<?php if(!empty($monetizationContext['enabled'])): ?>
<?= (string)($monetizationContext['headHtml']??'') ?>
<script defer src="/public/assets/js/monetization.js?v=100"></script>
<?php endif; ?>
<style id="omega-design-vars">
:root{<?= $e($cssVarText) ?>}
</style>
</head>
<body class="skynet-site<?= $hasHeaderMedia ? ' design-hero-active' : '' ?>"
      style="<?= $e($cssVarText) ?>">
<div class="page-bg design-page-bg"
     aria-hidden="true"
     <?php if(in_array(($dsPage['type']??'default'),['image','random'],true) && $pageUrl!==''): ?>
     style="background-image:linear-gradient(rgba(0,0,0,<?= $pageOverlay/100 ?>),rgba(0,0,0,<?= $pageOverlay/100 ?>)),url('<?= $e($pageUrl) ?>');background-position:<?= $e($pagePosition) ?>;background-attachment:<?= $pageFixed?'fixed':'scroll' ?>;filter:blur(<?= $pageBlur ?>px) scale(1.02)"
     <?php elseif(($dsPage['type']??'default')==='solid'): ?>
     style="background:var(--bg)"
     <?php endif; ?>></div>

<?php if(($dsPage['type']??'')==='video' && $pageUrl!==''): ?>
<div class="design-page-video-wrap" aria-hidden="true">
    <video class="design-page-video" autoplay muted loop playsinline>
        <source src="<?= $e($pageUrl) ?>">
    </video>
    <div class="design-page-video-overlay" style="background:rgba(0,0,0,<?= $pageOverlay/100 ?>)"></div>
</div>
<?php endif; ?>
<header class="site-header" style="--omega-hero-height:<?= (int)($dsHero['height']??300) ?>px">
<?php if ($hasHeaderMedia): ?>
    <?php $heroMedia = $dsHero; require __DIR__.'/hero_media.php'; ?>
<?php endif; ?>
    <a class="skynet-skip" href="#main-content">Saltar al contenido</a>
    <nav class="main-nav" aria-label="Navegación principal">
        <div class="container nav-inner">
            <a class="brand skynet-brand" href="/">
                <span class="skynet-mark" aria-hidden="true"></span>
                <strong><?= $e($appName) ?></strong>
            </a>
            <button class="nav-toggle" type="button"
                    aria-label="Abrir menú" aria-expanded="false" aria-controls="omega-main-menu">
                <span class="nav-toggle-icon" aria-hidden="true">☰</span>
            </button>
            <div class="nav-links" id="omega-main-menu">
                <?php foreach ($navItems as $key=>[$href,$label]): ?>
                    <a href="<?= $e($href) ?>" <?= $active === $key ? 'class="active" aria-current="page"' : '' ?>><?= $e($label) ?></a>
                <?php endforeach; ?>
                <a class="skynet-account" href="<?= $loggedAccount ? '/account' : '/login' ?>"
                    <?= $active === 'account' ? 'aria-current="page"' : '' ?>><?= $e($loggedAccount ?: 'Mi cuenta') ?></a>
                <?php if ($isAdmin): ?><a class="admin-top-link" href="/admin">Panel Admin</a><?php endif; ?>
                <?php if ($loggedAccount): ?>
                    <form class="inline-logout" method="post" action="/logout">
                        <input type="hidden" name="_csrf" value="<?= $e(\Omega\Core\Csrf::token()) ?>">
                        <button type="submit">Salir</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>

<?= $moduleZone('global_header') ?>
<?= $renderAd('global_header') ?>
<?= $moduleZone('below_navigation') ?>
<?= $renderAd('below_navigation') ?>

<main id="main-content" tabindex="-1">
<?= $moduleZone('content_top') ?>
<?= $renderAd('content_top') ?>
<?= $body ?>
<?= $moduleZone('content_bottom') ?>
<?= $renderAd('content_bottom') ?>
</main>

<?= $moduleZone('global_footer') ?>
<?= $renderAd('global_footer') ?>

<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <div class="footer-brand"><?= $e($appName) ?></div>
            <p>Comunidad de MU Online · <?= $e($serverVersion) ?></p>
        </div>
        <div>
            <h4>Servidor</h4>
            <a href="/info">Información</a>
            <a href="/rankings">Rankings</a>
            <a href="/guides">Guías</a>
            <a href="/downloads">Descargas</a>
        </div>
        <div>
            <h4>Cuenta</h4>
            <a href="/register">Crear cuenta</a>
            <a href="/login">Ingresar</a>
            <a href="/account/recovery">Recuperar contraseña</a>
        </div>
        <div>
            <h4>Estado</h4>
            <a href="/online">Jugadores conectados</a>
            <a href="/changelog">Historial de cambios</a>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">© <?= date('Y') ?> <?= $e($appName) ?> · Omega MU CMS 2.0 v0.24.0</div>
    </div>
</footer>
<?php
$mcSettings=$monetizationContext['settings']??[];
if(!empty($monetizationContext['showConsent'])):
    $policy=trim((string)($mcSettings['consent_policy_url']??''));
?>
<div class="omega-consent" data-omega-consent role="dialog" aria-label="<?= $e((string)($mcSettings['consent_title']??'Privacidad y cookies')) ?>">
    <div class="omega-consent-card">
        <div>
            <strong><?= $e((string)($mcSettings['consent_title']??'Privacidad y cookies')) ?></strong>
            <p><?= $e((string)($mcSettings['consent_text']??'')) ?></p>
            <?php if($policy!==''): ?><a href="<?= $e($policy) ?>">Política de privacidad</a><?php endif; ?>
        </div>
        <div class="omega-consent-actions">
            <button type="button" class="btn btn-ghost" data-consent-reject>Solo necesarias</button>
            <button type="button" class="btn btn-ghost" data-consent-config>Configurar</button>
            <button type="button" class="btn btn-primary" data-consent-accept>Aceptar todas</button>
        </div>
    </div>
    <div class="omega-consent-modal" data-consent-modal>
        <div class="omega-consent-modal-card">
            <button type="button" class="omega-consent-close" data-consent-close aria-label="Cerrar">×</button>
            <span class="eyebrow">PREFERENCIAS</span>
            <h3>Configurar cookies</h3>
            <label class="omega-consent-option"><input type="checkbox" checked disabled><span><strong>Necesarias</strong><small>Sesión, seguridad y funcionamiento del CMS.</small></span></label>
            <label class="omega-consent-option"><input type="checkbox" name="consent_analytics"><span><strong>Analytics</strong><small>Medición de visitas y rendimiento mediante Google.</small></span></label>
            <label class="omega-consent-option"><input type="checkbox" name="consent_ads"><span><strong>Publicidad</strong><small>Permite cargar AdSense y bloques publicitarios de terceros.</small></span></label>
            <label class="omega-consent-option"><input type="checkbox" name="consent_personalization"><span><strong>Personalización</strong><small>Preferencias opcionales para experiencias personalizadas.</small></span></label>
            <button type="button" class="btn btn-primary" data-consent-save>Guardar preferencias</button>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if(($dsPage['type']??'')==='random' && count($pageUrls)>1 && (int)($dsPage['rotation']??0)>0): ?>
<script>
document.addEventListener('DOMContentLoaded',function(){
    const bg=document.querySelector('.design-page-bg');
    if(!bg) return;
    const urls=<?= json_encode(array_values($pageUrls),JSON_UNESCAPED_SLASHES) ?>;
    const overlay=<?= json_encode($pageOverlay/100) ?>;
    const pos=<?= json_encode($pagePosition) ?>;
    let i=0;
    window.setInterval(function(){
        i=(i+1)%urls.length;
        bg.style.backgroundImage='linear-gradient(rgba(0,0,0,'+overlay+'),rgba(0,0,0,'+overlay+')),url("'+urls[i].replace(/"/g,'\\"')+'")';
        bg.style.backgroundPosition=pos;
    },<?= max(5,(int)$dsPage['rotation']) ?>*1000);
});
</script>
<?php endif; ?>
</body>
</html>