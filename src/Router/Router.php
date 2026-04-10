<?php
namespace CrazyB2BOrders\Router;

use CrazyB2BOrders\Controllers\OrderController;

class Router
{
    public static function registerAllRoutes(): void
    {
        add_action("wp_ajax_create_order_b2b", [new OrderController(), 'create']);
        add_action("wp_ajax_cancel_order_b2b", [new OrderController(), 'cancel']);
    }
}
?>