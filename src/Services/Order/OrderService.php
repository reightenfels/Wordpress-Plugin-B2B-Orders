<?php
namespace CrazyB2BOrders\Services\Order;

use \CrazyB2BOrders\Models\Order;
use \CrazyB2BOrders\Mappers\Order\IOrderMapper;
use \Exception;

class OrderService implements IOrderService
{
    public function __construct(
        private IOrderMapper $mapper
    ) {}

    public function create(Order $order): int
    {
        try {
            return $this->mapper->create($order);
        }
        catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function update(Order $order): int
    {
        try {
            return $this->mapper->update($order);
        }
        catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function findById(int $id): ?Order
    {
        try {
            return $this->mapper->findById($id);
        }
        catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function cancel(int $id): int
    {
        try {
            return $this->mapper->changeStatus($id, 'Отменена');
        }
        catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
}
?>