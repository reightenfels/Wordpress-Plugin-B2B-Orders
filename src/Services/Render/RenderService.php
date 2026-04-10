<?php
namespace CrazyB2BOrders\Services\Render;

class RenderService
{
    /**
     * Отображает шаблон
     * 
     * @param string $template
     * @param array $params = array()
     * @return void
     */
    public static function render(string $template, array $params = array()): void
    {
        $filename = CRAZY_B2B_ORDERS_PLUGIN_PATH 
                    . 'src' 
                    . DIRECTORY_SEPARATOR
                    . 'Views'
                    . DIRECTORY_SEPARATOR
                    . $template
                    . '.php';

        if (file_exists($filename)) {
            if (!empty($params)) {
                extract($params);
            }

            include($filename);
        }
    }
}
?>