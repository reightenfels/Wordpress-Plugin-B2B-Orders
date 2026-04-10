<?php
namespace CrazyB2BOrders\Controllers;

abstract class MainController
{
    /**
     * Nonce проверка
     * 
     * @param string $nonceAction
     * @param string $fieldName
     * @return void
     */
    public function nonce(string $nonceAction, string $fieldName): void
    {
        if (check_ajax_referer($nonceAction, $fieldName, false) == false) {
            wp_send_json_error([
                'message' => 'Доступ запрещен'
            ], 403);
        }
    }

    /**
     * Валидирует входящие поля на наличие и непустоту
     * 
     * @param array $requiredParams
     * @return void
     */
    public function validate(array $requiredParams): void
    {
        foreach ($requiredParams as $param) {
            if (!$this->hasNoEmpty($param)) {
                $this->noRequire($param);
            }
        }
    }

    /**
     * Валидирует входящие поля на наличие
     * 
     * @param array $requiredParams
     * @return void
     */
    public function softValidate(array $requiredParams): void
    {
        foreach ($requiredParams as $param) {
            if (!$this->has($param)) {
                $this->noRequire($param);
            }
        }
    }

    /**
     * Проверяет что параметр есть и не пуст
     * 
     * @param string $param
     * @return bool
     */
    public function hasNoEmpty(string $param): bool
    {
        return (
            (isset($_GET[$param]) && !empty($_GET[$param])) 
            || 
            (isset($_POST[$param]) && !empty($_POST[$param])) 
        );
    }

    /**
     * Проверяет что параметр есть
     * 
     * @param string $param
     * @return bool
     */
    public function has(string $param): bool
    {
        return isset($_GET[$param]) || isset($_POST[$param]);
    }

    /**
     * Возвращает клиенту неуспех
     * 
     * @param string $message
     * @param int $code = 400
     * @return void
     */
    public function error(string $message, int $code = 400): void
    {
        wp_send_json_error([
            'message' => $message
        ], $code);
    }

    /**
     * Возвращает сообщение об отсутствии обязательного параметра
     * 
     * @param string $param
     * @return void
     */
    public function noRequire(string $param): void
    {
        $this->error("Отсутствует обязательный параметр: $param ", 400);
    }

    /**
     * Загружает файл в библиотеку
     * 
     * @param string $filename
     * @return int | false
     */
    public function upload(string $filename): int | false
    {
        if (!isset($_FILES) || empty($_FILES) || !isset($_FILES[$filename]) || empty($_FILES[$filename])) {
            return false;
        }

        $uploadId = media_handle_sideload($_FILES[$filename]);

        if (is_wp_error($uploadId)) {
            return false;
        }

        return $uploadId;
    }
}
?>