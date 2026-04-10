<?php
namespace CrazyB2BOrders\Services\Currency;

use \CrazyB2BOrders\Models\Currency;
use \CrazyB2BOrders\Collections\CurrenciesCollection;

interface ICurrencyService
{
    /**
     * Возвращает все валюты
     * 
     * @param int $limit = -1
     * @return CurrenciesCollection
     */
    public function findAll(int $limit = -1): CurrenciesCollection;

    /**
     * Возвращает модель по ID
     * 
     * @param int $id
     * @return ?Currency
     */
    public function findById(int $id): ?Currency;
}
?>