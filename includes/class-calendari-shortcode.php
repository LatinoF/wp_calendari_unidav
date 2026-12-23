<?php

defined('ABSPATH') || exit;

final class Calendari_Shortcode {
    private Calendari_DB $db;

    private Calendari_Degree_DB $degree_db;

    public function __construct(Calendari_DB $db, Calendari_Degree_DB $degree_db) {
        $this->db = $db;
        $this->degree_db = $degree_db;
    }

    public function enqueue_public_assets(): void {
        wp_enqueue_style('calendari-public', CALENDARI_URL . 'assets/css/calendari.css', array(), CALENDARI_VERSION);
        wp_enqueue_script('calendari-public', CALENDARI_URL . 'assets/js/calendari.js', array(), CALENDARI_VERSION, true);
        wp_enqueue_style('calendari-nunito', CALENDARI_URL . 'assets/css/public-fonts.css', array(), CALENDARI_VERSION);
        $this->enqueue_graphics_styles();
    }

    public function render(array|string $attributes = array()): string {
        // WordPress before 6.5 passes an empty string when the shortcode has no attributes.
        $attributes = is_array($attributes) ? $attributes : array();
        $this->enqueue_public_assets();

        $attributes = shortcode_atts(
            array(
                'tipologia' => 'esami',
                'aa_id' => '',
                'tipo_corso' => '',
                'gruppo' => '',
                'mostra_tipo_prova' => 'nascondi',
                'filtro_tipo_prova' => 'tutti',
                'tipo_appello' => 'ordinario',
                'view' => 'table',
                'note' => '',
            ),
            $attributes,
            'calendari'
        );

        $tipologia = strtolower(sanitize_key($attributes['tipologia']));
        $aa_id = Calendari_Format::normalize_academic_year_id(sanitize_text_field($attributes['aa_id']));
        $gruppo = sanitize_text_field($attributes['gruppo']);
        $tipo_appello = sanitize_key($attributes['tipo_appello']);
        if (!in_array($tipo_appello, array('ordinario', 'straordinario'), true)) {
            $tipo_appello = 'ordinario';
        }
        $is_extraordinary_calendar = 'straordinario' === $tipo_appello;
        $view = strtolower(sanitize_text_field($attributes['view']));
        $notes = $this->parse_notes((string) $attributes['note']);
        if (in_array($view, array('grid', 'both'), true)) {
            return '<p class="calendari-message">' . esc_html__('La visualizzazione indicata nello shortcode non è più disponibile. Rigenera lo shortcode dalla pagina Calendari.', 'calendari') . '</p>';
        }

        if (!in_array($tipologia, array('esami', 'laurea'), true)) {
            return '<p class="calendari-message">' . esc_html__('La tipologia di calendario non è valida.', 'calendari') . '</p>';
        }

        if ('laurea' === $tipologia) {
            return $this->render_degree_calendar($aa_id, $notes);
        }

        $tipo_corso = Calendari_Format::normalize_course_type(sanitize_text_field($attributes['tipo_corso']));
        $mostra_tipo_prova = strtolower(trim(sanitize_text_field($attributes['mostra_tipo_prova'])));
        $is_cds_course = 'CDS' === $tipo_corso;
        $show_tipo_prova = $is_cds_course && 'mostra' === $mostra_tipo_prova;
        $filtro_tipo_prova = strtolower(trim(sanitize_text_field($attributes['filtro_tipo_prova'])));
        if (!$is_cds_course) {
            $filtro_tipo_prova = 'tutti';
        }
        $allowed_views = $is_cds_course ? array('table', 'tabs') : array('table');
        $view = in_array($view, $allowed_views, true) ? $view : 'table';
        $tipo_prova_filter = match ($filtro_tipo_prova) {
            'orali' => 'Orale',
            'scritte' => 'Scritta',
            default => '',
        };
        if ('' === $aa_id || '' === $tipo_corso) {
            return '<p class="calendari-message">' . esc_html__('Inserisci aa_id e tipo_corso nello shortcode.', 'calendari') . '</p>';
        }

        $records = $this->db->find_calendar(
            $aa_id,
            $tipo_corso,
            $tipo_prova_filter,
            $gruppo,
            'straordinario' === $tipo_appello ? 'Straordinario' : 'Ordinario'
        );
        if (!$records) {
            return '<p class="calendari-message">' . esc_html__('Nessun record di calendario corrisponde ai filtri selezionati.', 'calendari') . '</p>';
        }

        $extraordinary_note_data = $is_extraordinary_calendar
            ? $this->build_extraordinary_note_data($records)
            : array('references' => array(), 'items' => array());
        $calendar_groups = array();
        foreach ($records as $record) {
            $group_name = trim((string) ($record['gruppo'] ?? ''));
            $group_key = '' === $group_name ? '__ungrouped' : $group_name;
            $calendar_groups[$group_key][] = $record;
        }

        ob_start();
        ?>
        <?php $title_id = 'calendari-title-' . md5($aa_id . $tipo_corso . $gruppo . $mostra_tipo_prova . $filtro_tipo_prova . ($is_extraordinary_calendar ? $tipo_appello : '')); ?>
        <section class="calendari-calendar" aria-labelledby="<?php echo esc_attr($title_id); ?>">
            <div class="calendari-heading">
                <h2 id="<?php echo esc_attr($title_id); ?>">
                    <?php if ($is_extraordinary_calendar) : ?>
                        <?php esc_html_e('Appelli straordinari', 'calendari'); ?>
                    <?php else : ?>
                        <?php echo esc_html(sprintf(__('Calendario esami %1$s A.A. %2$s', 'calendari'), $this->format_course_title($tipo_corso), $this->format_academic_year($aa_id))); ?>
                    <?php endif; ?>
                </h2>
            </div>
            <?php foreach ($calendar_groups as $group_key => $group_records) : ?>
                <?php $this->render_exam_group($group_records, '__ungrouped' === $group_key ? '' : $group_key, $show_tipo_prova, $view, $tipo_corso, $is_extraordinary_calendar, $extraordinary_note_data, $notes); ?>
            <?php endforeach; ?>
        </section>
        <?php

        return (string) ob_get_clean();
    }

