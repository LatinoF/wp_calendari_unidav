<?php

defined('ABSPATH') || exit;

/**
 * Launcher of an academic year: an accordion item with sections of cards that link to calendars.
 *
 * Shortcode: [calendari_aa anno="2026" cards="..."]. The "cards" attribute holds blocks separated by "||"; each block
 * is "type§section§icon§title§url§param§note§off". Titles use "^" as line break. Type is "esami", "laurea" or "link"
 * ("disabled" is still read for older shortcodes); param is the course type for "esami" and "blank" (open in a new
 * tab) for "link"; off is "1" for a card shown as not available.
 */
final class Calendari_Launcher {
    /** First academic year whose database cards read their update date from the database. */
    public const DATABASE_MIN_YEAR = 2026;

    /** Set by the admin preview: the year is never marked as current and starts open. */
    public static bool $preview = false;

    private static ?string $current_year = null;

    private static bool $current_year_loaded = false;

    private Calendari_Shortcode $shortcode;

    private Calendari_DB $db;

    private Calendari_Degree_DB $degree_db;

    public function __construct(Calendari_Shortcode $shortcode, Calendari_DB $db, Calendari_Degree_DB $degree_db) {
        $this->shortcode = $shortcode;
        $this->db = $db;
        $this->degree_db = $degree_db;
    }

    public static function card_types(): array {
        return array(
            'esami' => __('Database Appelli d\'Esame', 'calendari'),
            'laurea' => __('Database Sessioni di Laurea', 'calendari'),
            'link' => __('Link o PDF', 'calendari'),
        );
    }

    public static function sections(): array {
        return array(
            'Corsi di Laurea' => __('Corsi di Laurea', 'calendari'),
            'Corsi Post Lauream e Corsi Online' => __('Corsi Post Lauream e Corsi Online', 'calendari'),
        );
    }

    /**
     * Title of a card linked to a database: array(first line, second line).
     */
    public static function auto_title(string $type, string $param): array {
        if ('laurea' === $type) {
            return array(__('Calendario Sessioni di Laurea', 'calendari'), '');
        }
        if ('esami' === $type) {
            $course = Calendari_Format::normalize_course_type($param);
            if ('CDS' === $course) {
                return array(__('Calendario Esami CdS', 'calendari'), '');
            }
            $labels = Calendari_Format::course_type_labels();
            if (isset($labels[$course])) {
                return array(__('Calendario Esami', 'calendari'), $labels[$course]);
            }
        }

        return array('', '');
    }

    /**
     * Icon name => array(label, SVG inner markup on a 24x24 grid).
     */
    public static function icons(): array {
        return array(
            'calendar' => array(__('Calendario', 'calendari'), '<path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/>'),
            'check' => array(__('Esami', 'calendari'), '<path d="M21 10.5V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h12.5"/><path d="m9 11 3 3L22 4"/>'),
            'graduation' => array(__('Laurea', 'calendari'), '<path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/>'),
            'file' => array(__('Documento', 'calendari'), '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/>'),
            'link' => array(__('Link', 'calendari'), '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>'),
            'users' => array(__('Persone', 'calendari'), '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'),
            'book' => array(__('Libro', 'calendari'), '<path d="M12 7v14"/><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/>'),
        );
    }

    /**
     * Academic year that contains today (1 August - 31 July), as the year it starts in.
     */
    public static function academic_year_of_today(): int {
        $now = new DateTimeImmutable('now', wp_timezone());
        $year = (int) $now->format('Y');

        return (int) $now->format('n') >= 8 ? $year : $year - 1;
    }

    /**
     * Current academic year: the latest one in the database that has already started. Null when there is none.
     */
    public function current_year(): ?string {
        if (self::$current_year_loaded) {
            return self::$current_year;
        }
        $today = self::academic_year_of_today();
        $years = array_merge($this->db->distinct_aa_ids(), $this->degree_db->distinct_aa_ids());
        $best = null;
        foreach ($years as $year) {
            $year = Calendari_Format::normalize_academic_year_id((string) $year);
            if (preg_match('/^\d{4}$/', $year) && (int) $year <= $today && (null === $best || (int) $year > (int) $best)) {
                $best = $year;
            }
        }
        self::$current_year = $best;
        self::$current_year_loaded = true;

        return $best;
    }

    public static function encode_text(string $value): string {
        $value = trim(sanitize_text_field($value));

        return str_replace(array('§', '|', '"', '[', ']'), array('', '/', '&quot;', '&#91;', '&#93;'), $value);
    }

