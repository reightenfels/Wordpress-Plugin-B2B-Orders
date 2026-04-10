<?php
namespace CrazyB2BOrders\Mappers\Order;

use \CrazyB2BOrders\Models\Order;
use \Exception;

class OrderMapper implements IOrderMapper
{
    public function create(Order $order): int
    {
        $postId = wp_insert_post([
            'post_type' => 'order_b2b',
            'post_title' => $order->getTitle(),
            'meta_input' => [
                '_country' => $order->getCountry(),
                '_companyName' => $order->getCompanyName(),
                '_uniqueCompanyNumber' => $order->getUniqueCompanyNumber(),
                '_activityType' => $order->getActivityType(),
                '_paymentPurpose' => $order->getPaymentPurpose(),
                '_senderBank' => $order->getSenderBank(),
                '_phone' => $order->getPhone(),
                '_telegram' => $order->getTelegram(),
                '_email' => $order->getEmail(),
                '_status' => $order->getStatus(),
                '_attachmentId' => $order->getAttachmentId(),
                '_statusChangedDatetime' => $order->getStatusChangeDatetime()
            ]
        ], true);

        if (is_wp_error($postId)) {
            $errorMessage = $postId->get_error_message();
            throw new Exception($errorMessage);
        }

        return $postId;
    }

    public function update(Order $order): int
    {
        if ($order->getId() < 1) {
            throw new Exception("ID заявки должен быть больше нуля");
        }

        $postId = wp_update_post([
            'ID' => $order->getId(),
            'post_type' => 'order_b2b',
            'post_title' => $order->getTitle(),
            'meta_input' => [
                '_country' => $order->getCountry(),
                '_companyName' => $order->getCompanyName(),
                '_uniqueCompanyNumber' => $order->getUniqueCompanyNumber(),
                '_activityType' => $order->getActivityType(),
                '_paymentPurpose' => $order->getPaymentPurpose(),
                '_senderBank' => $order->getSenderBank(),
                '_phone' => $order->getPhone(),
                '_telegram' => $order->getTelegram(),
                '_email' => $order->getEmail(),
                '_attachmentId' => $order->getAttachmentId()
            ]
        ], true);

        if (is_wp_error($postId)) {
            $errorMessage = $postId->get_error_message();
            throw new Exception($errorMessage);
        }

        return $postId;
    }

    public function findById(int $id): ?Order
    {
        if ($id <= 0) {
            throw new Exception('ID заявки не может быть неположительным');
        }

        $post = get_post($id);

        if (is_null($post)) {
            return null;
        }

        return $this->rowMapper($post);
    }

