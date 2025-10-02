<?php
define('PATH_LOG', __DIR__ . '/../log/path.log');

function write_log() {
    $dt = date('d-m-Y H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
    $page = $_SERVER['REQUEST_URI'] ?? 'UNKNOWN';
    $ref = $_SERVER['HTTP_REFERER'] ?? 'UNKNOWN';
    $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'UNKNOWN';

    $log_entry = "$dt | IP: $ip | $page | Ref: $ref | UA: $ua\n";

    $log_dir = dirname(PATH_LOG);
    if (!file_exists($log_dir)) {
        mkdir($log_dir, 0777, true);
    }

    file_put_contents(PATH_LOG, $log_entry, FILE_APPEND);
}

function view_log() {
    if (!file_exists(PATH_LOG)) {
        echo "<p>Кіру журналы бос немесе жоқ.</p>";
        return;
    }

    $logEntries = file(PATH_LOG, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background: #eee;'><th>Дата и время</th><th>IP</th><th>URI</th><th>Реферер</th><th>User-Agent</th></tr>";

    foreach ($logEntries as $entry) {
        $parts = explode(' | ', $entry);
        echo "<tr>";
        foreach ($parts as $part) {
            echo "<td>" . htmlspecialchars($part) . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}

// Запись лога при подключении файла
write_log();
?>