    private function render_degree_calendar(string $aa_id, array $notes): string {
        if ('' === $aa_id) {
            return '<p class="calendari-message">' . esc_html__('Inserisci aa_id nello shortcode per il calendario delle Sessioni di Laurea.', 'calendari') . '</p>';
        }

        $records = $this->degree_db->find_calendar($aa_id);
        if (!$records) {
            return '<p class="calendari-message">' . esc_html__('Nessuna Sessione di Laurea corrisponde all’anno accademico selezionato.', 'calendari') . '</p>';
        }

        $title_id = wp_unique_id('calendari-degree-title-');
        ob_start();
        ?>
        <section class="calendari-calendar" aria-labelledby="<?php echo esc_attr($title_id); ?>">
            <div class="calendari-heading">
                <h2 id="<?php echo esc_attr($title_id); ?>">
                    <?php echo esc_html(sprintf(__('Calendario Sessioni di Laurea A.A. %s', 'calendari'), $this->format_academic_year($aa_id))); ?>
                </h2>
            </div>
            <?php $this->render_degree_table($records); ?>
            <?php $this->render_custom_notes($notes['']['table'] ?? array()); ?>
        </section>
        <?php

        return (string) ob_get_clean();
    }

    private function render_exam_group(array $records, string $group_name, bool $show_tipo_prova, string $view, string $tipo_corso, bool $is_extraordinary_appello, array $extraordinary_note_data, array $custom_notes): void {
        $group_dom_id = wp_unique_id('calendari-group-');
        $show_codes = $this->should_show_cds_pills($tipo_corso);
        $course_codes = $show_codes ? $this->unique_cds_ids($records) : array();
        $display_group_name = $group_name;
        $has_pw_deadline = (bool) array_filter($records, static function (array $record): bool {
            return !empty($record['data_termine_pw']);
        });
        $group_note = '';
        if (!$is_extraordinary_appello) {
            foreach ($records as $record) {
                if (!empty($record['nota_pubblica_snapshot'])) {
                    $group_note = (string) $record['nota_pubblica_snapshot'];
                    break;
                }
            }
        }
        ?>
        <div class="calendari-appeal calendari-course-group" id="<?php echo esc_attr($group_dom_id); ?>">
            <?php if ('' !== $display_group_name || $course_codes) : ?>
                <div class="calendari-course-group-heading">
                <?php if ('' !== $display_group_name) : ?>
                    <h3><?php echo esc_html($display_group_name); ?></h3>
                <?php endif; ?>
                <?php if ($course_codes) : ?>
                    <div class="calendari-cds-list" aria-label="<?php esc_attr_e('Codici dei corsi inclusi', 'calendari'); ?>">
                        <?php foreach ($course_codes as $course_code) : ?>
                            <span class="calendari-cds-pill"><?php echo esc_html($course_code); ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                </div>
            <?php endif; ?>
            <?php if ('tabs' === $view) : ?>
                <?php $tabbed_view_id = wp_unique_id('calendari-exam-tabs-'); ?>
                <?php $written_records = array_values(array_filter($records, static function (array $record): bool { return 'scritta' === strtolower(trim((string) ($record['tipo_prova'] ?? ''))); })); ?>
                <?php $oral_records = array_values(array_filter($records, static function (array $record): bool { return 'orale' === strtolower(trim((string) ($record['tipo_prova'] ?? ''))); })); ?>
                <?php $written_notes = $is_extraordinary_appello ? $this->filter_extraordinary_note_data($written_records, $extraordinary_note_data) : array('references' => array(), 'items' => array()); ?>
                <?php $oral_notes = $is_extraordinary_appello ? $this->filter_extraordinary_note_data($oral_records, $extraordinary_note_data) : array('references' => array(), 'items' => array()); ?>
                <div class="calendari-tabbed-view" data-calendari-tabbed-view>
                    <div class="calendari-view-tabs" role="tablist" aria-label="<?php esc_attr_e('Tipo di prova', 'calendari'); ?>">
                        <button type="button" class="calendari-view-tab" id="<?php echo esc_attr($tabbed_view_id . '-written-tab'); ?>" role="tab" aria-selected="true" aria-controls="<?php echo esc_attr($tabbed_view_id . '-written-panel'); ?>" tabindex="0"><?php esc_html_e('Prova scritta', 'calendari'); ?></button>
                        <button type="button" class="calendari-view-tab" id="<?php echo esc_attr($tabbed_view_id . '-oral-tab'); ?>" role="tab" aria-selected="false" aria-controls="<?php echo esc_attr($tabbed_view_id . '-oral-panel'); ?>" tabindex="-1"><?php esc_html_e('Prova orale', 'calendari'); ?></button>
                    </div>
                    <div class="calendari-view-tabpanel" id="<?php echo esc_attr($tabbed_view_id . '-written-panel'); ?>" role="tabpanel" aria-labelledby="<?php echo esc_attr($tabbed_view_id . '-written-tab'); ?>" tabindex="0">
                        <?php $this->render_table($written_records, $show_tipo_prova, $has_pw_deadline, $written_notes['references'], $tabbed_view_id . '-written-note'); ?>
                        <?php $this->render_extraordinary_note_list($written_notes['items'], $tabbed_view_id . '-written-note'); ?>
                        <?php $this->render_custom_notes($custom_notes[$group_name]['scritta'] ?? array()); ?>
                    </div>
                    <div class="calendari-view-tabpanel" id="<?php echo esc_attr($tabbed_view_id . '-oral-panel'); ?>" role="tabpanel" aria-labelledby="<?php echo esc_attr($tabbed_view_id . '-oral-tab'); ?>" tabindex="0" hidden>
                        <?php $this->render_table($oral_records, $show_tipo_prova, $has_pw_deadline, $oral_notes['references'], $tabbed_view_id . '-oral-note'); ?>
                        <?php $this->render_extraordinary_note_list($oral_notes['items'], $tabbed_view_id . '-oral-note'); ?>
                        <?php $this->render_custom_notes($custom_notes[$group_name]['orale'] ?? array()); ?>
                    </div>
                </div>
            <?php else : ?>
                <?php $extraordinary_notes = $is_extraordinary_appello ? $this->filter_extraordinary_note_data($records, $extraordinary_note_data) : array('references' => array(), 'items' => array()); ?>
                <?php $notes_id_prefix = $group_dom_id . '-notes'; ?>
                <?php $this->render_table($records, $show_tipo_prova, $has_pw_deadline, $extraordinary_notes['references'], $notes_id_prefix); ?>
                <?php $this->render_extraordinary_note_list($extraordinary_notes['items'], $notes_id_prefix); ?>
                <?php $this->render_custom_notes($custom_notes[$group_name]['table'] ?? array()); ?>
            <?php endif; ?>
            <?php if ('' !== $group_note) : ?>
                <aside class="calendari-group-note"><p><?php echo wp_kses_post(wpautop(esc_html($group_note))); ?></p></aside>
            <?php endif; ?>
        </div>
        <?php
    }

