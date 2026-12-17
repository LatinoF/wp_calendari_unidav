<?php

defined('ABSPATH') || exit;

final class Calendari_Log {
    public const SCHEMA_VERSION = '1.1.0';

    public static function table(): string {
        global $wpdb;

        return $wpdb->prefix . 'calendari_activity_log';
    }

    public static function install(): void {
        global $wpdb;

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        $table = self::table();
        $charset_collate = $wpdb->get_charset_collate();
        $sql = "CREATE TABLE {$table} (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            created_at datetime NOT NULL,
            user_id bigint(20) unsigned NOT NULL DEFAULT 0,
            user_name varchar(191) NOT NULL DEFAULT '',
            log_action varchar(30) NOT NULL,
            log_entity varchar(30) NOT NULL,
            entity_id bigint(20) unsigned NOT NULL DEFAULT 0,
            summary text NOT NULL,
            changes longtext NULL,
            revert_data longtext NULL,
            reverted_at datetime NULL,
            PRIMARY KEY  (id),
            KEY created_at (created_at),
            KEY entity_lookup (log_entity, entity_id),
            KEY user_id (user_id)
        ) {$charset_collate};";

        dbDelta($sql);
        update_option('calendari_log_db_version', self::SCHEMA_VERSION);
    }

    public static function maybe_upgrade(): void {
        if (self::SCHEMA_VERSION !== get_option('calendari_log_db_version')) {
            self::install();
        }
    }

    public static function action_labels(): array {
        return array(
            'creato' => __('Creazione', 'calendari'),
            'modificato' => __('Modifica', 'calendari'),
            'eliminato' => __('Eliminazione', 'calendari'),
            'visibilita' => __('Visibilità', 'calendari'),
            'importazione' => __('Importazione', 'calendari'),
            'esportazione' => __('Esportazione', 'calendari'),
            'ripristino' => __('Ripristino', 'calendari'),
            'svuotamento' => __('Svuotamento', 'calendari'),
        );
    }

    public static function entity_labels(): array {
        return array(
            'appelli' => __('Appelli d\'esame', 'calendari'),
            'laurea' => __('Sessioni di Laurea', 'calendari'),
            'registro' => __('Registro Attività', 'calendari'),
        );
    }

    /**
     * Stores one activity entry. Failures never interrupt the operation being logged.
     *
     * @param array<int, array{field: string, old: string, new: string}> $changes
     */
    public static function record(string $action, string $entity, int $entity_id, string $summary, array $changes = array(), array $revert = array()): int {
        global $wpdb;

        $user = wp_get_current_user();
        $name = $user && $user->exists() ? ('' !== (string) $user->display_name ? (string) $user->display_name : (string) $user->user_login) : '';
        $wpdb->insert(
            self::table(),
            array(
                'created_at' => current_time('mysql'),
                'user_id' => $user ? (int) $user->ID : 0,
                'user_name' => $name,
                'log_action' => $action,
                'log_entity' => $entity,
                'entity_id' => max(0, $entity_id),
                'summary' => $summary,
                'changes' => $changes ? wp_json_encode($changes, JSON_UNESCAPED_UNICODE) : null,
                'revert_data' => $revert ? wp_json_encode($revert, JSON_UNESCAPED_UNICODE) : null,
            ),
            array('%s', '%d', '%s', '%s', '%s', '%d', '%s', '%s', '%s')
        );

        return (int) $wpdb->insert_id;
    }

    public static function keep_options(): array {
        return array(
            '24h' => array('label' => __('ultime 24 ore', 'calendari'), 'seconds' => DAY_IN_SECONDS),
            '1w' => array('label' => __('ultima settimana', 'calendari'), 'seconds' => WEEK_IN_SECONDS),
            '1m' => array('label' => __('ultimo mese', 'calendari'), 'seconds' => 30 * DAY_IN_SECONDS),
        );
    }

    public static function purge_older_than(int $seconds): int|false {
        global $wpdb;

        $cutoff = gmdate('Y-m-d H:i:s', current_time('timestamp') - $seconds);

        return $wpdb->query($wpdb->prepare('DELETE FROM ' . self::table() . ' WHERE created_at < %s', $cutoff));
    }

    public static function find(int $id): ?array {
        global $wpdb;

        $table = self::table();
        $row = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$table} WHERE id = %d", $id), ARRAY_A);

        return $row ?: null;
    }

    public static function mark_reverted(int $id): void {
        global $wpdb;

        $wpdb->update(self::table(), array('reverted_at' => current_time('mysql')), array('id' => $id), array('%s'), array('%d'));
    }

    public static function revert_data_of(array $row): array {
        $decoded = empty($row['revert_data']) ? array() : json_decode((string) $row['revert_data'], true);

        return is_array($decoded) ? $decoded : array();
    }

    public static function snapshot(array $record, array $fields): array {
        $snapshot = array();
        foreach (array_keys($fields) as $key) {
            $snapshot[$key] = is_scalar($record[$key] ?? null) ? (string) $record[$key] : '';
        }
        $snapshot['is_hidden'] = !empty($record['is_hidden']) ? 1 : 0;

        return $snapshot;
    }

    public static function exam_label(array $record): string {
        $parts = array(Calendari_Format::academic_year_label((string) ($record['aa_id'] ?? '')));
        $course = Calendari_Format::course_type_label((string) ($record['tipo_corso'] ?? ''));
        if ('' !== $course) {
            $parts[] = $course;
        }
        if (!empty($record['gruppo'])) {
            $parts[] = (string) $record['gruppo'];
        }
        if (!empty($record['data_esami'])) {
            $parts[] = Calendari_Format::format_date((string) $record['data_esami']);
        }

        return implode(' · ', $parts);
    }

    public static function degree_label(array $record): string {
        $parts = array(Calendari_Format::academic_year_label((string) ($record['aa_id'] ?? '')));
        if (!empty($record['data'])) {
            $parts[] = Calendari_Format::format_date((string) $record['data']);
        }
        if (!empty($record['sede'])) {
            $parts[] = (string) $record['sede'];
        }

        return implode(' · ', $parts);
    }

    public static function exam_fields(): array {
        return array(
            'aa_id' => __('Anno accademico', 'calendari'),
            'tipo_corso' => __('Tipo corso', 'calendari'),
            'cds_ids' => __('Codici corso (CDS_IDS)', 'calendari'),
            'gruppo' => __('Gruppo', 'calendari'),
            'data_apertura_prenotazioni' => __('Apertura prenotazioni', 'calendari'),
            'data_chiusura_prenotazioni' => __('Chiusura prenotazioni', 'calendari'),
            'booking_dates_tbd' => __('Date di prenotazione', 'calendari'),
            'data_esami' => __('Data esame', 'calendari'),
            'data_termine_pw' => __('Termine consegna PW', 'calendari'),
            'tipo_prova' => __('Tipo prova', 'calendari'),
            'tipo_appello' => __('Tipo appello', 'calendari'),
            'nota_straordinario' => __('Nota appello straordinario', 'calendari'),
            'sede' => __('Sede', 'calendari'),
        );
    }

    public static function degree_fields(): array {
        return array(
            'aa_id' => __('Anno accademico', 'calendari'),
            'data' => __('Data', 'calendari'),
            'sede' => __('Sede', 'calendari'),
        );
    }

    public static function diff(array $fields, array $old, array $new): array {
        $changes = array();
        foreach ($fields as $key => $label) {
            if (!array_key_exists($key, $new)) {
                continue;
            }
            $before = self::normalize($old[$key] ?? '');
            $after = self::normalize($new[$key]);
            if ($before === $after) {
                continue;
            }
            $changes[] = array(
                'key' => $key,
                'raw_old' => $before,
                'field' => $label,
                'old' => self::display($key, $before),
                'new' => self::display($key, $after),
            );
        }

        return $changes;
    }

    private static function normalize(mixed $value): string {
        $value = is_scalar($value) ? trim((string) $value) : '';

        return '0000-00-00' === $value ? '' : $value;
    }

    private static function display(string $key, string $value): string {
        if ('' === $value) {
            return '—';
        }
        if (in_array($key, array('data_apertura_prenotazioni', 'data_chiusura_prenotazioni', 'data_esami', 'data_termine_pw', 'data'), true)) {
            return Calendari_Format::format_date($value);
        }
        if ('aa_id' === $key) {
            return Calendari_Format::academic_year_label($value);
        }
        if ('tipo_corso' === $key) {
            return Calendari_Format::course_type_label($value);
        }
        if ('booking_dates_tbd' === $key) {
            return '1' === $value ? __('Nascoste', 'calendari') : __('Visibili', 'calendari');
        }

        return $value;
    }

    public static function users(): array {
        global $wpdb;

        $table = self::table();
        $rows = $wpdb->get_results("SELECT user_id, MAX(user_name) AS user_name FROM {$table} GROUP BY user_id ORDER BY user_name ASC", ARRAY_A);

        return $rows ?: array();
    }

    public static function months(): array {
        global $wpdb;

        $table = self::table();
        $values = $wpdb->get_col("SELECT DISTINCT DATE_FORMAT(created_at, '%Y-%m') FROM {$table} ORDER BY 1 DESC");

        return array_map('strval', $values ?: array());
    }

    private static function where(array $filters): array {
        $clauses = array();
        $args = array();
        if (!empty($filters['utente'])) {
            $clauses[] = 'user_id = %d';
            $args[] = (int) $filters['utente'];
        }
        if (!empty($filters['azione'])) {
            $clauses[] = 'log_action = %s';
            $args[] = (string) $filters['azione'];
        }
        if (!empty($filters['elemento'])) {
            $clauses[] = 'log_entity = %s';
            $args[] = (string) $filters['elemento'];
        }
        if (!empty($filters['mese'])) {
            $clauses[] = "DATE_FORMAT(created_at, '%%Y-%%m') = %s";
            $args[] = (string) $filters['mese'];
        }
        $sql = $clauses ? 'WHERE ' . implode(' AND ', $clauses) : '';

        return array($sql, $args);
    }

    public static function count(array $filters): int {
        global $wpdb;

        $table = self::table();
        [$where, $args] = self::where($filters);
        $query = "SELECT COUNT(*) FROM {$table} {$where}";

        return (int) $wpdb->get_var($args ? $wpdb->prepare($query, $args) : $query);
    }

    public static function list(array $filters, int $limit, int $offset): array {
        global $wpdb;

        $table = self::table();
        [$where, $args] = self::where($filters);
        $args[] = $limit;
        $args[] = $offset;
        $rows = $wpdb->get_results(
            $wpdb->prepare("SELECT * FROM {$table} {$where} ORDER BY created_at DESC, id DESC LIMIT %d OFFSET %d", $args),
            ARRAY_A
        );

        return $rows ?: array();
    }

    public static function changes_of(array $row): array {
        $decoded = empty($row['changes']) ? array() : json_decode((string) $row['changes'], true);

        return is_array($decoded) ? $decoded : array();
    }
}