    public function rowMapper(mixed $post): Order
    {
        $orderBuilder = Order::builder()
                        ->setId($post->ID)
                        ->setTitle($post->post_title);

        $ID = $post->ID;

        $postMeta = get_post_meta($ID, '', true);

        $country = '';
        if (isset($postMeta['_country']) && is_array($postMeta['_country'])) {
            $country = array_shift($postMeta['_country']);
        }
        $orderBuilder->setCountry($country);

        $companyName = '';
        if (isset($postMeta['_companyName']) && is_array($postMeta['_companyName'])) {
            $companyName = array_shift($postMeta['_companyName']);
        }
        $orderBuilder->setCompanyName($companyName);

        $uniqueCompanyNumber = '';
        if (isset($postMeta['_uniqueCompanyNumber']) && is_array($postMeta['_uniqueCompanyNumber'])) {
            $uniqueCompanyNumber = array_shift($postMeta['_uniqueCompanyNumber']);
        }
        $orderBuilder->setUniqueCompanyNumber($uniqueCompanyNumber);

        $activityType = '';
        if (isset($postMeta['_activityType']) && is_array($postMeta['_activityType'])) {
            $activityType = array_shift($postMeta['_activityType']);
        }
        $orderBuilder->setActivityType($activityType);

        $paymentPurpose = '';
        if (isset($postMeta['_paymentPurpose']) && is_array($postMeta['_paymentPurpose'])) {
            $paymentPurpose = array_shift($postMeta['_paymentPurpose']);
        }
        $orderBuilder->setPaymentPurpose($paymentPurpose);

        $senderBank = '';
        if (isset($postMeta['_senderBank']) && is_array($postMeta['_senderBank'])) {
            $senderBank = array_shift($postMeta['_senderBank']);
        }
        $orderBuilder->setSenderBank($senderBank);

        $phone = '';
        if (isset($postMeta['_phone']) && is_array($postMeta['_phone'])) {
            $phone = array_shift($postMeta['_phone']);
        }
        $orderBuilder->setPhone($phone);

        $telegram = '';
        if (isset($postMeta['_telegram']) && is_array($postMeta['_telegram'])) {
            $telegram = array_shift($postMeta['_telegram']);
        }
        $orderBuilder->setTelegram($telegram);

        $email = '';
        if (isset($postMeta['_email']) && is_array($postMeta['_email'])) {
            $email = array_shift($postMeta['_email']);
        }
        $orderBuilder->setEmail($email);

        $attachmentId = '';
        if (isset($postMeta['_attachmentId']) && is_array($postMeta['_attachmentId'])) {
            $attachmentId = array_shift($postMeta['_attachmentId']);
        }
        $orderBuilder->setAttachmentId($attachmentId);

        $status = '';
        if (isset($postMeta['_status']) && is_array($postMeta['_status'])) {
            $status = array_shift($postMeta['_status']);
        }
        $orderBuilder->setStatus($status);

        $statusChangeDatetime = '';
        if (isset($postMeta['_statusChangedDatetime']) && is_array($postMeta['_statusChangedDatetime'])) {
            $statusChangeDatetime = array_shift($postMeta['_statusChangedDatetime']);
        }
        else {
            $statusChangeDatetime = current_time('d.m.Y, H:i');
        }
        $orderBuilder->setStatusChangeDatetime($statusChangeDatetime);

        $orderBuilder->setCreatedAt(get_the_date('d.m.Y, H:i', $ID) ?: '');

        if (isset($postMeta['_amountGive'])) {
            $amountGive = array_shift($postMeta['_amountGive']);

            if (filter_var($amountGive, FILTER_VALIDATE_FLOAT) !== false) {
                 $orderBuilder->setAmountGive((float)$amountGive);
            }
        }

        if (isset($postMeta['_currencyGiveId'])) {
            $currencyGiveId = array_shift($postMeta['_currencyGiveId']);

            if (filter_var($currencyGiveId, FILTER_VALIDATE_INT) !== false) {
                try {
                    $currency = \CrazyB2BOrders\Facades\CurrencyFacade::findById((int)$currencyGiveId);

                    if (!is_null($currency)) {
                        $orderBuilder->setCurrencyGive($currency);
                    }
                }
                catch (Exception $e) {
                    throw new Exception($e->getMessage());
                }
            }
        }

        if (isset($postMeta['_amountReceived'])) {
            $amountReceived = array_shift($postMeta['_amountReceived']);

            if (filter_var($amountReceived, FILTER_VALIDATE_FLOAT) !== false) {
                $orderBuilder->setAmountReceived((float)$amountReceived);
            }
        }

        if (isset($postMeta['_currencyReceivedId'])) {
            $currencyReceivedId = array_shift($postMeta['_currencyReceivedId']);

            if (filter_var($currencyReceivedId, FILTER_VALIDATE_INT) !== false) {
                try {
                    $currency = \CrazyB2BOrders\Facades\CurrencyFacade::findById((int)$currencyReceivedId);

                    if (!is_null($currency)) {
                        $orderBuilder->setCurrencyReceived($currency);
                    }
                }
                catch (Exception $e) {
                    throw new Exception($e->getMessage());
                }
            }
        }

        if (isset($postMeta['_bankAccount'])) {
            $bankAccount = array_shift($postMeta['_bankAccount']);

            $orderBuilder->setBankAccount($bankAccount);
        }

        return $orderBuilder->build();
    }

    public function changeStatus(int $orderId, string $status): int
    {
        if ($orderId <= 0) {
            throw new Exception('ID заявки не может быть неположительным');
        }

        if (empty($status)) {
            throw new Exception('Статус заявки не может быть пустым');
        }

        $args = [
            'ID' => $orderId,
            'meta_input' => [
                '_status' => $status,
                '_statusChangedDatetime' => current_time('d.m.Y, H:i')
            ]
        ];

        $postId = wp_update_post($args, true);

        if (is_wp_error($postId)) {
            $msg = $postId->get_error_message();
            throw new Exception($msg);
        }

        return $postId;
    }
}
?>