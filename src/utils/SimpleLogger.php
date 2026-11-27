<?php
class SimpleLogger {
    private static ?SimpleLogger $instance = null;
    private string $logFile;

    private function __construct() {
        $this->logFile = dirname(__DIR__, 2) . '/logs/app.log';
        if (!file_exists(dirname($this->logFile))) {
            mkdir(dirname($this->logFile), 0777, true);
        }
    }

    public static function getInstance(): SimpleLogger {
        if (self::$instance === null) {
            self::$instance = new SimpleLogger();
        }
        return self::$instance;
    }

    private function writeLog(string $level, string $message, array $context = []): void {
        $date = date('Y-m-d H:i:s');
        $contextStr = !empty($context) ? ' | ' . json_encode($context, JSON_UNESCAPED_UNICODE) : '';
        $entry = "[$date] [$level] $message$contextStr" . PHP_EOL;
        file_put_contents($this->logFile, $entry, FILE_APPEND);
    }

    public function info(string $message, array $context = []): void {
        $this->writeLog('INFO', $message, $context);
    }

    public function error(string $message, array $context = []): void {
        $this->writeLog('ERROR', $message, $context);
    }
}