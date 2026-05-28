<?php
class Converter {
    public function convert($input, $formatIn, $formatOut) {
        // Zamieniamy windowsowe końce linii na zwykłe \n, żeby explode() zawsze działało
        $input = str_replace("\r\n", "\n", $input);

        $data = $this->decode($input, $formatIn);

        if (empty($data)) {
            return "Błąd: Nie udało się przetworzyć danych wejściowych.";
        }

        return $this->encode($data, $formatOut);
    }

    private function decode($input, $format) {
        if ($format === 'json') return json_decode($input, true);

        if ($format === 'yaml') {
            $lines = explode("\n", trim($input));
            $result = [];
            $currentRow = [];

            foreach ($lines as $line) {
                $line = trim($line);

                if ($line === '---' || $line === '...' || empty($line)) {
                    if (!empty($currentRow)) {
                        $result[] = $currentRow;
                        $currentRow = [];
                    }
                    continue;
                }

                if (strpos($line, ':') !== false) {
                    list($key, $value) = explode(':', $line, 2);
                    $currentRow[trim($key)] = trim(trim($value), '"\' ');
                }
                elseif (strpos($line, '-') === 0) {
                    $currentRow[] = trim(trim(substr($line, 1)), '"\' ');
                }
            }
            if (!empty($currentRow)) $result[] = $currentRow;
            return $result;
        }

        $separator = $this->getSeparator($format);
        $lines = explode("\n", trim($input));
        $result = [];
        foreach ($lines as $line) {
            if (!empty(trim($line))) {
                $result[] = str_getcsv($line, $separator, '"');
            }
        }
        return $result;
    }

    private function encode($data, $format) {
        if ($format === 'json') return json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        if ($format === 'yaml') {
            $yml = "";
            foreach ($data as $row) {
                if (!is_array($row)) continue;
                $yml .= "---\n";
                foreach ($row as $key => $val) {
                    $valStr = is_array($val) ? json_encode($val, JSON_UNESCAPED_UNICODE) : (string)$val;
                    if (is_numeric($key)) {
                        $yml .= "- " . $this->ymlQuote($valStr) . "\n";
                    } else {
                        $yml .= $key . ": " . $this->ymlQuote($valStr) . "\n";
                    }
                }
            }
            return $yml;
        }

        // Kodowanie do formatów płaskich (CSV/TSV/SSV)
        $separator = $this->getSeparator($format);
        $handle = fopen('php://temp', 'r+');

        // Wyciąganie kluczy jako nagłówków tabeli (np. imie, nazwisko)
        if (isset($data[0]) && is_array($data[0])) {
            $keys = array_keys($data[0]);
            if (!is_numeric($keys[0])) {
                fputcsv($handle, $keys, $separator);
            }
        }

        foreach ($data as $line) {
            if (is_array($line)) {
                $flatLine = array_map(function($item) {
                    return is_array($item) ? json_encode($item, JSON_UNESCAPED_UNICODE) : (string)$item;
                }, $line);
                fputcsv($handle, $flatLine, $separator);
            }
        }
        rewind($handle);
        $output = stream_get_contents($handle);
        fclose($handle);
        return $output;
    }

    private function getSeparator($format) {
        switch ($format) {
            case 'ssv': return ';';
            case 'tsv': return "\t";
            default: return ',';
        }
    }

    private function ymlQuote($value) {
        $valueStr = (string)$value;
        if (preg_match('/[ ,:\-\[\]\{\}]/', $valueStr)) {
            return '"' . str_replace('"', '\"', $valueStr) . '"';
        }
        return $valueStr;
    }
}
?>