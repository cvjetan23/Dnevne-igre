<?php
defined('ABSPATH') || exit;

final class DI_Google_Identity {
    const OPTION = 'snd_google_identity';
    const CERTS = 'snd_gis_google_certs';
    const CERT_TIME = 'snd_gis_google_cert_time';
    const SUBJECT_META = 'snd_google_subject';
    const CHALLENGE_TTL = 10 * MINUTE_IN_SECONDS;

    public static function supported() {
        return PHP_VERSION_ID >= 80000 && extension_loaded('openssl');
    }

    public static function settings() {
        $saved = get_option(self::OPTION, array());
        $saved = is_array($saved) ? $saved : array();
        $legacy = get_option('nsl_google', array());
        return array(
            'enabled' => !empty($saved['enabled']),
            'client_id' => trim((string) ($saved['client_id'] ?? (is_array($legacy) ? ($legacy['client_id'] ?? '') : ''))),
        );
    }

    public static function valid_client_id($value) {
        return is_string($value) && (bool) preg_match('/^[0-9]+-[A-Za-z0-9_-]+\.apps\.googleusercontent\.com$/D', $value);
    }

    public static function enabled() {
        $settings = self::settings();
        return self::supported() && $settings['enabled'] && self::valid_client_id($settings['client_id']);
    }

    public static function origin() {
        $parts = wp_parse_url(home_url('/'));
        return $parts['scheme'] . '://' . $parts['host'] . (isset($parts['port']) ? ':' . $parts['port'] : '');
    }

    private static function secure_context() {
        if (is_ssl() && wp_parse_url(home_url(), PHP_URL_SCHEME) === 'https') { return true; }
        return in_array(wp_get_environment_type(), array('local', 'development'), true)
            && in_array(wp_parse_url(home_url(), PHP_URL_HOST), array('127.0.0.1', 'localhost', '[::1]'), true);
    }

    private static function failure($code, $message, $status = 400) {
        return new WP_Error('snd_google_' . $code, $message, array('status' => $status));
    }

    public static function permission($request) {
        if (!headers_sent()) { nocache_headers(); }
        if (!self::enabled() || !self::secure_context()) {
            return self::failure('unavailable', 'Google prijava trenutno nije dostupna. Koristi prijavu lozinkom.', 503);
        }
        if ($request->get_header('origin') !== self::origin()) {
            return self::failure('origin', 'Prijavu pokreni sa ovog sajta.', 403);
        }
        if (!preg_match('~^application/json(?:\s*;|$)~i', $request->get_header('content-type'))
            || strlen($request->get_body()) > 16000) {
            return self::failure('request', 'Neispravan zahtev za prijavu.', 400);
        }
        if (!DI_Account_Rate::allow('google-identity', 30, 15 * MINUTE_IN_SECONDS, 'client:' . DI_Account_Rate::client_id(), 120)) {
            return self::failure('rate', 'Previše pokušaja. Sačekaj nekoliko minuta.', 429);
        }
        return true;
    }

    public static function register() {
        foreach (array('challenge' => 'challenge', '' => 'authenticate') as $path => $method) {
            register_rest_route('dnevne-igre/v1', '/google-identity' . ($path ? '/' . $path : ''), array(
                'methods' => 'POST', 'callback' => array(__CLASS__, $method),
                'permission_callback' => array(__CLASS__, 'permission'),
            ));
        }
    }

    private static function cookie_name() {
        return wp_parse_url(home_url(), PHP_URL_SCHEME) === 'https' ? '__Host-snd_google_identity' : 'snd_google_identity_local';
    }

    private static function cookie($value) {
        if (headers_sent()) { return false; }
        return setcookie(self::cookie_name(), $value, array(
            'expires' => $value ? time() + self::CHALLENGE_TTL : time() - HOUR_IN_SECONDS,
            'path' => '/', 'secure' => wp_parse_url(home_url(), PHP_URL_SCHEME) === 'https',
            'httponly' => true, 'samesite' => 'Lax',
        ));
    }

    private static function challenge_key($cookie) {
        return 'snd_gis_' . hash_hmac('sha256', $cookie, wp_salt('auth'));
    }

    private static function session_cookie() {
        $cookie = $_COOKIE[self::cookie_name()] ?? '';
        return is_string($cookie) && preg_match('/^[a-f0-9]{64}$/D', $cookie) ? $cookie : '';
    }

