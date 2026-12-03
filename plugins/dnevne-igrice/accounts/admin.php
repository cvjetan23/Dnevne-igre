<?php
defined('ABSPATH') || exit;

final class DI_Google_Identity_Admin {
    public static function menu() {
        add_submenu_page('edit.php?post_type=di_game', 'Nalozi i Google prijava', 'Nalozi', 'manage_options',
            'di-google-identity', array(__CLASS__, 'page'));
    }

    public static function save() {
        if (!current_user_can('manage_options')) { wp_die('Nedovoljne dozvole.', '', array('response' => 403)); }
        check_admin_referer('di_google_identity_save');
        $client = isset($_POST['client_id']) && is_string($_POST['client_id']) ? trim(wp_unslash($_POST['client_id'])) : '';
        $enabled = !empty($_POST['enabled']);
        if (($client && !DI_Google_Identity::valid_client_id($client)) || ($enabled && (!$client || !DI_Google_Identity::supported()))) {
            wp_safe_redirect(admin_url('admin.php?page=di-google-identity&notice=invalid')); exit;
        }
        update_option('di_account_settings',array('registration_enabled'=>!empty($_POST['registration_enabled'])),false);
        update_option(DI_Google_Identity::OPTION, array('client_id' => $client, 'enabled' => $enabled), false);
        wp_safe_redirect(admin_url('admin.php?page=di-google-identity&notice=saved')); exit;
    }

    public static function page() {
        if (!current_user_can('manage_options')) { return; }
        $settings = DI_Google_Identity::settings();
        echo '<div class="wrap"><h1>Google prijava</h1><p>Zajednički nalozi i Google prijava za naše igre. Token se šalje POST zahtevom i proverava na serveru. Povratni URL preko wp-login.php se ne koristi.</p>';
        if (($_GET['notice'] ?? '') === 'saved') { echo '<div class="notice notice-success"><p>Podešavanja su sačuvana.</p></div>'; }
        if (($_GET['notice'] ?? '') === 'invalid') { echo '<div class="notice notice-error"><p>Proveri Client ID. Novi način zahteva PHP 8.0+ i OpenSSL.</p></div>'; }
        if (!DI_Google_Identity::supported()) { echo '<div class="notice notice-warning"><p>Za Google Identity Services potreban je PHP 8.0+ sa OpenSSL podrškom. Prijava lozinkom ostaje dostupna.</p></div>'; }
        echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '">';
        wp_nonce_field('di_google_identity_save');
        echo '<input type="hidden" name="action" value="di_google_identity_save"><table class="form-table">';
        echo '<tr><th><label for="snd-google-client">Google Client ID</label></th><td><input class="large-text" id="snd-google-client" name="client_id" value="' . esc_attr($settings['client_id']) . '" autocomplete="off"><p class="description">Možeš koristiti postojeći Web application Client ID. Client Secret nije potreban za ovaj način prijave.</p></td></tr>';
        echo '<tr><th>Registracija</th><td><label><input type="checkbox" name="registration_enabled" value="1" '.checked(DI_Accounts::registration_enabled(),true,false).'> Omogući pravljenje naloga</label></td></tr>';
        echo '<tr><th>Novi način prijave</th><td><label><input type="checkbox" name="enabled" value="1" ' . checked($settings['enabled'], true, false) . '> Uključi Google Identity Services</label><p class="description">Prikazuje se samo na prijavi, registraciji i nalogu Dnevnih igara.</p></td></tr></table>';
        submit_button('Sačuvaj podešavanja');
        echo '</form><h2>Podešavanje u Google Cloud-u</h2><p>U postojećem OAuth Client-u dodaj sledeći origin u <strong>Authorized JavaScript origins</strong>:</p><p><code>' . esc_html(DI_Google_Identity::origin()) . '</code></p>';
        echo '<p>Origin nema putanju niti završnu kosu crtu. Postojeće redirect adrese mogu da ostanu; ova prijava ih ne koristi. Posle uključivanja otvori stranicu prijave u privatnom prozoru.</p>';
        echo '<h2>Postojeći nalozi</h2><p>Ranije povezani Nextend Google nalozi prepoznaju se po Google identitetu. Za nalog sa istom adresom e-pošte koji još nije povezan, korisnik se prvo prijavljuje postojećom lozinkom i u svom nalogu bira povezivanje. Nalozi se ne spajaju automatski samo na osnovu e-pošte.</p>';
        echo '<p><a class="button" href="' . esc_url(DI_Accounts::url('login')) . '">Otvori prijavu</a></p></div>';
    }
}
add_action('admin_menu', array('DI_Google_Identity_Admin', 'menu'), 20);
add_action('admin_post_di_google_identity_save', array('DI_Google_Identity_Admin', 'save'));
