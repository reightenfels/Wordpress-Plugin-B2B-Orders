<?php
if (!isset($countriesValue)) {
    return;
}

if (!isset($fieldName)) {
    return;
}
?>
<textarea name="<?= esc_attr($fieldName) ?>" rows="10" cols="30"><?= esc_html($countriesValue) ?></textarea>