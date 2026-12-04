<?php

defined('ABSPATH') || exit;

final class Calendari_Importer {
    private const MAX_ERROR_DETAILS = 20;

    private const XLSX_MAX_COLUMN_INDEX = 16383;

    private const XLSX_MAX_ROW_NUMBER = 1048576;

    public const HEADERS = array(
        'AA_ID',
        'TIPO_CORSO',
        'CDS_IDS',
        'GRUPPO',
        'DATA_APERTURA_PRENOTAZIONI',
        'DATA_CHIUSURA_PRENOTAZIONI',
        'DATA_ESAMI',
        'DATA_TERMINE_PW',
        'TIPO_PROVA',
        'SEDE',
        'TIPO_APPELLO',
        'NOTA_STRAORDINARIO',
    );

    private Calendari_DB $db;

    public function __construct(Calendari_DB $db) {
        $this->db = $db;
    }

    public function read_rows(string $path, callable $consume_row): bool|WP_Error {
        $extension = strtolower((string) pathinfo($path, PATHINFO_EXTENSION));
        if (!in_array($extension, array('csv', 'xlsx'), true)) {
            return new WP_Error('calendari_file_type', __('Sono supportati solo file CSV e XLSX.', 'calendari'));
        }

        $file_size = filesize($path);
        $max_upload_size = (int) wp_max_upload_size();
        if (false === $file_size || ($max_upload_size > 0 && $file_size > $max_upload_size)) {
            return new WP_Error('calendari_import_size', __('Il file supera il limite di caricamento configurato per il sito.', 'calendari'));
        }

        try {
            return 'csv' === $extension
                ? $this->read_csv($path, $consume_row)
                : $this->read_xlsx($path, $consume_row);
        } catch (Throwable) {
            return new WP_Error('calendari_import_failed', __('Impossibile elaborare il file caricato.', 'calendari'));
        }
    }

