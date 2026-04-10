<?php
if (!isset($postId)) {
    return;
}

wp_nonce_field('settings_b2b_meta_nonce', 'settings_b2b_meta_nonce_field');
?>

<?php
$status = get_post_meta($postId, '_status', true);
?>
<p>
    <label for="status">Статус:</label><br>
    <select name="status" id="status">
        <?php
        $statusesList = \CrazyB2BOrders\PluginBuilder\Settings\SettingsRegistry::getStatusesArr();
        ?>
        <?php if (is_array($statusesList) && !empty($statusesList)): ?>
            <?php foreach ($statusesList as $currStatus): ?>
                <option 
                    value="<?= esc_attr($currStatus) ?>"
                    <?php selected($currStatus, $status) ?>
                >
                    <?= esc_html($currStatus) ?>
                </option>
            <?php endforeach; ?>
        <?php endif; ?>
    </select>
</p>

<?php
$amountGive = get_post_meta($postId, '_amountGive', true);
?>
<p>
    <label for="amount-give">Сумма отдачи:</label><br>
    <input type="number" name="amount-give" step="any" value="<?= esc_attr($amountGive) ?: '' ?>">
</p>

<?php
$currencyGiveId = get_post_meta($postId, '_currencyGiveId', true);
?>
<p>
    <label for="currencyGiveId">Валюта отдачи:</label><br>
    <select name="currencyGiveId" id="currencyGiveId">
        <?php
        $currenciesList = \CrazyB2BOrders\Facades\CurrencyFacade::findAll();
        ?>
        <?php if (!empty($currenciesList)): ?>
            <?php foreach ($currenciesList as $currCurrency): ?>
                <option 
                    value="<?= esc_attr($currCurrency->getId()) ?>"
                    <?php selected($currCurrency->getId(), $currencyGiveId) ?>
                >
                    <?= esc_html($currCurrency->getTitle()) ?>
                </option>
            <?php endforeach; ?>
        <?php endif; ?>
    </select>
</p>

<?php
$amountReceived = get_post_meta($postId, '_amountReceived', true);
?>
<p>
    <label for="amount-received">Сумма получения:</label><br>
    <input type="number" name="amount-received" step="any" value="<?= esc_attr($amountReceived) ?: '' ?>">
</p>

<?php
$currencyReceivedId = get_post_meta($postId, '_currencyReceivedId', true);
?>
<p>
    <label for="currencyReceivedId">Валюта получения:</label><br>
    <select name="currencyReceivedId" id="currencyReceivedId">
        <?php
        $currenciesList = \CrazyB2BOrders\Facades\CurrencyFacade::findAll();
        ?>
        <?php if (!empty($currenciesList)): ?>
            <?php foreach ($currenciesList as $currCurrency): ?>
                <option 
                    value="<?= esc_attr($currCurrency->getId()) ?>"
                    <?php selected($currCurrency->getId(), $currencyReceivedId) ?>
                >
                    <?= esc_html($currCurrency->getTitle()) ?>
                </option>
            <?php endforeach; ?>
        <?php endif; ?>
    </select>
</p>

<?php
$bankAccount = get_post_meta($postId, '_bankAccount', true);
?>
<p>
    <label for="bankAccount">Счет:</label><br>
    <input type="text" name="bankAccount" value="<?= esc_attr($bankAccount) ?: '' ?>">
</p>

<?php
$country = get_post_meta($postId, '_country', true);
?>
<p>
    <label for="country">Страна:</label><br>
    <select name="country" id="country">
        <?php
        $countriesList = \CrazyB2BOrders\PluginBuilder\Settings\SettingsRegistry::getCountriesArr();
        ?>
        <?php if (is_array($countriesList) && !empty($countriesList)): ?>
            <?php foreach ($countriesList as $currCountry): ?>
                <option 
                    value="<?= esc_attr($currCountry) ?>"
                    <?php selected($currCountry, $country) ?>
                >
                    <?= esc_html($currCountry) ?>
                </option>
            <?php endforeach; ?>
        <?php endif; ?>
    </select>
</p>

<?php
$companyName = get_post_meta($postId, '_companyName', true);
?>
<p>
    <label for="company-name">Название компании:</label><br>
    <input type="text" name="company-name" value="<?= esc_attr($companyName) ?: '' ?>">
</p>

<?php
$uniqueCompanyNumber = get_post_meta($postId, '_uniqueCompanyNumber', true);
?>
<p>
    <label for="unique-company-number">Уникальный номер компании:</label><br>
    <input type="number" name="unique-company-number" value="<?= esc_attr($uniqueCompanyNumber) ?: '' ?>">
</p>

<?php
$activityType = get_post_meta($postId, '_activityType', true);
?>
<p>
    <label for="activity-type">Тип деятельности:</label><br>
    <input type="text" name="activity-type" value="<?= esc_attr($activityType) ?: '' ?>">
</p>

<?php
$paymentPurpose = get_post_meta($postId, '_paymentPurpose', true);
?>
<p>
    <label for="payment-purpose">Назначение платежа:</label><br>
    <input type="text" name="payment-purpose" value="<?= esc_attr($paymentPurpose) ?: '' ?>">
</p>

<?php
$senderBank = get_post_meta($postId, '_senderBank', true);
?>
<p>
    <label for="sender-bank">Банк отправителя:</label><br>
    <input type="text" name="sender-bank" value="<?= esc_attr($senderBank) ?: '' ?>">
</p>

<?php
$phone = get_post_meta($postId, '_phone', true);
?>
<p>
    <label for="phone">Телефон:</label><br>
    <input type="tel" name="phone" value="<?= esc_attr($phone) ?: '' ?>">
</p>

<?php
$telegram = get_post_meta($postId, '_telegram', true);
?>
<p>
    <label for="telegram">Телеграм:</label><br>
    <input type="text" name="telegram" value="<?= esc_attr($telegram) ?>">
</p>

<?php
$email = get_post_meta($postId, '_email', true);
?>
<p>
    <label for="email">Email:</label><br>
    <input type="email" name="email" value="<?= esc_attr($email) ?>">
</p>

<p>Вложение:</p>
<?php
$attachmentId = get_post_meta($postId, '_attachmentId', true);

if (!empty($attachmentId)) {
    $attachmentUrl = wp_get_attachment_url($attachmentId);
    $attachmentTitle = get_the_title($attachmentId);

    if ($attachmentUrl !== false) {
        ?>
        <a href="<?= $attachmentUrl ?>"><?= $attachmentTitle ?></a>
        <br><br>
        <?php
    }
}
?>
<input type="file" name="attachment">