    private function build_extraordinary_note_data(array $records): array {
        $references = array();
        $items = array();
        foreach ($records as $record) {
            $note = trim((string) ($record['nota_straordinario'] ?? ''));
            if ('' === $note) {
                continue;
            }
            $number = count($items) + 1;
            $references[(int) ($record['id'] ?? 0)] = $number;
            $items[$number] = $note;
        }

        return array('references' => $references, 'items' => $items);
    }

    private function filter_extraordinary_note_data(array $records, array $all_notes): array {
        $references = array();
        $items = array();
        foreach ($records as $record) {
            $record_id = (int) ($record['id'] ?? 0);
            if (!isset($all_notes['references'][$record_id])) {
                continue;
            }
            $number = (int) $all_notes['references'][$record_id];
            $references[$record_id] = $number;
            $items[$number] = (string) ($all_notes['items'][$number] ?? '');
        }

        return array('references' => $references, 'items' => $items);
    }

    private function render_extraordinary_note_list(array $items, string $id_prefix): void {
        if (!$items) {
            return;
        }
        ?>
        <aside class="calendari-group-note calendari-extraordinary-notes" aria-label="<?php esc_attr_e('Note appelli straordinari', 'calendari'); ?>">
            <ol>
                <?php foreach ($items as $number => $note) : ?>
                    <li id="<?php echo esc_attr($id_prefix . '-' . $number); ?>" value="<?php echo esc_attr((string) $number); ?>"><?php echo wpautop(esc_html($note)); ?></li>
                <?php endforeach; ?>
            </ol>
        </aside>
        <?php
    }

