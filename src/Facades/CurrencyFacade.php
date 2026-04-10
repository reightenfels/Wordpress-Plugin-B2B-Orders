<?php
namespace CrazyB2BOrders\Facades;

use \CrazyB2BOrders\Models\Currency;
use \CrazyB2BOrders\Collections\CurrenciesCollection;
use \CrazyB2BOrders\Services\Currency\CurrencyService;
use \CrazyB2BOrders\Mappers\Currency\CurrencyMapper;
use \Exception;

class CurrencyFacade
{
    /**
     * Возвращает все валюты
     * 
     * @param int $limit = -1
     * @return CurrenciesCollection
     */
    public static function findAll(int $limit = -1): CurrenciesCollection
    {
        $service = new CurrencyService(
            new CurrencyMapper()
        );

        try {
            return $service->findAll($limit);
        }
        catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Возвращает валюту по ID
     * 
     * @param int $id
     * @return ?Currency
     */
    public static function findById(int $id): ?Currency
    {
        $service = new CurrencyService(
            new CurrencyMapper()
        );

        try {
            return $service->findById($id);
        }
        catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
}
?>