<?php
namespace CrazyB2BOrders\Services\Currency;

use \CrazyB2BOrders\Models\Currency;
use \CrazyB2BOrders\Collections\CurrenciesCollection;
use \CrazyB2BOrders\Mappers\Currency\ICurrencyMapper;

class CurrencyService implements ICurrencyService
{
    public function __construct(
        private ICurrencyMapper $mapper
    ) {}

    public function findAll(int $limit = -1): CurrenciesCollection
    {
        try {
            return $this->mapper->findAll($limit);
        }
        catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function findById(int $id): ?Currency{
        try {
            return $this->mapper->findById($id);
        }
        catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
}
?>