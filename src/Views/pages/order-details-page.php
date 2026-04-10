<?php
if (!isset($orderId)) {
    return;
}

if (!isset($email)) {
    return;
}

$order = \CrazyB2BOrders\Facades\OrderFacade::findById($orderId);

if (is_null($order)) {
    echo '<h1>Не найдена заявка</h1>';
    return;
}

if ($order->getEmail() !== $email) {
    echo '<h1>Email не совпадает</h1>';
    return;
}
?>
<main class="main-wrapper">
    <section class="status-main">
        <div class="container">
            <h1 class="page-title">Заявка ID <?= esc_html($orderId) ?></h1>
            <div class="status-main__content">
                <div class="status-info">
                    <div class="left-side">
                        <?php
                        $status = $order->getStatus();
                        $statusClass = $status == 'Отменена' ? 'error' : 'ok'
                        ?>
                        <span class="status <?= esc_attr($statusClass) ?>"><?= esc_html($status) ?></span>
                        <span class="date">Время изменения статуса: <?= esc_html($order->getStatusChangeDatetime()) ?></span>
                    </div>
                    <div class="right-side"></div>
                </div>
                <div class="status-data" data-column="3">
                    <div class="data-item">
                        <span class="item-title">Отдаете:</span>

                        <?php
                        $amountGive = $order->getAmountGive();
                        $currencyGive = $order->getCurrencyGive();
                        ?>

                        <?php if ($amountGive !== 0 && !is_null($currencyGive)): ?>
                            <span class="item-value"><?= esc_html(number_format($amountGive, 6, '.', ' ')) ?> <?= esc_html($currencyGive->getTitle()) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="data-item">
                        <span class="item-title">Получаете:</span>

                        <?php
                        $amountReceived = $order->getAmountReceived();
                        $currencyReceived = $order->getCurrencyReceived();
                        ?>

                        <?php if ($amountReceived !== 0 && !is_null($currencyReceived)): ?>
                            <span class="item-value"><?= esc_html(number_format($amountReceived, 6, '.', ' ')) ?> <?= esc_html($currencyReceived->getTitle()) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="data-item">
                        <span class="item-title">На счет:</span>

                        <?php
                        $bankAccount = $order->getHalfHiddenBankAccount();
                        ?>

                        <?php if (!empty($bankAccount)): ?>
                            <span class="item-value"><?= esc_html($bankAccount) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="status-descr">
                    <h3>Что дальше</h3>
                    <ol>
                        <li>Обсуждаем тарифы, назначение платежа и прочие нюансы</li>
                        <li>Выставляем счет</li>
                        <li>Ждем захода денег</li>
                        <li>Выдаем средства в офисе в Москве</li>
                    </ol>
                </div>

                <?php if ($status != 'Отменена'): ?>
                    <a class="refresh-btn btn border-btn cancel-order-btn" data-order-id="<?= esc_attr($orderId) ?>">Отменить заявку</a>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<script>
    // Отправляет запрос на отмену заявки
    function requestCancel(orderId)
    {
        return fetch('<?= admin_url("admin-ajax.php") ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: new URLSearchParams({
                action: 'cancel_order_b2b',
                nonce: '<?= wp_create_nonce("cancel-b2b-order-nonce") ?>',
                orderId: orderId
            })
        }).then(response => response.json());
    }

    const cancelBtn = document.querySelector('.cancel-order-btn');

    if (cancelBtn) {
        cancelBtn.addEventListener('click', async function (e) {
            e.preventDefault();
            
            const orderId = this.getAttribute('data-order-id');

            const result = await requestCancel(orderId);

            const status = result.data.status;

            if (status != 1) {
                alert(result.data.mesage);
            }
            else {
                window.location.reload();
            }
        });
    }
</script>