    private function render_degree_table(array $records): void {
        ?>
        <div class="calendari-table-wrap">
            <table class="calendari-table">
                <caption><?php esc_html_e('Sessioni di Laurea', 'calendari'); ?></caption>
                <thead>
                    <tr>
                        <th scope="col"><?php esc_html_e('Mese', 'calendari'); ?></th>
                        <th scope="col"><?php esc_html_e('Data', 'calendari'); ?></th>
                        <th scope="col"><?php esc_html_e('Sede', 'calendari'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $index => $record) : ?>
                        <tr class="<?php echo 0 === $index % 2 ? 'calendari-row-alt' : ''; ?>">
                            <td class="calendari-month-cell"><?php echo esc_html(Calendari_Format::month_name_with_year((string) $record['data'])); ?></td>
                            <td class="calendari-exam-date"><strong><?php echo esc_html(Calendari_Format::format_date($record['data'])); ?></strong></td>
                            <td class="calendari-venue"><?php echo $record['sede'] ? wp_kses($this->format_venue($record['sede']), array('br' => array())) : '—'; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
    }

    /**
     * Reads the "note" attribute. Blocks are separated by "||"; a block is "group§tab=line|line" where tab is
     * "scritta", "orale" or empty (table view). A block without "=" is the table note of the calendar without group.
     * No ">" is used because WordPress rewrites it to "&gt;" in content saved by users without HTML rights.
     * Returns notes[group][tab] = list of lines, with tab "table", "scritta" or "orale".
     */
    private function parse_notes(string $raw): array {
        $decode = static function (string $value): string {
            return str_replace(array('&quot;', '&#91;', '&#93;', '&#61;', '&#124;'), array('"', '[', ']', '=', '|'), $value);
        };
        $notes = array();
        foreach (explode('||', $raw) as $block) {
            if (false !== strpos($block, '=')) {
                list($key, $text) = explode('=', $block, 2);
            } else {
                $key = '§';
                $text = $block;
            }
            $key_parts = explode('§', $key, 2);
            $group = trim($decode((string) $key_parts[0]));
            $tab = trim((string) ($key_parts[1] ?? ''));
            $tab = in_array($tab, array('scritta', 'orale'), true) ? $tab : 'table';
            foreach (explode('|', $text) as $line) {
                $line = trim(sanitize_text_field($decode($line)));
                if ('' !== $line) {
                    $notes[$group][$tab][] = $line;
                }
            }
        }

        return $notes;
    }