    public function import_file(string $path): array|WP_Error {
        $extension = strtolower((string) pathinfo($path, PATHINFO_EXTENSION));
        if (!in_array($extension, array('csv', 'xlsx'), true)) {
            return new WP_Error('calendari_file_type', __('Sono supportati solo file CSV e XLSX.', 'calendari'));
        }

        $file_size = filesize($path);
        $max_upload_size = (int) wp_max_upload_size();
        if (false === $file_size || ($max_upload_size > 0 && $file_size > $max_upload_size)) {
            return new WP_Error('calendari_import_size', __('Il file supera il limite di caricamento configurato per il sito.', 'calendari'));
        }

        $state = array(
            'has_headers' => false,
            'positions' => array(),
            'rows' => 0,
            'valid_rows' => 0,
            'invalid_rows' => 0,
            'errors' => array(),
            'errors_truncated' => false,
            'inserted' => 0,
            'updated' => 0,
        );
        $transaction_started = false;
        global $wpdb;

        $consume_row = function (array $row) use (&$state, &$transaction_started, $wpdb): ?WP_Error {
            if (!$state['has_headers']) {
                $headers = array_map(array($this, 'normalize_header'), array_map('strval', $row));
                $required_headers = array_values(array_diff(self::HEADERS, array('CDS_IDS', 'GRUPPO', 'DATA_TERMINE_PW', 'SEDE', 'TIPO_PROVA', 'TIPO_APPELLO', 'NOTA_STRAORDINARIO')));
                $recognized_headers = array_merge(self::HEADERS, array('MESE'));
                $positions = array();
                $duplicates = array();

                foreach ($headers as $index => $header) {
                    if (!in_array($header, $recognized_headers, true)) {
                        continue;
                    }
                    if (array_key_exists($header, $positions)) {
                        $duplicates[] = $header;
                        continue;
                    }
                    $positions[$header] = $index;
                }

                $missing_headers = array_values(array_diff($required_headers, array_keys($positions)));
                if ($duplicates || $missing_headers) {
                    $details = array();
                    if ($missing_headers) {
                        $details[] = sprintf(__('Mancano le colonne obbligatorie: %s.', 'calendari'), implode(', ', $missing_headers));
                    }
                    if ($duplicates) {
                        $details[] = sprintf(__('Le intestazioni riconosciute sono duplicate: %s.', 'calendari'), implode(', ', array_unique($duplicates)));
                    }
                    return new WP_Error('calendari_headers', implode(' ', $details));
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
            foreach (self::HEADERS as $header) {
                $position = $state['positions'][$header] ?? null;
                if (null === $position && in_array($header, array('TIPO_APPELLO', 'NOTA_STRAORDINARIO'), true)) {
                    continue;
                }
                $values[$header] = null !== $position && array_key_exists($position, $row) ? $row[$position] : '';
            }

            $validation = self::validate_values($values, $state['rows'] + 1);
            if ($validation['errors']) {
                $state['invalid_rows']++;
                foreach ($validation['errors'] as $error) {
                    if (count($state['errors']) >= self::MAX_ERROR_DETAILS) {
                        $state['errors_truncated'] = true;
                        break;
                    }
                    $state['errors'][] = $error;
                }
                return null;
            }

            if (!$transaction_started) {
                if (false === $wpdb->query('START TRANSACTION')) {
                    return new WP_Error('calendari_database', __('Impossibile avviare la transazione di importazione.', 'calendari'));
                }
                $transaction_started = true;
            }

            $record = $validation['record'];
            $result = $this->db->upsert($record);
            if (false === $result) {
                $database_error = trim(wp_strip_all_tags((string) $wpdb->last_error));
                if (preg_match('/SQLSTATE\[[^\r\n]+/u', $database_error, $database_error_match)) {
                    $database_error = trim($database_error_match[0]);
                }
                if (strlen($database_error) > 240) {
                    $database_error = substr($database_error, -240);
                }
                $wpdb->query('ROLLBACK');
                $transaction_started = false;
                $message = __('Impossibile salvare l’importazione. La transazione del database è stata annullata.', 'calendari');
                if ('' !== $database_error) {
                    $message .= ' ' . sprintf(__('Dettaglio database: %s', 'calendari'), sanitize_text_field($database_error));
                }
                return new WP_Error('calendari_database', $message);
            }

            if (1 === (int) $result) {
                $state['inserted']++;
            } else {
                $state['updated']++;
            }
            $state['valid_rows']++;
            return null;
        };

        try {
            $read_result = 'csv' === $extension
                ? $this->read_csv($path, $consume_row)
                : $this->read_xlsx($path, $consume_row);
        } catch (Throwable) {
            if ($transaction_started) {
                $wpdb->query('ROLLBACK');
            }
            return new WP_Error('calendari_import_failed', __('Impossibile elaborare il file caricato.', 'calendari'));
        }
        if (is_wp_error($read_result)) {
            if ($transaction_started) {
                $wpdb->query('ROLLBACK');
            }
            return $read_result;
        }
        if (!$state['has_headers']) {
            return new WP_Error('calendari_empty_file', __('Il file deve contenere una riga di intestazione e almeno una riga dati.', 'calendari'));
        }
        if (0 === $state['rows']) {
            return new WP_Error('calendari_empty_file', __('Il file deve contenere una riga di intestazione e almeno una riga dati.', 'calendari'));
        }
        if ($transaction_started && false === $wpdb->query('COMMIT')) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('calendari_database', __('Impossibile completare l’importazione.', 'calendari'));
        }
        if (0 === $state['valid_rows'] && !$state['errors']) {
            $state['errors'][] = __('Non sono stati trovati record validi.', 'calendari');
        }
        if ($state['errors_truncated']) {
            $state['errors'][] = __('Sono mostrati solo i primi dettagli degli errori.', 'calendari');
        }

        return array(
            'rows' => $state['rows'],
            'inserted' => $state['inserted'],
            'updated' => $state['updated'],
            'invalid_rows' => $state['invalid_rows'],
            'errors' => $state['errors'],
        );
    }

    public static function validate_values(array $values, int $row_number = 0): array {
        $prefix = $row_number ? sprintf(__('Riga %d:', 'calendari'), $row_number) . ' ' : '';
        $errors = array();
        $record = array(
            'aa_id' => Calendari_Format::normalize_academic_year_id((string) ($values['AA_ID'] ?? '')),
            'tipo_corso' => Calendari_Format::normalize_course_type((string) ($values['TIPO_CORSO'] ?? '')),
            'cds_ids' => Calendari_DB::normalize_course_ids((string) ($values['CDS_IDS'] ?? '')),
            'gruppo' => sanitize_text_field((string) ($values['GRUPPO'] ?? '')),
            'data_apertura_prenotazioni' => self::normalize_date($values['DATA_APERTURA_PRENOTAZIONI'] ?? ''),
            'data_chiusura_prenotazioni' => self::normalize_date($values['DATA_CHIUSURA_PRENOTAZIONI'] ?? ''),
            'data_esami' => self::normalize_date($values['DATA_ESAMI'] ?? ''),
            'data_termine_pw' => '' === trim((string) ($values['DATA_TERMINE_PW'] ?? '')) ? '' : self::normalize_date($values['DATA_TERMINE_PW']),
            'tipo_prova' => self::normalize_tipo_prova($values['TIPO_PROVA'] ?? ''),
            'sede' => sanitize_text_field((string) ($values['SEDE'] ?? '')),
        );
        if (array_key_exists('TIPO_APPELLO', $values)) {
            $tipo_appello = sanitize_key((string) $values['TIPO_APPELLO']);
            if ('' === $tipo_appello) {
                $tipo_appello = 'ordinario';
            }
            if (!in_array($tipo_appello, array('ordinario', 'straordinario'), true)) {
                $errors[] = $prefix . __('TIPO_APPELLO deve essere Ordinario o Straordinario.', 'calendari');
            } else {
                $record['tipo_appello'] = 'straordinario' === $tipo_appello ? 'Straordinario' : 'Ordinario';
            }
        }
        if (array_key_exists('NOTA_STRAORDINARIO', $values)) {
            $record['nota_straordinario'] = sanitize_textarea_field((string) $values['NOTA_STRAORDINARIO']);
        }
        $record['booking_dates_tbd'] = Calendari_Format::has_booking_dates($record) ? 0 : 1;
        if ('' !== $record['data_termine_pw'] && '' === trim($record['gruppo'])) {
            $record['gruppo'] = 'CLIL';
        }

        foreach (array('aa_id' => 'AA_ID', 'tipo_corso' => 'TIPO_CORSO') as $key => $label) {
            if ('' === $record[$key]) {
                $errors[] = $prefix . sprintf(__('%s è obbligatorio.', 'calendari'), $label);
            }
        }
        if ('' !== $record['tipo_corso'] && !isset(Calendari_Format::course_type_labels()[$record['tipo_corso']])) {
            $errors[] = $prefix . __('TIPO_CORSO deve corrispondere a un tipo di corso riconosciuto.', 'calendari');
        }

        foreach (array(
            'data_apertura_prenotazioni' => 'DATA_APERTURA_PRENOTAZIONI',
            'data_chiusura_prenotazioni' => 'DATA_CHIUSURA_PRENOTAZIONI',
        ) as $key => $label) {
            if ('' !== trim((string) ($values[$label] ?? '')) && '' === $record[$key]) {
                $errors[] = $prefix . sprintf(__('%s deve essere una data valida nel formato DD/MM/YYYY o YYYY-MM-DD.', 'calendari'), $label);
            }
        }

        if (!$record['data_esami']) {
            $errors[] = $prefix . __('DATA_ESAMI deve essere una data valida nel formato DD/MM/YYYY o YYYY-MM-DD.', 'calendari');
        }

        $record['mese'] = Calendari_Format::month_from_date($record['data_esami']) ?? 0;

        if ('' !== trim((string) ($values['TIPO_PROVA'] ?? '')) && '' === $record['tipo_prova']) {
            $errors[] = $prefix . __('TIPO_PROVA deve essere orale o scritta.', 'calendari');
        }
        if ('' !== $record['tipo_prova'] && 'cds' !== strtolower($record['tipo_corso'])) {
            $errors[] = $prefix . __('TIPO_PROVA è disponibile solo per il tipo corso CDS.', 'calendari');
        }
        if ('' !== (string) ($values['DATA_TERMINE_PW'] ?? '') && '' === $record['data_termine_pw']) {
            $errors[] = $prefix . __('DATA_TERMINE_PW deve essere una data valida nel formato DD/MM/YYYY o YYYY-MM-DD.', 'calendari');
        }

        return array('record' => $record, 'errors' => $errors);
    }

    public static function normalize_tipo_prova(mixed $value): string {
        $value = strtolower(trim((string) $value));
        if ('orale' === $value) {
            return 'Orale';
        }
        if (in_array($value, array('scritta', 'scritto'), true)) {
            return 'Scritta';
        }

        return '';
    }

    public static function normalize_date(mixed $value): string {
        if (is_numeric($value) && (float) $value > 20000) {
            $serial = (float) $value;
            if (!is_finite($serial) || $serial > 2958465) {
                return '';
            }
            $base = new DateTimeImmutable('1899-12-30', new DateTimeZone('UTC'));
            $date = $base->modify('+' . (int) $serial . ' days');
            return $date ? $date->format('Y-m-d') : '';
        }

        $value = trim((string) $value);
        if ('' === $value) {
            return '';
        }

        foreach (array(
            '!d/m/Y',
            '!Y-m-d',
            '!d-m-Y',
            '!Y/m/d',
            '!d.m.Y',
            '!d/m/Y H:i',
            '!d/m/Y H:i:s',
            '!Y-m-d H:i',
            '!Y-m-d H:i:s',
            '!Y-m-d\\TH:i:s',
            '!Y-m-d\\TH:i:sP',
            '!Y-m-d\\TH:i:s\\Z',
            '!Y-m-d\\TH:i:s.v\\Z',
            '!Y-m-d\\TH:i:s.u\\Z',
        ) as $format) {
            $date = DateTimeImmutable::createFromFormat($format, $value);
            $last_errors = DateTimeImmutable::getLastErrors();
            $has_errors = is_array($last_errors) && ($last_errors['warning_count'] || $last_errors['error_count']);
            if ($date && !$has_errors && $date->format(substr($format, 1)) === $value) {
                return $date->format('Y-m-d');
            }
        }

        return '';
    }

    private function read_csv(string $path, callable $consume_row): bool|WP_Error {
        $handle = fopen($path, 'rb');
        if (!$handle) {
            return new WP_Error('calendari_read_csv', __('Impossibile aprire il file CSV.', 'calendari'));
        }

        try {
            $first_line = fgets($handle);
            if (false === $first_line) {
                return true;
            }

            $delimiter = $this->detect_delimiter($first_line);
            rewind($handle);
            while (false !== ($row = fgetcsv($handle, 0, $delimiter))) {
                $result = $consume_row(array_map(array($this, 'normalize_text'), $row));
                if (is_wp_error($result)) {
                    return $result;
                }
            }
        } finally {
            fclose($handle);
        }

        return true;
    }

    private function read_xlsx(string $path, callable $consume_row): bool|WP_Error {
        if (!class_exists('ZipArchive')) {
            return new WP_Error('calendari_xlsx_zip', __('L’importazione XLSX richiede l’estensione PHP ZipArchive.', 'calendari'));
        }
        if (!class_exists('XMLReader')) {
            return new WP_Error('calendari_xlsx_xmlreader', __('L’importazione XLSX richiede l’estensione PHP XMLReader.', 'calendari'));
        }

        $zip = new ZipArchive();
        if (true !== $zip->open($path)) {
            return new WP_Error('calendari_xlsx_open', __('Impossibile aprire il file XLSX.', 'calendari'));
        }

        $xml_limit = $this->xlsx_xml_size_limit();
        $sheet_stats = $zip->statName('xl/worksheets/sheet1.xml');
        $shared_stats = $zip->statName('xl/sharedStrings.xml');
        if (false === $sheet_stats) {
            $zip->close();
            return new WP_Error('calendari_xlsx_sheet', __('Impossibile leggere il primo foglio di lavoro.', 'calendari'));
        }
        if ($xml_limit < 1) {
            $zip->close();
            return new WP_Error('calendari_xlsx_memory_limit', __('Imposta un limite di memoria PHP o di caricamento per importare file XLSX.', 'calendari'));
        }

        $shared_size = false === $shared_stats ? 0 : (int) ($shared_stats['size'] ?? 0);
        $sheet_size = (int) ($sheet_stats['size'] ?? 0);
        if ($sheet_size < 1 || $shared_size < 0 || ($shared_size + $sheet_size) > $xml_limit) {
            $zip->close();
            return new WP_Error('calendari_xlsx_size', __('Il contenuto XLSX supera la memoria disponibile per l’importazione.', 'calendari'));
        }

        $shared_xml = false === $shared_stats ? '' : $zip->getFromName('xl/sharedStrings.xml');
        $sheet_xml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        if (false === $sheet_xml || false === $shared_xml) {
            return new WP_Error('calendari_xlsx_read', __('Impossibile leggere i dati del file XLSX.', 'calendari'));
        }

        if ($this->contains_unsafe_xml($sheet_xml) || $this->contains_unsafe_xml($shared_xml)) {
            return new WP_Error('calendari_xlsx_unsafe_xml', __('Il file XLSX contiene dichiarazioni XML non consentite.', 'calendari'));
        }

        $shared_strings = $this->read_xlsx_shared_strings($shared_xml);
        if (is_wp_error($shared_strings)) {
            return $shared_strings;
        }

        return $this->read_xlsx_sheet($sheet_xml, $shared_strings, $consume_row);
    }

    private function read_xlsx_shared_strings(string $xml): array|WP_Error {
        if ('' === $xml) {
            return array();
        }

        $reader = new XMLReader();
        $previous_errors_mode = libxml_use_internal_errors(true);
        libxml_clear_errors();
        try {
            if (!$reader->XML($xml, null, LIBXML_NONET | LIBXML_COMPACT)) {
                return new WP_Error('calendari_xlsx_shared_strings', __('Il file XLSX contiene stringhe condivise non valide.', 'calendari'));
            }

            $strings = array();
            while ($reader->read()) {
                if (XMLReader::ELEMENT !== $reader->nodeType || 'si' !== $reader->localName) {
                    continue;
                }
                $item_depth = $reader->depth;
                $text = '';
                if (!$reader->isEmptyElement) {
                    while ($reader->read()) {
                        if (XMLReader::ELEMENT === $reader->nodeType && 't' === $reader->localName) {
                            $text .= $reader->readString();
                        } elseif (XMLReader::END_ELEMENT === $reader->nodeType
                            && 'si' === $reader->localName
                            && $item_depth === $reader->depth
                        ) {
                            break;
                        }
                    }
                }
                $strings[] = $this->normalize_text($text);
            }

            if ($this->has_xlsx_xml_errors()) {
                return new WP_Error('calendari_xlsx_shared_strings', __('Il file XLSX contiene stringhe condivise non valide.', 'calendari'));
            }

            return $strings;
        } finally {
            $reader->close();
            libxml_clear_errors();
            libxml_use_internal_errors($previous_errors_mode);
        }
    }

    private function read_xlsx_sheet(string $xml, array $shared_strings, callable $consume_row): bool|WP_Error {
        $reader = new XMLReader();
        $previous_errors_mode = libxml_use_internal_errors(true);
        libxml_clear_errors();
        try {
            if (!$reader->XML($xml, null, LIBXML_NONET | LIBXML_COMPACT)) {
                return new WP_Error('calendari_xlsx_xml', __('Il foglio XLSX non contiene XML valido.', 'calendari'));
            }

            while ($reader->read()) {
                if (XMLReader::ELEMENT !== $reader->nodeType || 'row' !== $reader->localName) {
                    continue;
                }

                $row_depth = $reader->depth;
                $cells = array();
                if (!$reader->isEmptyElement) {
                    while ($reader->read()) {
                        if (XMLReader::END_ELEMENT === $reader->nodeType
                            && 'row' === $reader->localName
                            && $row_depth === $reader->depth
                        ) {
                            break;
                        }
                        if (XMLReader::ELEMENT !== $reader->nodeType || 'c' !== $reader->localName) {
                            continue;
                        }

                        $column = $this->xlsx_column_index((string) $reader->getAttribute('r'));
                        if (null === $column) {
                            return new WP_Error('calendari_xlsx_cell_reference', __('Il foglio XLSX contiene un riferimento di cella non valido.', 'calendari'));
                        }
                        $type = (string) ($reader->getAttribute('t') ?? '');
                        $value = $this->read_xlsx_cell_value($reader, $type, $shared_strings);
                        if (is_wp_error($value)) {
                            return $value;
                        }
                        $cells[$column] = $value;
                    }
                }

                ksort($cells);
                $result = $consume_row($cells);
                if (is_wp_error($result)) {
                    return $result;
                }
            }

            if ($this->has_xlsx_xml_errors()) {
                return new WP_Error('calendari_xlsx_xml', __('Il foglio XLSX non contiene XML valido.', 'calendari'));
            }

            return true;
        } finally {
            $reader->close();
            libxml_clear_errors();
            libxml_use_internal_errors($previous_errors_mode);
        }
    }

    private function read_xlsx_cell_value(XMLReader $reader, string $type, array $shared_strings): string|WP_Error {
        $cell_depth = $reader->depth;
        $value = '';
        if (!$reader->isEmptyElement) {
            while ($reader->read()) {
                if (XMLReader::ELEMENT === $reader->nodeType && in_array($reader->localName, array('v', 't'), true)) {
                    $value .= $reader->readString();
                } elseif (XMLReader::END_ELEMENT === $reader->nodeType
                    && 'c' === $reader->localName
                    && $cell_depth === $reader->depth
                ) {
                    break;
                }
            }
        }

        if ('s' === $type && '' !== $value) {
            if (!ctype_digit($value) || !array_key_exists((int) $value, $shared_strings)) {
                return new WP_Error('calendari_xlsx_shared_index', __('Il file XLSX contiene un indice di stringa non valido.', 'calendari'));
            }
            $value = $shared_strings[(int) $value];
        }

        return $this->normalize_text($value);
    }

    private function xlsx_column_index(string $reference): ?int {
        if (!preg_match('/^([A-Z]{1,3})([1-9][0-9]*)$/i', $reference, $matches)
            || (int) $matches[2] > self::XLSX_MAX_ROW_NUMBER
        ) {
            return null;
        }

        $letters = strtoupper($matches[1]);
        $index = 0;
        for ($i = 0; $i < strlen($letters); $i++) {
            $index = ($index * 26) + ord($letters[$i]) - 64;
        }
        $index--;

        return $index >= 0 && $index <= self::XLSX_MAX_COLUMN_INDEX ? $index : null;
    }

    private function xlsx_xml_size_limit(): int {
        $upload_limit = (int) wp_max_upload_size();
        $memory_limit = $this->ini_size_to_bytes((string) ini_get('memory_limit'));

        if ($memory_limit > 0) {
            $available_memory = max(0, $memory_limit - memory_get_usage(true));
            return (int) floor($available_memory / 6);
        }

        return $upload_limit;
    }

    private function ini_size_to_bytes(string $value): int {
        $value = trim($value);
        if ('' === $value || '-1' === $value || !preg_match('/^(\d+(?:\.\d+)?)\s*([KMG])?B?$/i', $value, $matches)) {
            return 0;
        }

        $size = (float) $matches[1];
        $unit = strtoupper($matches[2] ?? '');
        if ('G' === $unit) {
            $size *= 1024 * 1024 * 1024;
        } elseif ('M' === $unit) {
            $size *= 1024 * 1024;
        } elseif ('K' === $unit) {
            $size *= 1024;
        }

        return min((int) $size, PHP_INT_MAX);
    }

    private function contains_unsafe_xml(string $xml): bool {
        return 1 === preg_match('/<!\s*(?:DOCTYPE|ENTITY)\b/i', $xml);
    }

    private function has_xlsx_xml_errors(): bool {
        foreach (libxml_get_errors() as $error) {
            if (LIBXML_ERR_ERROR <= $error->level) {
                return true;
            }
        }

        return false;
    }

    private function detect_delimiter(string $line): string {
        $counts = array(
            ';' => substr_count($line, ';'),
            ',' => substr_count($line, ','),
            "\t" => substr_count($line, "\t"),
        );
        arsort($counts);

        return (string) array_key_first($counts);
    }

    private function normalize_header(string $value): string {
        return strtoupper(trim(preg_replace('/^\xEF\xBB\xBF/', '', $value)));
    }

    private function normalize_text(string $value): string {
        $value = trim($value);
        if (function_exists('mb_convert_encoding') && !mb_check_encoding($value, 'UTF-8')) {
            $value = mb_convert_encoding($value, 'UTF-8', 'Windows-1252');
        }

        return $value;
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
