<?php

defined('ABSPATH') || exit;

final class Calendari_Admin {
    private Calendari_DB $db;

    private Calendari_Degree_DB $degree_db;

    public function __construct(Calendari_DB $db, Calendari_Degree_DB $degree_db) {
        $this->db = $db;
        $this->degree_db = $degree_db;
        add_action('admin_menu', array($this, 'register_menu'));
        add_action('admin_init', array($this, 'handle_actions'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_assets'));
        add_action('admin_post_calendari_export_exams', array($this, 'handle_export_exams'));
        add_action('admin_post_calendari_export_exams_xlsx', array($this, 'handle_export_exams_xlsx'));
        add_action('admin_post_calendari_export_degree', array($this, 'handle_export_degree'));
        add_action('admin_post_calendari_export_degree_xlsx', array($this, 'handle_export_degree_xlsx'));
        add_action('wp_ajax_calendari_clear_log', array($this, 'handle_clear_log_ajax'));
        add_action('wp_ajax_calendari_revert_log', array($this, 'handle_revert_log_ajax'));
        add_action('in_admin_header', array($this, 'suppress_foreign_notices'), 0);
        add_action('admin_post_calendari_export_log', array($this, 'handle_export_log'));
        add_action('wp_ajax_calendari_filter_database', array($this, 'handle_filter_ajax'));
        add_action('wp_ajax_calendari_reset_graphics', array($this, 'handle_graphics_reset_ajax'));
        add_action('wp_ajax_calendari_shortcode_builder_options', array($this, 'handle_shortcode_builder_options_ajax'));
        add_action('wp_ajax_calendari_launcher_preview', array($this, 'handle_launcher_preview_ajax'));
        add_action('wp_ajax_calendari_shortcode_import', array($this, 'handle_shortcode_import_ajax'));
        add_action('wp_ajax_calendari_builder_note_groups', array($this, 'handle_builder_note_groups_ajax'));
        add_action('wp_ajax_calendari_save_exam_record', array($this, 'handle_exam_save_ajax'));
        add_action('wp_ajax_calendari_save_degree_session', array($this, 'handle_degree_save_ajax'));
    }

    public function suppress_foreign_notices(): void {
        $screen = function_exists('get_current_screen') ? get_current_screen() : null;
        if (!$screen || 'toplevel_page_calendari' !== $screen->id) {
            return;
        }

        remove_all_actions('admin_notices');
        remove_all_actions('all_admin_notices');
        remove_all_actions('user_admin_notices');
        remove_all_actions('network_admin_notices');
    }

    public function register_menu(): void {
        add_menu_page(
            __('Calendari', 'calendari'),
            __('Calendari', 'calendari'),
            'manage_options',
            'calendari',
            array($this, 'render_page'),
            'dashicons-calendar-alt',
            30
        );
    }

    public function print_font_preloads(): void {
        // These URLs must match the ones in assets/css/admin-fonts.css exactly, or the browser downloads the font twice.
        $fonts = array('nunito-latin.woff2', 'tabler-icons.woff2?v3.49.0');
        foreach ($fonts as $font) {
            printf("<link rel=\"preload\" href=\"%s\" as=\"font\" type=\"font/woff2\" crossorigin>\n", esc_url(CALENDARI_URL . 'assets/fonts/' . $font));
        }
    }

    public function enqueue_assets(string $hook): void {
        if ('toplevel_page_calendari' === $hook) {
            // Fonts and icons are shipped with the plugin and preloaded, so text and icons are ready at first paint.
            wp_enqueue_style('calendari-tabler-icons', CALENDARI_URL . 'assets/css/admin-fonts.css', array(), CALENDARI_VERSION);
            add_action('admin_head', array($this, 'print_font_preloads'), 1);
            $admin_style_dependencies = array('calendari-tabler-icons');
            if ('grafica' === sanitize_key(wp_unslash($_GET['tab'] ?? ''))) {
                wp_enqueue_style('calendari-format-preview', CALENDARI_URL . 'assets/css/calendari.css', array(), CALENDARI_VERSION);
                $admin_style_dependencies[] = 'calendari-format-preview';
            }
            wp_enqueue_style('calendari-admin', CALENDARI_URL . 'assets/css/admin.css', $admin_style_dependencies, CALENDARI_VERSION);
            wp_enqueue_script('calendari-admin', CALENDARI_URL . 'assets/js/admin.js', array(), CALENDARI_VERSION, true);
            wp_localize_script('calendari-admin', 'CalendariAdmin', array(
                'ajaxUrl' => admin_url('admin-ajax.php'),
                'filterNonce' => wp_create_nonce('calendari_filter_records'),
                'filterError' => __('Impossibile aggiornare i filtri. Riprova.', 'calendari'),
                'modalSaveError' => __('Impossibile salvare il record. Riprova.', 'calendari'),
                'dateFormat' => Calendari_Format::selected_date_format(),
                'builderNonce' => wp_create_nonce('calendari_shortcode_builder_options'),
                'builderOptionsError' => __('Impossibile caricare le opzioni per la tipologia selezionata.', 'calendari'),
            ));
            $colors = Calendari_Colors::derive($this->get_graphics_settings()['accent_color']);
            wp_add_inline_style('calendari-admin', sprintf(
                '.calendari-admin { --calendari-admin-accent: %s; --calendari-admin-deep: %s; --calendari-admin-soft: %s; --calendari-admin-surface: %s; --calendari-admin-card: %s; --calendari-admin-ink: %s; --calendari-admin-muted: %s; --calendari-admin-line: %s; --calendari-admin-contrast: %s; }',
                $colors['accent'],
                $colors['deep'],
                $colors['soft'],
                $colors['surface'],
                $colors['card'],
                $colors['ink'],
                $colors['muted'],
                $colors['line'],
                $colors['contrast']
            ));
        }
    }

    public function handle_actions(): void {
        if (!current_user_can('manage_options')) {
            return;
        }

        if (isset($_POST['calendari_import']) || isset($_POST['calendari_import_exams'])) {
            $this->handle_import();
        }

        if (!empty($_POST['calendari_degree_import']) || !empty($_POST['calendari_import_degree'])) {
            $this->handle_degree_import();
        }

        if (!empty($_POST['calendari_clear_exams'])) {
            $this->handle_clear_exams();
        }

        if (!empty($_POST['calendari_clear_degree'])) {
            $this->handle_clear_degree();
        }

        if (isset($_POST['calendari_save'])) {
            $this->handle_save();
        }

        if (isset($_POST['calendari_save_graphics'])) {
            $this->handle_graphics_save();
        } elseif (isset($_POST['calendari_generate_preview'])) {
            $this->handle_graphics_preview();
        }

        if (isset($_POST['calendari_degree_save'])) {
            $this->handle_degree_save();
        }

        if (isset($_POST['calendari_delete'])) {
            $this->handle_delete();
        }

        if (isset($_POST['calendari_visibility'])) {
            $this->handle_visibility();
        }

        if (isset($_POST['calendari_degree_delete'])) {
            $this->handle_degree_delete();
        }

        if (isset($_POST['calendari_degree_visibility'])) {
            $this->handle_degree_visibility();
        }
    }

    public function handle_filter_ajax(): void {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Permessi insufficienti.', 'calendari')), 403);
        }
        if (!check_ajax_referer('calendari_filter_records', 'nonce', false)) {
            wp_send_json_error(array('message' => __('Richiesta scaduta. Ricarica la pagina.', 'calendari')), 403);
        }

        $tab = sanitize_key($this->ajax_filter_value('tab'));
        $page = max(1, absint($this->ajax_filter_value('paged')));
        $per_page = 25;

        if ('registro' === $tab) {
            $filters = $this->log_filters_from(function (string $key): string {
                return $this->ajax_filter_value($key);
            });
            $total = Calendari_Log::count($filters);
            $rows = Calendari_Log::list($filters, $per_page, ($page - 1) * $per_page);
            ob_start();
            $this->render_log_results($rows);
            $html = (string) ob_get_clean();
            wp_send_json_success(array(
                'html' => $html,
                'total' => $total,
                'page' => $page,
                'next_page' => $page + 1,
                'has_more' => $page * $per_page < $total,
            ));
        }

        if ('database_laurea' === $tab) {
            $filters = array(
                'aa_id' => Calendari_Format::normalize_academic_year_id($this->ajax_filter_value('aa_id')),
                'mese' => Calendari_Format::normalize_month_year($this->ajax_filter_value('mese')),
                'data' => $this->ajax_filter_value('data'),
                'sede' => $this->ajax_filter_value('sede'),
            );
            $aa_values = $this->degree_db->distinct_aa_ids();
            if ('' !== $filters['aa_id'] && !in_array($filters['aa_id'], $aa_values, true)) {
                $filters['aa_id'] = '';
            }
            $month_values = $this->degree_db->distinct_months();
            if ($filters['mese'] && !in_array($filters['mese'], $month_values, true)) {
                $filters['mese'] = '';
            }
            $date_values = $this->degree_db->distinct_dates();
            if ('' !== $filters['data'] && !in_array($filters['data'], $date_values, true)) {
                $filters['data'] = '';
            }
            $venue_values = $this->degree_db->distinct_venues();
            if ('' !== $filters['sede'] && !in_array($filters['sede'], $venue_values, true)) {
                $filters['sede'] = '';
            }

            $total = $this->degree_db->count($filters);
            $records = $this->degree_db->list($filters, $per_page, ($page - 1) * $per_page);
            ob_start();
            $this->render_degree_session_results($records, $total, $page, $filters);
            $html = (string) ob_get_clean();
            wp_send_json_success(array(
                'html' => $html,
                'total' => $total,
                'page' => $page,
                'next_page' => $page + 1,
                'has_more' => $page * $per_page < $total,
            ));
        }

        if ('database_esami' === $tab) {
            $filters = array(
                'aa_id' => Calendari_Format::normalize_academic_year_id($this->ajax_filter_value('aa_id')),
                'tipo_corso' => Calendari_Format::normalize_course_type($this->ajax_filter_value('tipo_corso')),
                'gruppo' => $this->ajax_filter_value('gruppo'),
                'tipo_prova' => $this->ajax_filter_value('tipo_prova'),
                'tipo_appello' => $this->ajax_filter_value('tipo_appello'),
                'mese' => Calendari_Format::normalize_month_year($this->ajax_filter_value('mese')),
            );
            $aa_values = $this->db->distinct_aa_ids();
            if ('' !== $filters['aa_id'] && !in_array($filters['aa_id'], $aa_values, true)) {
                $filters['aa_id'] = '';
            }
            $course_options = Calendari_Format::course_type_options($this->db->distinct_course_types($filters['aa_id']));
            $course_values = array_column($course_options, 'value');
            if ('' !== $filters['tipo_corso'] && !in_array($filters['tipo_corso'], $course_values, true)) {
                $filters['tipo_corso'] = '';
            }
            $group_values = $this->db->distinct_group_names($filters['aa_id'], $filters['tipo_corso']);
            if ('' !== $filters['gruppo'] && !in_array($filters['gruppo'], $group_values, true)) {
                $filters['gruppo'] = '';
            }
            $exam_type_values = array_map(static function (string $value): string {
                return '' === $value ? '__empty' : $value;
            }, $this->db->distinct_exam_types());
            if ('' !== $filters['tipo_prova'] && !in_array($filters['tipo_prova'], $exam_type_values, true)) {
                $filters['tipo_prova'] = '';
            }
            if (!in_array($filters['tipo_appello'], array('', 'Ordinario', 'Straordinario'), true)) {
                $filters['tipo_appello'] = '';
            }
            $month_values = $this->db->distinct_months();
            if ($filters['mese'] && !in_array($filters['mese'], $month_values, true)) {
                $filters['mese'] = '';
            }

            $total = $this->db->count($filters);
            $records = $this->db->list($filters, $per_page, ($page - 1) * $per_page);
            ob_start();
            $this->render_exam_repository_results($records, $total, $page, $filters);
            $html = (string) ob_get_clean();
            wp_send_json_success(array(
                'html' => $html,
                'total' => $total,
                'page' => $page,
                'next_page' => $page + 1,
                'has_more' => $page * $per_page < $total,
            ));
        }

        wp_send_json_error(array('message' => __('Sezione di filtro non valida.', 'calendari')), 400);
    }

    private function ajax_filter_value(string $key): string {
        $value = wp_unslash($_POST[$key] ?? '');

        return is_scalar($value) ? sanitize_text_field((string) $value) : '';
    }

    public function handle_exam_save_ajax(): void {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Non hai i permessi per modificare gli appelli.', 'calendari')), 403);
        }
        if (!check_ajax_referer('calendari_save', 'calendari_nonce', false)) {
            wp_send_json_error(array('message' => __('La richiesta è scaduta. Ricarica la pagina e riprova.', 'calendari')), 403);
        }

        $id = absint(wp_unslash($_POST['id'] ?? 0));
        $values = array();
        foreach (Calendari_Importer::HEADERS as $header) {
            $raw_value = wp_unslash($_POST[strtolower($header)] ?? '');
            $values[$header] = is_scalar($raw_value) ? sanitize_text_field((string) $raw_value) : '';
        }
        $validation = Calendari_Importer::validate_values($values);
        if ($validation['errors']) {
            wp_send_json_error(array('message' => implode(' ', $validation['errors']), 'errors' => $validation['errors']), 400);
        }

        $record = $validation['record'];
        $raw_tipo_appello = wp_unslash($_POST['tipo_appello'] ?? 'ordinario');
        $record['tipo_appello'] = 'straordinario' === sanitize_key(is_scalar($raw_tipo_appello) ? (string) $raw_tipo_appello : '')
            ? 'Straordinario'
            : 'Ordinario';
        $raw_extraordinary_note = wp_unslash($_POST['nota_straordinario'] ?? '');
        $record['nota_straordinario'] = sanitize_textarea_field(is_scalar($raw_extraordinary_note) ? (string) $raw_extraordinary_note : '');
        $booking_dates_tbd = wp_unslash($_POST['booking_dates_tbd'] ?? '');
        $record['booking_dates_tbd'] = !Calendari_Format::has_booking_dates($record)
            || (is_scalar($booking_dates_tbd) && '1' === (string) $booking_dates_tbd) ? 1 : 0;
        $old_record = $id ? $this->db->find($id) : $this->db->find_by_identity($record);
        $saved = $id ? $this->db->update($id, $record) : $this->db->upsert($record);
        if (false === $saved) {
            wp_send_json_error(array('message' => __('Impossibile salvare l’appello.', 'calendari')), 500);
        }

        $saved_record = $id ? $this->db->find($id) : $this->db->find_by_identity($record);
        if (!$saved_record) {
            wp_send_json_error(array('message' => __('L’appello è stato salvato, ma non è stato possibile ricaricarlo. Ricarica la pagina.', 'calendari')), 500);
        }
        $this->log_exam_save($old_record, $saved_record);

        ob_start();
        $this->render_exam_repository_results(array($saved_record), 1, 1, array());
        $html = (string) ob_get_clean();
        wp_send_json_success(array(
            'id' => (int) $saved_record['id'],
            'html' => $html,
            'matches_filters' => $this->exam_record_matches_return_filters($saved_record),
            'is_new' => !$id,
            'message' => __('Appello salvato.', 'calendari'),
        ));
    }

    public function handle_degree_save_ajax(): void {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Non hai i permessi per modificare le Sessioni di Laurea.', 'calendari')), 403);
        }
        if (!check_ajax_referer('calendari_degree_save', 'calendari_degree_nonce', false)) {
            wp_send_json_error(array('message' => __('La richiesta è scaduta. Ricarica la pagina e riprova.', 'calendari')), 403);
        }

        $id = absint(wp_unslash($_POST['id'] ?? 0));
        $record = array(
            'aa_id' => Calendari_Format::normalize_academic_year_id(sanitize_text_field(wp_unslash($_POST['aa_id'] ?? ''))),
            'data' => Calendari_Importer::normalize_date(wp_unslash($_POST['data'] ?? '')),
            'sede' => sanitize_text_field(wp_unslash($_POST['sede'] ?? '')),
        );
        $errors = array();
        if ('' === $record['aa_id']) {
            $errors[] = __('AA_ID è obbligatorio.', 'calendari');
        }
        if ('' === $record['data'] || null === Calendari_Format::month_from_date($record['data'])) {
            $errors[] = __('DATA deve essere una data valida.', 'calendari');
        } else {
            $record['mese'] = Calendari_Format::month_from_date($record['data']);
        }
        if ('' === $record['sede']) {
            $errors[] = __('SEDE è obbligatoria.', 'calendari');
        }
        if ($errors) {
            wp_send_json_error(array('message' => implode(' ', $errors), 'errors' => $errors), 400);
        }

        $old_record = $id ? $this->degree_db->find($id) : null;
        $saved = $id ? $this->degree_db->update($id, $record) : $this->degree_db->insert($record);
        if (false === $saved) {
            wp_send_json_error(array('message' => __('Impossibile salvare la Sessione di Laurea.', 'calendari')), 500);
        }
        $record_id = $id ? $id : (int) $saved;
        $saved_record = $this->degree_db->find($record_id);
        if (!$saved_record) {
            wp_send_json_error(array('message' => __('La Sessione di Laurea è stata salvata, ma non è stato possibile ricaricarla. Ricarica la pagina.', 'calendari')), 500);
        }
        $this->log_degree_save($old_record, $saved_record);

