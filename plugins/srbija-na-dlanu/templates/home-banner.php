<?php
defined('ABSPATH') || exit;

$featured = array_intersect(array('district', 'mountain', 'city'), array_keys($games));
$districts = SND_Data::pool('district');
$map_id = wp_unique_id('snd-banner-map-');
$track_id = wp_unique_id('snd-banner-track-');
$chevron = '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m10 6 6 6-6 6"/></svg>';
$descriptions = array(
    'district' => 'Prepoznaj okrug po obrisu.',
    'mountain' => 'Pronađi planinu označenu na mapi.',
    'city' => 'Pronađi naselje označeno pinom.',
);
$points = array(
    'mountain' => array(array(43.73, 19.69), array(43.27, 20.82), array(43.16, 22.69)),
    'city' => array(array(45.27, 19.83), array(44.82, 20.46), array(43.32, 21.90)),
);
?>
<h1 class="snd-app-sr-only" data-snd-original><?php echo esc_html(SND_Settings::get('app_name')); ?></h1>
<?php if ($featured) : ?>
<section class="snd-home-carousel" aria-label="Izdvojene igre" data-snd-carousel>
    <svg class="snd-banner-definitions" width="0" height="0" aria-hidden="true" focusable="false">
        <defs>
            <g id="<?php echo esc_attr($map_id); ?>">
                <?php foreach ($districts as $district) : ?>
                    <path class="<?php echo $district['id'] === 'rs-12' ? 'snd-banner-map-region' : 'snd-banner-map-cell'; ?>" d="<?php echo esc_attr($district['map_path']); ?>"/>
                <?php endforeach; ?>
            </g>
        </defs>
    </svg>
    <div class="snd-banner-track" id="<?php echo esc_attr($track_id); ?>" tabindex="0" aria-label="Izdvojene igre">
        <?php foreach ($featured as $kind) : ?>
            <a class="snd-banner snd-banner-<?php echo esc_attr($kind); ?>" href="<?php echo esc_url(SND_Site::url($kind)); ?>" aria-labelledby="snd-banner-<?php echo esc_attr($kind); ?> snd-banner-cta-<?php echo esc_attr($kind); ?>" aria-describedby="snd-banner-description-<?php echo esc_attr($kind); ?>">
                <div class="snd-banner-copy">
                    <h2 id="snd-banner-<?php echo esc_attr($kind); ?>"><?php echo esc_html($games[$kind]); ?></h2>
                    <p id="snd-banner-description-<?php echo esc_attr($kind); ?>"><?php echo esc_html($descriptions[$kind]); ?></p>
                    <span class="snd-banner-cta" id="snd-banner-cta-<?php echo esc_attr($kind); ?>">Igraj odmah <svg viewBox="0 0 20 20" width="17" height="17" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10h12m-5-5 5 5-5 5"/></svg></span>
                </div>
                <div class="snd-banner-visual" aria-hidden="true">
                    <svg class="snd-banner-map" viewBox="<?php echo esc_attr(SND_Atlas::viewbox($districts)); ?>" focusable="false" aria-hidden="true">
                        <use href="#<?php echo esc_attr($map_id); ?>"/>
                        <?php if ($kind === 'city') : ?>
                            <?php $route = array_map(array('SND_Explore', 'project'), $points[$kind]); ?>
                            <polyline class="snd-banner-route" points="<?php echo esc_attr(implode(' ', array_map(function ($point) { return implode(',', $point); }, $route))); ?>"/>
                        <?php endif; ?>
                        <?php foreach ($points[$kind] ?? array() as $center) : ?>
                            <?php list($x, $y) = SND_Explore::project($center); ?>
                            <g class="snd-banner-marker" transform="translate(<?php echo esc_attr($x); ?> <?php echo esc_attr($y); ?>)">
                                <?php if ($kind === 'mountain') : ?>
                                    <path d="M-31 18 0-25 14-6 24-17 47 18Z"/><path class="snd-banner-marker-detail" d="m-10-11 10 9 8-11"/>
                                <?php else : ?>
                                    <path d="M0 14S-20-8-20-19a20 20 0 1 1 40 0C20-8 0 14 0 14Z"/><circle class="snd-banner-marker-detail" cy="-19" r="6"/>
                                <?php endif; ?>
                            </g>
                        <?php endforeach; ?>
                    </svg>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
    <?php if (count($featured) > 1) : ?>
    <div class="snd-banner-arrows" hidden role="group" aria-label="Izdvojene igre">
        <button type="button" class="snd-banner-arrow" aria-label="Prethodna igra" aria-controls="<?php echo esc_attr($track_id); ?>" data-banner-step="-1"><?php echo $chevron; ?></button>
        <button type="button" class="snd-banner-arrow" aria-label="Sledeća igra" aria-controls="<?php echo esc_attr($track_id); ?>" data-banner-step="1"><?php echo $chevron; ?></button>
        <span class="snd-app-sr-only" aria-live="polite" data-banner-status></span>
    </div>
    <?php endif; ?>
</section>
<?php endif; ?>