    public static function encode_url(string $value): string {
        $value = esc_url_raw(trim($value));

        return str_replace(array('§', '|', '"', '[', ']', ' '), array('%C2%A7', '%7C', '%22', '%5B', '%5D', '%20'), $value);
    }

    /**
     * Builds the "cards" attribute from sanitized cards: array of type, section, icon, title, title2, url, param, note.
     */
    public static function encode_cards(array $cards): string {
        $blocks = array();
        foreach ($cards as $card) {
            $title = self::encode_text((string) $card['title']);
            $title2 = self::encode_text((string) ($card['title2'] ?? ''));
            $blocks[] = implode('§', array(
                $card['type'],
                self::encode_text((string) $card['section']),
                $card['icon'],
                $title . ('' !== $title2 ? '^' . $title2 : ''),
                self::encode_url((string) $card['url']),
                self::encode_text((string) $card['param']),
                self::encode_text((string) $card['note']),
                !empty($card['off']) ? '1' : '',
            ));
        }

        return implode('||', $blocks);
    }

    /**
     * Reads the "cards" attribute into a list of cards.
     */
    public static function parse_cards(string $raw): array {
        $decode = static function (string $value): string {
            return str_replace(array('&quot;', '&#91;', '&#93;'), array('"', '[', ']'), $value);
        };
        $types = self::card_types();
        $icons = self::icons();
        $cards = array();
        foreach (explode('||', $raw) as $block) {
            $fields = array_pad(explode('§', $block), 8, '');
            $type = trim($fields[0]);
            if (!isset($types[$type]) && 'disabled' !== $type) {
                continue;
            }
            $title = trim(sanitize_text_field($decode($fields[3])));
            if ('' === $title) {
                continue;
            }
            $icon = trim($fields[2]);
            $cards[] = array(
                'type' => $type,
                'section' => trim(sanitize_text_field($decode($fields[1]))),
                'icon' => isset($icons[$icon]) ? $icon : 'calendar',
                'title_lines' => array_values(array_filter(array_map('trim', explode('^', $title)), 'strlen')),
                'url' => esc_url_raw(trim($decode($fields[4]))),
                'param' => trim(sanitize_text_field($decode($fields[5]))),
                'note' => trim(sanitize_text_field($decode($fields[6]))),
                'off' => 'disabled' === $type || '1' === trim($fields[7]),
            );
        }

        return $cards;
    }

    public function render(array|string $attributes = array()): string {
        // WordPress before 6.5 passes an empty string when the shortcode has no attributes.
        $attributes = is_array($attributes) ? $attributes : array();
        $this->shortcode->enqueue_public_assets();
        $attributes = shortcode_atts(array('anno' => '', 'cards' => ''), $attributes, 'calendari_aa');
        $aa_id = Calendari_Format::normalize_academic_year_id(sanitize_text_field((string) $attributes['anno']));
        if (!preg_match('/^\d{4}$/', $aa_id)) {
            return '<p class="calendari-message">' . esc_html__('Indica l\'anno accademico nello shortcode (anno="2026").', 'calendari') . '</p>';
        }
        $cards = self::parse_cards((string) $attributes['cards']);
        if (!$cards) {
            return '<p class="calendari-message">' . esc_html__('Lo shortcode non contiene nessuna card.', 'calendari') . '</p>';
        }

        $is_current = !self::$preview && $this->current_year() === $aa_id;
        $is_open = $is_current || self::$preview;
        $sections = array();
        foreach ($cards as $card) {
            $sections[$card['section']][] = $this->resolve_card($card, $aa_id);
        }
        static $instance = 0;
        $instance++;
        $panel_id = 'calendari-launcher-' . $instance;

        ob_start();
        ?>
        <section class="calendari-calendar calendari-launcher<?php echo $is_open ? ' is-open' : ''; ?>" data-calendari-launcher>
            <button type="button" class="calendari-launcher-toggle" aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr($panel_id); ?>">
                <span class="calendari-launcher-prefix"><?php esc_html_e('A.A.', 'calendari'); ?></span>
                <span class="calendari-launcher-year"><?php echo esc_html(Calendari_Format::academic_year_label($aa_id)); ?></span>
                <?php if ($is_current) : ?>
                    <span class="calendari-launcher-badge"><?php esc_html_e('Corrente', 'calendari'); ?></span>
                <?php endif; ?>
                <span class="calendari-launcher-chevron" aria-hidden="true"></span>
            </button>
            <noscript><style>.calendari-launcher-panel{grid-template-rows:1fr}</style></noscript>
            <div class="calendari-launcher-panel" id="<?php echo esc_attr($panel_id); ?>">
                <div class="calendari-launcher-panel-inner">
                    <div class="calendari-launcher-body">
                        <?php foreach ($sections as $section => $section_cards) : ?>
                            <div class="calendari-launcher-section">
                                <?php if ('' !== $section) : ?>
                                    <div class="calendari-launcher-section-title">
                                        <h3><?php echo esc_html($section); ?></h3>
                                        <span class="calendari-launcher-rule" aria-hidden="true"></span>
                                    </div>
                                <?php endif; ?>
                                <div class="calendari-launcher-cards">
                                    <?php foreach ($section_cards as $card) : ?>
                                        <?php echo $this->card_markup($card); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in card_markup(). ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>
        <?php

        return (string) ob_get_clean();
    }

