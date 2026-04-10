<?php
/*
    Plugin Name: Плагин заявок B2B
    Description: Плагин заявок B2B
*/
?>
<?php
// Путь до папки плагина
define('CRAZY_B2B_ORDERS_PLUGIN_PATH', plugin_dir_path(__FILE__));

// Автозагрузчик классов
spl_autoload_register(function ($class) {
    if (str_contains($class, 'CrazyB2BOrders')) {
        $filename = CRAZY_B2B_ORDERS_PLUGIN_PATH 
                    . 'src' 
                    . DIRECTORY_SEPARATOR 
                    . str_replace('CrazyB2BOrders/', '', str_replace('\\', '/', $class))
                    . '.php';

        if (file_exists($filename)) {
            include($filename);
        }
    }
});

// Создается все необходимое для работы плагина
\CrazyB2BOrders\Facades\PluginBuilder::build();
?>