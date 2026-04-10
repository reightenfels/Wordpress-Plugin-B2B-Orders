<?php
namespace CrazyB2BOrders\Services\Order;

use \CrazyB2BOrders\Models\Order;

interface IOrderService
{
    /**
     * Создает заявку
     * 
     * @param Order $order
     * @return int
     */
    public function create(Order $order): int;

    /**
     * Обновляет заявку
     * 
     * @param Order $order
     * @return int
     */
    public function update(Order $order): int;

    /**
     * Возвращает заявку по ID
     * 
     * @param int $id
     * @return Order
     */
    public function findById(int $id): ?Order;

    /**
     * Отменяет заявку
     * 
     * @param int $id
     * @return int
     */
    public function cancel(int $id): int;
}
?>