    /**
     * Markup of one resolved card (escaped).
     */
    private function card_markup(array $card): string {
        $icons = self::icons();
        $tag = $card['disabled'] ? 'div' : 'a';
        $class = 'calendari-launcher-card' . ($card['disabled'] ? ' is-disabled' : '') . ('' === $card['note'] ? ' has-no-note' : '') . (!empty($card['recent']) ? ' has-recent-update' : '');
        $attrs = $card['disabled']
            ? ' aria-disabled="true"'
            : ' href="' . esc_url($card['url']) . '"' . ($card['blank'] ? ' target="_blank" rel="noopener"' : '');
        ob_start();
        ?>
        <<?php echo $tag; ?> class="<?php echo esc_attr($class); ?>"<?php echo $attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped values. ?>>
            <span class="calendari-launcher-card-head">
                <svg class="calendari-launcher-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><?php echo $icons[$card['icon']][1]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup. ?></svg>
                <span class="calendari-launcher-card-title"><?php echo implode('<br>', array_map('esc_html', $card['title_lines'])); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
            </span>
            <?php if ('' !== $card['note']) : ?>
                <span class="calendari-launcher-note"><?php echo esc_html($card['note']); ?></span>
            <?php endif; ?>
        </<?php echo $tag; ?>>
        <?php

        return (string) ob_get_clean();
    }

    /**
     * Admin preview of a single card, as the public page would show it. The card comes from the builder
     * (type, section, icon, title, title2, url, param, note).
     */
    public function preview_card_html(array $card, string $aa_id): string {
        $this->shortcode->enqueue_public_assets();
        $cards = self::parse_cards(self::encode_cards(array($card)));
        if (!$cards) {
            return '';
        }

        return '<div class="calendari-calendar calendari-launcher is-card-preview"><div class="calendari-launcher-cards">'
            . $this->card_markup($this->resolve_card($cards[0], $aa_id))
            . '</div></div>';
    }

    /**
     * Decides how a card is shown: link or disabled, note and new-tab flag.
     */
    private function resolve_card(array $card, string $aa_id): array {
        $resolved = array(
            'icon' => $card['icon'],
            'title_lines' => $card['title_lines'],
            'url' => $card['url'],
            'disabled' => false,
            'blank' => 'link' === $card['type'] && 'blank' === $card['param'],
            'note' => '',
            'recent' => false,
        );
        $soon = __('Presto disponibile', 'calendari');
        if ($card['off']) {
            $resolved['disabled'] = true;
            $resolved['note'] = __('NON DISPONIBILE', 'calendari');

            return $resolved;
        }
        if ('' === $card['url']) {
            $resolved['disabled'] = true;

            return $resolved;
        }
        if ('link' === $card['type']) {
            return $resolved;
        }

        $latest = 'esami' === $card['type']
            ? $this->db->latest_update($aa_id, Calendari_Format::normalize_course_type($card['param']))
            : $this->degree_db->latest_update($aa_id);
        if ('' === $latest) {
            $resolved['disabled'] = true;
            $resolved['note'] = $soon;

            return $resolved;
        }
        $date = get_date_from_gmt($latest, 'Y-m-d');
        $resolved['recent'] = strtotime($latest . ' UTC') >= time() - 15 * DAY_IN_SECONDS;
        $resolved['note'] = sprintf(__('Ultimo aggiornamento: %s', 'calendari'), Calendari_Format::format_date($date));

        return $resolved;
    }
}
