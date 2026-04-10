<?php
namespace CrazyB2BOrders\PluginBuilder\MetaBox;

class MetaBox
{
    /**
     * Создает и отображает метабоксы
     * 
     * @return void
     */
    public static function create(): void
    {
        self::registerMetabox();
        self::savingHandler();
    }

    /**
     * Создает метабоксы
     * 
     * @return void
     */
    public static function registerMetabox(): void
    {
        add_action('add_meta_boxes', function () {
            add_meta_box(
                'settings_b2b_meta_box',
                'Мета поля',
                [self::class, 'renderMetaboxHtml'],
                'order_b2b',
                'normal',
                'high'
            );
        });

        add_action('post_edit_form_tag', function () {
            $screen = get_current_screen();
            if ($screen && $screen->post_type === 'order_b2b') {
                echo ' enctype="multipart/form-data"';
            }
        });
    }

    /**
     * Отрисовывает HTML метабоксов
     * 
     * @param WP_Post $post
     * @return void
     */
    public static function renderMetaboxHtml(\WP_Post $post): void
    {
        \CrazyB2BOrders\Services\Render\RenderService::render('metabox/admin-metabox', [
            'postId' => $post->ID
        ]);
    }

    /**
     * Обрабатывает сохранение метаполей
     * 
     * @return void
     */
    public static function savingHandler(): void
    {
        add_action('save_post', function ($post_id) {
            if (get_post_type($post_id) == 'order_b2b') {
                if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
                    return;
                }

                if (!current_user_can('edit_post', $post_id)) {
                    return;
                }

                if (!isset($_POST['settings_b2b_meta_nonce_field']) || !wp_verify_nonce($_POST['settings_b2b_meta_nonce_field'], 'settings_b2b_meta_nonce')) {
                    return;
                }

                if (isset($_POST['country'])) {
                    $country = sanitize_text_field($_POST['country']);
                    update_post_meta($post_id, '_country', $country);
                }

                if (isset($_POST['company-name'])) {
                    $companyName = sanitize_text_field($_POST['company-name']);
                    update_post_meta($post_id, '_companyName', $companyName);
                }

                if (isset($_POST['unique-company-number'])) {
                    $uniqueCompanyNumber = intval($_POST['unique-company-number']);
                    update_post_meta($post_id, '_uniqueCompanyNumber', $uniqueCompanyNumber);
                }

                if (isset($_POST['activity-type'])) {
                    $activityType = sanitize_text_field($_POST['activity-type']);
                    update_post_meta($post_id, '_activityType', $activityType);
                }

                if (isset($_POST['payment-purpose'])) {
                    $paymentPurpose = sanitize_text_field($_POST['payment-purpose']);
                    update_post_meta($post_id, '_paymentPurpose', $paymentPurpose);
                }

                if (isset($_POST['sender-bank'])) {
                    $senderBank = sanitize_text_field($_POST['sender-bank']);
                    update_post_meta($post_id, '_senderBank', $senderBank);
                }

                if (isset($_POST['phone'])) {
                    $phone = $_POST['phone'];
                    $sanitizedPhone = preg_replace('/[^\d+]/', '', $phone);
                    update_post_meta($post_id, '_phone', $sanitizedPhone);
                }

                if (isset($_POST['telegram'])) {
                    $telegram = sanitize_text_field($_POST['telegram']);
                    update_post_meta($post_id, '_telegram', $telegram);
                }

                if (isset($_POST['email'])) {
                    $email = sanitize_text_field($_POST['email']);
                    update_post_meta($post_id, '_email', $email);
                }

                if (isset($_FILES) && isset($_FILES['attachment'])) {
                    $uploadId = media_handle_sideload($_FILES['attachment']);

                    if (!is_wp_error($uploadId)) {
                        $oldAttachmentId = get_post_meta($post_id, '_attachmentId', true);

                        if (!empty($oldAttachmentId) && $oldAttachmentId != $attachmentId) {
                            wp_delete_attachment($oldAttachmentId, true);
                        }

                        update_post_meta($post_id, '_attachmentId', $uploadId);
                    }
                }

                if (isset($_POST['status'])) {
                    $oldStatus = get_post_meta($post_id, '_status', true);
                    update_post_meta($post_id, '_status', $_POST['status']);

                    if ($oldStatus != $_POST['status']) {
                        update_post_meta($post_id, '_statusChangedDatetime', current_time('d.m.Y, H:i'));
                    }
                }

                if (isset($_POST['amount-give'])) {
                    $amountGive = $_POST['amount-give'];
                    update_post_meta($post_id, '_amountGive', $amountGive);
                }

                if (isset($_POST['currencyGiveId'])) {
                    $currencyGiveId = $_POST['currencyGiveId'];
                    update_post_meta($post_id, '_currencyGiveId', $currencyGiveId);
                }

                if (isset($_POST['amount-received'])) {
                    $amountReceived = $_POST['amount-received'];
                    update_post_meta($post_id, '_amountReceived', $amountReceived);
                }

                if (isset($_POST['currencyReceivedId'])) {
                    $currencyReceivedId = $_POST['currencyReceivedId'];
                    update_post_meta($post_id, '_currencyReceivedId', $currencyReceivedId);
                }

                if (isset($_POST['bankAccount'])) {
                    $bankAccount = $_POST['bankAccount'];
                    update_post_meta($post_id, '_bankAccount', $bankAccount);
                }
            }
        });
    }
}
?>