        ob_start();
        $this->render_degree_session_results(array($saved_record), 1, 1, array());
        $html = (string) ob_get_clean();
        wp_send_json_success(array(
            'id' => (int) $saved_record['id'],
            'html' => $html,
            'matches_filters' => $this->degree_record_matches_return_filters($saved_record),
            'is_new' => !$id,
            'message' => __('Sessione di Laurea salvata.', 'calendari'),
        ));
    }

    private function log_exam_save(?array $old, array $new): void {
        $id = (int) ($new['id'] ?? 0);
        if (!$old) {
            Calendari_Log::record('creato', 'appelli', $id, sprintf(__('Appello creato: %s', 'calendari'), Calendari_Log::exam_label($new)), array(), array('type' => 'create'));
            return;
        }
        $changes = Calendari_Log::diff(Calendari_Log::exam_fields(), $old, $new);
        if ($changes) {
            Calendari_Log::record('modificato', 'appelli', $id, sprintf(__('Appello modificato: %s', 'calendari'), Calendari_Log::exam_label($new)), $changes, array('type' => 'edit', 'values' => array_column($changes, 'raw_old', 'key')));
        }
    }

    private function log_degree_save(?array $old, array $new): void {
        $id = (int) ($new['id'] ?? 0);
        if (!$old) {
            Calendari_Log::record('creato', 'laurea', $id, sprintf(__('Sessione di Laurea creata: %s', 'calendari'), Calendari_Log::degree_label($new)), array(), array('type' => 'create'));
            return;
        }
        $changes = Calendari_Log::diff(Calendari_Log::degree_fields(), $old, $new);
        if ($changes) {
            Calendari_Log::record('modificato', 'laurea', $id, sprintf(__('Sessione di Laurea modificata: %s', 'calendari'), Calendari_Log::degree_label($new)), $changes, array('type' => 'edit', 'values' => array_column($changes, 'raw_old', 'key')));
        }
    }

    private function log_filters_from(callable $get): array {
        $filters = array(
            'utente' => absint($get('utente')),
            'azione' => sanitize_key($get('azione')),
            'elemento' => sanitize_key($get('elemento')),
            'mese' => preg_match('/^\d{4}-\d{2}$/', $get('mese')) ? $get('mese') : '',
        );
        if (!isset(Calendari_Log::action_labels()[$filters['azione']])) {
            $filters['azione'] = '';
        }
        if (!isset(Calendari_Log::entity_labels()[$filters['elemento']])) {
            $filters['elemento'] = '';
        }

        return $filters;
    }

    private function render_log_results(array $rows): void {
        if (!$rows) {
            echo '<p>' . esc_html__('Nessuna attività registrata.', 'calendari') . '</p>';
            return;
        }
        $actions = Calendari_Log::action_labels();
        $entities = Calendari_Log::entity_labels();
        ?>
        <div class="calendari-admin-table-wrap">
            <table class="calendari-admin-table calendari-log-table">
                <colgroup><col data-col="when"><col data-col="user"><col data-col="action"><col data-col="entity"><col data-col="detail"><col class="calendari-actions-column"></colgroup>
                <thead><tr><th data-col="when"><?php esc_html_e('Data e ora', 'calendari'); ?></th><th data-col="user"><?php esc_html_e('Utente', 'calendari'); ?></th><th data-col="action"><?php esc_html_e('Azione', 'calendari'); ?></th><th data-col="entity"><?php esc_html_e('Elemento', 'calendari'); ?></th><th data-col="detail"><?php esc_html_e('Dettaglio', 'calendari'); ?></th><th class="calendari-actions-column"><?php esc_html_e('Azioni', 'calendari'); ?></th></tr></thead>
                <tbody>
                    <?php foreach ($rows as $row) : ?>
                        <tr data-record-id="<?php echo esc_attr($row['id']); ?>">
                            <td data-col="when"><?php echo esc_html(mysql2date('d/m/Y H:i:s', (string) $row['created_at'])); ?></td>
                            <td data-col="user"><?php echo esc_html($row['user_name']); ?></td>
                            <td data-col="action"><?php echo esc_html($actions[$row['log_action']] ?? $row['log_action']); ?></td>
                            <td data-col="entity"><?php echo esc_html($entities[$row['log_entity']] ?? $row['log_entity']); ?></td>
                            <td data-col="detail" class="calendari-log-detail">
                                <?php echo esc_html($row['summary']); ?>
                                <?php foreach (Calendari_Log::changes_of($row) as $change) : ?>
                                    <br><span class="calendari-log-change"><?php echo esc_html(sprintf(__('%1$s: da %2$s a %3$s', 'calendari'), $change['field'] ?? '', $change['old'] ?? '', $change['new'] ?? '')); ?></span>
                                <?php endforeach; ?>
                            </td>
                            <td class="calendari-actions-column">
                                <?php $can_revert = !empty($row['revert_data']); $is_reverted = !empty($row['reverted_at']); ?>
                                <?php if ($can_revert) : ?>
                                    <div class="calendari-degree-actions">
                                        <button type="button" class="calendari-icon-button calendari-icon-button-edit" data-log-revert data-id="<?php echo esc_attr($row['id']); ?>" <?php disabled($is_reverted); ?> aria-label="<?php echo esc_attr($is_reverted ? __('Operazione già annullata', 'calendari') : __('Annulla questa operazione', 'calendari')); ?>" title="<?php echo esc_attr($is_reverted ? __('Già annullata', 'calendari') : __('Annulla operazione', 'calendari')); ?>">
                                            <i class="ti ti-arrow-back-up" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
    }

    private function render_activity_log(): void {
        $filters = $this->log_filters_from(static function (string $key): string {
            $value = wp_unslash($_GET[$key] ?? '');
            return is_scalar($value) ? sanitize_text_field((string) $value) : '';
        });
        $user_options = array();
        foreach (Calendari_Log::users() as $user) {
            $user_options[] = array('value' => (string) $user['user_id'], 'label' => '' !== (string) $user['user_name'] ? (string) $user['user_name'] : __('Sconosciuto', 'calendari'));
        }
        $action_options = array();
        foreach (Calendari_Log::action_labels() as $value => $label) {
            $action_options[] = array('value' => $value, 'label' => $label);
        }
        $entity_options = array();
        foreach (Calendari_Log::entity_labels() as $value => $label) {
            $entity_options[] = array('value' => $value, 'label' => $label);
        }
        $month_options = array_map(static function (string $value): array {
            return array('value' => $value, 'label' => Calendari_Format::month_year_label($value));
        }, Calendari_Log::months());
        $has_filters = (bool) array_filter($filters);
        $page = 1;
        $per_page = 25;
        $total = Calendari_Log::count($filters);
        $rows = Calendari_Log::list($filters, $per_page, 0);
        $export_url = wp_nonce_url(add_query_arg(array_merge(array('action' => 'calendari_export_log'), array_filter($filters)), admin_url('admin-post.php')), 'calendari_export_log');
        ?>
        <div class="calendari-card">
            <div class="calendari-section-heading calendari-repository-heading">
                <h2><?php esc_html_e('Registro Attività', 'calendari'); ?></h2>
                <div class="calendari-log-heading-actions">
                    <button type="button" class="button calendari-log-clear-button" data-log-clear-open>
                        <i class="ti ti-trash" aria-hidden="true"></i>
                        <span><?php esc_html_e('Svuota registro', 'calendari'); ?></span>
                    </button>
                    <a class="button button-primary calendari-degree-add-button" href="<?php echo esc_url($export_url); ?>" data-log-export>
                        <i class="ti ti-file-type-csv" aria-hidden="true"></i>
                        <span><?php esc_html_e('Esporta CSV', 'calendari'); ?></span>
                    </a>
                </div>
            </div>
            <form method="get" class="calendari-filters" data-ajax-filters>
                <input type="hidden" name="page" value="calendari">
                <input type="hidden" name="tab" value="registro">
                <?php $this->render_searchable_filter('mese', 'Mese', '', 'Tutti i mesi', $month_options, $filters['mese']); ?>
                <?php $this->render_searchable_filter('utente', 'Utente', '', 'Tutti gli utenti', $user_options, $filters['utente'] ? (string) $filters['utente'] : ''); ?>
                <?php $this->render_searchable_filter('azione', 'Azione', '', 'Tutte le azioni', $action_options, $filters['azione']); ?>
                <?php $this->render_searchable_filter('elemento', 'Elemento', '', 'Tutti gli elementi', $entity_options, $filters['elemento']); ?>
                <button type="button" class="button calendari-icon-button calendari-filter-submit" data-clear-filters aria-label="<?php esc_attr_e('Cancella filtri', 'calendari'); ?>" title="<?php esc_attr_e('Cancella filtri', 'calendari'); ?>" <?php disabled(!$has_filters); ?>>
                    <i class="ti ti-filter-x" aria-hidden="true"></i>
                </button>
                <?php $this->render_column_view('log', array('when' => __('Data e ora', 'calendari'), 'user' => __('Utente', 'calendari'), 'action' => __('Azione', 'calendari'), 'entity' => __('Elemento', 'calendari'), 'detail' => __('Dettaglio', 'calendari'))); ?>
                <span class="screen-reader-text" data-filter-status role="status" aria-live="polite"></span>
            </form>
            <div class="calendari-filter-results" data-filter-results data-next-page="<?php echo esc_attr((string) ($page + 1)); ?>" data-has-more="<?php echo $page * $per_page < $total ? '1' : '0'; ?>" data-restore-pages="1" data-restore-scroll="0" aria-live="polite">
                <div data-filter-items><?php $this->render_log_results($rows); ?></div>
                <div class="calendari-infinite-scroll-status" data-infinite-scroll-status role="status" aria-live="polite"></div>
                <div class="calendari-infinite-scroll-sentinel" data-infinite-scroll-sentinel aria-hidden="true"></div>
            </div>
            <dialog class="calendari-reset-dialog" data-log-revert-dialog aria-labelledby="calendari-log-revert-title">
                <div class="calendari-reset-dialog-content">
                    <h3 id="calendari-log-revert-title"><?php esc_html_e('Conferma ripristino', 'calendari'); ?></h3>
                    <p data-reset-description><?php esc_html_e('Annullare questa operazione? Il record verrà riportato allo stato precedente.', 'calendari'); ?></p>
                    <p class="calendari-reset-dialog-error" data-log-dialog-error role="alert" hidden></p>
                    <div class="calendari-reset-dialog-actions">
                        <button type="button" class="button" data-log-dialog-cancel><i class="ti ti-x" aria-hidden="true"></i><span><?php esc_html_e('Annulla', 'calendari'); ?></span></button>
                        <button type="button" class="button button-primary" data-log-revert-confirm><i class="ti ti-arrow-back-up" aria-hidden="true"></i><span><?php esc_html_e('Ripristina', 'calendari'); ?></span></button>
                    </div>
                </div>
            </dialog>
            <dialog class="calendari-reset-dialog" data-log-clear-dialog aria-labelledby="calendari-log-clear-title">
                <div class="calendari-reset-dialog-content">
                    <h3 id="calendari-log-clear-title"><?php esc_html_e('Svuota registro', 'calendari'); ?></h3>
                    <p data-reset-description><?php esc_html_e('Scegli quale attività recente mantenere. Le voci più vecchie verranno eliminate definitivamente.', 'calendari'); ?></p>
                    <fieldset class="calendari-log-clear-options">
                        <legend class="screen-reader-text"><?php esc_html_e('Periodo da mantenere', 'calendari'); ?></legend>
                        <?php foreach (Calendari_Log::keep_options() as $value => $option) : ?>
                            <label><input type="radio" class="calendari-log-radio" name="calendari_log_keep" value="<?php echo esc_attr($value); ?>" <?php checked('24h', $value); ?>><span><?php echo esc_html(sprintf(__('Mantieni: %s', 'calendari'), $option['label'])); ?></span></label>
                        <?php endforeach; ?>
                    </fieldset>
                    <p class="calendari-reset-dialog-error" data-log-dialog-error role="alert" hidden></p>
                    <div class="calendari-reset-dialog-actions">
                        <button type="button" class="button" data-log-dialog-cancel><i class="ti ti-x" aria-hidden="true"></i><span><?php esc_html_e('Annulla', 'calendari'); ?></span></button>
                        <button type="button" class="button calendari-log-danger-confirm" data-log-clear-confirm><i class="ti ti-trash" aria-hidden="true"></i><span><?php esc_html_e('Svuota', 'calendari'); ?></span></button>
                    </div>
                </div>
            </dialog>
        </div>
        <?php
    }

    public function handle_clear_log_ajax(): void {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Permessi insufficienti.', 'calendari')), 403);
        }
        if (!check_ajax_referer('calendari_filter_records', 'nonce', false)) {
            wp_send_json_error(array('message' => __('Richiesta scaduta. Ricarica la pagina.', 'calendari')), 403);
        }
        $keep = sanitize_key(wp_unslash($_POST['keep'] ?? ''));
        $options = Calendari_Log::keep_options();
        if (!isset($options[$keep])) {
            wp_send_json_error(array('message' => __('Periodo non valido.', 'calendari')), 400);
        }
        $removed = Calendari_Log::purge_older_than($options[$keep]['seconds']);
        if (false === $removed) {
            wp_send_json_error(array('message' => __('Impossibile svuotare il registro.', 'calendari')), 500);
        }
        Calendari_Log::record('svuotamento', 'registro', 0, sprintf(__('Registro svuotato, periodo mantenuto: %1$s; %2$s voci rimosse.', 'calendari'), $options[$keep]['label'], number_format_i18n($removed)));
        wp_send_json_success(array('message' => __('Registro svuotato.', 'calendari')));
    }

    public function handle_revert_log_ajax(): void {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Permessi insufficienti.', 'calendari')), 403);
        }
        if (!check_ajax_referer('calendari_filter_records', 'nonce', false)) {
            wp_send_json_error(array('message' => __('Richiesta scaduta. Ricarica la pagina.', 'calendari')), 403);
        }
        $log_id = absint(wp_unslash($_POST['id'] ?? 0));
        $row = $log_id ? Calendari_Log::find($log_id) : null;
        $revert = $row ? Calendari_Log::revert_data_of($row) : array();
        if (!$row || !$revert) {
            wp_send_json_error(array('message' => __('Questa operazione non può essere annullata.', 'calendari')), 400);
        }
        if (!empty($row['reverted_at'])) {
            wp_send_json_error(array('message' => __('Questa operazione è già stata annullata.', 'calendari')), 409);
        }

        $is_exam = 'appelli' === $row['log_entity'];
        $db = $is_exam ? $this->db : $this->degree_db;
        $fields = $is_exam ? Calendari_Log::exam_fields() : Calendari_Log::degree_fields();
        $entity_id = (int) $row['entity_id'];
        $current = $entity_id ? $db->find($entity_id) : null;
        $type = (string) ($revert['type'] ?? '');
        $ok = false;
        $missing = __('Il record non esiste più, impossibile annullare.', 'calendari');

        if ('edit' === $type || 'visibility' === $type) {
            if (!$current) {
                wp_send_json_error(array('message' => $missing), 409);
            }
            if ('visibility' === $type) {
                $ok = false !== $db->set_hidden($entity_id, !empty($revert['hidden']));
            } else {
                $values = is_array($revert['values'] ?? null) ? $revert['values'] : array();
                $record = Calendari_Log::snapshot($current, $fields);
                foreach ($values as $key => $value) {
                    if (isset($fields[$key])) {
                        $record[$key] = (string) $value;
                    }
                }
                $ok = false !== $db->update($entity_id, $record);
            }
        } elseif ('create' === $type) {
            if (!$current) {
                wp_send_json_error(array('message' => $missing), 409);
            }
            $ok = false !== $db->delete($entity_id);
        } elseif ('delete' === $type) {
            $record = is_array($revert['record'] ?? null) ? $revert['record'] : array();
            $hidden = !empty($record['is_hidden']);
            $saved = $is_exam ? $db->upsert($record) : $db->insert($record);
            $ok = false !== $saved;
            if ($ok) {
                $restored = $is_exam ? $db->find_by_identity($record) : $db->find((int) $saved);
                if ($restored && $hidden) {
                    $db->set_hidden((int) $restored['id'], true);
                }
            }
        }

        if (!$ok) {
            wp_send_json_error(array('message' => __('Impossibile annullare l’operazione.', 'calendari')), 500);
        }
        Calendari_Log::mark_reverted($log_id);
        Calendari_Log::record('ripristino', (string) $row['log_entity'], $entity_id, sprintf(__('Annullata l’operazione del %1$s: %2$s', 'calendari'), mysql2date('d/m/Y H:i', (string) $row['created_at']), (string) $row['summary']));
        wp_send_json_success(array('message' => __('Operazione annullata.', 'calendari')));
    }

    public function handle_export_log(): void {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('Permessi insufficienti.', 'calendari'), '', array('response' => 403));
        }
        check_admin_referer('calendari_export_log');
        $filters = $this->log_filters_from(static function (string $key): string {
            $value = wp_unslash($_GET[$key] ?? '');
            return is_scalar($value) ? sanitize_text_field((string) $value) : '';
        });
        $actions = Calendari_Log::action_labels();
        $entities = Calendari_Log::entity_labels();
        Calendari_Log::record('esportazione', 'registro', 0, __('Esportazione del registro attività in formato CSV.', 'calendari'));
        $this->stream_csv_download(
            'calendari-registro-' . gmdate('Ymd') . '.csv',
            array('Data e ora', 'Utente', 'Azione', 'Elemento', 'ID elemento', 'Dettaglio', 'Modifiche'),
            static function (int $limit, int $offset) use ($filters): array {
                return Calendari_Log::list($filters, $limit, $offset);
            },
            static function (array $row) use ($actions, $entities): array {
                $changes = array();
                foreach (Calendari_Log::changes_of($row) as $change) {
                    $changes[] = sprintf('%1$s: da %2$s a %3$s', $change['field'] ?? '', $change['old'] ?? '', $change['new'] ?? '');
                }

                return array(
                    mysql2date('d/m/Y H:i:s', (string) $row['created_at']),
                    $row['user_name'],
                    $actions[$row['log_action']] ?? $row['log_action'],
                    $entities[$row['log_entity']] ?? $row['log_entity'],
                    $row['entity_id'],
                    $row['summary'],
                    implode(' | ', $changes),
                );
            }
        );
        exit;
    }

    private function get_return_filters(): array {
        $filters = wp_unslash($_POST['calendari_return_filters'] ?? array());
        if (!is_array($filters)) {
            return array();
        }

        foreach ($filters as $key => $value) {
            if (!is_scalar($value)) {
                unset($filters[$key]);
                continue;
            }
            $filters[$key] = sanitize_text_field((string) $value);
        }

        return $filters;
    }

    private function exam_record_matches_return_filters(array $record): bool {
        $filters = $this->get_return_filters();
        if ('' !== ($filters['aa_id'] ?? '')
            && Calendari_Format::normalize_academic_year_id((string) $record['aa_id']) !== Calendari_Format::normalize_academic_year_id((string) $filters['aa_id'])
        ) {
            return false;
        }
        if ('' !== ($filters['tipo_corso'] ?? '')
            && Calendari_Format::normalize_course_type((string) $record['tipo_corso']) !== Calendari_Format::normalize_course_type((string) $filters['tipo_corso'])
        ) {
            return false;
        }
        if ('' !== ($filters['gruppo'] ?? '')
            && (string) ($record['gruppo'] ?? '') !== (string) $filters['gruppo']
        ) {
            return false;
        }
        if ('__empty' === ($filters['tipo_prova'] ?? '')) {
            if ('' !== (string) ($record['tipo_prova'] ?? '')) {
                return false;
            }
        } elseif ('' !== ($filters['tipo_prova'] ?? '')
            && (string) ($record['tipo_prova'] ?? '') !== (string) $filters['tipo_prova']
        ) {
            return false;
        }
        if ('' !== ($filters['tipo_appello'] ?? '')
            && (string) ($record['tipo_appello'] ?? 'Ordinario') !== (string) $filters['tipo_appello']
        ) {
            return false;
        }
        $month = Calendari_Format::normalize_month_year((string) ($filters['mese'] ?? ''));
        if ('' !== $month && substr((string) $record['data_esami'], 0, 7) !== $month) {
            return false;
        }

        return true;
    }

    private function degree_record_matches_return_filters(array $record): bool {
        $filters = $this->get_return_filters();
        if ('' !== ($filters['aa_id'] ?? '')
            && Calendari_Format::normalize_academic_year_id((string) $record['aa_id']) !== Calendari_Format::normalize_academic_year_id((string) $filters['aa_id'])
        ) {
            return false;
        }
        $month = Calendari_Format::normalize_month_year((string) ($filters['mese'] ?? ''));
        if ('' !== $month && substr((string) $record['data'], 0, 7) !== $month) {
            return false;
        }
        foreach (array('data', 'sede') as $field) {
            if ('' !== ($filters[$field] ?? '') && (string) $record[$field] !== (string) $filters[$field]) {
                return false;
            }
        }

        return true;
    }

    public function handle_shortcode_builder_options_ajax(): void {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Permessi insufficienti.', 'calendari')), 403);
        }
        if (!check_ajax_referer('calendari_shortcode_builder_options', 'nonce', false)) {
            wp_send_json_error(array('message' => __('Richiesta scaduta. Ricarica la pagina.', 'calendari')), 403);
        }

        $tipologia = sanitize_key($this->ajax_filter_value('builder_tipologia'));
        if (!in_array($tipologia, array('esami', 'laurea'), true)) {
            wp_send_json_error(array('message' => __('Tipologia di calendario non valida.', 'calendari')), 400);
        }

        $academic_years = 'laurea' === $tipologia ? $this->degree_db->distinct_aa_ids() : $this->db->distinct_aa_ids();
        $aa_id = Calendari_Format::normalize_academic_year_id($this->ajax_filter_value('builder_aa_id'));
        if ('' !== $aa_id && !in_array($aa_id, $academic_years, true)) {
            $aa_id = '';
        }
        $course_types = 'esami' === $tipologia ? $this->db->distinct_course_types($aa_id) : array();

        wp_send_json_success(array(
            'academic_years' => array_map(static function (string $value): array { return array('value' => $value, 'label' => Calendari_Format::academic_year_label($value)); }, array_values($academic_years)),
            'course_types' => Calendari_Format::course_type_options($course_types),
        ));
    }

    private function render_date_picker_field(string $id, string $name, string $label, bool $required = false, bool $show_markers = false): void {
        $marker_labels = array(
            'calendari-exam-modal-booking-open' => array('open', __('Apertura prenotazioni', 'calendari')),
            'calendari-exam-modal-booking-close' => array('close', __('Chiusura prenotazioni', 'calendari')),
            'calendari-exam-modal-date' => array('exam', __('Data esame', 'calendari')),
            'calendari-exam-modal-pw-deadline' => array('pw', __('Consegna PW', 'calendari')),
        );
        $markers = array();
        if ($show_markers) {
            foreach ($marker_labels as $marker_id => $marker) {
                if ($marker_id !== $id) {
                    $markers[] = array('id' => $marker_id, 'type' => $marker[0], 'label' => $marker[1]);
                }
            }
        }
        $display_id = $id . '-display';
        ?>
        <div class="calendari-date-field" data-date-picker data-date-required="<?php echo $required ? '1' : '0'; ?>"<?php echo $markers ? ' data-date-markers="' . esc_attr(wp_json_encode($markers)) . '"' : ''; ?>>
            <label for="<?php echo esc_attr($display_id); ?>"><span><?php echo esc_html($label); ?></span></label>
            <div class="calendari-date-picker-control">
                <input type="text" id="<?php echo esc_attr($display_id); ?>" class="calendari-date-picker-display" data-date-display autocomplete="off" inputmode="numeric" placeholder="GG/MM/AAAA" aria-haspopup="dialog" aria-expanded="false">
                <input type="hidden" id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($name); ?>" data-date-value>
                <button type="button" class="calendari-date-picker-trigger" data-date-toggle aria-label="<?php esc_attr_e('Scegli la data', 'calendari'); ?>">
                    <i class="ti ti-calendar" aria-hidden="true"></i>
                </button>
            </div>
            <div class="calendari-date-picker-popover" data-date-popover popover="manual" role="dialog" aria-label="<?php esc_attr_e('Scegli la data', 'calendari'); ?>" hidden>
                <div class="calendari-date-picker-header">
                    <button type="button" class="calendari-date-picker-nav" data-date-prev aria-label="<?php esc_attr_e('Mese precedente', 'calendari'); ?>"><i class="ti ti-chevron-left" aria-hidden="true"></i></button>
                    <strong data-date-month-year></strong>
                    <button type="button" class="calendari-date-picker-nav" data-date-next aria-label="<?php esc_attr_e('Mese successivo', 'calendari'); ?>"><i class="ti ti-chevron-right" aria-hidden="true"></i></button>
                </div>
                <div class="calendari-date-picker-weekdays" data-date-weekdays role="row"></div>
                <div class="calendari-date-picker-days" data-date-days role="grid"></div>
                <div class="calendari-date-picker-footer">
                    <?php if (!$required) : ?>
                        <button type="button" class="calendari-date-picker-remove" data-date-remove><i class="ti ti-trash" aria-hidden="true"></i><span><?php esc_html_e('Rimuovi', 'calendari'); ?></span></button>
                    <?php endif; ?>
                    <button type="button" class="calendari-date-picker-cancel" data-date-cancel><i class="ti ti-x" aria-hidden="true"></i><span><?php esc_html_e('Annulla', 'calendari'); ?></span></button>
                </div>
            </div>
        </div>
        <?php
    }

    public function render_page(): void {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('Non hai i permessi per gestire i calendari.', 'calendari'));
        }

        $tab = sanitize_key($_GET['tab'] ?? 'shortcode');
        $allowed_tabs = array('shortcode', 'launcher', 'database_esami', 'database_laurea', 'grafica', 'importazione', 'registro');
        if (!in_array($tab, $allowed_tabs, true)) {
            $tab = 'shortcode';
        }

        echo '<div class="wrap calendari-admin">';
        echo '<div class="calendari-admin-header"><div><h1>' . esc_html__('Calendari', 'calendari') . '</h1></div><span class="calendari-admin-version">v' . esc_html(CALENDARI_VERSION) . '</span></div>';

        $this->render_tabs($tab);

        if ('database_laurea' === $tab) {
            $this->render_degree_sessions($this->pull_notice('database_laurea'));
        } elseif ('shortcode' === $tab) {
            $this->render_shortcode_builder();
        } elseif ('launcher' === $tab) {
            $this->render_launcher_tab();
        } elseif ('database_esami' === $tab) {
            $this->render_repository($this->pull_notice('database_esami'));
        } elseif ('grafica' === $tab) {
            $this->render_graphics_settings($this->pull_notice('grafica'));
        } elseif ('importazione' === $tab) {
            $this->render_import_form($this->pull_notice('importazione'));
        } elseif ('registro' === $tab) {
            $this->render_activity_log();
        }

        echo '</div>';
    }

    private function render_tabs(string $active_tab): void {
        $tabs = array(
            'shortcode' => array(
                'label' => __('Shortcode', 'calendari'),
                'icon' => 'ti-brackets',
            ),
            'launcher' => array(
                'label' => __('Launcher', 'calendari'),
                'icon' => 'ti-layout-grid',
            ),
            'database_esami' => array(
                'label' => __('Database Appelli d\'Esame', 'calendari'),
                'icon' => 'ti-calendar-event',
            ),
            'database_laurea' => array(
                'label' => __('Database Sessioni di Laurea', 'calendari'),
                'icon' => 'ti-school',
            ),
            'grafica' => array(
                'label' => __('Formato', 'calendari'),
                'icon' => 'ti-adjustments-horizontal',
            ),
            'registro' => array(
                'label' => __('Registro Attività', 'calendari'),
                'icon' => 'ti-history',
            ),
            'importazione' => array(
                'label' => 'Data',
                'icon' => 'ti-database-import',
            ),
        );
        echo '<nav class="calendari-tabs" aria-label="' . esc_attr__('Sezioni Calendari', 'calendari') . '">';
        foreach ($tabs as $tab => $item) {
            $url = add_query_arg(array('page' => 'calendari', 'tab' => $tab), admin_url('admin.php'));
            $class = $tab === $active_tab ? ' class="is-active"' : '';
            echo '<a' . $class . ' href="' . esc_url($url) . '"' . ($tab === $active_tab ? ' aria-current="page"' : '') . '><i class="ti ' . esc_attr($item['icon']) . '" aria-hidden="true"></i><span>' . esc_html($item['label']) . '</span></a>';
        }
        echo '</nav>';
    }

    private function sanitize_builder_notes(mixed $raw): array {
        $data = is_string($raw) ? json_decode($raw, true) : null;
        $clean = array();
        if (!is_array($data)) {
            return $clean;
        }
        foreach (array_slice($data, 0, 200, true) as $group => $tabs) {
            if (!is_array($tabs)) {
                continue;
            }
            $group = trim(sanitize_text_field((string) $group));
            foreach (array('table', 'scritta', 'orale') as $tab) {
                $text = isset($tabs[$tab]) && is_string($tabs[$tab]) ? sanitize_textarea_field($tabs[$tab]) : '';
                $text = mb_substr($text, 0, 2000);
                if ('' !== trim($text)) {
                    $clean[$group][$tab] = $text;
                }
            }
        }

        return $clean;
    }

    /**
     * Groups shown by the calendar selected in the builder; the empty string stands for records without group.
     */
    private function builder_note_groups(string $tipologia, string $aa_id, string $tipo_corso, string $tipo_appello, string $filtro_tipo_prova): array {
        if ('esami' !== $tipologia || '' === $aa_id || '' === $tipo_corso) {
            return array('');
        }
        $tipo_prova = match ($filtro_tipo_prova) {
            'orali' => 'Orale',
            'scritte' => 'Scritta',
            default => '',
        };
        $records = $this->db->find_calendar(
            $aa_id,
            Calendari_Format::normalize_course_type($tipo_corso),
            $tipo_prova,
            '',
            'straordinario' === $tipo_appello ? 'Straordinario' : 'Ordinario'
        );
        $groups = array();
        foreach ($records as $record) {
            $name = trim((string) ($record['gruppo'] ?? ''));
            if (!in_array($name, $groups, true)) {
                $groups[] = $name;
            }
        }

        return $groups ? $groups : array('');
    }

    /**
     * Builds the "note" attribute. Blocks are separated by "||"; a block is "group§tab=line|line" (tab empty for the
     * table view). The table note of a calendar without group is written without key.
     */
    private function build_note_attribute(array $data, array $groups, string $view): string {
        $tabs = 'tabs' === $view ? array('scritta', 'orale') : array('table');
        $blocks = array();
        foreach ($groups as $group) {
            foreach ($tabs as $tab) {
                $lines = array();
                foreach (preg_split('/\R/', (string) ($data[$group][$tab] ?? '')) as $line) {
                    $line = trim(sanitize_text_field($line));
                    if ('' !== $line) {
                        $lines[] = str_replace(array('|', '"', '[', ']', '='), array('/', '&quot;', '&#91;', '&#93;', '&#61;'), $line);
                    }
                }
                if (!$lines) {
                    continue;
                }
                $text = implode('|', $lines);
                if ('' === $group && 'table' === $tab) {
                    $blocks[] = $text;
                    continue;
                }
                $key = str_replace(array('§', '|', '"', '[', ']', '='), array('', '&#124;', '&quot;', '&#91;', '&#93;', '&#61;'), $group);
                $blocks[] = $key . '§' . ('table' === $tab ? '' : $tab) . '=' . $text;
            }
        }

        return $blocks ? ' note="' . implode('||', $blocks) . '"' : '';
    }

    public function handle_builder_note_groups_ajax(): void {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Permessi insufficienti.', 'calendari')), 403);
        }
        if (!check_ajax_referer('calendari_shortcode_builder_options', 'nonce', false)) {
            wp_send_json_error(array('message' => __('Richiesta scaduta. Ricarica la pagina.', 'calendari')), 403);
        }

        $tipologia = sanitize_key($this->ajax_filter_value('builder_tipologia'));
        $aa_id = Calendari_Format::normalize_academic_year_id($this->ajax_filter_value('builder_aa_id'));
        $tipo_corso = strtolower(Calendari_Format::normalize_course_type(sanitize_text_field($this->ajax_filter_value('builder_tipo_corso'))));
        $tipo_appello = sanitize_key($this->ajax_filter_value('builder_tipo_appello'));
        $filtro = sanitize_key($this->ajax_filter_value('builder_filtro_tipo_prova'));
        if (!in_array($tipologia, array('esami', 'laurea'), true)) {
            wp_send_json_error(array('message' => __('Tipologia di calendario non valida.', 'calendari')), 400);
        }

        wp_send_json_success(array('groups' => $this->builder_note_groups($tipologia, $aa_id, $tipo_corso, $tipo_appello, $filtro)));
    }

    private function render_shortcode_builder(): void {
        if (!isset($_GET['builder_tipologia']) && isset($_COOKIE['calendariShortcodeDraft']) && is_string($_COOKIE['calendariShortcodeDraft'])) {
            parse_str(wp_unslash($_COOKIE['calendariShortcodeDraft']), $saved_draft);
            foreach (array('builder_tipologia', 'builder_aa_id', 'builder_tipo_corso', 'builder_mostra_tipo_prova', 'builder_filtro_tipo_prova', 'builder_tipo_appello', 'builder_view', 'builder_notes', 'preview') as $draft_key) {
                if (isset($saved_draft[$draft_key]) && is_string($saved_draft[$draft_key])) {
                    $_GET[$draft_key] = wp_slash($saved_draft[$draft_key]);
                }
            }
        }
        (new Calendari_Shortcode($this->db, $this->degree_db))->enqueue_public_assets();
        $requested_tipologia = wp_unslash($_GET['builder_tipologia'] ?? '');
        $tipologia = is_scalar($requested_tipologia) ? sanitize_key((string) $requested_tipologia) : '';
        $tipologia = in_array($tipologia, array('esami', 'laurea'), true) ? $tipologia : '';
        $aa_id = Calendari_Format::normalize_academic_year_id(sanitize_text_field($_GET['builder_aa_id'] ?? ''));
        $tipo_corso = strtolower(Calendari_Format::normalize_course_type(sanitize_text_field($_GET['builder_tipo_corso'] ?? '')));
        $mostra_tipo_prova = sanitize_key($_GET['builder_mostra_tipo_prova'] ?? 'nascondi');
        $mostra_tipo_prova = in_array($mostra_tipo_prova, array('mostra', 'nascondi'), true) ? $mostra_tipo_prova : 'nascondi';
        $filtro_tipo_prova = sanitize_key($_GET['builder_filtro_tipo_prova'] ?? 'tutti');
        $filtro_tipo_prova = in_array($filtro_tipo_prova, array('tutti', 'orali', 'scritte'), true) ? $filtro_tipo_prova : 'tutti';
        $requested_tipo_appello = sanitize_key(wp_unslash($_GET['builder_tipo_appello'] ?? 'ordinario'));
        $tipo_appello = in_array($requested_tipo_appello, array('ordinario', 'straordinario'), true)
            ? $requested_tipo_appello
            : 'ordinario';
        $view = sanitize_key($_GET['builder_view'] ?? 'table');
        $notes_data = $this->sanitize_builder_notes(wp_unslash($_GET['builder_notes'] ?? ''));
        $aa_options = 'laurea' === $tipologia
            ? $this->degree_db->distinct_aa_ids()
            : ('esami' === $tipologia ? $this->db->distinct_aa_ids() : array());
        if ('' !== $aa_id && !in_array($aa_id, $aa_options, true)) {
            $aa_id = '';
        }
        $course_options = 'esami' === $tipologia
            ? Calendari_Format::course_type_options($this->db->distinct_course_types($aa_id))
            : array();
        $course_values = array_map('strtolower', array_column($course_options, 'value'));
        if ('esami' === $tipologia && !in_array($tipo_corso, $course_values, true)) {
            $tipo_corso = '';
        }
        if ('esami' !== $tipologia) {
            $tipo_corso = '';
            $tipo_appello = 'ordinario';
        }
        $is_cds_course = 'esami' === $tipologia && 'cds' === $tipo_corso;
        if (!$is_cds_course) {
            $mostra_tipo_prova = 'nascondi';
            $filtro_tipo_prova = 'tutti';
        }
        $tabbed_view_enabled = $is_cds_course && 'tutti' === $filtro_tipo_prova;
        $allowed_views = $tabbed_view_enabled ? array('table', 'tabs') : array('table');
        $view = in_array($view, $allowed_views, true) ? $view : 'table';
        $note_groups = $this->builder_note_groups($tipologia, $aa_id, $tipo_corso, $tipo_appello, $filtro_tipo_prova);
        $note_attributes = $this->build_note_attribute($notes_data, $note_groups, $view);
        $shortcode = '';
        if ('laurea' === $tipologia && '' !== $aa_id) {
            $shortcode = '[calendari tipologia="laurea" aa_id="' . $aa_id . '" view="' . $view . '"' . $note_attributes . ']';
        } elseif ('esami' === $tipologia && '' !== $aa_id && '' !== $tipo_corso) {
            $course_label = Calendari_Format::course_type_label($tipo_corso);
            $shortcode = '[calendari aa_id="' . $aa_id . '" tipo_corso="' . $course_label . '" mostra_tipo_prova="' . $mostra_tipo_prova . '" filtro_tipo_prova="' . $filtro_tipo_prova . '" tipo_appello="' . $tipo_appello . '" view="' . $view . '"' . $note_attributes;
            $shortcode .= ']';
        }
        $preview_requested = '1' === (string) ($_GET['preview'] ?? '');
        $missing_tipologia = $preview_requested && '' === $tipologia;
        $missing_aa_id = $preview_requested && '' !== $tipologia && '' === $aa_id;
        $missing_tipo_corso = $preview_requested && 'esami' === $tipologia && '' === $tipo_corso;
        $validation_message = '';
        if ($preview_requested && !$shortcode) {
            if ($missing_tipologia) {
                $validation_message = 'Seleziona una tipologia di calendario per generare l’anteprima.';
            } elseif ($missing_aa_id && $missing_tipo_corso) {
                $validation_message = 'Seleziona un anno accademico e un tipo di corso per generare l’anteprima degli esami.';
            } elseif ($missing_aa_id) {
                $validation_message = 'Seleziona un anno accademico per generare l’anteprima.';
            } elseif ($missing_tipo_corso) {
                $validation_message = 'Seleziona un tipo di corso per generare l’anteprima degli esami.';
            }
        }
        $builder_validation_attempted = '' !== $validation_message;
        ?>
        <div class="calendari-card calendari-builder-card">
            <div class="calendari-builder-head">
                <div class="calendari-section-heading">
                    <h2><?php esc_html_e('Crea il tuo shortcode', 'calendari'); ?></h2>
                    <p><?php esc_html_e('Imposta i parametri e genera lo shortcode da inserire nella pagina del calendario.', 'calendari'); ?></p>
                </div>
                <div class="calendari-builder-tools">
                    <button type="button" class="button calendari-import-button" data-import-open="builder">
                        <i class="ti ti-download" aria-hidden="true"></i>
                        <span><?php esc_html_e('Importa shortcode', 'calendari'); ?></span>
                    </button>
                    <button type="button" class="button calendari-launcher-reset-button" data-builder-reset>
                        <i class="ti ti-arrow-back-up" aria-hidden="true"></i>
                        <span><?php esc_html_e('Azzera', 'calendari'); ?></span>
                    </button>
                </div>
            </div>
            <?php $this->render_import_dialog('builder', __('Incolla uno shortcode [calendari ...] già creato per modificarlo con il generatore.', 'calendari')); ?>
            <dialog class="calendari-reset-dialog" data-builder-reset-dialog aria-labelledby="calendari-builder-reset-title">
                <div class="calendari-reset-dialog-content">
                    <h3 id="calendari-builder-reset-title"><?php esc_html_e('Azzera il generatore', 'calendari'); ?></h3>
                    <p><?php esc_html_e('Vuoi eliminare tutti i parametri e le note dell’ultimo shortcode creato? L’operazione non si può annullare.', 'calendari'); ?></p>
                    <div class="calendari-reset-dialog-actions">
                        <button type="button" class="button" data-builder-reset-cancel><i class="ti ti-x" aria-hidden="true"></i><span><?php esc_html_e('Annulla', 'calendari'); ?></span></button>
                        <button type="button" class="button button-primary" data-builder-reset-confirm><i class="ti ti-arrow-back-up" aria-hidden="true"></i><span><?php esc_html_e('Azzera', 'calendari'); ?></span></button>
                    </div>
                </div>
            </dialog>
            <form method="get" id="calendari-shortcode-builder-form" class="calendari-builder-form calendari-shortcode-builder-form">
                <input type="hidden" name="page" value="calendari">
                <input type="hidden" name="tab" value="shortcode">
                <input type="hidden" id="calendari-shortcode-preview-mode" name="preview" value="1">
                <label><span><?php esc_html_e('Tipologia', 'calendari'); ?></span><select id="calendari-builder-type" name="builder_tipologia">
                    <option value="" <?php selected($tipologia, ''); ?>><?php esc_html_e('Seleziona una tipologia di calendario', 'calendari'); ?></option>
                    <option value="esami" <?php selected($tipologia, 'esami'); ?>><?php esc_html_e('Esami', 'calendari'); ?></option>
                    <option value="laurea" <?php selected($tipologia, 'laurea'); ?>><?php esc_html_e('Sessioni di Laurea', 'calendari'); ?></option>
                </select></label>
                <label class="<?php echo '' === $tipologia ? 'is-disabled' : ''; ?>"><span><?php esc_html_e('Anno accademico', 'calendari'); ?></span><select id="calendari-builder-academic-year" name="builder_aa_id" <?php disabled('' === $tipologia); ?>><option value=""><?php esc_html_e('Seleziona un anno accademico', 'calendari'); ?></option><?php foreach ($aa_options as $option) : ?><option value="<?php echo esc_attr($option); ?>" <?php selected($aa_id, $option); ?>><?php echo esc_html(Calendari_Format::academic_year_label($option)); ?></option><?php endforeach; ?></select></label>
                <label class="<?php echo 'esami' === $tipologia ? '' : 'is-disabled'; ?>"><span><?php esc_html_e('Tipo corso', 'calendari'); ?></span><select id="calendari-builder-course-type" name="builder_tipo_corso" <?php disabled('esami' !== $tipologia); ?>><option value=""><?php esc_html_e('Seleziona un tipo corso', 'calendari'); ?></option><?php foreach ($course_options as $option) : ?><option value="<?php echo esc_attr(strtolower($option['value'])); ?>" <?php selected($tipo_corso, strtolower($option['value'])); ?>><?php echo esc_html($option['label']); ?></option><?php endforeach; ?></select></label>
                <label class="<?php echo $is_cds_course ? '' : 'is-disabled'; ?>"><span><?php esc_html_e('Mostra colonna tipo prova', 'calendari'); ?></span><select name="builder_mostra_tipo_prova" <?php disabled(!$is_cds_course); ?>>
                    <option value="nascondi" <?php selected($mostra_tipo_prova, 'nascondi'); ?>><?php esc_html_e('Nascosta', 'calendari'); ?></option>
                    <option value="mostra" <?php selected($mostra_tipo_prova, 'mostra'); ?>><?php esc_html_e('Mostra', 'calendari'); ?></option>
                </select></label>
                <label class="<?php echo $is_cds_course ? '' : 'is-disabled'; ?>"><span><?php esc_html_e('TIPO PROVA', 'calendari'); ?></span><select name="builder_filtro_tipo_prova" <?php disabled(!$is_cds_course); ?>>
                    <option value="tutti" <?php selected($filtro_tipo_prova, 'tutti'); ?>><?php esc_html_e('Tutti', 'calendari'); ?></option>
                    <option value="orali" <?php selected($filtro_tipo_prova, 'orali'); ?>><?php esc_html_e('Orali', 'calendari'); ?></option>
                    <option value="scritte" <?php selected($filtro_tipo_prova, 'scritte'); ?>><?php esc_html_e('Scritte', 'calendari'); ?></option>
                </select></label>
                <label class="<?php echo '' === $tipologia ? 'is-disabled' : ''; ?>"><span><?php esc_html_e('Visualizzazione', 'calendari'); ?></span><select name="builder_view" <?php disabled('' === $tipologia); ?>>
                    <option value="table" <?php selected($view, 'table'); ?>><?php esc_html_e('Tabella', 'calendari'); ?></option>
                    <option value="tabs" <?php selected($view, 'tabs'); ?> <?php disabled(!$tabbed_view_enabled); ?>><?php esc_html_e('Vista a schede', 'calendari'); ?></option>
                </select></label>
                <label class="<?php echo 'esami' === $tipologia ? '' : 'is-disabled'; ?>"><span><?php esc_html_e('Tipo appello', 'calendari'); ?></span><select id="calendari-builder-appeal-type" name="builder_tipo_appello" <?php disabled('esami' !== $tipologia); ?>>
                    <option value="ordinario" <?php selected($tipo_appello, 'ordinario'); ?>><?php esc_html_e('Ordinario', 'calendari'); ?></option>
                    <option value="straordinario" <?php selected($tipo_appello, 'straordinario'); ?>><?php esc_html_e('Straordinario', 'calendari'); ?></option>
                </select></label>
                <div class="calendari-builder-note-cell">
                    <button type="button" class="button calendari-builder-note-button" data-open-builder-notes <?php disabled(true); ?>>
                        <i class="ti ti-notes" aria-hidden="true"></i>
                        <span><?php esc_html_e('Note', 'calendari'); ?></span>
                        <span class="calendari-builder-note-count" data-builder-note-count hidden></span>
                    </button>
                </div>
                <input type="hidden" name="builder_notes" value="<?php echo esc_attr(wp_json_encode((object) $notes_data)); ?>">
                <span class="screen-reader-text" data-builder-status role="status" aria-live="polite"></span>
                <?php if ($validation_message) : ?>
                    <div id="calendari-builder-validation" class="calendari-builder-validation calendari-status-notice is-error" role="alert" aria-live="assertive"><p><?php echo esc_html($validation_message); ?></p></div>
                <?php endif; ?>
            </form>
            <dialog class="calendari-degree-modal calendari-notes-modal" id="calendari-builder-notes-modal" aria-labelledby="calendari-builder-notes-title">
                <div class="calendari-degree-modal-form">
                    <header class="calendari-degree-modal-header">
                        <div>
                            <p class="calendari-degree-modal-eyebrow"><?php esc_html_e('Generatore shortcode', 'calendari'); ?></p>
                            <h2 id="calendari-builder-notes-title"><?php esc_html_e('Note', 'calendari'); ?></h2>
                        </div>
                    </header>
                    <p class="calendari-notes-modal-hint" data-notes-hint></p>
                    <p class="calendari-notes-modal-status" data-notes-status role="status" hidden></p>
                    <div class="calendari-degree-modal-fields calendari-notes-modal-fields" data-notes-fields></div>
                    <footer class="calendari-degree-modal-actions">
                        <button type="button" class="button calendari-degree-cancel-button" data-notes-cancel>
                            <i class="ti ti-x" aria-hidden="true"></i>
                            <span><?php esc_html_e('Annulla', 'calendari'); ?></span>
                        </button>
                        <button type="button" class="button button-primary calendari-degree-save-button" data-notes-save>
                            <i class="ti ti-device-floppy" aria-hidden="true"></i>
                            <span><?php esc_html_e('Salva', 'calendari'); ?></span>
                        </button>
                    </footer>
                </div>
            </dialog>
            <?php if (!$builder_validation_attempted && 'laurea' === $tipologia && !$aa_options) : ?>
                <div class="calendari-builder-validation calendari-status-notice" role="status"><p><?php esc_html_e('Il database non contiene ancora anni accademici per le Sessioni di Laurea.', 'calendari'); ?></p></div>
            <?php elseif (!$builder_validation_attempted && 'esami' === $tipologia && (!$aa_options || !$course_options)) : ?>
                <div class="calendari-builder-validation calendari-status-notice" role="status"><p><?php esc_html_e('L’archivio non contiene ancora valori disponibili per il generatore di shortcode.', 'calendari'); ?></p></div>
            <?php endif; ?>
            <?php if ($shortcode) : ?>
                <div class="calendari-generated-shortcode">
                    <label for="calendari-generated-code"><?php esc_html_e('SHORTCODE', 'calendari'); ?></label>
                    <div class="calendari-copy-row"><input id="calendari-generated-code" type="text" readonly value="<?php echo htmlspecialchars($shortcode, ENT_QUOTES, 'UTF-8', true); ?>"><button type="button" class="button calendari-icon-button calendari-copy-button" data-copy-target="calendari-generated-code" aria-label="<?php esc_attr_e('Copia', 'calendari'); ?>" title="<?php esc_attr_e('Copia', 'calendari'); ?>"><i class="ti ti-copy" aria-hidden="true"></i></button></div>
                </div>
            <?php endif; ?>
        </div>
        <?php if ('1' === (string) ($_GET['preview'] ?? '') && $shortcode) : ?>
            <div class="calendari-card calendari-preview-card">
                <div class="calendari-section-heading">
                    <h2><?php esc_html_e('Anteprima', 'calendari'); ?></h2>
                </div>
                <?php echo do_shortcode($shortcode); ?>
            </div>
        <?php endif; ?>
        <?php
    }

    private function render_import_dialog(string $kind, string $hint): void {
        $title_id = 'calendari-import-title-' . $kind;
        ?>
        <dialog class="calendari-degree-modal calendari-notes-modal calendari-import-modal" data-import-dialog="<?php echo esc_attr($kind); ?>" aria-labelledby="<?php echo esc_attr($title_id); ?>">
            <div class="calendari-degree-modal-form">
                <header class="calendari-degree-modal-header">
                    <div>
                        <p class="calendari-degree-modal-eyebrow"><?php esc_html_e('Generatore shortcode', 'calendari'); ?></p>
                        <h2 id="<?php echo esc_attr($title_id); ?>"><?php esc_html_e('Importa shortcode', 'calendari'); ?></h2>
                    </div>
                </header>
                <p class="calendari-notes-modal-hint"><?php echo esc_html($hint); ?></p>
                <p class="calendari-notes-modal-status" data-import-status role="status" hidden></p>
                <textarea data-import-code rows="6" spellcheck="false" placeholder="[...]"></textarea>
                <footer class="calendari-degree-modal-actions">
                    <button type="button" class="button calendari-degree-cancel-button" data-import-cancel>
                        <i class="ti ti-x" aria-hidden="true"></i>
                        <span><?php esc_html_e('Annulla', 'calendari'); ?></span>
                    </button>
                    <button type="button" class="button button-primary calendari-degree-save-button" data-import-confirm>
                        <i class="ti ti-download" aria-hidden="true"></i>
                        <span><?php esc_html_e('Importa', 'calendari'); ?></span>
                    </button>
                </footer>
            </div>
        </dialog>
        <?php
    }

    /**
     * Turns a shortcode written in an earlier session back into the values of the builders.
     */
    public function handle_shortcode_import_ajax(): void {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Permessi insufficienti.', 'calendari')), 403);
        }
        if (!check_ajax_referer('calendari_shortcode_builder_options', 'nonce', false)) {
            wp_send_json_error(array('message' => __('Richiesta scaduta. Ricarica la pagina.', 'calendari')), 403);
        }

        $kind = 'launcher' === sanitize_key(wp_unslash($_POST['kind'] ?? '')) ? 'launcher' : 'builder';
        $code = trim((string) wp_unslash($_POST['code'] ?? ''));
        if (!preg_match('/^\[\s*(calendari_aa|calendari)(\s[\s\S]*)?\]$/', $code, $match)) {
            wp_send_json_error(array('message' => __('Incolla uno shortcode completo, tra parentesi quadre.', 'calendari')));
        }
        if ('launcher' === $kind && 'calendari_aa' !== $match[1]) {
            wp_send_json_error(array('message' => __('Questo è uno shortcode di un calendario: importalo dalla scheda Shortcode.', 'calendari')));
        }
        if ('builder' === $kind && 'calendari' !== $match[1]) {
            wp_send_json_error(array('message' => __('Questo è uno shortcode del launcher: importalo dalla scheda Launcher.', 'calendari')));
        }
        $atts = shortcode_parse_atts(trim($match[2] ?? ''));
        $atts = is_array($atts) ? $atts : array();

        if ('launcher' === $kind) {
            $aa_id = Calendari_Format::normalize_academic_year_id(sanitize_text_field((string) ($atts['anno'] ?? '')));
            $aa_id = preg_match('/^\d{4}$/', $aa_id) ? $aa_id : '';
            $cards = array();
            foreach (Calendari_Launcher::parse_cards((string) ($atts['cards'] ?? '')) as $card) {
                $lines = $card['title_lines'];
                $cards[] = array(
                    'type' => 'disabled' === $card['type'] ? 'link' : $card['type'],
                    'section' => $card['section'],
                    'icon' => $card['icon'],
                    'title' => $lines[0] ?? '',
                    'title2' => $lines[1] ?? '',
                    'url' => $card['url'],
                    'param' => 'esami' === $card['type'] ? Calendari_Format::normalize_course_type($card['param']) : $card['param'],
                    'note' => '',
                    'off' => $card['off'],
                );
            }
            if (!$cards) {
                wp_send_json_error(array('message' => __('Lo shortcode non contiene card valide.', 'calendari')));
            }
            wp_send_json_success(array('aa' => $aa_id, 'cards' => $cards));
        }

        $tipologia = 'laurea' === strtolower(sanitize_key((string) ($atts['tipologia'] ?? 'esami'))) ? 'laurea' : 'esami';
        $unescape = static function (string $value): string {
            return str_replace(array('&quot;', '&#91;', '&#93;', '&#61;', '&#124;'), array('"', '[', ']', '=', '|'), $value);
        };
        $notes = array();
        foreach (explode('||', (string) ($atts['note'] ?? '')) as $block) {
            $block = trim($block);
            if ('' === $block) {
                continue;
            }
            $group = '';
            $tab = '';
            $text = $block;
            if (str_contains($block, '§')) {
                list($group_raw, $rest) = explode('§', $block, 2);
                $group = $unescape($group_raw);
                $eq = strpos($rest, '=');
                $tab = false === $eq ? '' : substr($rest, 0, $eq);
                $text = false === $eq ? $rest : substr($rest, $eq + 1);
            }
            $tab = in_array($tab, array('scritta', 'orale'), true) ? $tab : 'table';
            $notes[$group][$tab] = implode("\n", array_map($unescape, explode('|', $text)));
        }
        $args = array(
            'page' => 'calendari',
            'tab' => 'shortcode',
            'builder_tipologia' => $tipologia,
            'builder_aa_id' => Calendari_Format::normalize_academic_year_id(sanitize_text_field((string) ($atts['aa_id'] ?? ''))),
            'builder_view' => sanitize_key((string) ($atts['view'] ?? 'table')),
            'builder_notes' => wp_json_encode((object) $notes),
            'preview' => '1',
        );
        if ('esami' === $tipologia) {
            $args['builder_tipo_corso'] = strtolower(Calendari_Format::normalize_course_type(sanitize_text_field((string) ($atts['tipo_corso'] ?? ''))));
            $args['builder_mostra_tipo_prova'] = sanitize_key((string) ($atts['mostra_tipo_prova'] ?? 'nascondi'));
            $args['builder_filtro_tipo_prova'] = sanitize_key((string) ($atts['filtro_tipo_prova'] ?? 'tutti'));
            $args['builder_tipo_appello'] = sanitize_key((string) ($atts['tipo_appello'] ?? 'ordinario'));
        }

        wp_send_json_success(array('url' => add_query_arg(array_map('rawurlencode', $args), admin_url('admin.php'))));
    }

    /**
     * Cards sent by the launcher builder, cleaned and limited to what the launcher can render.
     */
    private function sanitize_launcher_cards(mixed $raw): array {
        $data = is_string($raw) ? json_decode($raw, true) : null;
        $cards = array();
        if (!is_array($data)) {
            return $cards;
        }
        $types = Calendari_Launcher::card_types();
        $icons = Calendari_Launcher::icons();
        $courses = Calendari_Format::course_type_labels();
        $sections = array_keys(Calendari_Launcher::sections());
        foreach (array_slice($data, 0, 60) as $item) {
            if (!is_array($item)) {
                continue;
            }
            $type = isset($item['type']) && is_string($item['type']) ? $item['type'] : '';
            if (!isset($types[$type])) {
                continue;
            }
            $icon = isset($item['icon']) && is_string($item['icon']) ? $item['icon'] : '';
            $param = isset($item['param']) && is_string($item['param']) ? trim(sanitize_text_field($item['param'])) : '';
            if ('esami' === $type) {
                $param = Calendari_Format::normalize_course_type($param);
                $param = isset($courses[$param]) ? $param : '';
            } elseif ('link' === $type) {
                $param = 'blank' === $param ? 'blank' : '';
            } else {
                $param = '';
            }
            $section = isset($item['section']) && is_string($item['section']) ? trim(sanitize_text_field($item['section'])) : '';
            $section = in_array($section, $sections, true) ? $section : $sections[0];
            $off = !empty($item['off']);
            $text = static function (string $key) use ($item): string {
                return isset($item[$key]) && is_string($item[$key]) ? mb_substr(trim(sanitize_text_field($item[$key])), 0, 160) : '';
            };
            $title = $text('title');
            $title2 = $text('title2');
            if ('esami' === $type || 'laurea' === $type) {
                list($title, $title2) = Calendari_Launcher::auto_title($type, $param);
            }
            $cards[] = array(
                'type' => $type,
                'section' => $section,
                'icon' => isset($icons[$icon]) ? $icon : 'calendar',
                'title' => $title,
                'title2' => $title2,
                'url' => isset($item['url']) && is_string($item['url']) ? esc_url_raw(trim($item['url'])) : '',
                'param' => $param,
                'note' => '',
                'off' => $off,
            );
        }

        return $cards;
    }

    /**
     * Message that explains why a card cannot be used yet; empty when it is valid.
     */
    private function launcher_card_message(array $card, string $aa_id): string {
        if ('esami' === $card['type'] && '' === $card['param']) {
            return __('Seleziona il tipo di corso.', 'calendari');
        }
        if ('' === $card['title']) {
            return __('Inserisci il titolo della card.', 'calendari');
        }
        if (empty($card['off']) && '' === $card['url']) {
            return __('Inserisci l’indirizzo della card.', 'calendari');
        }
        if (in_array($card['type'], array('esami', 'laurea'), true) && preg_match('/^\d{4}$/', $aa_id) && (int) $aa_id < Calendari_Launcher::DATABASE_MIN_YEAR) {
            return __('Le card collegate al database sono disponibili dall’anno accademico 2026/2027.', 'calendari');
        }

        return '';
    }

    public function handle_launcher_preview_ajax(): void {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Permessi insufficienti.', 'calendari')), 403);
        }
        if (!check_ajax_referer('calendari_shortcode_builder_options', 'nonce', false)) {
            wp_send_json_error(array('message' => __('Richiesta scaduta. Ricarica la pagina.', 'calendari')), 403);
        }

        $mode = 'card' === sanitize_key(wp_unslash($_POST['mode'] ?? '')) ? 'card' : 'all';
        $aa_id = Calendari_Format::normalize_academic_year_id(sanitize_text_field(wp_unslash($_POST['aa'] ?? '')));
        $aa_id = preg_match('/^\d{4}$/', $aa_id) ? $aa_id : '';
        $cards = $this->sanitize_launcher_cards(wp_unslash($_POST['cards'] ?? ''));
        $launcher = new Calendari_Launcher(new Calendari_Shortcode($this->db, $this->degree_db), $this->db, $this->degree_db);

        if ('card' === $mode) {
            $card = $cards[0] ?? null;
            if (!$card) {
                wp_send_json_success(array('html' => '', 'message' => ''));
            }
            $preview_year = '' !== $aa_id ? $aa_id : (string) Calendari_Launcher::academic_year_of_today();
            wp_send_json_success(array(
                'html' => '' !== $card['title'] ? $launcher->preview_card_html($card, $preview_year) : '',
                'message' => $this->launcher_card_message($card, $aa_id),
            ));
        }

        $message = '';
        if ('' === $aa_id) {
            $message = __('Seleziona un anno accademico per generare lo shortcode.', 'calendari');
        } elseif (!$cards) {
            $message = __('Aggiungi almeno una card per generare lo shortcode.', 'calendari');
        } else {
            foreach ($cards as $index => $card) {
                $card_message = $this->launcher_card_message($card, $aa_id);
                if ('' !== $card_message) {
                    $message = sprintf(__('Card %1$d: %2$s', 'calendari'), $index + 1, $card_message);
                    break;
                }
            }
        }
        $shortcode = '';
        $html = '';
        if ('' === $message) {
            $shortcode = '[calendari_aa anno="' . $aa_id . '" cards="' . Calendari_Launcher::encode_cards($cards) . '"]';
            Calendari_Launcher::$preview = true;
            $html = do_shortcode($shortcode);
            Calendari_Launcher::$preview = false;
        }

        wp_send_json_success(array('shortcode' => $shortcode, 'html' => $html, 'message' => $message));
    }

    private function render_launcher_tab(): void {
        $today_year = Calendari_Launcher::academic_year_of_today();
        $years = array();
        for ($year = $today_year + 1; $year >= 2022; $year--) {
            $years[] = (string) $year;
        }
        foreach (array_merge($this->db->distinct_aa_ids(), $this->degree_db->distinct_aa_ids()) as $db_year) {
            $db_year = Calendari_Format::normalize_academic_year_id((string) $db_year);
            if (preg_match('/^\d{4}$/', $db_year) && !in_array($db_year, $years, true)) {
                $years[] = $db_year;
            }
        }
        rsort($years, SORT_STRING);
        $course_options = array();
        foreach (Calendari_Format::course_type_labels() as $code => $label) {
            $course_options[] = array('value' => $code, 'label' => $label);
        }
        $icon_options = array();
        foreach (Calendari_Launcher::icons() as $name => $icon) {
            $icon_options[] = array('value' => $name, 'label' => $icon[0]);
        }
        $type_options = array();
        foreach (Calendari_Launcher::card_types() as $value => $label) {
            $type_options[] = array('value' => $value, 'label' => $label);
        }
        $auto_titles = array('laurea' => Calendari_Launcher::auto_title('laurea', ''), 'esami' => array());
        foreach (array_keys(Calendari_Format::course_type_labels()) as $course_code) {
            $auto_titles['esami'][$course_code] = Calendari_Launcher::auto_title('esami', $course_code);
        }
        $config = array(
            'types' => $type_options,
            'icons' => $icon_options,
            'courses' => $course_options,
            'sections' => array_values(array_map(static function (string $value, string $label): array {
                return array('value' => $value, 'label' => $label);
            }, array_keys(Calendari_Launcher::sections()), Calendari_Launcher::sections())),
            'autoTitles' => $auto_titles,
        );
        (new Calendari_Shortcode($this->db, $this->degree_db))->enqueue_public_assets();
        ?>
        <div class="calendari-card calendari-builder-card calendari-launcher-builder-card" id="calendari-launcher-builder" data-config="<?php echo esc_attr(wp_json_encode($config)); ?>">
            <div class="calendari-builder-head">
                <div class="calendari-section-heading">
                    <h2><?php esc_html_e('Crea il launcher dei calendari', 'calendari'); ?></h2>
                    <p><?php esc_html_e('Scegli l’anno accademico e aggiungi le card con i link ai calendari. Lo shortcode e l’anteprima si aggiornano a ogni modifica.', 'calendari'); ?></p>
                </div>
                <div class="calendari-builder-tools">
                    <button type="button" class="button calendari-import-button" data-import-open="launcher">
                        <i class="ti ti-download" aria-hidden="true"></i>
                        <span><?php esc_html_e('Importa shortcode', 'calendari'); ?></span>
                    </button>
                    <button type="button" class="button calendari-launcher-reset-button" data-launcher-reset>
                        <i class="ti ti-arrow-back-up" aria-hidden="true"></i>
                        <span><?php esc_html_e('Azzera', 'calendari'); ?></span>
                    </button>
                </div>
            </div>
            <div class="calendari-builder-form calendari-launcher-builder">
                <label class="calendari-launcher-year-field"><span><?php esc_html_e('Anno accademico', 'calendari'); ?></span><select name="launcher_aa" data-launcher-year>
                    <option value=""><?php esc_html_e('Seleziona un anno accademico', 'calendari'); ?></option>
                    <?php foreach ($years as $year) : ?>
                        <option value="<?php echo esc_attr($year); ?>"><?php echo esc_html(Calendari_Format::academic_year_label($year)); ?></option>
                    <?php endforeach; ?>
                </select></label>
                <div class="calendari-launcher-list" data-launcher-list></div>
                <p class="calendari-launcher-empty" data-launcher-empty><?php esc_html_e('Nessuna card: aggiungi la prima.', 'calendari'); ?></p>
                <div class="calendari-launcher-actions">
                    <button type="button" class="button button-primary calendari-launcher-add-button" data-launcher-add>
                        <i class="ti ti-plus" aria-hidden="true"></i>
                        <span><?php esc_html_e('Aggiungi card', 'calendari'); ?></span>
                    </button>
                </div>
                <div class="calendari-generated-shortcode">
                    <label for="calendari-launcher-generated-code"><?php esc_html_e('SHORTCODE', 'calendari'); ?></label>
                    <div class="calendari-copy-row"><input id="calendari-launcher-generated-code" type="text" readonly value="" data-launcher-code><button type="button" class="button calendari-icon-button calendari-copy-button" data-copy-target="calendari-launcher-generated-code" data-launcher-copy disabled aria-label="<?php esc_attr_e('Copia', 'calendari'); ?>" title="<?php esc_attr_e('Copia', 'calendari'); ?>"><i class="ti ti-copy" aria-hidden="true"></i></button></div>
                    <p class="calendari-launcher-message" data-launcher-message role="status"></p>
                </div>
            </div>
            <dialog class="calendari-degree-modal calendari-launcher-modal" id="calendari-launcher-modal" aria-labelledby="calendari-launcher-modal-title">
                <div class="calendari-degree-modal-form">
                    <header class="calendari-degree-modal-header">
                        <div>
                            <p class="calendari-degree-modal-eyebrow"><?php esc_html_e('Launcher', 'calendari'); ?></p>
                            <h2 id="calendari-launcher-modal-title" data-modal-title><?php esc_html_e('Card', 'calendari'); ?></h2>
                        </div>
                    </header>
                    <div class="calendari-launcher-modal-preview">
                        <span class="calendari-launcher-modal-preview-label"><?php esc_html_e('ANTEPRIMA', 'calendari'); ?></span>
                        <div data-modal-preview></div>
                    </div>
                    <p class="calendari-notes-modal-status" data-modal-status role="status" hidden></p>
                    <div class="calendari-degree-modal-fields calendari-launcher-modal-fields" data-modal-fields></div>
                    <footer class="calendari-degree-modal-actions">
                        <button type="button" class="button calendari-degree-cancel-button" data-modal-cancel>
                            <i class="ti ti-x" aria-hidden="true"></i>
                            <span><?php esc_html_e('Annulla', 'calendari'); ?></span>
                        </button>
                        <button type="button" class="button button-primary calendari-degree-save-button" data-modal-save>
                            <i class="ti ti-device-floppy" aria-hidden="true"></i>
                            <span><?php esc_html_e('Salva', 'calendari'); ?></span>
                        </button>
                    </footer>
                </div>
            </dialog>
            <?php $this->render_import_dialog('launcher', __('Incolla uno shortcode [calendari_aa ...] già creato. Sostituisce la bozza attuale del launcher.', 'calendari')); ?>
            <dialog class="calendari-reset-dialog" data-launcher-reset-dialog aria-labelledby="calendari-launcher-reset-title">
                <div class="calendari-reset-dialog-content">
                    <h3 id="calendari-launcher-reset-title"><?php esc_html_e('Azzera il launcher', 'calendari'); ?></h3>
                    <p><?php esc_html_e('Vuoi eliminare l’anno accademico e tutte le card della bozza? L’operazione non si può annullare.', 'calendari'); ?></p>
                    <div class="calendari-reset-dialog-actions">
                        <button type="button" class="button" data-launcher-reset-cancel><i class="ti ti-x" aria-hidden="true"></i><span><?php esc_html_e('Annulla', 'calendari'); ?></span></button>
                        <button type="button" class="button button-primary" data-launcher-reset-confirm><i class="ti ti-arrow-back-up" aria-hidden="true"></i><span><?php esc_html_e('Azzera', 'calendari'); ?></span></button>
                    </div>
                </div>
            </dialog>
        </div>
        <div class="calendari-card calendari-preview-card calendari-launcher-preview-card" data-launcher-preview-card hidden>
            <div class="calendari-section-heading">
                <h2><?php esc_html_e('Anteprima', 'calendari'); ?></h2>
            </div>
            <div data-launcher-preview></div>
        </div>
        <?php
    }

    private function render_degree_sessions(?array $notice = null): void {
        $filters = array(
            'aa_id' => Calendari_Format::normalize_academic_year_id(sanitize_text_field(wp_unslash($_GET['aa_id'] ?? ''))) ,
            'mese' => Calendari_Format::normalize_month_year(sanitize_text_field(wp_unslash($_GET['mese'] ?? ''))),
            'data' => sanitize_text_field(wp_unslash($_GET['data'] ?? '')),
            'sede' => sanitize_text_field(wp_unslash($_GET['sede'] ?? '')),
        );
        $aa_values = $this->degree_db->distinct_aa_ids();
        if ('' !== $filters['aa_id'] && !in_array($filters['aa_id'], $aa_values, true)) {
            $filters['aa_id'] = '';
        }

        $month_values = $this->degree_db->distinct_months();
        if ('' !== $filters['mese'] && !in_array($filters['mese'], $month_values, true)) {
            $filters['mese'] = '';
        }

        $date_values = $this->degree_db->distinct_dates();
        if ('' !== $filters['data'] && !in_array($filters['data'], $date_values, true)) {
            $filters['data'] = '';
        }

        $venue_values = $this->degree_db->distinct_venues();
        if ('' !== $filters['sede'] && !in_array($filters['sede'], $venue_values, true)) {
            $filters['sede'] = '';
        }
        $has_filters = '' !== $filters['aa_id'] || '' !== $filters['mese'] || '' !== $filters['data'] || '' !== $filters['sede'];

        $aa_options = array_map(static function (string $value): array {
            return array('value' => $value, 'label' => Calendari_Format::academic_year_label($value));
        }, $aa_values);
        $month_options = array_map(static function (string $value): array {
            return array('value' => $value, 'label' => Calendari_Format::month_year_label($value));
        }, $month_values);
        $date_options = array_map(static function (string $value): array {
            return array('value' => $value, 'label' => Calendari_Format::format_date($value));
        }, $date_values);
        $venue_options = array_map(static function (string $value): array {
            return array('value' => $value, 'label' => $value);
        }, $venue_values);

        $page = 1;
        $per_page = 25;
        $total = $this->degree_db->count($filters);
        $records = $this->degree_db->list($filters, $per_page, ($page - 1) * $per_page);
        $restore_pages = min(1000, max(1, absint($_GET['restore_pages'] ?? 1)));
        $restore_scroll = min(10000000, absint($_GET['restore_scroll'] ?? 0));
        ?>
        <div class="calendari-card">
            <div class="calendari-section-heading calendari-repository-heading">
                <h2><?php esc_html_e('Database Sessioni di Laurea', 'calendari'); ?></h2>
                <button type="button" class="button button-primary calendari-degree-add-button" data-degree-session-create>
                    <i class="ti ti-plus" aria-hidden="true"></i>
                    <span><?php esc_html_e('Nuova Sessione', 'calendari'); ?></span>
                </button>
            </div>
            <form method="get" class="calendari-filters" data-ajax-filters>
                <input type="hidden" name="page" value="calendari">
                <input type="hidden" name="tab" value="database_laurea">
                <?php $this->render_searchable_filter('aa_id', 'Anno accademico', '', 'Tutti gli Anni Accademici', $aa_options, $filters['aa_id']); ?>
                <?php $this->render_searchable_filter('mese', 'Mese', '', 'Tutti i mesi', $month_options, $filters['mese']); ?>
                <?php $this->render_searchable_filter('data', 'Data', '', 'Tutte le date', $date_options, $filters['data']); ?>
                <?php $this->render_searchable_filter('sede', 'Sede', '', 'Tutte le sedi', $venue_options, $filters['sede']); ?>
                <button type="button" class="button calendari-icon-button calendari-filter-submit" data-clear-filters aria-label="<?php esc_attr_e('Cancella filtri', 'calendari'); ?>" title="<?php esc_attr_e('Cancella filtri', 'calendari'); ?>" <?php disabled(!$has_filters); ?>>
                    <i class="ti ti-filter-x" aria-hidden="true"></i>
                </button>
                <?php $this->render_column_view('degree', array('aa' => 'AA_ID', 'month' => __('Mese', 'calendari'), 'date' => 'DATA', 'venue' => 'SEDE')); ?>
                <span class="screen-reader-text" data-filter-status role="status" aria-live="polite"></span>
            </form>
            <?php if ($notice) : ?>
                <?php $this->render_notice($notice); ?>
            <?php endif; ?>
            <div class="calendari-filter-results" data-filter-results data-next-page="<?php echo esc_attr((string) ($page + 1)); ?>" data-has-more="<?php echo $page * $per_page < $total ? '1' : '0'; ?>" data-restore-pages="<?php echo esc_attr((string) $restore_pages); ?>" data-restore-scroll="<?php echo esc_attr((string) $restore_scroll); ?>" aria-live="polite">
                <div data-filter-items><?php $this->render_degree_session_results($records, $total, $page, $filters); ?></div>
                <div class="calendari-infinite-scroll-status" data-infinite-scroll-status role="status" aria-live="polite"></div>
                <div class="calendari-infinite-scroll-sentinel" data-infinite-scroll-sentinel aria-hidden="true"></div>
            </div>
            <dialog class="calendari-degree-modal" id="calendari-degree-session-modal" aria-labelledby="calendari-degree-modal-title">
                <form method="post" class="calendari-degree-modal-form" data-preserve-filter-position data-ajax-save="degree">
                    <?php wp_nonce_field('calendari_degree_save', 'calendari_degree_nonce'); ?>
                    <input type="hidden" id="calendari-degree-modal-id" name="id" value="0">
                    <input type="hidden" name="calendari_degree_save" value="1">
                    <?php $this->render_modal_return_fields($filters); ?>
                    <p class="calendari-modal-save-status" data-modal-save-status role="alert" hidden></p>
                    <header class="calendari-degree-modal-header">
                        <div>
                            <p class="calendari-degree-modal-eyebrow"><?php esc_html_e('Database Sessioni di Laurea', 'calendari'); ?></p>
                            <h2 id="calendari-degree-modal-title"><?php esc_html_e('Nuova Sessione', 'calendari'); ?></h2>
                        </div>
                    </header>
                    <div class="calendari-degree-modal-fields">
                        <label for="calendari-degree-modal-aa-id">
                            <span><?php esc_html_e('ANNO ACCADEMICO (ID)', 'calendari'); ?></span>
                            <input type="text" id="calendari-degree-modal-aa-id" name="aa_id" placeholder="2026" required>
                        </label>
                        <?php $this->render_date_picker_field('calendari-degree-modal-date', 'data', __('DATA', 'calendari'), true); ?>
                        <label for="calendari-degree-modal-venue">
                            <span>SEDE</span>
                            <input type="text" id="calendari-degree-modal-venue" name="sede" required>
                        </label>
                    </div>
                    <footer class="calendari-degree-modal-actions">
                        <button type="button" class="button calendari-degree-cancel-button" data-degree-modal-cancel>
                            <i class="ti ti-x" aria-hidden="true"></i>
                            <span><?php esc_html_e('Annulla', 'calendari'); ?></span>
                        </button>
                        <button type="submit" class="button button-primary calendari-degree-save-button">
                            <i class="ti ti-device-floppy" aria-hidden="true"></i>
                            <span><?php esc_html_e('Salva', 'calendari'); ?></span>
                        </button>
                    </footer>
                </form>
            </dialog>
        </div>
        <?php
    }

    private function render_column_view(string $storage_key, array $columns): void {
        ?>
        <div class="calendari-column-view" data-column-view data-storage-key="<?php echo esc_attr($storage_key); ?>">
            <button type="button" class="button calendari-icon-button calendari-filter-submit calendari-column-view-button" data-column-view-toggle aria-expanded="false" aria-haspopup="true" aria-label="<?php esc_attr_e('Vista: scegli le colonne visibili', 'calendari'); ?>" title="<?php esc_attr_e('Vista', 'calendari'); ?>">
                <i class="ti ti-eye" aria-hidden="true"></i>
            </button>
            <div class="calendari-column-view-panel" data-column-view-panel hidden>
                <p class="calendari-column-view-title"><?php esc_html_e('Colonne visibili', 'calendari'); ?></p>
                <?php foreach ($columns as $key => $label) : ?>
                    <label class="calendari-select-option calendari-column-view-option">
                        <input type="checkbox" class="calendari-column-checkbox" checked data-column-toggle="<?php echo esc_attr($key); ?>">
                        <span><?php echo esc_html($label); ?></span>
                    </label>
                <?php endforeach; ?>
                <button type="button" class="calendari-select-option calendari-column-view-reset" data-column-view-reset>
                    <i class="ti ti-eye-check" aria-hidden="true"></i>
                    <span><?php esc_html_e('Mostra tutte', 'calendari'); ?></span>
                </button>
            </div>
        </div>
        <script>
        (function () {
            var script = document.currentScript;
            var card = script && script.closest('.calendari-card');
            if (!card) { return; }
            try {
                var hidden = JSON.parse(window.localStorage.getItem('calendariHiddenColumns:<?php echo esc_js($storage_key); ?>') || '[]');
                if (Array.isArray(hidden)) {
                    hidden.forEach(function (key) { card.classList.add('calendari-hide-col-' + String(key).replace(/[^a-z0-9_-]/gi, '')); });
                }
            } catch (error) {}
        }());
        </script>
        <?php
    }

    private function render_degree_session_results(array $records, int $total, int $page, array $filters): void {
        ?>
        <div class="calendari-admin-table-wrap">
            <table class="calendari-admin-table calendari-degree-table">
                <colgroup><col data-col="aa"><col data-col="month"><col data-col="date"><col data-col="venue"><col class="calendari-actions-column"></colgroup>
                <thead><tr><th data-col="aa">AA_ID</th><th data-col="month"><?php esc_html_e('Mese', 'calendari'); ?></th><th data-col="date">DATA</th><th data-col="venue">SEDE</th><th class="calendari-actions-column"><?php esc_html_e('Azioni', 'calendari'); ?></th></tr></thead>
                <tbody>
                    <?php foreach ($records as $record) : ?>
                        <?php $is_hidden = !empty($record['is_hidden']); ?>
                        <tr data-record-id="<?php echo esc_attr($record['id']); ?>" data-sort-date="<?php echo esc_attr($record['data']); ?>" class="<?php echo $is_hidden ? 'calendari-record-hidden' : ''; ?>">
                            <td data-col="aa"><?php echo esc_html(Calendari_Format::academic_year_label((string) $record['aa_id'])); ?></td>
                            <td data-col="month"><?php echo esc_html(Calendari_Format::month_name_with_year((string) $record['data'])); ?></td>
                            <td data-col="date"><?php echo esc_html(Calendari_Format::format_date($record['data'])); ?></td>
                            <td data-col="venue"><?php echo esc_html($record['sede']); ?></td>
                            <td class="calendari-actions-column">
                                <div class="calendari-degree-actions">
                                    <form method="post" class="calendari-action-form">
                                        <?php wp_nonce_field('calendari_degree_visibility_' . $record['id']); ?>
                                        <input type="hidden" name="calendari_degree_visibility" value="<?php echo esc_attr($record['id']); ?>">
                                        <input type="hidden" name="calendari_degree_hidden" value="<?php echo $is_hidden ? '0' : '1'; ?>">
                                        <button type="submit" class="calendari-icon-button calendari-icon-button-visibility<?php echo $is_hidden ? ' is-hidden' : ''; ?>" aria-label="<?php echo esc_attr($is_hidden ? __('Mostra la sessione nei calendari pubblici', 'calendari') : __('Nascondi la sessione dai calendari pubblici', 'calendari')); ?>" title="<?php echo esc_attr($is_hidden ? __('Mostra', 'calendari') : __('Nascondi', 'calendari')); ?>">
                                            <i class="ti <?php echo $is_hidden ? 'ti-eye-off' : 'ti-eye'; ?>" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                    <button type="button" class="calendari-icon-button calendari-icon-button-edit" data-degree-session-edit data-id="<?php echo esc_attr($record['id']); ?>" data-aa-id="<?php echo esc_attr($record['aa_id']); ?>" data-date="<?php echo esc_attr($record['data']); ?>" data-venue="<?php echo esc_attr($record['sede']); ?>" aria-label="<?php echo esc_attr(sprintf(__('Modifica sessione %s', 'calendari'), $record['aa_id'])); ?>" title="<?php esc_attr_e('Modifica', 'calendari'); ?>">
                                        <i class="ti ti-pencil" aria-hidden="true"></i>
                                    </button>
                                    <form method="post" class="calendari-action-form">
                                        <?php wp_nonce_field('calendari_degree_delete_' . $record['id']); ?>
                                        <input type="hidden" name="calendari_degree_delete" value="<?php echo esc_attr($record['id']); ?>">
                                        <button type="submit" class="calendari-icon-button calendari-icon-button-delete" aria-label="<?php echo esc_attr(sprintf(__('Elimina sessione %s', 'calendari'), $record['aa_id'])); ?>" title="<?php esc_attr_e('Elimina', 'calendari'); ?>" onclick="return confirm('<?php echo esc_js(__('Eliminare questa sessione?', 'calendari')); ?>');">
                                            <i class="ti ti-trash" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
    }

    private function render_graphics_settings(?array $notice = null): void {
        $settings = $this->get_graphics_settings();
        $font_options = $this->get_graphics_font_options();
        $settings['table_font_size'] = $this->sanitize_table_font_size($settings['table_font_size'] ?? 0.95);
        if (!array_key_exists($settings['font_family'], $font_options)) {
            $settings['font_family'] = $this->get_graphics_defaults()['font_family'];
        }
        $settings['date_format'] = Calendari_Format::sanitize_date_format($settings['date_format'] ?? '') ?: $this->get_graphics_defaults()['date_format'];
        $settings['note_font_weight'] = $this->sanitize_note_font_weight($settings['note_font_weight'] ?? 700);
        $preview_requested = isset($_POST['calendari_generate_preview']);
        ?>
        <div class="calendari-card calendari-format-settings-card">
            <div class="calendari-section-heading">
                <h2><?php esc_html_e('Formato', 'calendari'); ?></h2>
            </div>
            <form method="post" class="calendari-settings-form">
                <?php wp_nonce_field('calendari_save_graphics', 'calendari_graphics_nonce'); ?>
                <div class="calendari-settings-grid">
                    <div class="calendari-setting-control">
                        <?php $this->render_color_setting('accent_color', 'ACCENT (GLOBALE)', $settings['accent_color']); ?>
                        <?php $this->render_graphics_reset_button('accent_color', 'Accent globale'); ?>
                    </div>
                    <div class="calendari-setting-control">
                        <?php $this->render_color_setting('note_accent_color', 'ACCENT (NOTE)', $settings['note_accent_color'], 'Accent note', array('#E9B949', '#F59E0B', '#EA580C', '#DC2626', '#16A34A', '#0891B2', '#2563EB', '#7C3AED')); ?>
                        <?php $this->render_graphics_reset_button('note_accent_color', 'Accent note'); ?>
                    </div>
                    <div class="calendari-setting-control">
                        <label>
                            <span><?php esc_html_e('FONT', 'calendari'); ?></span>
                            <select name="font_family">
                                <?php foreach ($font_options as $font_value => $font_label) : ?>
                                    <option value="<?php echo esc_attr($font_value); ?>" <?php selected($settings['font_family'], $font_value); ?>><?php echo esc_html($font_label); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <?php $this->render_graphics_reset_button('font_family', 'Font'); ?>
                    </div>
                    <div class="calendari-setting-control">
                        <label>
                            <span><?php esc_html_e('FONT WEIGHT (NOTE)', 'calendari'); ?></span>
                            <select name="note_font_weight">
                                <?php foreach ($this->get_note_font_weight_options() as $weight => $weight_label) : ?>
                                    <option value="<?php echo esc_attr((string) $weight); ?>" <?php selected((int) $settings['note_font_weight'], $weight); ?>><?php echo esc_html($weight_label); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <?php $this->render_graphics_reset_button('note_font_weight', 'Font weight note'); ?>
                    </div>
                    <div class="calendari-setting-control">
                        <label>
                            <span><?php esc_html_e('GRANDEZZA FONT TABELLE (REM)', 'calendari'); ?></span>
                            <input type="number" name="table_font_size" min="0.75" max="1.5" step="0.05" value="<?php echo esc_attr(number_format($settings['table_font_size'], 2, '.', '')); ?>">
                        </label>
                        <?php $this->render_graphics_reset_button('table_font_size', 'Grandezza font tabelle (REM)'); ?>
                    </div>
                    <div class="calendari-setting-control">
                        <label>
                            <span><?php esc_html_e('Formato data', 'calendari'); ?></span>
                            <select name="date_format">
                                <?php foreach (Calendari_Format::date_formats() as $format => $label) : ?>
                                    <option value="<?php echo esc_attr($format); ?>" <?php selected($settings['date_format'], $format); ?>><?php echo esc_html($label); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <?php $this->render_graphics_reset_button('date_format', 'il formato data'); ?>
                    </div>
                    <div class="calendari-setting-control">
                        <label>
                            <span><?php esc_html_e('BORDER RADIUS', 'calendari'); ?></span>
                            <input type="number" name="border_radius" min="0" max="40" value="<?php echo esc_attr($settings['border_radius']); ?>">
                        </label>
                        <?php $this->render_graphics_reset_button('border_radius', 'Border Radius'); ?>
                    </div>
                </div>
                <div class="calendari-settings-actions">
                    <button type="submit" name="calendari_generate_preview" value="1" class="button calendari-settings-preview">
                        <i class="ti ti-eye" aria-hidden="true"></i>
                        <span><?php esc_html_e('Genera anteprima', 'calendari'); ?></span>
                    </button>
                    <button type="submit" name="calendari_save_graphics" class="button button-primary calendari-settings-save">
                        <i class="ti ti-device-floppy" aria-hidden="true"></i>
                        <span><?php esc_html_e('Salva impostazioni', 'calendari'); ?></span>
                    </button>
                </div>
            </form>
            <?php if ($notice) : ?>
                <?php $this->render_notice($notice); ?>
            <?php endif; ?>
            <dialog class="calendari-reset-dialog" data-reset-dialog aria-labelledby="calendari-reset-dialog-title">
                <div class="calendari-reset-dialog-content">
                    <h3 id="calendari-reset-dialog-title">Conferma Reset</h3>
                    <p data-reset-description>Confermi il reset del campo selezionato ai valori predefiniti?</p>
                    <p class="calendari-reset-dialog-error" data-reset-error role="alert" hidden></p>
                    <div class="calendari-reset-dialog-actions">
                        <button type="button" class="button" data-reset-cancel><i class="ti ti-x" aria-hidden="true"></i><span>Annulla</span></button>
                        <button type="button" class="button button-primary" data-reset-confirm><i class="ti ti-arrow-back-up" aria-hidden="true"></i><span>Reset</span></button>
                    </div>
                </div>
            </dialog>
        </div>
        <?php if ($preview_requested) : ?>
            <?php $this->render_graphics_preview(); ?>
        <?php endif; ?>
        <?php
    }

    private function render_graphics_preview(): void {
        $academic_years = $this->db->distinct_aa_ids('CDS');
        $latest_academic_year = $academic_years[0] ?? '';
        $settings = $this->get_graphics_settings();
        $colors = Calendari_Colors::derive($settings['accent_color']);
        $note_colors = Calendari_Colors::derive_note($settings['note_accent_color']);
        $font_families = array(
            'inherit' => 'inherit',
            'Nunito' => '"Nunito", system-ui, sans-serif',
            'system-ui' => 'system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif',
            'Arial' => 'Arial, Helvetica, sans-serif',
            'Helvetica' => 'Helvetica, Arial, sans-serif',
            'Verdana' => 'Verdana, sans-serif',
            'Tahoma' => 'Tahoma, sans-serif',
            'Trebuchet MS' => '"Trebuchet MS", sans-serif',
            'Georgia' => 'Georgia, serif',
            'Times New Roman' => '"Times New Roman", Times, serif',
            'Courier New' => '"Courier New", Courier, monospace',
        );
        $preview_style = sprintf(
            '--format-preview-accent:%s;--format-preview-header:%s;--format-preview-deep:%s;--format-preview-soft:%s;--format-preview-row:%s;--format-preview-surface:%s;--format-preview-card:%s;--format-preview-ink:%s;--format-preview-muted:%s;--format-preview-line:%s;--format-preview-border:%s;--format-preview-contrast:%s;--format-preview-note-bg:%s;--format-preview-note-border:%s;--format-preview-note-ink:%s;--format-preview-note-weight:%d;--format-preview-radius:%dpx;--format-preview-font-size:%srem;--format-preview-font-family:%s;',
            $colors['accent'],
            $colors['header'],
            $colors['deep'],
            $colors['soft'],
            $colors['row'],
            $colors['surface'],
            $colors['card'],
            $colors['ink'],
            $colors['muted'],
            $colors['line'],
            $colors['border'],
            $colors['contrast'],
            $note_colors['bg'],
            $note_colors['border'],
            $note_colors['ink'],
            $this->sanitize_note_font_weight($settings['note_font_weight'] ?? 700),
            max(0, min(40, absint($settings['border_radius']))),
            number_format($this->sanitize_table_font_size($settings['table_font_size']), 2, '.', ''),
            $font_families[$settings['font_family']] ?? $font_families['Nunito']
        );
        ?>
        <section class="calendari-card calendari-format-generated-preview" data-format-preview style="<?php echo esc_attr($preview_style); ?>" aria-labelledby="calendari-format-generated-preview-title" aria-live="polite">
            <div class="calendari-section-heading">
                <h2 id="calendari-format-generated-preview-title"><?php esc_html_e('Anteprima calendario', 'calendari'); ?></h2>
            </div>
            <?php if ('' === $latest_academic_year) : ?>
                <p><?php esc_html_e('Non sono presenti record CdS da visualizzare.', 'calendari'); ?></p>
            <?php else : ?>
                <?php
                $shortcode = new Calendari_Shortcode($this->db, $this->degree_db);
                $sample_note = array();
                foreach ($this->builder_note_groups('esami', $latest_academic_year, 'cds', 'ordinario', 'tutti') as $sample_group) {
                    $sample_note[$sample_group] = array('table' => __('Questa è una nota di esempio, mostrata sotto la tabella.', 'calendari'));
                }
                $sample_note_attribute = $this->build_note_attribute($sample_note, array_keys($sample_note), 'table');
                echo $shortcode->render(array(
                    'aa_id' => $latest_academic_year,
                    'tipo_corso' => 'CDS',
                    'view' => 'table',
                    'note' => preg_match('/note="([^"]*)"/', $sample_note_attribute, $sample_note_match) ? $sample_note_match[1] : '',
                    'mostra_tipo_prova' => 'mostra',
                ));
                ?>
            <?php endif; ?>
        </section>
        <?php
    }

    private function render_graphics_reset_button(string $field, string $label): void {
        ?>
        <button type="button" class="button calendari-setting-reset" data-reset-field="<?php echo esc_attr($field); ?>" data-reset-label="<?php echo esc_attr($label); ?>" aria-label="<?php echo esc_attr(sprintf(__('Reset di %s ai valori predefiniti', 'calendari'), $label)); ?>" title="<?php echo esc_attr(sprintf(__('Reset di %s ai valori predefiniti', 'calendari'), $label)); ?>">
            <i class="ti ti-arrow-back-up" aria-hidden="true"></i>
        </button>
        <?php
    }

    private function get_graphics_font_options(): array {
        return array(
            'inherit' => __('Eredita', 'calendari'),
            'Nunito' => 'Nunito',
            'system-ui' => __('Carattere di sistema', 'calendari'),
            'Arial' => 'Arial',
            'Helvetica' => 'Helvetica',
            'Verdana' => 'Verdana',
            'Tahoma' => 'Tahoma',
            'Trebuchet MS' => 'Trebuchet MS',
            'Georgia' => 'Georgia',
            'Times New Roman' => 'Times New Roman',
            'Courier New' => 'Courier New',
        );
    }

    private function render_color_setting(string $name, string $label, string $value, string $title = 'Accent', array $presets = array('#037AA4', '#2563EB', '#0F766E', '#D97706', '#BE123C', '#6D28D9', '#334155', '#111827')): void {
        $control_id = 'calendari-' . sanitize_key(str_replace('_', '-', $name));
        ?>
        <div class="calendari-custom-color" data-color-picker>
            <label for="<?php echo esc_attr($control_id); ?>-trigger"><span><?php esc_html_e($label, 'calendari'); ?></span></label>
            <button type="button" id="<?php echo esc_attr($control_id); ?>-trigger" class="calendari-color-trigger" data-color-trigger aria-haspopup="dialog" aria-expanded="false" aria-controls="<?php echo esc_attr($control_id); ?>-popover">
                <span class="calendari-color-swatch" data-color-preview style="--calendari-picked-color: <?php echo esc_attr($value); ?>;"></span>
                <span class="screen-reader-text calendari-color-hex-value" data-color-value-label><?php echo esc_html(sprintf(__('%1$s %2$s', 'calendari'), $title, strtoupper($value))); ?></span>
            </button>
            <dialog class="calendari-color-dialog" id="<?php echo esc_attr($control_id); ?>-popover" data-color-popover aria-labelledby="<?php echo esc_attr($control_id); ?>-title">
                <div class="calendari-color-dialog-content">
                    <div class="calendari-color-dialog-heading">
                        <div>
                            <h3 id="<?php echo esc_attr($control_id); ?>-title"><?php echo esc_html($title); ?></h3>
                        </div>
                    </div>
                    <div class="calendari-color-presets" role="group" aria-label="Colori suggeriti">
                        <?php foreach ($presets as $preset) : ?>
                            <button type="button" class="calendari-color-preset" data-color-preset="<?php echo esc_attr($preset); ?>" aria-label="<?php echo esc_attr(sprintf(__('Scegli %s', 'calendari'), $preset)); ?>" title="<?php echo esc_attr($preset); ?>" style="--calendari-picked-color: <?php echo esc_attr($preset); ?>;"></button>
                        <?php endforeach; ?>
                    </div>
                    <div class="calendari-color-spectrum" data-color-spectrum role="slider" tabindex="0" aria-label="Saturazione e luminosità del colore" aria-valuemin="0" aria-valuemax="100">
                        <span class="calendari-color-spectrum-surface" aria-hidden="true"></span>
                        <span class="calendari-color-spectrum-thumb" data-color-thumb aria-hidden="true"></span>
                    </div>
                    <label class="calendari-color-hue-control">
                        <span class="screen-reader-text">Tonalità</span>
                        <input type="range" min="0" max="360" step="1" value="195" data-color-hue aria-label="Tonalità">
                    </label>
                    <div class="calendari-color-preview-bar" data-color-modal-preview style="--calendari-picked-color: <?php echo esc_attr($value); ?>;">
                        <input type="text" value="<?php echo esc_attr(strtoupper($value)); ?>" maxlength="7" autocomplete="off" spellcheck="false" data-color-hex aria-label="Codice HEX del colore">
                    </div>
                    <div class="calendari-color-dialog-actions">
                        <button type="button" class="button" data-color-cancel><i class="ti ti-x" aria-hidden="true"></i><span>Annulla</span></button>
                        <button type="button" class="button button-primary" data-color-apply><i class="ti ti-device-floppy" aria-hidden="true"></i><span>Salva</span></button>
                    </div>
                </div>
            </dialog>
            <input type="hidden" name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr($value); ?>" data-color-value>
        </div>
        <?php
    }

    private function handle_graphics_save(): void {
        check_admin_referer('calendari_save_graphics', 'calendari_graphics_nonce');
        $defaults = $this->get_graphics_settings();
        $font_options = $this->get_graphics_font_options();
        $font_family = sanitize_text_field(wp_unslash($_POST['font_family'] ?? ''));
        $settings = array(
            'border_radius' => max(0, min(40, absint($_POST['border_radius'] ?? $defaults['border_radius']))),
            'font_family' => array_key_exists($font_family, $font_options) ? $font_family : $defaults['font_family'],
            'table_font_size' => $this->sanitize_table_font_size(wp_unslash($_POST['table_font_size'] ?? $defaults['table_font_size']), (float) $defaults['table_font_size']),
            'accent_color' => $this->sanitize_color($_POST['accent_color'] ?? '', $defaults['accent_color']),
            'note_accent_color' => $this->sanitize_color($_POST['note_accent_color'] ?? '', $defaults['note_accent_color']),
            'note_font_weight' => $this->sanitize_note_font_weight(wp_unslash($_POST['note_font_weight'] ?? $defaults['note_font_weight']), (int) $defaults['note_font_weight']),
            'date_format' => Calendari_Format::sanitize_date_format(wp_unslash($_POST['date_format'] ?? '')) ?: $defaults['date_format'],
        );
        update_option('calendari_graphics', $settings);
        $this->redirect_with_notice(array('messages' => array(__('Impostazioni di formato salvate.', 'calendari'))), array('tab' => 'grafica'));
    }

    private function handle_graphics_preview(): void {
        check_admin_referer('calendari_save_graphics', 'calendari_graphics_nonce');
    }

    public function handle_graphics_reset_ajax(): void {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Permessi insufficienti.', 'calendari')), 403);
        }
        if (!check_ajax_referer('calendari_save_graphics', 'nonce', false)) {
            wp_send_json_error(array('message' => __('La richiesta è scaduta. Ricarica la pagina e riprova.', 'calendari')), 403);
        }

        $raw_field = wp_unslash($_POST['field'] ?? '');
        $field = sanitize_key(is_scalar($raw_field) ? (string) $raw_field : '');
        $defaults = $this->get_graphics_defaults();
        if (!array_key_exists($field, $defaults)) {
            wp_send_json_error(array('message' => __('Campo non valido.', 'calendari')), 400);
        }

        $settings = $this->get_graphics_settings();
        $settings[$field] = $defaults[$field];
        update_option('calendari_graphics', $settings);
        wp_send_json_success(array(
            'field' => $field,
            'value' => $defaults[$field],
            'message' => __('Reset completato.', 'calendari'),
        ));
    }

    private function get_graphics_settings(): array {
        return wp_parse_args(get_option('calendari_graphics', array()), $this->get_graphics_defaults());
    }

    private function get_graphics_defaults(): array {
        return array(
            'border_radius' => 10,
            'font_family' => 'Nunito',
            'table_font_size' => 0.95,
            'accent_color' => '#037aa4',
            'note_accent_color' => '#e9b949',
            'note_font_weight' => 700,
            'date_format' => 'd/m/Y',
        );
    }

    private function get_note_font_weight_options(): array {
        return array(
            400 => __('Normale (400)', 'calendari'),
            500 => __('Medio (500)', 'calendari'),
            600 => __('Semibold (600)', 'calendari'),
            700 => __('Grassetto (700)', 'calendari'),
            800 => __('Extra grassetto (800)', 'calendari'),
        );
    }

    private function sanitize_note_font_weight(mixed $value, int $fallback = 700): int {
        $weight = is_scalar($value) && is_numeric($value) ? (int) $value : $fallback;

        return array_key_exists($weight, $this->get_note_font_weight_options()) ? $weight : $fallback;
    }

    private function sanitize_table_font_size(mixed $value, float $fallback = 0.95): float {
        if (!is_scalar($value) || !is_numeric($value)) {
            return $fallback;
        }

        return round(max(0.75, min(1.5, (float) $value)), 2);
    }

    private function sanitize_color(mixed $value, string $fallback): string {
        $value = is_scalar($value) ? sanitize_hex_color((string) $value) : '';

        return $value ?: $fallback;
    }

    private function handle_import(): void {
        check_admin_referer('calendari_import', 'calendari_nonce');
        if (empty($_FILES['calendari_file']['tmp_name'])) {
            $this->redirect_with_notice(array('messages' => array(__('Seleziona un file CSV o XLSX.', 'calendari'))), array('tab' => 'importazione'));
        }

        require_once ABSPATH . 'wp-admin/includes/file.php';
        $upload = wp_handle_upload(
            $_FILES['calendari_file'],
            array(
                'test_form' => false,
                'mimes' => array(
                    'csv' => 'text/csv',
                    'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                ),
            )
        );

        if (!empty($upload['error'])) {
            $this->redirect_with_notice(array('messages' => array($upload['error'])), array('tab' => 'importazione'));
        }

        if (empty($upload['file']) || !is_file($upload['file'])) {
            $this->redirect_with_notice(array('messages' => array(__('Il file caricato non è disponibile per l’importazione.', 'calendari'))), array('tab' => 'importazione'));
        }
        try {
            $result = (new Calendari_Importer($this->db))->import_file($upload['file']);
        } finally {
            wp_delete_file($upload['file']);
        }

        if (is_wp_error($result)) {
            $this->redirect_with_notice(array('messages' => array($result->get_error_message())), array('tab' => 'importazione'));
        }

        Calendari_Log::record('importazione', 'appelli', 0, sprintf(__('Importazione appelli d\'esame: %1$d righe elaborate, %2$d inserite, %3$d aggiornate, %4$d non valide.', 'calendari'), $result['rows'], $result['inserted'], $result['updated'], (int) ($result['invalid_rows'] ?? 0)));
        $messages = array(
            sprintf(__('Righe elaborate: %1$d; inserite: %2$d; aggiornate: %3$d.', 'calendari'), $result['rows'], $result['inserted'], $result['updated']),
        );
        if (!empty($result['invalid_rows'])) {
            $messages[] = sprintf(__('Righe non valide ignorate: %d.', 'calendari'), (int) $result['invalid_rows']);
        }

        $this->redirect_with_notice(array('messages' => array_merge($messages, $result['errors'])), array('tab' => 'importazione'));
    }

    private function handle_degree_import(): void {
        check_admin_referer('calendari_degree_import', 'calendari_degree_nonce');
        if (empty($_FILES['calendari_degree_file']['tmp_name'])) {
            $this->redirect_with_notice(array('messages' => array(__('Seleziona un file CSV o XLSX.', 'calendari'))), array('tab' => 'importazione'));
        }

        require_once ABSPATH . 'wp-admin/includes/file.php';
        $upload = wp_handle_upload(
            $_FILES['calendari_degree_file'],
            array(
                'test_form' => false,
                'mimes' => array(
                    'csv' => 'text/csv',
                    'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                ),
            )
        );
        if (!empty($upload['error'])) {
            $this->redirect_with_notice(array('messages' => array($upload['error'])), array('tab' => 'importazione'));
        }
        if (empty($upload['file']) || !is_file($upload['file'])) {
            $this->redirect_with_notice(array('messages' => array(__('Il file caricato non è disponibile per l’importazione.', 'calendari'))), array('tab' => 'importazione'));
        }

        try {
            $result = (new Calendari_Degree_Importer($this->degree_db, new Calendari_Importer($this->db)))->import_file($upload['file']);
        } finally {
            wp_delete_file($upload['file']);
        }
        if (is_wp_error($result)) {
            $this->redirect_with_notice(array('messages' => array($result->get_error_message())), array('tab' => 'importazione'));
        }

        Calendari_Log::record('importazione', 'laurea', 0, sprintf(__('Importazione Sessioni di Laurea: %1$d righe elaborate, %2$d inserite, %3$d duplicati ignorati, %4$d non valide.', 'calendari'), $result['rows'], $result['inserted'], $result['skipped'], (int) ($result['invalid_rows'] ?? 0)));
        $messages = array(
            sprintf(__('Righe elaborate: %1$d; inserite: %2$d; duplicati ignorati: %3$d.', 'calendari'), $result['rows'], $result['inserted'], $result['skipped']),
        );
        if (!empty($result['invalid_rows'])) {
            $messages[] = sprintf(__('Righe non valide ignorate: %d.', 'calendari'), (int) $result['invalid_rows']);
        }

        $this->redirect_with_notice(array('messages' => array_merge($messages, $result['errors'])), array('tab' => 'importazione'));
    }

    private function handle_clear_exams(): void {
        check_admin_referer('calendari_clear_exams', '_wpnonce');
        if ('CANCELLA' !== sanitize_text_field(wp_unslash($_POST['confirmation_text'] ?? ''))) {
            $this->redirect_with_notice(array('messages' => array(__('Scrivi CANCELLA per cancellare il database esami.', 'calendari'))), array('tab' => 'importazione'));
        }
        $deleted = $this->db->clear_all();
        if (false === $deleted) {
            $this->redirect_with_notice(array('messages' => array(__('Impossibile cancellare il database esami.', 'calendari'))), array('tab' => 'importazione'));
        }

        Calendari_Log::record('svuotamento', 'appelli', 0, sprintf(__('Database appelli d\'esame svuotato: %s record rimossi.', 'calendari'), number_format_i18n($deleted)));
        $this->redirect_with_notice(
            array('messages' => array(sprintf(__('Database esami cancellato. Record rimossi: %s.', 'calendari'), number_format_i18n($deleted)))),
            array('tab' => 'importazione')
        );
    }

    private function handle_clear_degree(): void {
        check_admin_referer('calendari_clear_degree', '_wpnonce');
        if ('CANCELLA' !== sanitize_text_field(wp_unslash($_POST['confirmation_text'] ?? ''))) {
            $this->redirect_with_notice(array('messages' => array(__('Scrivi CANCELLA per cancellare il database laurea.', 'calendari'))), array('tab' => 'importazione'));
        }
        $deleted = $this->degree_db->clear_all();
        if (false === $deleted) {
            $this->redirect_with_notice(array('messages' => array(__('Impossibile cancellare il database laurea.', 'calendari'))), array('tab' => 'importazione'));
        }

        Calendari_Log::record('svuotamento', 'laurea', 0, sprintf(__('Database Sessioni di Laurea svuotato: %s record rimossi.', 'calendari'), number_format_i18n($deleted)));
        $this->redirect_with_notice(
            array('messages' => array(sprintf(__('Database laurea cancellato. Record rimossi: %s.', 'calendari'), number_format_i18n($deleted)))),
            array('tab' => 'importazione')
        );
    }

    public function handle_export_exams(): void {
        $this->export_database_file('calendari_export_exams', 'calendari-esami', 'csv', Calendari_Importer::HEADERS, array($this, 'fetch_exam_export_rows'), array($this, 'format_exam_export_row'));
    }

    public function handle_export_exams_xlsx(): void {
        $this->export_database_file('calendari_export_exams_xlsx', 'calendari-esami', 'xlsx', Calendari_Importer::HEADERS, array($this, 'fetch_exam_export_rows'), array($this, 'format_exam_export_row'));
    }

    public function handle_export_degree(): void {
        $this->export_database_file('calendari_export_degree', 'calendari-laurea', 'csv', array('AA_ID', 'DATA', 'SEDE'), array($this, 'fetch_degree_export_rows'), array($this, 'format_degree_export_row'));
    }

    public function handle_export_degree_xlsx(): void {
        $this->export_database_file('calendari_export_degree_xlsx', 'calendari-laurea', 'xlsx', array('AA_ID', 'DATA', 'SEDE'), array($this, 'fetch_degree_export_rows'), array($this, 'format_degree_export_row'));
    }

    private function fetch_exam_export_rows(int $limit, int $offset): array {
        return $this->db->list(array(), $limit, $offset);
    }

    private function format_exam_export_row(array $record): array {
        return array(
            $record['aa_id'] ?? '',
            $record['tipo_corso'] ?? '',
            $record['cds_ids'] ?? '',
            $record['gruppo'] ?? '',
            $record['data_apertura_prenotazioni'] ?? '',
            $record['data_chiusura_prenotazioni'] ?? '',
            $record['data_esami'] ?? '',
            $record['data_termine_pw'] ?? '',
            $record['tipo_prova'] ?? '',
            $record['sede'] ?? '',
            $record['tipo_appello'] ?? 'Ordinario',
            $record['nota_straordinario'] ?? '',
        );
    }

    private function fetch_degree_export_rows(int $limit, int $offset): array {
        return $this->degree_db->list(array(), $limit, $offset);
    }

    private function format_degree_export_row(array $record): array {
        return array(
            $record['aa_id'] ?? '',
            $record['data'] ?? '',
            $record['sede'] ?? '',
        );
    }

    private function export_database_file(
        string $nonce_action,
        string $filename,
        string $format,
        array $headers,
        callable $fetch_records,
        callable $format_record
    ): void {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('Permessi insufficienti.', 'calendari'), '', array('response' => 403));
        }
        check_admin_referer($nonce_action);

        $is_degree = false !== strpos($nonce_action, 'degree');
        Calendari_Log::record(
            'esportazione',
            $is_degree ? 'laurea' : 'appelli',
            0,
            sprintf(
                $is_degree ? __('Esportazione Sessioni di Laurea in formato %s.', 'calendari') : __('Esportazione appelli d\'esame in formato %s.', 'calendari'),
                strtoupper($format)
            )
        );

        $filename .= '-' . gmdate('Ymd');
        if ('xlsx' === $format) {
            $this->stream_xlsx_download($filename . '.xlsx', $headers, $fetch_records, $format_record);
        } else {
            $this->stream_csv_download($filename . '.csv', $headers, $fetch_records, $format_record);
        }
        exit;
    }

    private function stream_csv_download(string $filename, array $headers, callable $fetch_records, callable $format_record): void {
        nocache_headers();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . sanitize_file_name($filename) . '"');
        header('X-Content-Type-Options: nosniff');

        $output = fopen('php://output', 'wb');
        if (false === $output) {
            wp_die(esc_html__('Impossibile creare il file CSV.', 'calendari'));
        }

        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, array_map(array($this, 'safe_csv_export_value'), $headers), ',', '"', '\\');

        $limit = 500;
        $offset = 0;
        do {
            $records = $fetch_records($limit, $offset);
            foreach ($records as $record) {
                fputcsv($output, array_map(array($this, 'safe_csv_export_value'), $format_record($record)), ',', '"', '\\');
            }
            $count = count($records);
            $offset += $count;
        } while ($count === $limit);

        fclose($output);
    }

    private function stream_xlsx_download(string $filename, array $headers, callable $fetch_records, callable $format_record): void {
        if (!class_exists('ZipArchive')) {
            wp_die(esc_html__('L’esportazione XLSX richiede l’estensione PHP ZipArchive.', 'calendari'));
        }

        $temporary_directory = trailingslashit(get_temp_dir()) . 'calendari-export-' . wp_generate_password(16, false, false);
        if (!wp_mkdir_p($temporary_directory)) {
            wp_die(esc_html__('Impossibile creare il file XLSX.', 'calendari'));
        }

        $sheet_path = trailingslashit($temporary_directory) . 'sheet1.xml';
        $zip_path = tempnam(get_temp_dir(), 'calendari-export-');
        if (!$zip_path) {
            rmdir($temporary_directory);
            wp_die(esc_html__('Impossibile creare il file XLSX.', 'calendari'));
        }

        $sheet = fopen($sheet_path, 'wb');
        if (false === $sheet) {
            wp_delete_file($zip_path);
            rmdir($temporary_directory);
            wp_die(esc_html__('Impossibile creare il file XLSX.', 'calendari'));
        }

        fwrite($sheet, '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>');
        fwrite($sheet, '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>');
        $row_number = 0;
        $write_row = function (array $values) use ($sheet, &$row_number): void {
            $row_number++;
            fwrite($sheet, '<row r="' . $row_number . '">');
            foreach (array_values($values) as $column_index => $value) {
                $reference = $this->xlsx_column_name($column_index + 1) . $row_number;
                $text = wp_check_invalid_utf8((string) ($value ?? ''));
                $text = preg_replace('/[^\x09\x0A\x0D\x20-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u', '', $text);
                $escaped = htmlspecialchars((string) $text, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                fwrite($sheet, '<c r="' . $reference . '" t="inlineStr"><is><t xml:space="preserve">' . $escaped . '</t></is></c>');
            }
            fwrite($sheet, '</row>');
        };

        $write_row($headers);
        $limit = 500;
        $offset = 0;
        do {
            $records = $fetch_records($limit, $offset);
            foreach ($records as $record) {
                $write_row($format_record($record));
            }
            $count = count($records);
            $offset += $count;
        } while ($count === $limit);
        fwrite($sheet, '</sheetData></worksheet>');
        fclose($sheet);

        $zip = new ZipArchive();
        $opened = $zip->open($zip_path, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        if (true !== $opened) {
            wp_delete_file($sheet_path);
            wp_delete_file($zip_path);
            rmdir($temporary_directory);
            wp_die(esc_html__('Impossibile creare il file XLSX.', 'calendari'));
        }

        $archive_created = $zip->addFromString(
            '[Content_Types].xml',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>'
        );
        $archive_created = $archive_created && $zip->addFromString(
            '_rels/.rels',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>'
        );
        $archive_created = $archive_created && $zip->addFromString(
            'xl/workbook.xml',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Calendari" sheetId="1" r:id="rId1"/></sheets></workbook>'
        );
        $archive_created = $archive_created && $zip->addFromString(
            'xl/_rels/workbook.xml.rels',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/></Relationships>'
        );
        $archive_created = $archive_created && $zip->addFile($sheet_path, 'xl/worksheets/sheet1.xml');
        $archive_closed = $zip->close();

        if (!$archive_created || !$archive_closed) {
            wp_delete_file($sheet_path);
            wp_delete_file($zip_path);
            rmdir($temporary_directory);
            wp_die(esc_html__('Impossibile creare il file XLSX.', 'calendari'));
        }

        nocache_headers();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . sanitize_file_name($filename) . '"');
        header('X-Content-Type-Options: nosniff');
        readfile($zip_path);
        wp_delete_file($sheet_path);
        wp_delete_file($zip_path);
        rmdir($temporary_directory);
    }

    private function xlsx_column_name(int $index): string {
        $name = '';
        while ($index > 0) {
            $remainder = ($index - 1) % 26;
            $name = chr(65 + $remainder) . $name;
            $index = intdiv($index - 1, 26);
        }

        return $name;
    }

    private function safe_csv_export_value(mixed $value): string {
        $value = (string) ($value ?? '');
        if (preg_match('/^[\t\r ]*[=+\-@]/', $value)) {
            return "'" . $value;
        }

        return $value;
    }

    private function handle_save(): void {
        check_admin_referer('calendari_save', 'calendari_nonce');
        $return_args = $this->get_modal_return_args(
            'database_esami',
            array('aa_id', 'tipo_corso', 'gruppo', 'tipo_prova', 'mese')
        );
        $id = absint($_POST['id'] ?? 0);
        $values = array();
        foreach (Calendari_Importer::HEADERS as $header) {
            $values[$header] = sanitize_text_field(wp_unslash($_POST[strtolower($header)] ?? ''));
        }

        $validation = Calendari_Importer::validate_values($values);
        if ($validation['errors']) {
            $this->redirect_with_notice(array('messages' => $validation['errors']), $return_args);
        }

        $record = $validation['record'];
        $booking_dates_tbd = wp_unslash($_POST['booking_dates_tbd'] ?? '');
        $record['booking_dates_tbd'] = !Calendari_Format::has_booking_dates($record)
            || (is_scalar($booking_dates_tbd) && '1' === (string) $booking_dates_tbd) ? 1 : 0;
        $old_record = $id ? $this->db->find($id) : $this->db->find_by_identity($record);
        $saved = $id ? $this->db->update($id, $record) : $this->db->upsert($record);
        if (false === $saved) {
            $this->redirect_with_notice(array('messages' => array(__('Impossibile salvare il record.', 'calendari'))), $return_args);
        }
        $new_record = $id ? $this->db->find($id) : $this->db->find_by_identity($record);
        if ($new_record) {
            $this->log_exam_save($old_record, $new_record);
        }

        $this->redirect_with_notice(array('messages' => array(__('Record calendario salvato.', 'calendari'))), $return_args);
    }

    private function handle_delete(): void {
        $id = absint(wp_unslash($_POST['calendari_delete'] ?? 0));
        check_admin_referer('calendari_delete_' . $id);
        $old_record = $id ? $this->db->find($id) : null;
        if ($id && false !== $this->db->delete($id)) {
            if ($old_record) {
                Calendari_Log::record('eliminato', 'appelli', $id, sprintf(__('Appello eliminato: %s', 'calendari'), Calendari_Log::exam_label($old_record)), array(), array('type' => 'delete', 'record' => Calendari_Log::snapshot($old_record, Calendari_Log::exam_fields())));
            }
            $this->redirect_with_notice(array('messages' => array(__('Record calendario eliminato.', 'calendari'))), array('tab' => 'database_esami'));
        }

        $this->redirect_with_notice(array('messages' => array(__('Impossibile eliminare il record.', 'calendari'))), array('tab' => 'database_esami'));
    }

    private function handle_visibility(): void {
        $id = absint(wp_unslash($_POST['calendari_visibility'] ?? 0));
        $requested_state = wp_unslash($_POST['calendari_hidden'] ?? '');
        if (!$id || !is_scalar($requested_state) || !in_array((string) $requested_state, array('0', '1'), true)) {
            $this->redirect_with_notice(array('messages' => array(__('Impostazione di visibilità dell’appello non valida.', 'calendari'))), array('tab' => 'database_esami'));
        }
        check_admin_referer('calendari_visibility_' . $id);

        $record = $this->db->find($id);
        $hidden = '1' === (string) $requested_state;
        if ($record && false !== $this->db->set_hidden($id, $hidden)) {
            Calendari_Log::record('visibilita', 'appelli', $id, sprintf($hidden ? __('Appello nascosto dai calendari pubblici: %s', 'calendari') : __('Appello reso visibile nei calendari pubblici: %s', 'calendari'), Calendari_Log::exam_label($record)), array(), array('type' => 'visibility', 'hidden' => $hidden ? 0 : 1));
            $message = $hidden ? __('Appello nascosto dai calendari pubblici.', 'calendari') : __('Appello ripristinato nei calendari pubblici.', 'calendari');
            $this->redirect_with_notice(array('messages' => array($message)), array('tab' => 'database_esami'));
        }

        $this->redirect_with_notice(array('messages' => array(__('Impossibile aggiornare la visibilità dell’appello.', 'calendari'))), array('tab' => 'database_esami'));
    }

    private function handle_degree_save(): void {
        check_admin_referer('calendari_degree_save', 'calendari_degree_nonce');
        $return_args = $this->get_modal_return_args(
            'database_laurea',
            array('aa_id', 'mese', 'data', 'sede')
        );
        $id = absint(wp_unslash($_POST['id'] ?? 0));
        $record = array(
            'aa_id' => Calendari_Format::normalize_academic_year_id(sanitize_text_field(wp_unslash($_POST['aa_id'] ?? ''))),
            'data' => Calendari_Importer::normalize_date(wp_unslash($_POST['data'] ?? '')),
            'sede' => sanitize_text_field(wp_unslash($_POST['sede'] ?? '')),
        );
        $errors = array();

        if ('' === $record['aa_id']) {
            $errors[] = __('AA_ID è obbligatorio.', 'calendari');
        }
        if ('' === $record['data']) {
            $errors[] = __('DATA deve essere una data valida.', 'calendari');
        } else {
            $record['mese'] = Calendari_Format::month_from_date($record['data']);
            if (null === $record['mese']) {
                $errors[] = __('DATA deve essere una data valida.', 'calendari');
            }
        }
        if ('' === $record['sede']) {
            $errors[] = __('SEDE è obbligatoria.', 'calendari');
        }

        if ($errors) {
            $this->redirect_with_notice(array('messages' => $errors), $return_args);
        }

        $old_record = $id ? $this->degree_db->find($id) : null;
        $result = $id ? $this->degree_db->update($id, $record) : $this->degree_db->insert($record);
        if (false === $result) {
            $this->redirect_with_notice(
                array('messages' => array(__('Impossibile salvare la Sessione di Laurea.', 'calendari'))),
                $return_args
            );
        }
        $new_record = $this->degree_db->find($id ? $id : (int) $result);
        if ($new_record) {
            $this->log_degree_save($old_record, $new_record);
        }

        $message = $id ? __('Sessione di Laurea aggiornata.', 'calendari') : __('Sessione di Laurea inserita.', 'calendari');
        $this->redirect_with_notice(array('messages' => array($message)), $return_args);
    }

    private function handle_degree_delete(): void {
        $id = absint(wp_unslash($_POST['calendari_degree_delete'] ?? 0));
        check_admin_referer('calendari_degree_delete_' . $id);
        $old_record = $id ? $this->degree_db->find($id) : null;
        if ($id && false !== $this->degree_db->delete($id)) {
            if ($old_record) {
                Calendari_Log::record('eliminato', 'laurea', $id, sprintf(__('Sessione di Laurea eliminata: %s', 'calendari'), Calendari_Log::degree_label($old_record)), array(), array('type' => 'delete', 'record' => Calendari_Log::snapshot($old_record, Calendari_Log::degree_fields())));
            }
            $this->redirect_with_notice(array('messages' => array(__('Sessione di Laurea eliminata.', 'calendari'))), array('tab' => 'database_laurea'));
        }

        $this->redirect_with_notice(array('messages' => array(__('Impossibile eliminare la Sessione di Laurea.', 'calendari'))), array('tab' => 'database_laurea'));
    }

    private function handle_degree_visibility(): void {
        $id = absint(wp_unslash($_POST['calendari_degree_visibility'] ?? 0));
        $requested_state = wp_unslash($_POST['calendari_degree_hidden'] ?? '');
        if (!$id || !is_scalar($requested_state) || !in_array((string) $requested_state, array('0', '1'), true)) {
            $this->redirect_with_notice(array('messages' => array(__('Impostazione di visibilità della sessione non valida.', 'calendari'))), array('tab' => 'database_laurea'));
        }
        check_admin_referer('calendari_degree_visibility_' . $id);

        $record = $this->degree_db->find($id);
        $hidden = '1' === (string) $requested_state;
        if ($record && false !== $this->degree_db->set_hidden($id, $hidden)) {
            Calendari_Log::record('visibilita', 'laurea', $id, sprintf($hidden ? __('Sessione di Laurea nascosta dai calendari pubblici: %s', 'calendari') : __('Sessione di Laurea resa visibile nei calendari pubblici: %s', 'calendari'), Calendari_Log::degree_label($record)), array(), array('type' => 'visibility', 'hidden' => $hidden ? 0 : 1));
            $message = $hidden ? __('Sessione di Laurea nascosta dai calendari pubblici.', 'calendari') : __('Sessione di Laurea ripristinata nei calendari pubblici.', 'calendari');
            $this->redirect_with_notice(array('messages' => array($message)), array('tab' => 'database_laurea'));
        }

        $this->redirect_with_notice(array('messages' => array(__('Impossibile aggiornare la visibilità della Sessione di Laurea.', 'calendari'))), array('tab' => 'database_laurea'));
    }

    private function render_import_form(?array $notice = null): void {
        $export_urls = array(
            'exams_csv' => wp_nonce_url(add_query_arg('action', 'calendari_export_exams', admin_url('admin-post.php')), 'calendari_export_exams'),
            'exams_xlsx' => wp_nonce_url(add_query_arg('action', 'calendari_export_exams_xlsx', admin_url('admin-post.php')), 'calendari_export_exams_xlsx'),
            'degree_csv' => wp_nonce_url(add_query_arg('action', 'calendari_export_degree', admin_url('admin-post.php')), 'calendari_export_degree'),
            'degree_xlsx' => wp_nonce_url(add_query_arg('action', 'calendari_export_degree_xlsx', admin_url('admin-post.php')), 'calendari_export_degree_xlsx'),
        );
        ?>
        <section class="calendari-card calendari-data-page-card">
            <?php if ($notice) : ?>
                <?php $this->render_notice($notice); ?>
            <?php endif; ?>
            <div class="calendari-section-heading">
                <h2><?php esc_html_e('Data', 'calendari'); ?></h2>
            </div>
            <div class="calendari-data-layout">
                <section class="calendari-setting-control calendari-data-database">
                    <div class="calendari-data-database-heading">
                        <h2><?php esc_html_e('Database Appelli d’Esame', 'calendari'); ?></h2>
                    </div>
                    <form method="post" enctype="multipart/form-data" class="calendari-data-import-form">
                        <?php wp_nonce_field('calendari_import', 'calendari_nonce'); ?>
                        <div class="calendari-data-import-row">
                            <div class="calendari-file-picker" data-file-picker>
                                <input class="calendari-file-picker-input" type="file" id="calendari_exam_file" name="calendari_file" accept=".csv,.xlsx" required>
                                <label class="calendari-file-picker-button" for="calendari_exam_file" aria-label="<?php echo esc_attr__('Sfoglia i file degli appelli d’esame', 'calendari'); ?>">
                                    <i class="ti ti-folder-open" aria-hidden="true"></i>
                                    <span class="screen-reader-text"><?php esc_html_e('Sfoglia file', 'calendari'); ?></span>
                                </label>
                                <input class="calendari-file-picker-name" type="text" value="<?php echo esc_attr__('Nessun file selezionato', 'calendari'); ?>" data-file-picker-name aria-label="<?php echo esc_attr__('File selezionato', 'calendari'); ?>" aria-live="polite" readonly>
                            </div>
                            <button type="submit" name="calendari_import" class="button button-primary"><i class="ti ti-upload" aria-hidden="true"></i><span><?php esc_html_e('Importa', 'calendari'); ?></span></button>
                        </div>
                    </form>
                    <div class="calendari-data-database-actions">
                        <a class="button calendari-data-action" href="<?php echo esc_url(CALENDARI_URL . 'examples/calendar-sample.csv'); ?>" download><i class="ti ti-file-download" aria-hidden="true"></i><span><?php esc_html_e('Scarica modello', 'calendari'); ?></span></a>
                        <a class="button calendari-data-action" href="<?php echo esc_url($export_urls['exams_csv']); ?>"><i class="ti ti-file-type-csv" aria-hidden="true"></i><span><?php esc_html_e('Esporta CSV', 'calendari'); ?></span></a>
                        <a class="button calendari-data-action" href="<?php echo esc_url($export_urls['exams_xlsx']); ?>"><i class="ti ti-file-spreadsheet" aria-hidden="true"></i><span><?php esc_html_e('Esporta XLSX', 'calendari'); ?></span></a>
                    </div>
                </section>

                <section class="calendari-setting-control calendari-data-database">
                    <div class="calendari-data-database-heading">
                        <h2><?php esc_html_e('Database Sessioni di Laurea', 'calendari'); ?></h2>
                    </div>
                    <form method="post" enctype="multipart/form-data" class="calendari-data-import-form">
                        <?php wp_nonce_field('calendari_degree_import', 'calendari_degree_nonce'); ?>
                        <div class="calendari-data-import-row">
                            <div class="calendari-file-picker" data-file-picker>
                                <input class="calendari-file-picker-input" type="file" id="calendari_degree_file" name="calendari_degree_file" accept=".csv,.xlsx" required>
                                <label class="calendari-file-picker-button" for="calendari_degree_file" aria-label="<?php echo esc_attr__('Sfoglia i file delle Sessioni di Laurea', 'calendari'); ?>">
                                    <i class="ti ti-folder-open" aria-hidden="true"></i>
                                    <span class="screen-reader-text"><?php esc_html_e('Sfoglia file', 'calendari'); ?></span>
                                </label>
                                <input class="calendari-file-picker-name" type="text" value="<?php echo esc_attr__('Nessun file selezionato', 'calendari'); ?>" data-file-picker-name aria-label="<?php echo esc_attr__('File selezionato', 'calendari'); ?>" aria-live="polite" readonly>
                            </div>
                            <button type="submit" name="calendari_degree_import" value="1" class="button button-primary"><i class="ti ti-upload" aria-hidden="true"></i><span><?php esc_html_e('Importa', 'calendari'); ?></span></button>
                        </div>
                    </form>
                    <div class="calendari-data-database-actions">
                        <a class="button calendari-data-action" href="<?php echo esc_url(CALENDARI_URL . 'examples/degree-sample.csv'); ?>" download><i class="ti ti-file-download" aria-hidden="true"></i><span><?php esc_html_e('Scarica modello', 'calendari'); ?></span></a>
                        <a class="button calendari-data-action" href="<?php echo esc_url($export_urls['degree_csv']); ?>"><i class="ti ti-file-type-csv" aria-hidden="true"></i><span><?php esc_html_e('Esporta CSV', 'calendari'); ?></span></a>
                        <a class="button calendari-data-action" href="<?php echo esc_url($export_urls['degree_xlsx']); ?>"><i class="ti ti-file-spreadsheet" aria-hidden="true"></i><span><?php esc_html_e('Esporta XLSX', 'calendari'); ?></span></a>
                    </div>
                </section>

                <section class="calendari-data-danger-zone">
                    <div class="calendari-data-danger-heading">
                        <i class="ti ti-alert-triangle" aria-hidden="true"></i>
                        <h2><?php esc_html_e('Danger Zone', 'calendari'); ?></h2>
                    </div>
                    <div class="calendari-data-danger-actions">
                        <button type="button" class="button calendari-danger-button" data-open-data-danger data-danger-action="exams" data-danger-description="<?php echo esc_attr__('Confermare l’eliminazione del database degli appelli d’esame', 'calendari'); ?>" data-danger-nonce="<?php echo esc_attr(wp_create_nonce('calendari_clear_exams')); ?>">
                            <i class="ti ti-trash" aria-hidden="true"></i><span><?php esc_html_e('Cancella database esami', 'calendari'); ?></span>
                        </button>
                        <button type="button" class="button calendari-danger-button" data-open-data-danger data-danger-action="degree" data-danger-description="<?php echo esc_attr__('Confermare l’eliminazione del database delle Sessioni di Laurea', 'calendari'); ?>" data-danger-nonce="<?php echo esc_attr(wp_create_nonce('calendari_clear_degree')); ?>">
                            <i class="ti ti-trash" aria-hidden="true"></i><span><?php esc_html_e('Cancella database laurea', 'calendari'); ?></span>
                        </button>
                    </div>
                </section>
            </div>
        </section>
        <dialog class="calendari-reset-dialog" data-data-danger-dialog aria-labelledby="calendari-danger-dialog-title">
            <form method="post" class="calendari-reset-dialog-content" data-danger-form>
                <h3 id="calendari-danger-dialog-title"><?php esc_html_e('Conferma eliminazione', 'calendari'); ?></h3>
                <p data-reset-description data-danger-description><?php esc_html_e('Confermare l’eliminazione del database selezionato', 'calendari'); ?></p>
                <label class="calendari-danger-confirm-field">
                    <span><?php esc_html_e('Digita CANCELLA per procedere', 'calendari'); ?></span>
                    <input type="text" name="confirmation_text" data-danger-confirm pattern="CANCELLA" autocomplete="off" autocapitalize="characters" spellcheck="false" required>
                </label>
                <input type="hidden" name="_wpnonce" value="" data-danger-nonce>
                <input type="hidden" name="calendari_clear_exams" value="" data-danger-exams-action>
                <input type="hidden" name="calendari_clear_degree" value="" data-danger-degree-action>
                <div class="calendari-reset-dialog-actions">
                    <button type="button" class="button" data-danger-cancel><i class="ti ti-x" aria-hidden="true"></i><span><?php esc_html_e('Annulla', 'calendari'); ?></span></button>
                    <button type="submit" class="button calendari-danger-confirm-button" data-danger-submit disabled><i class="ti ti-trash" aria-hidden="true"></i><span><?php esc_html_e('Cancella', 'calendari'); ?></span></button>
                </div>
            </form>
        </dialog>
        <?php
    }

    private function render_searchable_filter(string $name, string $label, string $all_value, string $all_label, array $options, string $selected_value): void {
        $select_id = 'calendari-filter-' . sanitize_key($name);
        $panel_id = $select_id . '-panel';
        $search_id = $select_id . '-search';
        $list_id = $select_id . '-options';
        $empty_id = $select_id . '-empty';
        $selected_label = $all_label;
        foreach ($options as $option) {
            if ((string) $option['value'] === $selected_value) {
                $selected_label = $option['label'];
                break;
            }
        }
        ?>
        <div class="calendari-filter-dropdown" data-searchable-dropdown>
            <input type="hidden" name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr($selected_value); ?>" data-dropdown-value data-default-value="<?php echo esc_attr($all_value); ?>">
            <button type="button" class="calendari-filter-trigger" aria-haspopup="listbox" aria-expanded="false" aria-controls="<?php echo esc_attr($panel_id); ?>">
                <span data-dropdown-current><?php echo esc_html($selected_label); ?></span>
            </button>
            <div id="<?php echo esc_attr($panel_id); ?>" class="calendari-filter-panel" aria-label="<?php echo esc_attr($label); ?>" hidden>
                <input type="search" id="<?php echo esc_attr($search_id); ?>" data-dropdown-search aria-label="<?php echo esc_attr(sprintf(__('Cerca %s', 'calendari'), strtolower($label))); ?>" placeholder="<?php echo esc_attr(sprintf(__('Cerca %s', 'calendari'), strtolower($label))); ?>" autocomplete="off" aria-controls="<?php echo esc_attr($list_id); ?>" aria-expanded="true">
                <div id="<?php echo esc_attr($list_id); ?>" class="calendari-filter-options" role="listbox" aria-label="<?php echo esc_attr($label); ?>">
                    <button type="button" class="calendari-filter-option" role="option" data-value="<?php echo esc_attr($all_value); ?>" aria-selected="<?php echo $selected_value === $all_value ? 'true' : 'false'; ?>"><?php echo esc_html($all_label); ?></button>
                <?php foreach ($options as $option) : ?>
                    <button type="button" class="calendari-filter-option" role="option" data-value="<?php echo esc_attr((string) $option['value']); ?>" aria-selected="<?php echo $selected_value === (string) $option['value'] ? 'true' : 'false'; ?>"><?php echo esc_html($option['label']); ?></button>
                <?php endforeach; ?>
                </div>
                <p id="<?php echo esc_attr($empty_id); ?>" class="calendari-filter-empty" aria-live="polite" hidden><?php esc_html_e('Nessun valore trovato.', 'calendari'); ?></p>
            </div>
        </div>
        <?php
    }

    private function render_repository(?array $notice = null): void {
        $filters = array(
            'aa_id' => Calendari_Format::normalize_academic_year_id(sanitize_text_field(wp_unslash($_GET['aa_id'] ?? ''))) ,
            'tipo_corso' => Calendari_Format::normalize_course_type(sanitize_text_field(wp_unslash($_GET['tipo_corso'] ?? ''))),
            'gruppo' => sanitize_text_field(wp_unslash($_GET['gruppo'] ?? '')),
            'tipo_prova' => sanitize_text_field(wp_unslash($_GET['tipo_prova'] ?? '')),
            'tipo_appello' => sanitize_text_field(wp_unslash($_GET['tipo_appello'] ?? '')),
            'mese' => Calendari_Format::normalize_month_year(sanitize_text_field(wp_unslash($_GET['mese'] ?? ''))),
        );
        $aa_values = $this->db->distinct_aa_ids();
        if ('' !== $filters['aa_id'] && !in_array($filters['aa_id'], $aa_values, true)) {
            $filters['aa_id'] = '';
        }

        $course_options = Calendari_Format::course_type_options($this->db->distinct_course_types($filters['aa_id']));
        $course_values = array_column($course_options, 'value');
        if ('' !== $filters['tipo_corso'] && !in_array($filters['tipo_corso'], $course_values, true)) {
            $filters['tipo_corso'] = '';
        }

        $group_values = $this->db->distinct_group_names($filters['aa_id'], $filters['tipo_corso']);
        if ('' !== $filters['gruppo'] && !in_array($filters['gruppo'], $group_values, true)) {
            $filters['gruppo'] = '';
        }

        $exam_type_options = array();
        foreach ($this->db->distinct_exam_types() as $exam_type) {
            $option_value = '' === $exam_type ? '__empty' : $exam_type;
            $option_label = '' === $exam_type ? __('Non specificato', 'calendari') : $exam_type;
            $exam_type_options[] = array('value' => $option_value, 'label' => $option_label);
        }
        $exam_type_values = array_column($exam_type_options, 'value');
        if ('' !== $filters['tipo_prova'] && !in_array($filters['tipo_prova'], $exam_type_values, true)) {
            $filters['tipo_prova'] = '';
        }
        $appeal_type_options = array(
            array('value' => 'Ordinario', 'label' => __('Ordinario', 'calendari')),
            array('value' => 'Straordinario', 'label' => __('Straordinario', 'calendari')),
        );
        if (!in_array($filters['tipo_appello'], array('', 'Ordinario', 'Straordinario'), true)) {
            $filters['tipo_appello'] = '';
        }

        $month_options = array();
        foreach ($this->db->distinct_months() as $month_year) {
            $month_options[] = array(
                'value' => $month_year,
                'label' => Calendari_Format::month_year_label($month_year),
            );
        }
        $month_values = array_column($month_options, 'value');
        if ('' !== $filters['mese'] && !in_array($filters['mese'], $month_values, true)) {
            $filters['mese'] = '';
        }
        $has_filters = '' !== $filters['aa_id'] || '' !== $filters['tipo_corso'] || '' !== $filters['gruppo'] || '' !== $filters['tipo_prova'] || '' !== $filters['tipo_appello'] || '' !== $filters['mese'];

        $aa_options = array_map(static function (string $value): array {
            return array('value' => $value, 'label' => Calendari_Format::academic_year_label($value));
        }, $aa_values);
        $group_options = array();
        foreach ($group_values as $group_value) {
            $group_options[] = array('value' => $group_value, 'label' => $group_value);
        }

        $page = 1;
        $per_page = 25;
        $total = $this->db->count($filters);
        $records = $this->db->list($filters, $per_page, ($page - 1) * $per_page);
        $restore_pages = min(1000, max(1, absint($_GET['restore_pages'] ?? 1)));
        $restore_scroll = min(10000000, absint($_GET['restore_scroll'] ?? 0));
        ?>
        <div class="calendari-card">
            <div class="calendari-section-heading calendari-repository-heading">
                <h2><?php esc_html_e('Database Appelli d\'Esame', 'calendari'); ?></h2>
                <button type="button" class="button button-primary calendari-degree-add-button" data-exam-session-create>
                    <i class="ti ti-plus" aria-hidden="true"></i>
                    <span><?php esc_html_e('Nuovo Appello', 'calendari'); ?></span>
                </button>
            </div>
            <form method="get" class="calendari-filters" data-ajax-filters>
                <input type="hidden" name="page" value="calendari">
                <input type="hidden" name="tab" value="database_esami">
                <?php $this->render_searchable_filter('aa_id', 'Anno accademico', '', 'Tutti gli Anni Accademici', $aa_options, $filters['aa_id']); ?>
                <?php $this->render_searchable_filter('mese', 'Mese', '', 'Tutti i mesi', $month_options, $filters['mese']); ?>
                <?php $this->render_searchable_filter('tipo_corso', 'Tipo corso', '', 'Tutti i tipi di corso', $course_options, $filters['tipo_corso']); ?>
                <?php $this->render_searchable_filter('gruppo', 'Gruppo', '', 'Tutti i gruppi', $group_options, $filters['gruppo']); ?>
                <?php $this->render_searchable_filter('tipo_prova', 'Tipo prova', '', 'Tutti i tipi di prova', $exam_type_options, $filters['tipo_prova']); ?>
                <?php $this->render_searchable_filter('tipo_appello', 'Tipo appello', '', 'Tutti i tipi di appello', $appeal_type_options, $filters['tipo_appello']); ?>
                <button type="button" class="button calendari-icon-button calendari-filter-submit" data-clear-filters aria-label="<?php esc_attr_e('Cancella filtri', 'calendari'); ?>" title="<?php esc_attr_e('Cancella filtri', 'calendari'); ?>" <?php disabled(!$has_filters); ?>>
                    <i class="ti ti-filter-x" aria-hidden="true"></i>
                </button>
                <?php $this->render_column_view('exam', array('aa' => 'AA_ID', 'course' => __('Tipo corso', 'calendari'), 'cds' => 'CDS_IDS', 'group' => __('Gruppo', 'calendari'), 'month' => __('Mese', 'calendari'), 'open' => __('Apertura prenotazioni', 'calendari'), 'close' => __('Chiusura prenotazioni', 'calendari'), 'date' => __('Data esame', 'calendari'), 'pw' => __('Termine consegna PW', 'calendari'), 'type' => __('Tipo prova', 'calendari'), 'appeal' => __('Tipo appello', 'calendari'), 'venue' => __('Sede', 'calendari'))); ?>
                <span class="screen-reader-text" data-filter-status role="status" aria-live="polite"></span>
            </form>
            <?php if ($notice) : ?>
                <?php $this->render_notice($notice); ?>
            <?php endif; ?>
            <div class="calendari-filter-results" data-filter-results data-next-page="<?php echo esc_attr((string) ($page + 1)); ?>" data-has-more="<?php echo $page * $per_page < $total ? '1' : '0'; ?>" data-restore-pages="<?php echo esc_attr((string) $restore_pages); ?>" data-restore-scroll="<?php echo esc_attr((string) $restore_scroll); ?>" aria-live="polite">
                <div data-filter-items><?php $this->render_exam_repository_results($records, $total, $page, $filters); ?></div>
                <div class="calendari-infinite-scroll-status" data-infinite-scroll-status role="status" aria-live="polite"></div>
                <div class="calendari-infinite-scroll-sentinel" data-infinite-scroll-sentinel aria-hidden="true"></div>
            </div>
            <dialog class="calendari-degree-modal calendari-exam-modal" id="calendari-exam-modal" aria-labelledby="calendari-exam-modal-title">
                <form method="post" class="calendari-degree-modal-form" data-preserve-filter-position data-ajax-save="exam">
                    <?php wp_nonce_field('calendari_save', 'calendari_nonce'); ?>
                    <input type="hidden" id="calendari-exam-modal-id" name="id" value="0">
                    <input type="hidden" name="calendari_save" value="1">
                    <?php $this->render_modal_return_fields($filters); ?>
                    <p class="calendari-modal-save-status" data-modal-save-status role="alert" hidden></p>
                    <header class="calendari-degree-modal-header">
                        <div>
                            <p class="calendari-degree-modal-eyebrow"><?php esc_html_e('Database Appelli d\'Esame', 'calendari'); ?></p>
                            <h2 id="calendari-exam-modal-title"><?php esc_html_e('Nuovo Appello', 'calendari'); ?></h2>
                        </div>
                    </header>
                    <div class="calendari-degree-modal-fields calendari-exam-modal-fields">
                        <label for="calendari-exam-modal-aa-id"><span><?php esc_html_e('ANNO ACCADEMICO (ID)', 'calendari'); ?></span><input type="text" id="calendari-exam-modal-aa-id" name="aa_id" placeholder="2026" required></label>
                        <label for="calendari-exam-modal-course"><span><?php esc_html_e('TIPO DI CORSO', 'calendari'); ?></span><select id="calendari-exam-modal-course" name="tipo_corso" required>
                            <option value=""><?php esc_html_e('SELEZIONA UN TIPO DI CORSO', 'calendari'); ?></option>
                            <?php foreach (Calendari_Format::course_type_labels() as $course_code => $course_label) : ?>
                                <option value="<?php echo esc_attr($course_code); ?>"><?php echo esc_html(strtoupper($course_label)); ?></option>
                            <?php endforeach; ?>
                        </select></label>
                        <label for="calendari-exam-modal-cds-ids"><span><?php esc_html_e('CODICI DEI CORSI DI STUDIO (FACOLTATIVO)', 'calendari'); ?></span><input type="text" id="calendari-exam-modal-cds-ids" name="cds_ids" placeholder="M072,M070"></label>
                        <label for="calendari-exam-modal-group"><span><?php esc_html_e('GRUPPO (FACOLTATIVO)', 'calendari'); ?></span><input type="text" id="calendari-exam-modal-group" name="gruppo" list="calendari-exam-group-options"><datalist id="calendari-exam-group-options"><?php foreach ($this->db->distinct_group_names() as $group_name) : ?><option value="<?php echo esc_attr($group_name); ?>"></option><?php endforeach; ?></datalist></label>
                        <?php $this->render_date_picker_field('calendari-exam-modal-booking-open', 'data_apertura_prenotazioni', __('DATA DI APERTURA DELLE PRENOTAZIONI', 'calendari'), false, true); ?>
                        <?php $this->render_date_picker_field('calendari-exam-modal-booking-close', 'data_chiusura_prenotazioni', __('DATA DI CHIUSURA DELLE PRENOTAZIONI', 'calendari'), false, true); ?>
                        <label for="calendari-exam-modal-booking-tbd">
                            <span><?php esc_html_e('VISIBILITÀ DELLE DATE DI PRENOTAZIONE', 'calendari'); ?></span>
                            <select id="calendari-exam-modal-booking-tbd" name="booking_dates_tbd">
                                <option value="0"><?php esc_html_e('MOSTRA', 'calendari'); ?></option>
                                <option value="1"><?php esc_html_e('NASCONDI', 'calendari'); ?></option>
                            </select>
                        </label>
                        <?php $this->render_date_picker_field('calendari-exam-modal-date', 'data_esami', __('DATA DELL’ESAME', 'calendari'), true, true); ?>
                        <?php $this->render_date_picker_field('calendari-exam-modal-pw-deadline', 'data_termine_pw', __('TERMINE DI CONSEGNA DEL PROJECT WORK', 'calendari'), false, true); ?>
                        <label for="calendari-exam-modal-type" data-exam-type-field><span><?php esc_html_e('TIPO DI PROVA (SOLO CORSI DI STUDIO)', 'calendari'); ?></span><select id="calendari-exam-modal-type" name="tipo_prova">
                            <option value=""><?php esc_html_e('NON SPECIFICATO', 'calendari'); ?></option>
                            <option value="Orale"><?php esc_html_e('ORALE', 'calendari'); ?></option>
                            <option value="Scritta"><?php esc_html_e('SCRITTA', 'calendari'); ?></option>
                        </select></label>
                        <label for="calendari-exam-modal-appeal-type"><span><?php esc_html_e('TIPO APPELLO', 'calendari'); ?></span><select id="calendari-exam-modal-appeal-type" name="tipo_appello">
                            <option value="Ordinario"><?php esc_html_e('ORDINARIO', 'calendari'); ?></option>
                            <option value="Straordinario"><?php esc_html_e('STRAORDINARIO', 'calendari'); ?></option>
                        </select></label>
                        <label for="calendari-exam-modal-extraordinary-note" data-extraordinary-note-field hidden><span><?php esc_html_e('NOTA APPELLO STRAORDINARIO', 'calendari'); ?></span><input type="text" id="calendari-exam-modal-extraordinary-note" name="nota_straordinario"></label>
                        <label for="calendari-exam-modal-venue"><span>SEDE</span><input type="text" id="calendari-exam-modal-venue" name="sede"></label>
                    </div>
                    <footer class="calendari-degree-modal-actions">
                        <button type="button" class="button calendari-degree-cancel-button" data-exam-modal-cancel><i class="ti ti-x" aria-hidden="true"></i><span><?php esc_html_e('Annulla', 'calendari'); ?></span></button>
                        <button type="submit" class="button button-primary calendari-degree-save-button"><i class="ti ti-device-floppy" aria-hidden="true"></i><span><?php esc_html_e('Salva', 'calendari'); ?></span></button>
                    </footer>
                </form>
            </dialog>
        </div>
        <?php
    }

    private function render_exam_repository_results(array $records, int $total, int $page, array $filters): void {
        if (!$records) {
            echo '<p>' . esc_html__('Nessun record trovato.', 'calendari') . '</p>';
            return;
        }
        ?>
        <div class="calendari-admin-table-wrap">
            <table class="calendari-admin-table">
                <colgroup><col data-col="aa"><col data-col="course"><col class="calendari-course-codes-column" data-col="cds"><col data-col="group"><col data-col="month"><col data-col="open"><col data-col="close"><col data-col="date"><col data-col="pw"><col data-col="type"><col data-col="appeal"><col data-col="venue"><col class="calendari-actions-column"></colgroup>
                <thead><tr><th data-col="aa">AA_ID</th><th data-col="course"><?php esc_html_e('Tipo corso', 'calendari'); ?></th><th data-col="cds">CDS_IDS</th><th data-col="group"><?php esc_html_e('Gruppo', 'calendari'); ?></th><th data-col="month"><?php esc_html_e('Mese', 'calendari'); ?></th><th data-col="open"><?php esc_html_e('Apertura prenotazioni', 'calendari'); ?></th><th data-col="close"><?php esc_html_e('Chiusura prenotazioni', 'calendari'); ?></th><th data-col="date"><?php esc_html_e('Data esame', 'calendari'); ?></th><th data-col="pw"><?php esc_html_e('Termine consegna PW', 'calendari'); ?></th><th data-col="type"><?php esc_html_e('Tipo prova', 'calendari'); ?></th><th data-col="appeal"><?php esc_html_e('Tipo appello', 'calendari'); ?></th><th data-col="venue"><?php esc_html_e('Sede', 'calendari'); ?></th><th class="calendari-actions-column"><?php esc_html_e('Azioni', 'calendari'); ?></th></tr></thead>
                <tbody>
                    <?php foreach ($records as $record) : ?>
                        <?php $is_hidden = !empty($record['is_hidden']); ?>
                        <tr data-record-id="<?php echo esc_attr($record['id']); ?>" data-sort-date="<?php echo esc_attr($record['data_esami']); ?>" class="<?php echo $is_hidden ? 'calendari-record-hidden' : ''; ?>">
                            <td data-col="aa"><?php echo esc_html(Calendari_Format::academic_year_label((string) $record['aa_id'])); ?></td>
                            <td data-col="course"><?php echo esc_html(Calendari_Format::course_type_label((string) $record['tipo_corso'])); ?></td>
                            <td class="calendari-course-codes-cell" data-col="cds">
                                <div class="calendari-course-codes-list">
                                    <?php $course_ids = preg_split('/[\s,;]+/u', (string) ($record['cds_ids'] ?? ''), -1, PREG_SPLIT_NO_EMPTY); ?>
                                    <?php foreach ($course_ids ?: array() as $course_id) : ?>
                                        <span><?php echo esc_html($course_id); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </td>
                            <td data-col="group"><?php echo esc_html($record['gruppo'] ?? ''); ?></td>
                            <td data-col="month"><?php echo esc_html(Calendari_Format::month_name_with_year((string) $record['data_esami'])); ?></td>
                            <td data-col="open"><?php echo !empty($record['data_apertura_prenotazioni']) ? esc_html(Calendari_Format::format_date($record['data_apertura_prenotazioni'])) : '—'; ?></td>
                            <td data-col="close"><?php echo !empty($record['data_chiusura_prenotazioni']) ? esc_html(Calendari_Format::format_date($record['data_chiusura_prenotazioni'])) : '—'; ?></td>
                            <td data-col="date"><?php echo esc_html(Calendari_Format::format_date($record['data_esami'])); ?></td>
                            <td data-col="pw"><?php echo !empty($record['data_termine_pw']) ? esc_html(Calendari_Format::format_date($record['data_termine_pw'])) : '—'; ?></td>
                            <td data-col="type"><?php echo esc_html($record['tipo_prova'] ?? ''); ?></td>
                            <td data-col="appeal"><?php echo esc_html($record['tipo_appello'] ?? 'Ordinario'); ?></td>
                            <td data-col="venue"><?php echo $record['sede'] ? wp_kses($this->format_venue($record['sede']), array('br' => array())) : '—'; ?></td>
                            <td class="calendari-actions-column">
                                <div class="calendari-degree-actions">
                                    <form method="post" class="calendari-action-form">
                                        <?php wp_nonce_field('calendari_visibility_' . $record['id']); ?>
                                        <input type="hidden" name="calendari_visibility" value="<?php echo esc_attr($record['id']); ?>">
                                        <input type="hidden" name="calendari_hidden" value="<?php echo $is_hidden ? '0' : '1'; ?>">
                                        <button type="submit" class="calendari-icon-button calendari-icon-button-visibility<?php echo $is_hidden ? ' is-hidden' : ''; ?>" aria-label="<?php echo esc_attr($is_hidden ? __('Mostra negli elenchi pubblici', 'calendari') : __('Nascondi dagli elenchi pubblici', 'calendari')); ?>" title="<?php echo esc_attr($is_hidden ? __('Mostra', 'calendari') : __('Nascondi', 'calendari')); ?>">
                                            <i class="ti <?php echo $is_hidden ? 'ti-eye-off' : 'ti-eye'; ?>" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                    <button type="button" class="calendari-icon-button calendari-icon-button-edit" data-exam-session-edit data-id="<?php echo esc_attr($record['id']); ?>" data-aa-id="<?php echo esc_attr($record['aa_id']); ?>" data-course="<?php echo esc_attr($record['tipo_corso']); ?>" data-course-ids="<?php echo esc_attr($record['cds_ids'] ?? ''); ?>" data-group="<?php echo esc_attr($record['gruppo'] ?? ''); ?>" data-appeal-type="<?php echo esc_attr($record['tipo_appello'] ?? 'Ordinario'); ?>" data-extraordinary-note="<?php echo esc_attr($record['nota_straordinario'] ?? ''); ?>" data-booking-open="<?php echo esc_attr($record['data_apertura_prenotazioni']); ?>" data-booking-close="<?php echo esc_attr($record['data_chiusura_prenotazioni']); ?>" data-booking-dates-tbd="<?php echo !empty($record['booking_dates_tbd']) ? '1' : '0'; ?>" data-exam-date="<?php echo esc_attr($record['data_esami']); ?>" data-pw-deadline="<?php echo esc_attr($record['data_termine_pw'] ?? ''); ?>" data-exam-type="<?php echo esc_attr($record['tipo_prova'] ?? ''); ?>" data-venue="<?php echo esc_attr($record['sede']); ?>" aria-label="<?php echo esc_attr(sprintf(__('Modifica appello %s', 'calendari'), $record['aa_id'])); ?>" title="<?php esc_attr_e('Modifica', 'calendari'); ?>">
                                        <i class="ti ti-pencil" aria-hidden="true"></i>
                                    </button>
                                    <form method="post" class="calendari-action-form">
                                        <?php wp_nonce_field('calendari_delete_' . $record['id']); ?>
                                        <input type="hidden" name="calendari_delete" value="<?php echo esc_attr($record['id']); ?>">
                                        <button type="submit" class="calendari-icon-button calendari-icon-button-delete" aria-label="<?php echo esc_attr(sprintf(__('Elimina appello %s', 'calendari'), $record['aa_id'])); ?>" title="<?php esc_attr_e('Elimina', 'calendari'); ?>" onclick="return confirm('<?php echo esc_js(__('Eliminare questo record?', 'calendari')); ?>');">
                                            <i class="ti ti-trash" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
    }

    private function render_notice(array $notice): void {
        echo '<div class="calendari-builder-validation calendari-status-notice" role="status" aria-live="polite" data-calendari-auto-dismiss="5000"><p>';
        echo esc_html(implode(' ', array_slice($notice['messages'] ?? array(), 0, 1)));
        echo '</p>';
        if (count($notice['messages'] ?? array()) > 1) {
            echo '<ul>';
            foreach (array_slice($notice['messages'], 1, 20) as $message) {
                echo '<li>' . esc_html($message) . '</li>';
            }
            echo '</ul>';
        }
        echo '</div>';
    }

    private function format_venue(string $venue): string {
        $venues = preg_split('/(?:\r\n|\r|\n)|\s*[;,]\s*/u', trim($venue), -1, PREG_SPLIT_NO_EMPTY);
        $venues = array_unique(array_map('trim', $venues ?: array()));

        return implode(', ', array_map('esc_html', $venues));
    }

    private function render_modal_return_fields(array $filters): void {
        foreach ($filters as $name => $value) {
            if (!is_scalar($value)) {
                continue;
            }
            ?>
            <input type="hidden" name="calendari_return_filters[<?php echo esc_attr($name); ?>]" data-return-filter="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr((string) $value); ?>">
            <?php
        }
        ?>
        <input type="hidden" name="calendari_return_pages" data-return-pages value="1">
        <input type="hidden" name="calendari_return_scroll" data-return-scroll value="0">
        <?php
    }

    private function get_modal_return_args(string $tab, array $filter_names): array {
        $args = array('tab' => $tab);
        $posted_filters = wp_unslash($_POST['calendari_return_filters'] ?? array());
        if (is_array($posted_filters)) {
            foreach ($filter_names as $filter_name) {
                $raw_value = $posted_filters[$filter_name] ?? '';
                if (!is_scalar($raw_value)) {
                    continue;
                }
                $value = sanitize_text_field((string) $raw_value);
                if ('aa_id' === $filter_name) {
                    $value = Calendari_Format::normalize_academic_year_id($value);
                } elseif ('tipo_corso' === $filter_name) {
                    $value = Calendari_Format::normalize_course_type($value);
                } elseif ('mese' === $filter_name) {
                    $value = Calendari_Format::normalize_month_year($value);
                }
                if ('' !== $value && '0' !== $value) {
                    $args[$filter_name] = $value;
                }
            }
        }

        $raw_restore_pages = wp_unslash($_POST['calendari_return_pages'] ?? 1);
        $raw_restore_scroll = wp_unslash($_POST['calendari_return_scroll'] ?? 0);
        $restore_pages = min(1000, max(1, absint(is_scalar($raw_restore_pages) ? $raw_restore_pages : 1)));
        $restore_scroll = min(10000000, absint(is_scalar($raw_restore_scroll) ? $raw_restore_scroll : 0));
        if ($restore_pages > 1) {
            $args['restore_pages'] = $restore_pages;
        }
        if ($restore_scroll > 0) {
            $args['restore_scroll'] = $restore_scroll;
        }

        return $args;
    }

    private function redirect_with_notice(array $notice, array $args = array()): void {
        $section = sanitize_key($args['tab'] ?? 'shortcode');
        set_transient($this->notice_key($section), $notice, MINUTE_IN_SECONDS);
        wp_safe_redirect(add_query_arg(array_merge(array('page' => 'calendari'), $args), admin_url('admin.php')));
        exit;
    }

    private function pull_notice(string $section): ?array {
        $key = $this->notice_key($section);
        $notice = get_transient($key);
        if (false !== $notice) {
            delete_transient($key);
        }

        return is_array($notice) ? $notice : null;
    }

    private function notice_key(string $section): string {
        return 'calendari_notice_' . get_current_user_id() . '_' . sanitize_key($section);
    }
}