    private static function response($values) {
        $response = new WP_REST_Response($values);
        $response->header('Cache-Control', 'private, no-store, max-age=0');
        $response->header('Referrer-Policy', 'no-referrer');
        return $response;
    }

    public static function challenge($request) {
        $data = $request->get_json_params();
        $intent = is_array($data) ? ($data['intent'] ?? 'login') : 'login';
        if (!in_array($intent, array('login', 'link'), true)) {
            return self::failure('intent', 'Nepoznat način prijave.');
        }
        if ($intent === 'link' && !get_current_user_id()) {
            return self::failure('link_login', 'Prvo se prijavi postojećom lozinkom.', 401);
        }
        if ($intent === 'login' && get_current_user_id()) {
            return self::failure('already_signed_in', 'Već si prijavljen/a. Google nalog poveži na stranici svog naloga.', 409);
        }
        $previous = self::session_cookie();
        if ($previous) { delete_transient(self::challenge_key($previous)); }
        $cookie = bin2hex(random_bytes(32));
        $nonce = bin2hex(random_bytes(32));
        $key = self::challenge_key($cookie);
        $saved = set_transient($key, array('nonce' => $nonce, 'user_id' => get_current_user_id(),
            'intent' => $intent, 'created' => time()), self::CHALLENGE_TTL);
        if (!$saved || !self::cookie($cookie)) {
            delete_transient($key);
            return self::failure('session', 'Prijava ne može da se pokrene. Osveži stranicu.', 503);
        }
        $_COOKIE[self::cookie_name()] = $cookie;
        return self::response(array('nonce' => $nonce, 'expires_in' => self::CHALLENGE_TTL));
    }

    private static function certificates($kid) {
        $cached = get_transient(self::CERTS);
        if (is_array($cached) && isset($cached[$kid])) { return $cached; }
        if ((int) get_transient(self::CERT_TIME) > time() - MINUTE_IN_SECONDS) {
            return self::failure('key', 'Google potvrda nije prepoznata. Pokreni novu prijavu.', 401);
        }
        $lease = DI_Account_Lock::acquire('snd_gis_cert_fetch');
        if (!$lease) { return self::failure('keys_busy', 'Provera prijave trenutno traje. Pokušaj ponovo.', 503); }
        try {
            set_transient(self::CERT_TIME, time(), MINUTE_IN_SECONDS);
            $remote = wp_remote_get('https://www.googleapis.com/oauth2/v1/certs', array(
                'timeout' => 8, 'redirection' => 0, 'sslverify' => true, 'limit_response_size' => 131072,
            ));
            if (is_wp_error($remote) || wp_remote_retrieve_response_code($remote) !== 200) {
                return self::failure('keys_unavailable', 'Google provera trenutno nije dostupna. Pokušaj ponovo.', 503);
            }
            $values = json_decode(wp_remote_retrieve_body($remote), true);
            $certs = array();
            if (is_array($values) && count($values) <= 20) {
                foreach ($values as $id => $pem) {
                    if (is_string($id) && preg_match('/^[A-Za-z0-9_-]{1,128}$/D', $id) && is_string($pem)
                        && strlen($pem) < 16000 && strpos($pem, '-----BEGIN CERTIFICATE-----') === 0) {
                        $certs[$id] = $pem;
                    }
                }
            }
            if (!$certs) { return self::failure('keys_invalid', 'Google provera trenutno nije dostupna.', 503); }
            $ttl = 300;
            if (preg_match('/(?:^|,)\s*max-age=(\d+)/i', wp_remote_retrieve_header($remote, 'cache-control'), $match)) {
                $ttl = min(21600, (int) $match[1]);
            }
            if ($ttl > 0) { set_transient(self::CERTS, $certs, $ttl); }
            if (!isset($certs[$kid])) { return self::failure('key', 'Google potvrda nije prepoznata. Pokreni novu prijavu.', 401); }
            return $certs;
        } finally { DI_Account_Lock::release('snd_gis_cert_fetch', $lease); }
    }

