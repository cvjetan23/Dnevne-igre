<?php
defined('ABSPATH') || exit;

function oko_seo_info() {
    return array(
        'title' => 'Oko kustosa – dnevni kviz o slikama i slikarima',
        'description' => 'Pogledaj umetninu dana i u četiri pitanja pogodi naslov, slikara, godinu nastanka i pravac ili motiv. Posle kviza saznaj više o delu i autoru.',
        'image' => oko_asset('assets/share.jpg'),
        'alt' => 'Oko kustosa – dnevni kviz o srpskom slikarstvu, sa uramljenom slikom Pogled na Beograd',
        'url' => get_permalink((int) get_option('cvjetan_oko_kustosa_page')),
    );
}

add_filter('pre_get_document_title', static function ($original) {
    return oko_game_page() ? oko_seo_info()['title'] : $original;
}, PHP_INT_MAX);
add_filter('wpseo_frontend_presenter_classes', static function ($presenters) {
    return oko_game_page() ? array() : $presenters;
}, PHP_INT_MAX);

$oko_slim_fields = array('meta_title' => 'title', 'meta_description' => 'description', 'canonical_url' => 'url',
    'open_graph_title' => 'title', 'open_graph_description' => 'description', 'open_graph_url' => 'url',
    'open_graph_image' => 'image', 'open_graph_image_alt' => 'alt', 'twitter_card_image' => 'image');
foreach ($oko_slim_fields as $filter => $field) {
    add_filter('slim_seo_' . $filter, static function ($original) use ($field) {
        return oko_game_page() ? oko_seo_info()[$field] : $original;
    }, PHP_INT_MAX);
}
unset($oko_slim_fields, $field, $filter);

function oko_og_extra() {
    return array('type'=>'website', 'locale'=>'sr_RS', 'site_name'=>'Oko kustosa', 'image_type'=>'image/jpeg',
        'image_width'=>1200, 'image_height'=>630);
}
foreach (oko_og_extra() as $oko_property => $oko_value) {
    add_filter('slim_seo_open_graph_' . $oko_property, static function ($original) use ($oko_value) {
        return oko_game_page() ? $oko_value : $original;
    }, PHP_INT_MAX);
}
unset($oko_property, $oko_value);

add_filter('slim_seo_open_graph_tags', static function ($tags) {
    if (!oko_game_page()) return $tags;
    return array_values(array_unique(array_merge(array_diff($tags, array('article:published_time', 'article:modified_time', 'og:updated_time')), array('og:image:type', 'og:image:alt', 'og:image:width', 'og:image:height'))));
});
add_filter('slim_seo_schema_graph', static function ($graph) {
    return oko_game_page() ? array() : $graph;
});
add_filter('jetpack_enable_open_graph', static function ($available) {
    return oko_game_page() ? false : $available;
});
add_action('wp_head', static function () {
    if (!oko_game_page()) return;
    $seo = oko_seo_info();
    if (!class_exists('SlimSEO\\MetaTags\\Title')) {
        echo '<meta name="description" content="' . esc_attr($seo['description']) . '">';
        echo '<link rel="canonical" href="' . esc_url($seo['url']) . '">';
        $tags = array('title'=>$seo['title'], 'description'=>$seo['description'], 'url'=>$seo['url'], 'image'=>$seo['image'], 'image_alt'=>$seo['alt']) + oko_og_extra();
        foreach ($tags as $property=>$value) {
            echo '<meta property="og:' . esc_attr(str_replace('_', ':', $property)) . '" content="' . esc_attr($value) . '">';
        }
        echo '<meta name="twitter:card" content="summary_large_image"><meta name="twitter:image" content="' . esc_url($seo['image']) . '">';
    }
    echo '<meta name="twitter:image:alt" content="' . esc_attr($seo['alt']) . '">';
    $page_id = $seo['url'] . '#webpage';
    $game_id = $seo['url'] . '#game';
    $graph = array(
        '@context'=>'https://schema.org',
        '@graph'=>array(
            array('@type'=>'WebPage', '@id'=>$page_id, 'url'=>$seo['url'], 'name'=>$seo['title'], 'description'=>$seo['description'],
                'inLanguage'=>'sr-Latn', 'image'=>$seo['image'], 'mainEntity'=>array('@id'=>$game_id)),
            array('@type'=>'VideoGame', '@id'=>$game_id, 'name'=>'Oko kustosa', 'url'=>$seo['url'], 'description'=>$seo['description'],
                'inLanguage'=>'sr-Latn', 'image'=>$seo['image'], 'isAccessibleForFree'=>true, 'gamePlatform'=>'Web browser', 'mainEntityOfPage'=>array('@id'=>$page_id)),
        ),
    );
    echo '<script type="application/ld+json">' . wp_json_encode($graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) . '</script>';
}, 5);
