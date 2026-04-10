<?php
namespace CrazyB2BOrders\Mappers\Currency;

use \CrazyB2BOrders\Mappers\Mapper;
use \CrazyB2BOrders\Collections\CurrenciesCollection;

interface ICurrencyMapper extends Mapper
{
    /**
     * Возвращает все валюты
     * 
     * @param int $limit = -1
     * @return CurrenciesCollection
     */
    public function findAll(int $limit = -1): CurrenciesCollection;

    /**
     * Преобразует массив данных в коллекцию
     * 
     * @param array<mixed> $rows
     * @return CurrenciesCollection
     */
    public function rowsArrayMapper(array $rows): CurrenciesCollection;
}
?>