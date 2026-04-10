<?php
namespace CrazyB2BOrders\Controllers;

use \CrazyB2BOrders\Facades\OrderFacade;
use \CrazyB2BOrders\Logger\Logger;
use \CrazyB2BOrders\PluginBuilder\Settings\SettingsRegistry;
use \CrazyB2BOrders\Factories\OrderFactory;

class OrderController extends MainController
{
    /**
     * Обрабатывает запрос на создание заявки
     * 
     * @return void
     */
    public function create(): void
    {
        $this->nonce('create-b2b-order-nonce', 'nonce');

        $this->validate([
            'country',
            'companyName',
            'uniqueCompanyNumber',
            'activityType',
            'paymentPurpose',
            'senderBank',
            'phone',
            'telegram',
            'email',
        ]);

        $this->validateFormat();

        $this->validateCustom();

        $createOrderParams = [
            'ID' => -1,
            'title' => 'Новая завяка B2B',
            'country' => htmlspecialchars($_POST['country']),
            'companyName' => htmlspecialchars($_POST['companyName']),
            'uniqueCompanyNumber' => intval($_POST['uniqueCompanyNumber']),
            'activityType' => htmlspecialchars($_POST['activityType']),
            'paymentPurpose' => htmlspecialchars($_POST['paymentPurpose']),
            'senderBank' => htmlspecialchars($_POST['senderBank']),
            'phone' => htmlspecialchars($_POST['phone']),
            'telegram' => htmlspecialchars($_POST['telegram']),
            'email' => htmlspecialchars($_POST['email']),
            'status' => \CrazyB2BOrders\PluginBuilder\Settings\SettingsRegistry::getDefaultStatus(),
            'statusChangeDatetime' => current_time('d.m.Y, H:i')
        ];

        $uploadedAttachmentId = $this->upload('attachment');

        if ($uploadedAttachmentId !== false) {
            $createOrderParams['attachmentId'] = $uploadedAttachmentId;
        }

        try {
            $order = OrderFactory::buildFromArr($createOrderParams);
            OrderFacade::createWithIdInTitle($order);
            
            wp_send_json_success([
                'status' => 1,
                'message' => 'Создание прошло успешно'
            ], 200);
        }
        catch (Exception $e) {
            $errorMessage = $e->getMessage();
            Logger::error("Ошибка при создании заявки: $errorMessage");

            wp_send_json_error([
                'status' => 0,
                'message' => 'Произошла ошибка при создании заявки. Пожалуйста, попробуйте позже'
            ], 500);
        }
    }

    /**
     * Обрабатывает запрос на отмену заявки
     * 
     * @return void
     */
    public function cancel(): void
    {
        $this->nonce('cancel-b2b-order-nonce', 'nonce');

        $this->validate([
            'orderId',
        ]);

        $orderId = htmlspecialchars($_POST['orderId']);

        try {
            OrderFacade::cancel($orderId);
            
            wp_send_json_success([
                'status' => 1,
                'message' => 'Создание прошло успешно'
            ], 200);
        }
        catch (Exception $e) {
            $errorMessage = $e->getMessage();
            Logger::error("Ошибка при создании заявки: $errorMessage");

            wp_send_json_error([
                'status' => 0,
                'message' => 'Произошла ошибка при создании заявки. Пожалуйста, попробуйте позже'
            ], 500);
        }
    }

    /**
     * Валидирует поля по их структуре
     * 
     * @return void
     */
    public function validateFormat(): void
    {
        if (filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) === false) {
            $this->error('Поле email имеет невалидную структуру');
        }

        if (filter_var($_POST['uniqueCompanyNumber'], FILTER_VALIDATE_INT) === false) {
            $this->error('Поле номера компании должно содержать только цифры');
        }
    }

    /**
     * Кастомная валидация
     * 
     * @return void
     */
    public function validateCustom(): void
    {
        $countriesList = SettingsRegistry::getCountriesArr();

        if (!in_array($_POST['country'], $countriesList)) {
            $this->error('Параметр страны имеет недопустимое значение');
        }
    }
}
?>