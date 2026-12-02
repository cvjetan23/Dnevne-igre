<?php
defined('ABSPATH') || exit;

final class TK_Admin_Content {
    const SLUG = 'tk-content';
    private static $errors = array();
    private static $submitted;

    public static function register() {
        $parent = post_type_exists('di_game') ? 'edit.php?post_type=di_game' : 'tools.php';
        $screen = add_submenu_page($parent, 'Trag krune – vladari i pitanja', 'Trag krune – pitanja', 'manage_options',
            self::SLUG, array(__CLASS__, 'render'));
        add_action('load-' . $screen, array(__CLASS__, 'load'));
    }

    public static function url($args = array()) {
        $base = post_type_exists('di_game') ? admin_url('edit.php?post_type=di_game') : admin_url('tools.php');
        return add_query_arg(array('page'=>self::SLUG) + $args, $base);
    }

    private static function query($key) {
        return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : '';
    }

    private static function key() {
        return sanitize_key(self::query('ruler'));
    }

    public static function load() {
        if (!current_user_can('manage_options')) {
            wp_die('Nemaš dozvolu za uređivanje pitanja.', '', array('response'=>403));
        }
        wp_enqueue_style('tk-content', tk_asset('content.css'), array(), TK_VERSION);
        if (self::key() !== '') {
            wp_enqueue_media();
            wp_enqueue_script('tk-content', tk_asset('content.js'), array('media-editor'), TK_VERSION, true);
        }
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            check_admin_referer('tk_content_save');
            self::save();
        }
    }

    private static function save() {
        $key = self::key();
        $records = TK_Content::records();
        if ($key === '' || ($key !== 'new' && !isset($records[$key]))) {
            wp_die('Vladar nije pronađen.', '', array('response'=>404));
        }
        if (($_POST['tk_end'] ?? '') !== '1' || !isset($_POST['ruler']) || !is_array($_POST['ruler'])) {
            self::$errors = array('Podaci iz obrasca nisu primljeni u celosti. Proveri unos i pokušaj ponovo.');
            return;
        }
        $revision = isset($_POST['revision']) && is_scalar($_POST['revision']) ? absint($_POST['revision']) : 0;
        $values = wp_unslash($_POST['ruler']);
        $active = ($values['status'] ?? '') === 'active';
        $ruler = TK_Content::from_form($values, $records[$key]['ruler']['image'] ?? '');
        self::$submitted = array('active'=>$active, 'revision'=>$revision, 'ruler'=>$ruler);
        self::$errors = TK_Content::validate($ruler, $active, $values);
        if (self::$errors) {
            return;
        }

        $saved = TK_Content::save($key === 'new' ? '' : $key, $revision, $ruler, $active);
        if (is_wp_error($saved)) {
            self::$errors[] = $saved->get_error_message();
            return;
        }
        wp_safe_redirect(self::url(array('ruler'=>$saved, 'saved'=>1)), 303);
        exit;
    }

    public static function render() {
        $records = TK_Content::records();
        $key = self::key();
        if ($key !== '' && $key !== 'new' && !isset($records[$key])) {
            echo '<div class="wrap"><h1>Trag krune</h1><p>Vladar nije pronađen. <a href="' . esc_url(self::url()) . '">Vrati se na spisak</a>.</p></div>';
            return;
        }
        $record = self::$submitted ?? ($records[$key] ?? null);
        $search = self::query('s');
        $filter = self::query('status');
        $active_count = count(array_filter(array_column($records, 'active')));
        ?>
        <div class="wrap tk-content">
            <header class="tk-admin-banner">
                <div>
                    <span>Trag krune</span>
                    <h1><?php echo esc_html($key === '' ? 'Vladari i pitanja' : ($key === 'new' ? 'Dodaj vladara' : $record['ruler']['name'])); ?></h1>
                </div>
                <a class="button" href="<?php echo esc_url($key === '' ? tk_preview_url() : self::url()); ?>"<?php echo $key === '' ? ' target="_blank" rel="noopener"' : ''; ?>>
                    <?php echo $key === '' ? 'Pregled današnje igre' : 'Nazad na spisak'; ?>
                </a>
            </header>
            <hr class="wp-header-end">
            <?php if (self::$errors) : ?>
                <div class="notice notice-error" role="alert"><ul><?php foreach (self::$errors as $error) : ?>
                    <li><?php echo esc_html($error); ?></li>
                <?php endforeach; ?></ul></div>
            <?php elseif (self::query('saved') === '1') : ?>
                <div class="notice notice-success" role="status"><p>Vladar i pitanja su sačuvani.</p></div>
            <?php endif; ?>

            <?php if ($key === '') : ?>
                <div class="tk-admin-card">
                    <div class="tk-admin-toolbar">
                        <div>
                            <h2>Spisak vladara</h2>
                            <p><?php echo esc_html(sprintf('U rotaciji %d · Nacrti %d', $active_count, count($records) - $active_count)); ?></p>
                        </div>
                        <a class="button button-primary" href="<?php echo esc_url(self::url(array('ruler'=>'new'))); ?>">Dodaj vladara</a>
                    </div>
                    <form class="tk-admin-filters" method="get">
                        <?php if (post_type_exists('di_game')) : ?><input type="hidden" name="post_type" value="di_game"><?php endif; ?>
                        <input type="hidden" name="page" value="<?php echo esc_attr(self::SLUG); ?>">
                        <label for="tk-content-search" class="screen-reader-text">Pretraži po imenu</label>
                        <input type="search" id="tk-content-search" name="s" placeholder="Pretraži po imenu" value="<?php echo esc_attr($search); ?>">
                        <label for="tk-content-filter" class="screen-reader-text">Status</label>
                        <select id="tk-content-filter" name="status">
                            <option value="">Svi statusi</option>
                            <option value="active"<?php selected($filter, 'active'); ?>>U rotaciji</option>
                            <option value="draft"<?php selected($filter, 'draft'); ?>>Nacrt</option>
                        </select>
                        <button type="submit" class="button">Prikaži</button>
                    </form>
                    <?php self::list_records($records, $search, $filter); ?>
                </div>
            <?php else : ?>
                <?php self::editor($key, $record); ?>
            <?php endif; ?>
        </div>
        <?php
    }

    private static function list_records($records, $search, $filter) {
        $visible = array_filter($records, static function ($record) use ($search, $filter) {
            return ($filter !== 'active' || $record['active']) && ($filter !== 'draft' || !$record['active'])
                && ($search === '' || stripos(remove_accents($record['ruler']['name']), remove_accents($search)) !== false);
        });
        ?>
        <div class="tk-admin-table-wrap" role="region" aria-label="Vladari i pitanja" tabindex="0">
            <table class="tk-admin-table">
                <thead><tr><th scope="col">Vladar</th><th scope="col">Pitanja o vladaru</th><th scope="col">Status</th><th scope="col">Uređivanje</th></tr></thead>
                <tbody>
                <?php foreach ($visible as $key=>$record) :
                    $ruler = $record['ruler'];
                    $link = self::url(array('ruler'=>$key));
                    $image = TK_Content::portrait_url($ruler); ?>
                    <tr>
                        <th scope="row"><a class="tk-admin-person" href="<?php echo esc_url($link); ?>">
                            <?php if ($image) : ?><img src="<?php echo esc_url($image); ?>" alt="" width="36" height="44" loading="lazy"><?php endif; ?>
                            <?php echo esc_html($ruler['name']); ?>
                        </a></th>
                        <td><?php echo esc_html(count($ruler['questions'])); ?></td>
                        <td><span class="tk-admin-status" data-active="<?php echo $record['active'] ? '1' : '0'; ?>"><?php echo $record['active'] ? 'U rotaciji' : 'Nacrt'; ?></span></td>
                        <td><a href="<?php echo esc_url($link); ?>">Uredi<span class="screen-reader-text"><?php echo esc_html(' – ' . $ruler['name']); ?></span></a></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$visible) : ?><tr><td colspan="4">Nema vladara za izabranu pretragu.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php
    }

    private static function field($label, $name, $value, $type = 'text', $required = false) {
        ?>
        <label class="tk-admin-field">
            <span><?php echo esc_html($label); ?></span>
            <?php if ($type === 'textarea') : ?>
                <textarea name="<?php echo esc_attr($name); ?>" rows="2"><?php echo esc_textarea($value); ?></textarea>
            <?php else : ?>
                <input type="<?php echo esc_attr($type); ?>" name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr($value); ?>"<?php echo $required ? ' required' : ''; ?>>
            <?php endif; ?>
        </label>
        <?php
    }

    private static function decoys($prefix, $values) {
        foreach ($values as $index=>$value) {
            self::field('Netačan odgovor ' . ($index + 1), $prefix . '[' . $index . ']', $value);
        }
    }

    private static function question($index, $question = null) {
        [$prompt, $correct, $decoys, $hint, $detail] = $question ?? array('', '', array('', '', ''), '', '');
        $prefix = 'ruler[questions][' . $index . ']';
        ?>
        <fieldset class="tk-admin-question" data-tk-question>
            <legend>Pitanje <span data-tk-number><?php echo is_int($index) ? esc_html($index + 1) : ''; ?></span></legend>
            <div class="tk-admin-fields">
                <?php self::field('Tekst pitanja', $prefix . '[prompt]', $prompt); ?>
                <?php self::field('Tačan odgovor', $prefix . '[correct]', $correct); ?>
                <?php self::decoys($prefix . '[decoys]', $decoys); ?>
                <?php self::field('Trag', $prefix . '[hint]', $hint, 'textarea'); ?>
                <?php self::field('Objašnjenje odgovora', $prefix . '[detail]', $detail, 'textarea'); ?>
            </div>
            <button type="button" class="button-link tk-admin-remove" data-tk-remove>Ukloni pitanje</button>
        </fieldset>
        <?php
    }

    private static function editor($key, $record) {
        $ruler = $record['ruler'] ?? TK_Content::from_form(array(), '');
        $image = TK_Content::portrait_url($ruler);
        $bundled = $ruler['image'] ? tk_asset('portreti/' . $ruler['image']) : '';
        $questions = $record === null ? array_fill(0, TK_Daily::TOTAL - 1, null) : $ruler['questions'];
        ?>
        <form method="post" action="<?php echo esc_url(self::url(array('ruler'=>$key))); ?>" class="tk-admin-editor">
            <?php wp_nonce_field('tk_content_save'); ?>
            <input type="hidden" name="revision" value="<?php echo esc_attr($record['revision'] ?? 0); ?>">
            <div class="tk-admin-card">
                <div class="tk-admin-toolbar">
                    <h2>Vladar i portret</h2>
                    <label class="tk-admin-field tk-admin-state"><span>Status u igri</span>
                        <select name="ruler[status]">
                            <option value="draft">Nacrt</option>
                            <option value="active"<?php selected(!empty($record['active'])); ?>>U rotaciji</option>
                        </select>
                    </label>
                </div>
                <p>Izmene se primenjuju pri formiranju narednih dnevnih izazova.</p>
                <div class="tk-admin-fields">
                    <?php self::field('Ime vladara (tačan odgovor)', 'ruler[name]', $ruler['name'], 'text', true); ?>
                    <?php self::field('Kratak opis slike', 'ruler[alt]', $ruler['alt'], 'textarea'); ?>
                    <div class="tk-admin-portrait">
                        <img alt="" data-tk-portrait data-bundled="<?php echo esc_url($bundled); ?>"<?php if ($image) : ?> src="<?php echo esc_url($image); ?>"<?php else : ?> hidden<?php endif; ?>>
                        <input type="hidden" name="ruler[attachment]" value="<?php echo esc_attr($ruler['attachment']); ?>" data-tk-attachment>
                        <div>
                            <button type="button" class="button" data-tk-media>Izaberi portret</button>
                            <button type="button" class="button-link" data-tk-clear<?php echo empty($ruler['attachment']) ? ' hidden' : ''; ?>><?php echo $bundled ? 'Vrati prvobitni portret' : 'Ukloni izbor'; ?></button>
                        </div>
                    </div>
                    <?php self::field('Link do izvora portreta', 'ruler[source_url]', $ruler['source_url'], 'url'); ?>
                    <?php self::field('Poreklo i licenca portreta', 'ruler[credit]', $ruler['credit'], 'textarea'); ?>
                </div>
            </div>
            <section class="tk-admin-card" aria-labelledby="tk-portrait-question">
                <h2 id="tk-portrait-question">Prepoznavanje portreta</h2>
                <p>Prvo pitanje glasi „Ko je vladar sa slike?“ Tačan odgovor je ime vladara iznad.</p>
                <div class="tk-admin-fields">
                    <?php self::decoys('ruler[decoys]', $ruler['decoys']); ?>
                    <?php self::field('Trag', 'ruler[hint]', $ruler['hint'], 'textarea'); ?>
                    <?php self::field('Objašnjenje odgovora', 'ruler[detail]', $ruler['detail'], 'textarea'); ?>
                </div>
            </section>
            <section class="tk-admin-card" aria-labelledby="tk-follow-up">
                <h2 id="tk-follow-up">Pitanja o vladaru</h2>
                <p>Za ulazak u rotaciju dodaj bar četiri potpuna pitanja. Dodatna pitanja se smenjuju pri sledećim pojavljivanjima vladara.</p>
                <div data-tk-questions><?php foreach ($questions as $index=>$question) {
                    self::question($index, $question);
                } ?></div>
                <template data-tk-template><?php self::question('__index__'); ?></template>
                <button type="button" class="button" data-tk-add>Dodaj pitanje</button>
            </section>
            <section class="tk-admin-card" aria-labelledby="tk-fact">
                <h2 id="tk-fact">Zanimljivost posle partije</h2>
                <div class="tk-admin-fields">
                    <?php self::field('Tekst zanimljivosti', 'ruler[fact_text]', $ruler['fact']['text'] ?? '', 'textarea'); ?>
                    <?php self::field('Link do izvora zanimljivosti', 'ruler[fact_url]', $ruler['fact']['url'] ?? '', 'url'); ?>
                </div>
            </section>
            <div class="tk-admin-save">
                <button class="button button-primary" type="submit">Sačuvaj vladara</button>
                <a href="<?php echo esc_url(self::url()); ?>">Nazad na spisak</a>
            </div>
            <input type="hidden" name="tk_end" value="1">
        </form>
        <?php
    }
}

add_action('admin_menu', array('TK_Admin_Content', 'register'), 20);