    public static function verify_credential($credential, $nonce) {
        if (!is_string($credential) || strlen($credential) > 12000
            || !preg_match('/^[A-Za-z0-9_-]+\.[A-Za-z0-9_-]+\.[A-Za-z0-9_-]+$/D', $credential)) {
            return self::failure('token', 'Google potvrda nije važeća. Pokreni novu prijavu.', 401);
        }
        $directory = __DIR__ . '/lib/google-jwt/';
        if (!class_exists('DnevneIgre\\GoogleIdentity\\JWT\\JWT')) {
        foreach (array('JWTExceptionWithPayloadInterface', 'BeforeValidException', 'ExpiredException', 'SignatureInvalidException', 'Key', 'JWT') as $file) {
            require_once $directory . $file . '.php';
        }
        }
        try {
            $parts = explode('.', $credential);
            $header = json_decode(\DnevneIgre\GoogleIdentity\JWT\JWT::urlsafeB64Decode($parts[0]), true);
            if (!is_array($header) || ($header['alg'] ?? '') !== 'RS256' || !is_string($header['kid'] ?? null)
                || !preg_match('/^[A-Za-z0-9_-]{1,128}$/D', $header['kid'])) {
                return self::failure('token', 'Google potvrda nije važeća. Pokreni novu prijavu.', 401);
            }
            $certs = self::certificates($header['kid']);
            if (is_wp_error($certs)) { return $certs; }
            \DnevneIgre\GoogleIdentity\JWT\JWT::$leeway = 20;
            $claims = (array) \DnevneIgre\GoogleIdentity\JWT\JWT::decode($credential,
                new \DnevneIgre\GoogleIdentity\JWT\Key($certs[$header['kid']], 'RS256'));
            $client = self::settings()['client_id'];
            if (!in_array($claims['iss'] ?? null, array('accounts.google.com', 'https://accounts.google.com'), true)
                || ($claims['aud'] ?? null) !== $client || (isset($claims['azp']) && $claims['azp'] !== $client)
                || !is_int($claims['exp'] ?? null) || $claims['exp'] <= time() - 20
                || !is_int($claims['iat'] ?? null) || $claims['iat'] > time() + 20
                || !is_string($claims['nonce'] ?? null) || !hash_equals($nonce, $claims['nonce'])
                || !is_string($claims['sub'] ?? null) || !preg_match('/^[A-Za-z0-9_-]{1,255}$/D', $claims['sub'])
                || ($claims['email_verified'] ?? null) !== true || !is_string($claims['email'] ?? null)
                || !is_email($claims['email'])) {
                return self::failure('claims', 'Google potvrda ne odgovara ovoj prijavi. Pokreni novu prijavu.', 401);
            }
            return $claims;
        } catch (\Throwable $error) {
            // Never put credentials, claims or library exception text in responses/logs.
            return self::failure('token', 'Google potvrda nije važeća. Pokreni novu prijavu.', 401);
        }
    }

