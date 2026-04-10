<?php
namespace CrazyB2BOrders\Mappers\Currency;

use \CrazyB2BOrders\Models\Currency;
use \CrazyB2BOrders\Collections\CurrenciesCollection;
use \Exception;

class CurrencyMapper implements ICurrencyMapper
{
    public function findAll(int $limit = -1): CurrenciesCollection
    {
        global $wpdb;

        $sql = "SELECT id, currency_code_title, psys_title FROM {$wpdb->prefix}currency";

        if ($limit > 0) {
            $sql .= " LIMIT $limit";
        }

        $rows = $wpdb->get_results($sql, ARRAY_A);

        try {
            return $this->rowsArrayMapper($rows);
        }
        catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function findById(int $id): ?Currency
    {
        global $wpdb;

        $sql = $wpdb->prepare("SELECT id, currency_code_title, psys_title FROM {$wpdb->prefix}currency WHERE id = %d", $id);

        $rows = $wpdb->get_results($sql, ARRAY_A);

        if (empty($rows)) {
            return null;
        } 

        $row = array_shift($rows);

        try {
            return $this->rowMapper($row);
        }
        catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function rowMapper(mixed $row): Currency
    {
        if (!isset($row['id'])) {
            throw new Exception("Отсутствует обязательное поле id");
        }

        if (filter_var($row['id'], FILTER_VALIDATE_INT) === false) {
            throw new Exception("Поле id должно быть целочисленным");
        }

        if (!isset($row['currency_code_title'])) {
            throw new Exception("Отсутствует обязательное поле currency_code_title ");
        }

        if (!isset($row['psys_title'])) {
            throw new Exception("Отсутствует обязательное поле psys_title");
        }

        $currency = Currency::builder()
                    ->setId($row['id'])
                    ->setCode($row['currency_code_title'])
                    ->setTitle($row['psys_title'])
                    ->build();

        return $currency;
    }

    public function rowsArrayMapper(array $rows): CurrenciesCollection
    {
        if (empty($rows)) {
            return new CurrenciesCollection(array());
        }

        $currencies = array();

        foreach ($rows as $row) {
            $currency = $this->rowMapper($row);
            $currencies[] = $currency;
        }

        return new CurrenciesCollection($currencies);
    }
}
?>