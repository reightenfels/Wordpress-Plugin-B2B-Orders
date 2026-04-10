<?php
namespace CrazyB2BOrders\Facades;

class PluginBuilder
{
    /**
     * Выполняет все необходимое для корректной работы плагина
     * 
     * @return void
     */
    public static function build(): void
    {
        // Создание страницы настроек
        \CrazyB2BOrders\PluginBuilder\Settings\SettingsPage::create();

        // Создание CPT
        \CrazyB2BOrders\PluginBuilder\CPT\B2BOrderCPT::create();

        // Создает метабоксы
        \CrazyB2BOrders\PluginBuilder\MetaBox\MetaBox::create();

        // Создает всех AJAX маршруты
        \CrazyB2BOrders\Router\Router::registerAllRoutes();

        // Создает все шорткоды
        \CrazyB2BOrders\PluginBuilder\Shortcodes\ShortcodeFactory::makeAll();
    }
}
?>