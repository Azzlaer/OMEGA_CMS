<?php if(!empty($heroMedia['enabled']) && !empty($heroMedia['url'])): ?>
    <div class="design-header-media" aria-hidden="true">
        <?php if(($heroMedia['mode']??'')==='video'): ?>
            <video autoplay muted loop playsinline
                   style="object-position:<?= $e((string)($heroMedia['position']??'center center')) ?>;filter:blur(<?= (int)($heroMedia['blur']??0) ?>px) scale(1.02)">
                <source src="<?= $e((string)$heroMedia['url']) ?>">
            </video>
        <?php else: ?>
            <div class="design-header-image"
                 style="background-image:url('<?= $e((string)$heroMedia['url']) ?>');background-position:<?= $e((string)($heroMedia['position']??'center center')) ?>;filter:blur(<?= (int)($heroMedia['blur']??0) ?>px) scale(1.02)"></div>
        <?php endif; ?>
        <div class="design-header-overlay"
             style="background:rgba(0,0,0,<?= max(0,min(90,(int)($heroMedia['overlay']??52)))/100 ?>)"></div>
    </div>
<?php endif; ?>
