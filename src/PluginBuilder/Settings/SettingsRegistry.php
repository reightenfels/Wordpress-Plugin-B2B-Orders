<?php
namespace CrazyB2BOrders\PluginBuilder\Settings;

class SettingsRegistry
{
    /**
     * Возвращает список допустимых стран
     * 
     * @return array<string>
     */
    public static function getCountriesArr(): array
    {
        $countriesValue = get_option('settings_b2b_countries', '');
        
        if (!empty($countriesValue)) {
            $countriesArr = array_filter(array_map('trim', explode("\n", $countriesValue)));

            if (!empty($countriesArr)) {
                return $countriesArr;
            }
        }

        return array();
    }

    /**
     * Возвращает список допустимых статусов
     * 
     * @return array<string>
     */
    public static function getStatusesArr(): array
    {
        $statusesValue = get_option('settings_b2b_statuses', '');
        
        if (!empty($statusesValue)) {
            $statusesArr = array_filter(array_map('trim', explode("\n", $statusesValue)));

            if (!empty($statusesArr)) {
                return $statusesArr;
            }
        }

        return array();
    }

    /**
     * Возвращает статус по умолчанию
     * 
     * @return string
     */
    public static function getDefaultStatus(): string
    {
        $statusDefault = get_option('settings_b2b_status_default', '');

        return $statusDefault;
    }
}
?>