<?php

defined('ABSPATH') || exit;

final class Calendari_Degree_Importer {
    private const MAX_ERROR_DETAILS = 20;

    private Calendari_Degree_DB $db;

    private Calendari_Importer $reader;

    public function __construct(Calendari_Degree_DB $db, Calendari_Importer $reader) {
        $this->db = $db;
        $this->reader = $reader;
    }

    public function import_file(string $path): array|WP_Error {
        $state = array(
            'has_headers' => false,
            'positions' => array(),
            'rows' => 0,
            'inserted' => 0,
            'skipped' => 0,
            'invalid_rows' => 0,
            'errors' => array(),
            'errors_truncated' => false,
        );
        $transaction_started = false;
        global $wpdb;

        $consume_row = function (array $row) use (&$state, &$transaction_started, $wpdb): ?WP_Error {
            if (!$state['has_headers']) {
                $headers = array_map(array($this, 'normalize_header'), array_map('strval', $row));
                $positions = array();
                $duplicates = array();
                foreach ($headers as $index => $header) {
                    if (!in_array($header, array('AA_ID', 'DATA', 'SEDE'), true)) {
                        continue;
                    }
                    if (array_key_exists($header, $positions)) {
                        $duplicates[] = $header;
                        continue;
                    }
                    $positions[$header] = $index;
                }

                $missing = array_values(array_diff(array('AA_ID', 'DATA', 'SEDE'), array_keys($positions)));
                if ($missing || $duplicates) {
                    $messages = array();
                    if ($missing) {
                        $messages[] = sprintf(__('Mancano le colonne obbligatorie: %s.', 'calendari'), implode(', ', $missing));
                    }
                    if ($duplicates) {
                        $messages[] = sprintf(__('Le intestazioni riconosciute sono duplicate: %s.', 'calendari'), implode(', ', array_unique($duplicates)));
                    }
                    return new WP_Error('calendari_degree_headers', implode(' ', $messages));
                }

                $state['positions'] = $positions;
                $state['has_headers'] = true;
                return null;
            }

            $state['rows']++;
            if ($this->is_empty_row($row)) {
                return null;
            }

            $values = array();
            foreach (array('AA_ID', 'DATA', 'SEDE') as $header) {
                $position = $state['positions'][$header];
                $values[$header] = array_key_exists($position, $row) ? $row[$position] : '';
            }

            $record = array(
                'aa_id' => Calendari_Format::normalize_academic_year_id((string) $values['AA_ID']),
                'data' => Calendari_Importer::normalize_date($values['DATA']),
                'sede' => sanitize_text_field((string) $values['SEDE']),
            );
            $row_number = $state['rows'] + 1;
            $errors = array();
            if ('' === $record['aa_id']) {
                $errors[] = sprintf(__('Riga %d: AA_ID è obbligatorio.', 'calendari'), $row_number);
            }
            if ('' === $record['data']) {
                $errors[] = sprintf(__('Riga %d: DATA deve essere una data valida.', 'calendari'), $row_number);
            }
            if ('' === trim($record['sede'])) {
                $errors[] = sprintf(__('Riga %d: SEDE è obbligatoria.', 'calendari'), $row_number);
            }
            if ($errors) {
                $state['invalid_rows']++;
                foreach ($errors as $error) {
                    if (count($state['errors']) >= self::MAX_ERROR_DETAILS) {
                        $state['errors_truncated'] = true;
                        break;
                    }
                    $state['errors'][] = $error;
                }
                return null;
            }

            if ($this->db->has_exact_session($record['aa_id'], $record['data'], $record['sede'])) {
                $state['skipped']++;
                return null;
            }

            if (!$transaction_started) {
                if (false === $wpdb->query('START TRANSACTION')) {
                    return new WP_Error('calendari_degree_database', __('Impossibile avviare la transazione di importazione.', 'calendari'));
                }
                $transaction_started = true;
            }

            if (false === $this->db->insert($record)) {
                $wpdb->query('ROLLBACK');
                $transaction_started = false;
                return new WP_Error('calendari_degree_database', __('Impossibile salvare l’importazione delle sessioni di laurea.', 'calendari'));
            }

            $state['inserted']++;
            return null;
        };

        $read_result = $this->reader->read_rows($path, $consume_row);
        if (is_wp_error($read_result)) {
            if ($transaction_started) {
                $wpdb->query('ROLLBACK');
            }
            return $read_result;
        }
        if (!$state['has_headers'] || 0 === $state['rows']) {
            if ($transaction_started) {
                $wpdb->query('ROLLBACK');
            }
            return new WP_Error('calendari_degree_empty_file', __('Il file deve contenere intestazioni e almeno una riga dati.', 'calendari'));
        }
        if ($transaction_started && false === $wpdb->query('COMMIT')) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('calendari_degree_database', __('Impossibile completare l’importazione.', 'calendari'));
        }
        if ($state['errors_truncated']) {
            $state['errors'][] = __('Sono mostrati solo i primi dettagli degli errori.', 'calendari');
        }

        return array(
            'rows' => $state['rows'],
            'inserted' => $state['inserted'],
            'skipped' => $state['skipped'],
            'invalid_rows' => $state['invalid_rows'],
            'errors' => $state['errors'],
        );
    }

    private function normalize_header(string $value): string {
        return strtoupper(trim(preg_replace('/^\xEF\xBB\xBF/', '', $value)));
    }

    private function is_empty_row(array $row): bool {
        foreach ($row as $value) {
            if ('' !== trim((string) $value)) {
                return false;
            }
        }

        return true;
    }
}
