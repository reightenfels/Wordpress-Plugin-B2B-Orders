<?php
namespace CrazyB2BOrders\Factories;

use \CrazyB2BOrders\Models\Order;
use \Exception;

class OrderFactory
{
    private static array $requiredFields = [
        'ID',
        'title',
        'country',
        'companyName',
        'uniqueCompanyNumber',
        'activityType',
        'paymentPurpose',
        'senderBank',
        'phone',
        'telegram',
        'email',
        'status'
    ];

    /**
     * Строит модель заявки из параметров
     * 
     * @param array $params
     * @return Order
     */
    public static function buildFromArr(array $params): Order
    {
        if (empty($params)) {
            throw new Exception('Передан пустой массив для создания объекта заявки');
        }

        foreach (self::$requiredFields as $field) {
            if (!isset($params[$field]) || empty($params[$field])) {
                throw new Exception("Отсутствует или пусто обязательное поле для создания модели заявки: $field");
            }
        }

        $builder = Order::builder()
                    ->setId($params['ID'])
                    ->setTitle($params['title'])
                    ->setCountry($params['country'])
                    ->setCompanyName($params['companyName'])
                    ->setUniqueCompanyNumber($params['uniqueCompanyNumber'])
                    ->setActivityType($params['activityType'])
                    ->setPaymentPurpose($params['paymentPurpose'])
                    ->setSenderBank($params['senderBank'])
                    ->setPhone($params['phone'])
                    ->setTelegram($params['telegram'])
                    ->setEmail($params['email'])
                    ->setStatus($params['status'])
                    ->setStatusChangeDatetime($params['statusChangeDatetime'] ?? '');

        if (isset($params['attachmentId']) && !empty($params['attachmentId'])) {
            $builder->setAttachmentId($params['attachmentId']);
        }

        $order = $builder->build();

        return $order;
    }
}
?>