    private function render_custom_notes(array $notes): void {
        if (!$notes) {
            return;
        }
        ?>
        <aside class="calendari-group-note calendari-custom-notes" aria-label="<?php esc_attr_e('Note', 'calendari'); ?>">
            <?php foreach ($notes as $note) : ?>
                <p><?php echo esc_html($note); ?></p>
            <?php endforeach; ?>
        </aside>
        <?php
    }

    private function enqueue_graphics_styles(): void {
        // The same block is enough for every calendar of the page.
        static $added = false;
        if ($added) {
            return;
        }
        $added = true;

        $settings = wp_parse_args(get_option('calendari_graphics', array()), array(
            'border_radius' => 10,
            'font_family' => 'Nunito',
            'table_font_size' => 0.95,
            'accent_color' => '#037aa4',
            'note_accent_color' => '#e9b949',
            'note_font_weight' => 700,
        ));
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
        $font_family = $font_families[$settings['font_family']] ?? $font_families['Nunito'];
        $table_font_size = is_numeric($settings['table_font_size'])
            ? max(0.75, min(1.5, (float) $settings['table_font_size']))
            : 0.95;
        $colors = Calendari_Colors::derive($settings['accent_color']);
        $note_colors = Calendari_Colors::derive_note((string) $settings['note_accent_color']);
        $note_weight = in_array((int) $settings['note_font_weight'], array(400, 500, 600, 700, 800), true) ? (int) $settings['note_font_weight'] : 700;
        $css = sprintf(
            '.calendari-calendar { --calendari-table-radius: %dpx; --calendari-table-font-size: %srem; --calendari-font-family: %s; --calendari-header: %s; --calendari-row-soft: %s; --calendari-surface: %s; --calendari-card: %s; --calendari-ink: %s; --calendari-muted: %s; --calendari-accent: %s; --calendari-accent-deep: %s; --calendari-accent-soft: %s; --calendari-line: %s; --calendari-border: %s; --calendari-contrast: %s; --calendari-note-bg: %s; --calendari-note-border: %s; --calendari-note-ink: %s; --calendari-note-weight: %d; }',
            max(0, min(40, absint($settings['border_radius']))),
            number_format($table_font_size, 2, '.', ''),
            $font_family,
            $colors['header'],
            $colors['row'],
            $colors['surface'],
            $colors['card'],
            $colors['ink'],
            $colors['muted'],
            $colors['accent'],
            $colors['deep'],
            $colors['soft'],
            $colors['line'],
            $colors['border'],
            $colors['contrast'],
            $note_colors['bg'],
            $note_colors['border'],
            $note_colors['ink'],
            $note_weight
        );
        wp_add_inline_style('calendari-public', $css);
    }

