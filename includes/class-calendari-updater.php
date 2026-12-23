<?php

defined('ABSPATH') || exit;

final class Calendari_Updater {
    private string $repository;

    private string $plugin_file;

    private bool $was_active_before_upgrade = false;

    private bool $was_network_active_before_upgrade = false;

    private ?string $successful_update_target = null;

    public function __construct(string $repository, string $plugin_file) {
        $this->repository = $repository;
        $this->plugin_file = $plugin_file;
        $this->synchronize_update_caches();
        add_filter('pre_set_site_transient_update_plugins', array($this, 'check_for_update'));
        add_filter('plugins_api', array($this, 'provide_plugin_information'), 10, 3);
        add_action('in_plugin_update_message-' . plugin_basename($plugin_file), array($this, 'render_update_message'), 10, 2);
        add_action('admin_print_footer_scripts', array($this, 'print_author_link_script'));
        add_filter('upgrader_pre_download', array($this, 'verify_update_package'), 10, 4);
        add_filter('upgrader_pre_install', array($this, 'remember_activation_before_upgrade'), 9, 2);
        add_filter('upgrader_install_package_result', array($this, 'capture_successful_update_install'), 999, 2);
        add_action('upgrader_process_complete', array($this, 'restore_activation_after_upgrade'), 10, 2);
    }

    public function remember_activation_before_upgrade(mixed $response, array $hook_extra): mixed {
        if (is_wp_error($response)) {
            return $response;
        }

        $plugin_basename = plugin_basename($this->plugin_file);
        $updated_plugin = (string) ($hook_extra['plugin'] ?? '');
        if ($plugin_basename !== $updated_plugin) {
            return $response;
        }

        $this->successful_update_target = null;
        $this->was_network_active_before_upgrade = is_plugin_active_for_network($plugin_basename);
        $this->was_active_before_upgrade = $this->was_network_active_before_upgrade || is_plugin_active($plugin_basename);

        return $response;
    }

    public function capture_successful_update_install(mixed $result, array $hook_extra): mixed {
        $plugin_basename = plugin_basename($this->plugin_file);
        if ($plugin_basename !== (string) ($hook_extra['plugin'] ?? '')) {
            return $result;
        }

        $this->successful_update_target = null;
        if (is_wp_error($result) || !is_array($result)
            || 'calendari' !== (string) ($result['destination_name'] ?? '')
            || !in_array('calendari.php', (array) ($result['source_files'] ?? array()), true)
        ) {
            return $result;
        }

        $installed_basename = 'calendari/calendari.php';
        $installed_path = WP_PLUGIN_DIR . '/' . $installed_basename;
        if (!is_file($installed_path)) {
            return $result;
        }

        if (!function_exists('get_plugin_data')) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }
        $installed_data = get_plugin_data($installed_path, false, false);
        if ('Calendari' === ($installed_data['Name'] ?? '')) {
            $this->successful_update_target = $installed_basename;
        }

