<?php
if (!isset($allStatuses)) {
    return;
}

if (!isset($defaultStatus)) {
    return;
}

if (!isset($fieldName)) {
    return;
}
?>

<select name="<?= esc_attr($fieldName) ?>" id="<?= esc_attr($fieldName) ?>">
    <?php if (is_array($allStatuses) && !empty($allStatuses)): ?>
        <?php foreach ($allStatuses as $status): ?>
            <option value="<?= esc_attr($status) ?>" <?= selected($status, $defaultStatus) ?>>
                <?= esc_html($status) ?>
            </option>
        <?php endforeach; ?>
    <?php endif; ?>
</select>