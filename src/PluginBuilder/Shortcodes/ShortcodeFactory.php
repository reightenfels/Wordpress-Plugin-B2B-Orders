<?php
namespace CrazyB2BOrders\PluginBuilder\Shortcodes;

use \CrazyB2BOrders\Services\Render\RenderService;

class ShortcodeFactory
{
    /**
     * Регистрирует все шорткоды 
     * 
     * @return null
     */
    public static function makeAll(): void
    {
        self::makeOrderPage();
        self::makeOrderDetailsPage();
    }

    /**
     * Регистрирует шорткод вывода страницы оформления заявки
     * 
     * @return null
     */
    public static function makeOrderPage(): void
    {
        add_shortcode('crazy_make_b2b_order_page', function () {
            RenderService::render('pages/make-order');
        });
    }

    /**
     * Регистрирует шорткод вывода страницы деталей заявки
     * 
     * @return void
     */
    public static function makeOrderDetailsPage(): void
    {
        add_shortcode('crazy_b2b_order_details_page', function ($atts) {
            if (!isset($atts['orderid']) || empty($atts['orderid']) || filter_var($atts['orderid'], FILTER_VALIDATE_INT) === false) {
                return;
            }

            if (!isset($atts['email']) || empty($atts['email']) || filter_var($atts['email'], FILTER_VALIDATE_EMAIL) === false) {
                return;
            }
            
            ob_start();
            
            RenderService::render('pages/order-details-page', [
                'orderId' => $atts['orderid'],
                'email' => $atts['email']
            ]);

            return ob_get_clean();
        });
    }
}
?>