        return $result;
    }

    public function restore_activation_after_upgrade(mixed $upgrader, array $options): void {
        if (!$this->was_active_before_upgrade
            || 'update' !== ($options['action'] ?? '')
            || 'plugin' !== ($options['type'] ?? '')
            || !is_object($upgrader)
        ) {
            return;
        }

        $plugin_basename = plugin_basename($this->plugin_file);
        $updated_plugins = array_filter(array(
            (string) ($options['plugin'] ?? ''),
            ...(array) ($options['plugins'] ?? array()),
        ));
        if (!in_array($plugin_basename, $updated_plugins, true)) {
            return;
        }

        $installed_basename = $this->successful_update_target;
        if ('calendari/calendari.php' !== $installed_basename
            || !is_file(WP_PLUGIN_DIR . '/' . $installed_basename)
        ) {
            return;
        }

        $network_wide = $this->was_network_active_before_upgrade;
        $this->was_active_before_upgrade = false;
        $this->was_network_active_before_upgrade = false;
        $this->successful_update_target = null;

        if (is_plugin_active($plugin_basename) || is_plugin_active_for_network($plugin_basename)) {
            deactivate_plugins($plugin_basename, true, null);
        }

        if (is_plugin_active($installed_basename) || is_plugin_active_for_network($installed_basename)) {
            return;
        }

        if (!function_exists('activate_plugin')) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }
        $activation_result = activate_plugin($installed_basename, '', $network_wide);
        if (is_wp_error($activation_result)) {
            $this->log_activation_recovery_error(
                sprintf(
                    'Could not reactivate %s after a successful upgrade: %s',
                    $installed_basename,
                    implode(' ', $activation_result->get_error_messages())
                )
            );
        }
    }

    private function log_activation_recovery_error(string $message): void {
        error_log('Calendari updater activation recovery failed: ' . $message);
    }

    private function synchronize_update_caches(): void {
        $cached_version = (string) get_option('calendari_update_cache_version', '');
        if (CALENDARI_VERSION === $cached_version) {
            return;
        }

        delete_site_transient('update_plugins');
        delete_transient('calendari_github_latest_release');
        update_option('calendari_update_cache_version', CALENDARI_VERSION);
    }

    public function check_for_update(mixed $transient): mixed {
        if (!is_object($transient) || empty($transient->checked)) {
            return $transient;
        }

        $plugin_basename = plugin_basename($this->plugin_file);
        if (!isset($transient->checked[$plugin_basename])) {
            return $transient;
        }

        if (!isset($transient->no_update) || !is_array($transient->no_update)) {
            $transient->no_update = array();
        }
        if (!isset($transient->response) || !is_array($transient->response)) {
            $transient->response = array();
        }
        $existing_response = $transient->response[$plugin_basename] ?? null;
        $existing_version = is_object($existing_response)
            ? (string) ($existing_response->new_version ?? '')
            : (is_array($existing_response) ? (string) ($existing_response['new_version'] ?? '') : '');
        if ('' === $existing_version || !version_compare($existing_version, CALENDARI_VERSION, '>')) {
            unset($transient->response[$plugin_basename]);
        }
        $transient->no_update[$plugin_basename] = $this->build_update_data($plugin_basename, CALENDARI_VERSION, '');

        $force_check = isset($_GET['force-check']);
        if ($force_check) {
            delete_transient('calendari_github_latest_release');
        }
        $release = $force_check ? false : get_transient('calendari_github_latest_release');
        if (false === $release) {
            $response = wp_remote_get(
                'https://api.github.com/repos/' . rawurlencode(strtok($this->repository, '/')) . '/'. rawurlencode(substr($this->repository, strpos($this->repository, '/') + 1)) . '/releases/latest',
                array(
                    'timeout' => 8,
                    'headers' => array(
                        'Accept' => 'application/vnd.github+json',
                        'User-Agent' => 'Calendari-WordPress-Plugin',
                        'X-GitHub-Api-Version' => '2022-11-28',
                    ),
                )
            );
            if (is_wp_error($response) || 200 !== wp_remote_retrieve_response_code($response)) {
                return $transient;
            }
            $release = json_decode(wp_remote_retrieve_body($response), true);
            if (!is_array($release) || empty($release['tag_name']) || empty($release['assets'])) {
                return $transient;
            }
            set_transient('calendari_github_latest_release', $release, HOUR_IN_SECONDS);
        }

        $version = ltrim(sanitize_text_field((string) ($release['tag_name'] ?? '')), 'vV');
        if ('' === $version || !version_compare($version, CALENDARI_VERSION, '>')) {
            unset($transient->response[$plugin_basename]);
            return $transient;
        }

        $package = '';
        $package_checksum = '';
        foreach ((array) ($release['assets'] ?? array()) as $asset) {
            $asset_name = (string) ($asset['name'] ?? '');
            if (preg_match('/^Calendari[ .-]+' . preg_quote($version, '/') . '\.zip$/i', $asset_name)) {
                $package_url = esc_url_raw((string) ($asset['browser_download_url'] ?? ''));
                $package_parts = wp_parse_url($package_url);
                $repository_parts = explode('/', $this->repository, 2);
                $expected_path = '/' . ($repository_parts[0] ?? '') . '/' . ($repository_parts[1] ?? '')
                    . '/releases/download/v' . $version . '/' . $asset_name;
                $digest = (string) ($asset['digest'] ?? '');
                if (!is_array($package_parts)
                    || 'https' !== strtolower((string) ($package_parts['scheme'] ?? ''))
                    || 'github.com' !== strtolower((string) ($package_parts['host'] ?? ''))
                    || isset($package_parts['user'])
                    || isset($package_parts['pass'])
                    || isset($package_parts['port'])
                    || isset($package_parts['query'])
                    || isset($package_parts['fragment'])
                    || rawurldecode((string) ($package_parts['path'] ?? '')) !== $expected_path
                    || !preg_match('/^sha256:([a-f0-9]{64})$/i', $digest, $digest_match)
                ) {
                    unset($transient->response[$plugin_basename]);
                    return $transient;
                }

                $package = $package_url;
                $package_checksum = strtolower($digest_match[1]);
                break;
            }
        }
        if ('' === $package) {
            unset($transient->response[$plugin_basename]);
            return $transient;
        }

        unset($transient->no_update[$plugin_basename]);
        $transient->response[$plugin_basename] = $this->build_update_data($plugin_basename, $version, $package, $package_checksum);

        return $transient;
    }

    public function provide_plugin_information(mixed $result, string $action, mixed $args): mixed {
        if ('plugin_information' !== $action || !is_object($args) || 'calendari' !== (string) ($args->slug ?? '')) {
            return $result;
        }

        $new_version = $this->pending_update_version();
        $remote = '' !== $new_version ? $this->fetch_remote_changelog($new_version) : '';

        return (object) array(
            'name' => 'Calendari',
            'slug' => 'calendari',
            'version' => '' !== $remote ? $new_version : CALENDARI_VERSION,
            'author' => '<a href="https://www.linkedin.com/in/latinof" target="_blank" rel="noopener noreferrer">LatinoF</a>',
            'author_profile' => 'https://www.linkedin.com/in/latinof',
            'homepage' => 'https://github.com/' . $this->repository,
            'requires' => '6.0',
            'requires_php' => '8.0',
            'sections' => array(
                'description' => '<p>' . esc_html__('Importa i calendari accademici e visualizza calendari filtrabili tramite shortcode.', 'calendari') . '</p>',
                'changelog' => $this->render_changelog_html('' !== $remote ? $remote : $this->read_local_changelog()),
            ),
        );
    }

    private function pending_update_version(): string {
        $updates = get_site_transient('update_plugins');
        $update = is_object($updates) ? ($updates->response[plugin_basename($this->plugin_file)] ?? null) : null;
        $version = is_object($update) ? (string) ($update->new_version ?? '') : '';

        return '' !== $version && version_compare($version, CALENDARI_VERSION, '>') ? $version : '';
    }

    private function read_local_changelog(): string {
        $path = plugin_dir_path($this->plugin_file) . 'CHANGELOG-IT.md';

        return is_readable($path) ? (string) file_get_contents($path) : '';
    }

    private function fetch_remote_changelog(string $version): string {
        $key = 'calendari_changelog_it_' . md5($version);
        $cached = get_transient($key);
        if (is_string($cached)) {
            return $cached;
        }
        $response = wp_remote_get(
            'https://raw.githubusercontent.com/' . $this->repository . '/v' . rawurlencode($version) . '/CHANGELOG-IT.md',
            array('timeout' => 8, 'headers' => array('User-Agent' => 'Calendari-WordPress-Plugin'))
        );
        if (is_wp_error($response) || 200 !== wp_remote_retrieve_response_code($response)) {
            // An empty value stops every admin page from waiting for GitHub again while it is not reachable.
            set_transient($key, '', 15 * MINUTE_IN_SECONDS);

            return '';
        }
        $body = (string) wp_remote_retrieve_body($response);
        if (false === strpos($body, '## v' . $version)) {
            return '';
        }
        set_transient($key, $body, DAY_IN_SECONDS);

        return $body;
    }

    public function render_update_message(array $plugin_data, object $response): void {
        $version = (string) ($response->new_version ?? '');
        $content = '' !== $version ? $this->fetch_remote_changelog($version) : '';
        if ('' === $content) {
            return;
        }
        $notes = array();
        foreach (preg_split('/\R(?=## v)/', str_replace("\r\n", "\n", $content)) as $block) {
            if (!preg_match('/^## v(\S+) - /', $block, $heading)
                || !version_compare($heading[1], CALENDARI_VERSION, '>')
                || version_compare($heading[1], $version, '>')
            ) {
                continue;
            }
            foreach (explode("\n", $block) as $line) {
                $line = trim($line);
                if ('' !== $line && 0 !== strpos($line, '#') && 0 !== strpos($line, '**') && 0 !== strpos($line, '- ')) {
                    $notes[] = $heading[1] . ': ' . $line;
                    break;
                }
            }
        }
        if (!$notes) {
            return;
        }
        echo '<br><strong>' . esc_html__('Novità:', 'calendari') . '</strong> ' . esc_html(implode(' · ', array_slice($notes, 0, 5)));
    }

    public function print_author_link_script(): void {
        global $pagenow;

        if (!in_array((string) $pagenow, array('plugins.php', 'plugin-install.php'), true)) {
            return;
        }
        echo '<script>document.querySelectorAll(\'a[href*="linkedin.com/in/latinof"]\').forEach(function (link) { link.target = "_blank"; link.rel = "noopener noreferrer"; });</script>';
    }

    private function render_changelog_html(string $content): string {
        if ('' === $content) {
            return '<p>' . esc_html__('Changelog non disponibile.', 'calendari') . '</p>';
        }

        $html = '';
        foreach (preg_split('/\R(?=## v)/', str_replace("\r\n", "\n", $content)) as $block) {
            if (!preg_match('/^## v(\S+) - (\S+)/', $block, $heading)) {
                continue;
            }
            $lines = array_values(array_filter(array_map('trim', explode("\n", $block)), static function (string $line): bool {
                return '' !== $line && 0 !== strpos($line, '## ');
            }));
            $html .= '<h4>' . esc_html($heading[1] . ' - ' . $heading[2]) . '</h4>';
            $items = '';
            foreach ($lines as $line) {
                if (0 === strpos($line, '- ')) {
                    $items .= '<li>' . esc_html(substr($line, 2)) . '</li>';
                } elseif (0 === strpos($line, '**Tipo:**')) {
                    $html .= '<p><em>' . esc_html(trim(substr($line, 9))) . '</em></p>';
                } else {
                    $html .= '<p>' . esc_html($line) . '</p>';
                }
            }
            if ('' !== $items) {
                $html .= '<ul>' . $items . '</ul>';
            }
        }

        return $html;
    }

    public function verify_update_package(mixed $reply, string $package, mixed $upgrader, array $hook_extra): mixed {
        if (false !== $reply
            || plugin_basename($this->plugin_file) !== (string) ($hook_extra['plugin'] ?? '')
        ) {
            return $reply;
        }

        $plugin_basename = plugin_basename($this->plugin_file);
        $updates = get_site_transient('update_plugins');
        $update = is_object($updates) ? ($updates->response[$plugin_basename] ?? null) : null;
        if (!is_object($update) || $package !== (string) ($update->package ?? '')) {
            return $reply;
        }

        $expected_checksum = (string) ($update->package_checksum ?? '');
        if (!preg_match('/^[a-f0-9]{64}$/i', $expected_checksum)) {
            return new WP_Error('calendari_update_checksum_missing', __('Il controllo di integrità del pacchetto di aggiornamento non è disponibile.', 'calendari'));
        }

        if (!function_exists('download_url')) {
            require_once ABSPATH . 'wp-admin/includes/file.php';
        }
        $download = download_url($package, 300);
        if (is_wp_error($download)) {
            return $download;
        }

        $actual_checksum = hash_file('sha256', $download);
        if (!is_string($actual_checksum) || !hash_equals(strtolower($expected_checksum), strtolower($actual_checksum))) {
            wp_delete_file($download);
            return new WP_Error('calendari_update_checksum_mismatch', __('Il pacchetto di aggiornamento non ha superato il controllo di integrità.', 'calendari'));
        }

        return $download;
    }

    private function build_update_data(string $plugin_basename, string $version, string $package, string $package_checksum = ''): object {
        return (object) array(
            'id' => 'https://github.com/' . $this->repository,
            'slug' => dirname($plugin_basename),
            'plugin' => $plugin_basename,
            'new_version' => $version,
            'url' => 'https://github.com/' . $this->repository,
            'package' => $package,
            'package_checksum' => $package_checksum,
            'tested' => '',
            'requires' => '6.0',
            'requires_php' => '8.0',
        );
    }
}
