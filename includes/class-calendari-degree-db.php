<?php

defined('ABSPATH') || exit;

final class Calendari_Degree_DB {
    private wpdb $wpdb;

    private string $table;

    public function __construct() {
        global $wpdb;

        $this->wpdb = $wpdb;
        $this->table = $wpdb->prefix . 'calendari_degree_sessions';
    }

    public static function install(): void {
        global $wpdb;

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        $table = $wpdb->prefix . 'calendari_degree_sessions';
        $charset_collate = $wpdb->get_charset_collate();
        $sql = "CREATE TABLE {$table} (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            aa_id varchar(100) NOT NULL,
            mese tinyint(3) unsigned NOT NULL,
            data date NOT NULL,
            sede varchar(191) NOT NULL DEFAULT '',
            is_hidden tinyint(1) unsigned NOT NULL DEFAULT 0,
            created_at datetime NOT NULL,
            updated_at datetime NOT NULL,
            PRIMARY KEY  (id),
            KEY academic_year_month (aa_id, mese),
            KEY session_date (data)
        ) {$charset_collate};";

        dbDelta($sql);
        $migration_succeeded = true;
        $years = $wpdb->get_results("SELECT id, aa_id FROM {$table}", ARRAY_A);
        foreach ($years ?: array() as $year) {
            $year_id = Calendari_Format::normalize_academic_year_id((string) $year['aa_id']);
            if ($year_id === (string) $year['aa_id']) {
                continue;
            }
            if (false === $wpdb->update($table, array('aa_id' => $year_id), array('id' => (int) $year['id']), array('%s'), array('%d'))) {
                $migration_succeeded = false;
            }
        }
        if ($migration_succeeded) {
            update_option('calendari_degree_db_version', CALENDARI_DEGREE_DB_SCHEMA_VERSION);
        }
    }

    public static function maybe_upgrade(): void {
        if (CALENDARI_DEGREE_DB_SCHEMA_VERSION !== get_option('calendari_degree_db_version')) {
            self::install();
        }
    }

    public function insert(array $record): int|false {
        $date = (string) ($record['data'] ?? '');
        $month = Calendari_Format::month_from_date($date);
        if (null === $month) {
            return false;
        }
        $aa_id = Calendari_Format::normalize_academic_year_id((string) ($record['aa_id'] ?? ''));

        $now = current_time('mysql', true);
        $result = $this->wpdb->insert(
            $this->table,
            array(
                'aa_id' => $aa_id,
                'mese' => $month,
                'data' => $date,
                'sede' => $record['sede'],
                'created_at' => $now,
                'updated_at' => $now,
            ),
            array('%s', '%d', '%s', '%s', '%s', '%s')
        );

        return false === $result ? false : (int) $this->wpdb->insert_id;
    }

    public function has_exact_session(string $aa_id, string $date, string $venue): bool {
        $sql = $this->wpdb->prepare(
            "SELECT id FROM {$this->table} WHERE aa_id = %s AND data = %s AND HEX(sede) = HEX(%s) LIMIT 1",
            Calendari_Format::normalize_academic_year_id($aa_id),
            $date,
            $venue
        );

        return (bool) $this->wpdb->get_var($sql);
    }

    public function update(int $id, array $record): int|false {
        $date = (string) ($record['data'] ?? '');
        $month = Calendari_Format::month_from_date($date);
        if (null === $month) {
            return false;
        }
        $aa_id = Calendari_Format::normalize_academic_year_id((string) ($record['aa_id'] ?? ''));

        return $this->wpdb->update(
            $this->table,
            array(
                'aa_id' => $aa_id,
                'mese' => $month,
                'data' => $date,
                'sede' => $record['sede'],
                'updated_at' => current_time('mysql', true),
            ),
            array('id' => $id),
            array('%s', '%d', '%s', '%s', '%s'),
            array('%d')
        );
    }

    public function delete(int $id): int|false {
        return $this->wpdb->delete($this->table, array('id' => $id), array('%d'));
    }

    public function clear_all(): int|false {
        return $this->wpdb->query("DELETE FROM {$this->table}");
    }

    public function set_hidden(int $id, bool $is_hidden): int|false {
        return $this->wpdb->update(
            $this->table,
            array('is_hidden' => $is_hidden ? 1 : 0),
            array('id' => $id),
            array('%d'),
            array('%d')
        );
    }

    public function find(int $id): ?array {
        $sql = $this->wpdb->prepare("SELECT * FROM {$this->table} WHERE id = %d", $id);
        $record = $this->wpdb->get_row($sql, ARRAY_A);

        return $record ?: null;
    }

    public function find_calendar(string $aa_id): array {
        $aa_id = Calendari_Format::normalize_academic_year_id($aa_id);
        $sql = $this->wpdb->prepare(
            "SELECT * FROM {$this->table}
             WHERE aa_id = %s AND is_hidden = 0
             ORDER BY data ASC, mese ASC, sede ASC, id ASC",
            $aa_id
        );

        return $this->wpdb->get_results($sql, ARRAY_A);
    }

    /**
     * Most recent modification (UTC, MySQL format) among the visible sessions of an academic year; an empty string
     * when the year has no visible session.
     */
    public function latest_update(string $aa_id): string {
        $sql = $this->wpdb->prepare(
            "SELECT MAX(updated_at) FROM {$this->table} WHERE aa_id = %s AND is_hidden = 0",
            Calendari_Format::normalize_academic_year_id($aa_id)
        );

        return (string) $this->wpdb->get_var($sql);
    }

    public function distinct_aa_ids(): array {
        $values = $this->wpdb->get_col("SELECT DISTINCT aa_id FROM {$this->table} WHERE aa_id <> '' ORDER BY aa_id DESC");

        return array_values(array_filter(array_map('strval', $values ?: array()), static function (string $value): bool {
            return '' !== $value;
        }));
    }

    public function distinct_months(): array {
        $values = $this->wpdb->get_col("SELECT DISTINCT SUBSTRING(data, 1, 7) FROM {$this->table} WHERE data <> '0000-00-00' ORDER BY SUBSTRING(data, 1, 7) ASC");

        return array_values(array_filter(array_map('strval', $values ?: array())));
    }

    public function distinct_dates(): array {
        $values = $this->wpdb->get_col("SELECT DISTINCT data FROM {$this->table} WHERE data <> '' ORDER BY data ASC");

        return array_values(array_filter(array_map('strval', $values ?: array()), static function (string $value): bool {
            return '' !== $value;
        }));
    }

    public function distinct_venues(): array {
        $values = $this->wpdb->get_col("SELECT DISTINCT sede FROM {$this->table} WHERE sede <> '' ORDER BY sede ASC");

        return array_values(array_filter(array_map('strval', $values ?: array()), static function (string $value): bool {
            return '' !== $value;
        }));
    }

    public function count(array $filters = array()): int {
        [$where, $params] = $this->build_where($filters);
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE {$where}";

        return (int) $this->wpdb->get_var($params ? $this->wpdb->prepare($sql, $params) : $sql);
    }

    public function list(array $filters = array(), int $limit = 25, int $offset = 0): array {
        [$where, $params] = $this->build_where($filters);
        $params[] = $limit;
        $params[] = $offset;
        $sql = $this->wpdb->prepare(
            "SELECT * FROM {$this->table}
             WHERE {$where}
             ORDER BY data ASC, aa_id ASC, mese ASC, id ASC
             LIMIT %d OFFSET %d",
            $params
        );

        return $this->wpdb->get_results($sql, ARRAY_A);
    }

    private function build_where(array $filters): array {
        $where = array('1=1');
        $params = array();

        foreach (array('aa_id', 'data', 'sede') as $field) {
            if (isset($filters[$field]) && '' !== (string) $filters[$field]) {
                $where[] = "{$field} = %s";
                $value = (string) $filters[$field];
                $params[] = 'aa_id' === $field ? Calendari_Format::normalize_academic_year_id($value) : $value;
            }
        }

        if (isset($filters['mese']) && '' !== (string) $filters['mese']) {
            $range = Calendari_Format::month_year_date_range((string) $filters['mese']);
            if ($range) {
                $where[] = 'data >= %s AND data < %s';
                $params[] = $range[0];
                $params[] = $range[1];
            }
        }

        return array(implode(' AND ', $where), $params);
    }
}