    private function render_table(array $records, bool $show_tipo_prova, bool $show_pw_deadline = false, array $extraordinary_note_references = array(), string $extraordinary_note_id_prefix = ''): void {
        $table_groups = $this->build_table_groups($records);
        ?>
        <div class="calendari-table-wrap">
            <table class="calendari-table">
                <caption><?php esc_html_e('Record calendario', 'calendari'); ?></caption>
                <thead>
                    <tr>
                        <th scope="col"><?php esc_html_e('Mese', 'calendari'); ?></th>
                        <?php if ($show_tipo_prova) : ?>
                            <th scope="col"><?php esc_html_e('Tipo prova', 'calendari'); ?></th>
                        <?php endif; ?>
                        <th scope="col"><?php esc_html_e('Prenotazioni', 'calendari'); ?></th>
                        <?php if ($show_pw_deadline) : ?>
                            <th scope="col"><?php esc_html_e('Termine consegna PW', 'calendari'); ?></th>
                        <?php endif; ?>
                        <th scope="col"><?php esc_html_e('Data esame', 'calendari'); ?></th>
                        <th scope="col"><?php esc_html_e('Sede', 'calendari'); ?></th>
                    </tr>
                </thead>
                <?php foreach ($table_groups as $group_index => $group) : ?>
                    <?php $booking_groups = $this->build_booking_groups($group['records']); ?>
                    <tbody class="calendari-table-group">
                        <?php $group_record_index = 0; ?>
                        <?php foreach ($booking_groups as $booking_group) : ?>
                            <?php foreach ($booking_group as $booking_record_index => $record) : ?>
                            <tr class="<?php echo 0 === $group_index % 2 ? 'calendari-row-alt' : ''; ?>">
                                <?php if (0 === $group_record_index) : ?>
                                    <td class="calendari-month-cell" role="rowheader" rowspan="<?php echo esc_attr(count($group['records'])); ?>"><?php echo esc_html(Calendari_Format::month_name_with_year((string) $record['data_esami'])); ?></td>
                                    <?php if ($show_tipo_prova) : ?>
                                        <td class="calendari-type-cell" role="rowheader" rowspan="<?php echo esc_attr(count($group['records'])); ?>"><?php echo esc_html($record['tipo_prova'] ?? ''); ?></td>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <?php if (0 === $booking_record_index) : ?>
                                    <td class="calendari-booking-cell" rowspan="<?php echo esc_attr(count($booking_group)); ?>"><?php if (!empty($record['booking_dates_tbd'])) : ?><?php esc_html_e('DA DEFINIRE', 'calendari'); ?><?php else : ?><?php echo esc_html__('dal', 'calendari'); ?> <span data-format-date data-iso-date="<?php echo esc_attr($record['data_apertura_prenotazioni']); ?>"><?php echo esc_html(Calendari_Format::format_date($record['data_apertura_prenotazioni'])); ?></span><br><?php echo esc_html__('al', 'calendari'); ?> <span data-format-date data-iso-date="<?php echo esc_attr($record['data_chiusura_prenotazioni']); ?>"><?php echo esc_html(Calendari_Format::format_date($record['data_chiusura_prenotazioni'])); ?></span><?php endif; ?></td>
                                <?php endif; ?>
                                <?php if ($show_pw_deadline) : ?>
                                    <td class="calendari-pw-deadline"><?php if (!empty($record['data_termine_pw'])) : ?><span data-format-date data-iso-date="<?php echo esc_attr($record['data_termine_pw']); ?>"><?php echo esc_html(Calendari_Format::format_date($record['data_termine_pw'])); ?></span><?php else : ?>—<?php endif; ?></td>
                                <?php endif; ?>
                                <?php $note_number = (int) ($extraordinary_note_references[(int) ($record['id'] ?? 0)] ?? 0); ?>
                                <td class="calendari-exam-date"><strong data-format-date data-iso-date="<?php echo esc_attr($record['data_esami']); ?>"><?php echo esc_html(Calendari_Format::format_date($record['data_esami'])); ?></strong><?php if ($note_number > 0) : ?><sup class="calendari-note-reference"><a href="#<?php echo esc_attr($extraordinary_note_id_prefix . '-' . $note_number); ?>" aria-label="<?php echo esc_attr(sprintf(__('Nota %d', 'calendari'), $note_number)); ?>"><?php echo esc_html((string) $note_number); ?></a></sup><?php endif; ?></td>
                                <td class="calendari-venue"><?php echo $record['sede'] ? wp_kses($this->format_venue($record['sede']), array('br' => array())) : '—'; ?></td>
                            </tr>
                            <?php $group_record_index++; ?>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </tbody>
                <?php endforeach; ?>
            </table>
        </div>
        <?php
    }

