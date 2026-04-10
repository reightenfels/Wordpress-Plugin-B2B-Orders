<?php
namespace CrazyB2BOrders\PluginBuilder\Settings;

use \CrazyB2BOrders\Services\Render\RenderService;

class SettingsPage
{
    /**
     * Создает страницу настроек
     * 
     * @return void
     */
    public static function create(): void
    {
        self::createPage();
        self::registerFields();
    }

    /**
     * Создание страницы настроек в админ панели
     * 
     * @return void
     */
    public static function createPage(): void
    {
        add_action('admin_menu', function () {
            // Страница настроек B2B
            add_menu_page(
                'Настройки B2B',
                'Настройки B2B',
                'manage_options',
                'settings_b2b',
                function () {
                    if (!current_user_can('manage_options')) return;
        
                    RenderService::render('settings/settings-page', [
                        'title' => 'Настройка B2B',
                        'settingsGroup' => 'settings_b2b_group',
                        'settingsSection' => 'settings_b2b'
                    ]);
                },
                '',
                80
            );
        });
    }

    /**
     * Регистрирует поля
     * 
     * @return void
     */
    public static function registerFields(): void
    {
        add_action('admin_init', function () {
            register_setting('settings_b2b_group', 'settings_b2b_countries');
            register_setting('settings_b2b_group', 'settings_b2b_statuses');
            register_setting('settings_b2b_group', 'settings_b2b_status_default');
            
            add_settings_section(
                'settings_b2b_section',
                'Основные настройки',
                '',
                'settings_b2b'
            );

            add_settings_field(
                'settings_b2b_countries',
                'Допустимый список стран',
                function () {
                    $countriesValue = get_option('settings_b2b_countries', '');

                    RenderService::render('settings/countries-textarea', [
                        'countriesValue' => $countriesValue,
                        'fieldName' => 'settings_b2b_countries'
                    ]);
                },
                'settings_b2b',
                'settings_b2b_section'
            );

            add_settings_field(
                'settings_b2b_statuses',
                'Допустимый список статусов',
                function () {
                    $statusesValue = get_option('settings_b2b_statuses', '');

                    RenderService::render('settings/statuses-textarea', [
                        'statusesValue' => $statusesValue,
                        'fieldName' => 'settings_b2b_statuses'
                    ]);
                },
                'settings_b2b',
                'settings_b2b_section'
            );

            add_settings_field(
                'settings_b2b_status_default',
                'Статус заявки по умолчанию',
                function () {
                    $defaultStatus = get_option('settings_b2b_status_default', '');

                    RenderService::render('settings/default-status-select', [
                        'allStatuses' => \CrazyB2BOrders\PluginBuilder\Settings\SettingsRegistry::getStatusesArr(),
                        'defaultStatus' => $defaultStatus,
                        'fieldName' => 'settings_b2b_status_default',
                    ]);
                },
                'settings_b2b',
                'settings_b2b_section'
            );
        });
    }
}
?>