    private static function subject_user($subject) {
        $ids = get_users(array('meta_key' => self::SUBJECT_META, 'meta_value' => $subject, 'number' => 2, 'fields' => 'ID'));
        if (count($ids) > 1) { return self::failure('mapping', 'Povezivanje naloga zahteva proveru administratora.', 409); }
        if ($ids) {
            return get_user_meta((int) $ids[0], self::SUBJECT_META, true) === $subject ? (int) $ids[0]
                : self::failure('mapping', 'Povezivanje naloga zahteva proveru administratora.', 409);
        }
        // Preserve accounts previously linked through Nextend. Never match by email alone.
        global $wpdb;
        $table = $wpdb->prefix . 'social_users';
        if ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $wpdb->esc_like($table))) === $table) {
            $rows = $wpdb->get_results($wpdb->prepare("SELECT ID, identifier FROM `$table` WHERE type=%s AND identifier=%s LIMIT 2", 'google', $subject), ARRAY_A);
            if (count($rows) > 1 || ($rows && $rows[0]['identifier'] !== $subject)) {
                return self::failure('mapping', 'Povezivanje naloga zahteva proveru administratora.', 409);
            }
            if ($rows && get_userdata((int) $rows[0]['ID'])) { return (int) $rows[0]['ID']; }
        }
        return 0;
    }

    private static function resolve_user($claims, $attempt) {
        $known = self::subject_user($claims['sub']);
        if (is_wp_error($known)) { return $known; }
        $created = false;
        if ($attempt['intent'] === 'link') {
            $id = (int) $attempt['user_id'];
            if (!$id || $id !== get_current_user_id()) { return self::failure('link_session', 'Ponovo se prijavi postojećom lozinkom.', 401); }
            if ($known && $known !== $id) { return self::failure('linked_elsewhere', 'Ovaj Google nalog je već povezan sa drugim nalogom.', 409); }
            $old = get_user_meta($id, self::SUBJECT_META, true);
            if ($old && $old !== $claims['sub']) { return self::failure('already_linked', 'Tvoj nalog je već povezan sa drugim Google nalogom.', 409); }
        } elseif ($known) { $id = $known; }
        else {
            if (email_exists($claims['email'])) {
                return self::failure('link_required', 'Ovaj nalog već postoji. Prijavi se postojećom lozinkom, pa poveži Google u svom nalogu.', 409);
            }
            if (!DI_Accounts::registration_enabled()) { return self::failure('registration_closed', 'Registracija trenutno nije omogućena.', 403); }
            $id = wp_insert_user(array('user_login' => 'igrac_' . strtolower(wp_generate_password(14, false, false)),
                'user_email' => $claims['email'], 'user_pass' => wp_generate_password(64, true, true),
                'display_name' => 'Igrač', 'role' => 'subscriber'));
            if (is_wp_error($id)) { return self::failure('registration', 'Nalog nije mogao da se napravi. Pokušaj ponovo.', 409); }
            $created = true;
        }
        if (!get_userdata($id)) { return self::failure('account', 'Nalog više nije dostupan.', 403); }
        $old = get_user_meta($id, self::SUBJECT_META, true);
        if ($old && $old !== $claims['sub']) {
            return self::failure('mapping', 'Povezivanje naloga zahteva proveru administratora.', 409);
        }
        if ($old !== $claims['sub'] && !update_user_meta($id, self::SUBJECT_META, $claims['sub'])) {
            return self::failure('mapping_save', 'Povezivanje nije sačuvano. Pokušaj ponovo.', 503);
        }
        return array('id' => $id, 'created' => $created);
    }

    public static function authenticate($request) {
        $cookie = self::session_cookie();
        if (!$cookie) { return self::failure('session', 'Pokušaj je istekao. Ponovo izaberi Google prijavu.', 401); }
        $key = self::challenge_key($cookie);
        $lease = DI_Account_Lock::acquire($key . '_lock');
        if (!$lease) { return self::failure('busy', 'Prijava se već obrađuje. Sačekaj trenutak.', 409); }
        $identity_locks = array();
        try {
            $attempt = get_transient($key);
            if (!is_array($attempt) || empty($attempt['nonce']) || $attempt['created'] < time() - self::CHALLENGE_TTL
                || (int) $attempt['user_id'] !== get_current_user_id()) {
                return self::failure('session', 'Pokušaj je istekao. Ponovo izaberi Google prijavu.', 401);
            }
            $data = $request->get_json_params();
            $claims = self::verify_credential(is_array($data) ? ($data['credential'] ?? null) : null, $attempt['nonce']);
            if (is_wp_error($claims)) { return $claims; }
            foreach (array('subject' => $claims['sub'], 'email' => strtolower($claims['email'])) as $kind => $value) {
                $name = 'snd_gis_' . $kind . '_' . hash('sha256', $value);
                $identity_lease = DI_Account_Lock::acquire($name);
                if (!$identity_lease) { return self::failure('account_busy', 'Nalog se već obrađuje. Pokušaj ponovo.', 409); }
                $identity_locks[$name] = $identity_lease;
            }
            $result = self::resolve_user($claims, $attempt);
            if (is_wp_error($result)) { return $result; }
            if ($attempt['intent'] === 'login') {
                $policy = apply_filters('wp_authenticate_user', get_userdata($result['id']), '');
                if (is_wp_error($policy) || !($policy instanceof WP_User) || $policy->ID !== $result['id']) {
                    return self::failure('account_policy', 'Prijava ovom nalogu nije dozvoljena. Obrati se administratoru.', 403);
                }
            }
            delete_transient($key);
            self::cookie('');
            unset($_COOKIE[self::cookie_name()]);
            if ($attempt['intent'] === 'login') {
                $user = get_userdata($result['id']);
                wp_set_current_user($user->ID);
                wp_set_auth_cookie($user->ID, false, is_ssl());
                do_action('wp_login', $user->user_login, $user);
            }
            if ($result['created']) {
                do_action('snd_player_registered', $result['id']);
                wp_new_user_notification($result['id'], null, 'user');
            }
            return self::response(array('success' => true, 'linked' => $attempt['intent'] === 'link',
                'redirect' => DI_Accounts::url()));
        } finally {
            foreach ($identity_locks as $name => $identity_lease) { DI_Account_Lock::release($name, $identity_lease); }
            DI_Account_Lock::release($key . '_lock', $lease);
        }
    }

    public static function render($intent = 'login') {
        if (!self::enabled()) { return; }
        if ($intent === 'link' && get_user_meta(get_current_user_id(), self::SUBJECT_META, true)) {
            echo '<div class="di-google-connected"><span class="di-connected-icon" aria-hidden="true">✓</span><div class="di-google-copy"><h3>Google nalog</h3><p class="snd-google-linked">Google nalog je povezan.</p></div></div>';
            return;
        }
        $config = array('clientId' => self::settings()['client_id'], 'intent' => $intent,
            'challengeUrl' => rest_url('dnevne-igre/v1/google-identity/challenge'),
            'loginUrl' => rest_url('dnevne-igre/v1/google-identity'),
            'restNonce' => is_user_logged_in() ? wp_create_nonce('wp_rest') : '');
        echo '<div class="snd-google-identity" data-snd-google-identity data-di-google data-config="' . esc_attr(wp_json_encode($config)) . '">';
        if ($intent === 'link') { echo '<div class="di-google-copy"><h3>Poveži Google nalog</h3><p>Prijava bez lozinke, na svim našim igrama.</p></div><div class="di-google-actions">'; }
        echo '<div data-google-button></div><p data-google-status role="status" aria-live="polite">Učitavanje Google prijave…</p>';
        echo '<button type="button" class="snd-google-retry" data-google-retry hidden>Pokušaj ponovo</button>';
        if ($intent === 'link') echo '</div>';
        echo '</div>';
        self::enqueue();
    }

    private static function enqueue() {
        wp_enqueue_script('di-google-identity', plugins_url('../assets/player-google-identity.js', __FILE__), array(), DNEVNE_IGRICE_VERSION, true);
        wp_enqueue_style('di-google-identity', plugins_url('../assets/player-google-identity.css', __FILE__), array(), DNEVNE_IGRICE_VERSION);
    }

    public static function assets() {
        if (self::enabled() && DI_Accounts::surface()) { self::enqueue(); }
    }

    public static function privacy_export($email, $page = 1) {
        $user = get_user_by('email', $email);
        $subject = $user ? get_user_meta($user->ID, self::SUBJECT_META, true) : '';
        $data = $subject ? array(array('group_id' => 'snd-google-identity', 'group_label' => 'Google prijava',
            'item_id' => 'snd-google-' . $user->ID,
            'data' => array(array('name' => 'Google identifikator naloga', 'value' => $subject)))) : array();
        return array('data' => $data, 'done' => true);
    }

    public static function clear_identity($user_id) {
        $removed = delete_user_meta($user_id, self::SUBJECT_META);
        global $wpdb;
        $table = $wpdb->prefix . 'social_users';
        if ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $wpdb->esc_like($table))) === $table) {
            $removed = $wpdb->delete($table, array('ID' => $user_id, 'type' => 'google')) > 0 || $removed;
        }
        return $removed;
    }

    public static function privacy_erase($email, $page = 1) {
        $user = get_user_by('email', $email);
        return array('items_removed' => $user ? self::clear_identity($user->ID) : false,
            'items_retained' => false, 'messages' => array(), 'done' => true);
    }
}

add_action('rest_api_init', array('DI_Google_Identity', 'register'));
add_action('wp_enqueue_scripts', array('DI_Google_Identity', 'assets'), 6);
add_action('deleted_user', array('DI_Google_Identity', 'clear_identity'));
add_filter('wp_privacy_personal_data_exporters', static function ($exporters) {
    $exporters['snd-google-identity'] = array('exporter_friendly_name' => 'Srbija na dlanu — Google prijava',
        'callback' => array('DI_Google_Identity', 'privacy_export'));
    return $exporters;
});
add_filter('wp_privacy_personal_data_erasers', static function ($erasers) {
    $erasers['snd-google-identity'] = array('eraser_friendly_name' => 'Srbija na dlanu — Google prijava',
        'callback' => array('DI_Google_Identity', 'privacy_erase'));
    return $erasers;
});
