<?php
namespace CrazyB2BOrders\Facades;

use \CrazyB2BOrders\Models\Order;
use \CrazyB2BOrders\Services\Order\OrderService;
use \CrazyB2BOrders\Mappers\Order\OrderMapper;

class OrderFacade
{
    /**
     * Возвращает заявку по ID
     * 
     * @param int $id
     * @return Order
     */
    public static function findById(int $id): ?Order
    {
        $service = new OrderService(
            new OrderMapper()
        );

        return $service->findById($id);
    }

    /**
     * Создает заявку
     * 
     * @param Order $order
     * @return int
     */
    public static function create(Order $order): int
    {
        $service = new OrderService(
            new OrderMapper()
        );

        try {
            return $service->create($order);
        }
        catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Обновляет заявку
     * 
     * @param Order $order
     * @return int
     */
    public static function update(Order $order): int
    {
        $service = new OrderService(
            new OrderMapper()
        );

        try {
            return $service->update($order);
        }
        catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Создает заявку и указывает ID в названии
     * 
     * @param Order $order
     * @return int
     */
    public static function createWithIdInTitle(Order $order): int
    {
        try {
            $orderId = self::create($order);
            $order->setId($orderId);
            $order->setTitle("Заявка №$orderId");
            return self::update($order);
        }
        catch(Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Отменяет заявку
     * 
     * @param int $orderId
     * @return int
     */
    public static function cancel(int $orderId): int
    {
        $service = new OrderService(
            new OrderMapper()
        );

        try {
            return $service->cancel($orderId);
        }
        catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
}
?>