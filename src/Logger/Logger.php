<?php
namespace CrazyB2BOrders\Logger;

class Logger
{
    private static $logFile = CRAZY_B2B_ORDERS_PLUGIN_PATH . 'logs/debug.log';

    /**
     * Добавляет информационную запись
     * 
     * @param string $message
     * @return void
     */
    public static function info(string $message): void
    {
        self::write('INFO', $message);
    }

    /**
     * Добавляет запись об ошибке
     * 
     * @param string $message
     * @return void
     */
    public static function error(string $message): void
    {
        self::write('ERROR', $message);
    }

    /**
     * Добавляет произвольную запись
     * 
     * @param string $mode
     * @param string $message
     * @return void
     */
    public static function write(string $mode, string $message): void
    {
        $timestamp = current_time('d.m.Y H:i:s');
        $messageTemplate = "[$timestamp][$mode]: $message";

        error_log($message);
        file_put_contents(self::$logFile, $messageTemplate, FILE_APPEND);
    }
}
?>