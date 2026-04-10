<?php
namespace CrazyB2BOrders\Mappers\Order;

use \CrazyB2BOrders\Mappers\Mapper;
use \CrazyB2BOrders\Models\Order;

interface IOrderMapper extends Mapper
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
     * Изменяет статус заявки
     * 
     * @param int $orderId
     * @param string $status
     * @return int
     */
    public function changeStatus(int $orderId, string $status): int;
}
?>