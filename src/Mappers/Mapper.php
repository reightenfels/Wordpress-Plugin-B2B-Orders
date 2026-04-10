<?php
namespace CrazyB2BOrders\Mappers;

use \CrazyB2BOrders\Models\Model;

interface Mapper
{
    /**
     * Возвращает модель по ID
     * 
     * @param int $id
     * @return ?Model
     */
    public function findById(int $id): ?Model;

    /**
     * Преобразует данные из БД в объект модели
     * 
     * @param mixed $row
     * @return Model
     */
    public function rowMapper(mixed $row): Model;
}
?>