    private function build_table_groups(array $records): array {
        $groups = array();
        foreach ($records as $record) {
            $month_key = substr($record['data_esami'], 0, 7);
            $group_key = $month_key . '|' . ($record['tipo_prova'] ?? '');
            $last_group = count($groups) - 1;

            if ($last_group < 0 || $groups[$last_group]['key'] !== $group_key) {
                $groups[] = array(
                    'key' => $group_key,
                    'month_key' => $month_key,
                    'records' => array($record),
                );
            } else {
                $groups[$last_group]['records'][] = $record;
            }
        }

        return $groups;
    }

    private function build_booking_groups(array $records): array {
        $groups = array();
        foreach ($records as $record) {
            $booking_key = !empty($record['booking_dates_tbd'])
                ? '__booking_dates_tbd'
                : $record['data_apertura_prenotazioni'] . '|' . $record['data_chiusura_prenotazioni'];
            $last_group = count($groups) - 1;

            if ($last_group < 0 || $groups[$last_group]['key'] !== $booking_key) {
                $groups[] = array(
                    'key' => $booking_key,
                    'records' => array($record),
                );
            } else {
                $groups[$last_group]['records'][] = $record;
            }
        }

        return array_map(static function (array $group): array {
            return $group['records'];
        }, $groups);
    }

    private function format_venue(string $venue): string {
        $venues = preg_split('/(?:\r\n|\r|\n)|\s*[;,]\s*/u', trim($venue), -1, PREG_SPLIT_NO_EMPTY);
        $venues = array_unique(array_map('trim', $venues ?: array()));

        return implode('<br>', array_map('esc_html', $venues));
    }

    private function format_academic_year(string $aa_id): string {
        return Calendari_Format::academic_year_label($aa_id);
    }

    private function format_course_title(string $tipo_corso): string {
        return Calendari_Format::course_type_label($tipo_corso);
    }

    private function unique_cds_ids(array $records): array {
        $latest_date = '';
        foreach ($records as $record) {
            $latest_date = max($latest_date, (string) ($record['data_esami'] ?? ''));
        }

        $ids = array();
        foreach ($records as $record) {
            if ((string) ($record['data_esami'] ?? '') !== $latest_date) {
                continue;
            }
            $record_codes = preg_split('/[\s,;]+/u', (string) ($record['course_codes'] ?? ''), -1, PREG_SPLIT_NO_EMPTY);
            foreach ($record_codes as $raw_code) {
                $id = trim((string) $raw_code);
                if ('' !== $id) {
                    $ids[$id] = $id;
                }
            }
        }

        return array_values($ids);
    }

    private function should_show_cds_pills(string $tipo_corso): bool {
        return in_array(Calendari_Format::normalize_course_type($tipo_corso), array('M', 'CO', 'CP', 'AF'), true);
    }
}
