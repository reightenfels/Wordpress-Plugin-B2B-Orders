<?php
if (!function_exists('settings_fields')) {
    return;
}

if (!function_exists('do_settings_sections')) {
    return;
}

if (!function_exists('submit_button')) {
    return;
}

if (!isset($title)) {
    return;
}

if (!isset($settingsGroup)) {
    return;
}

if (!isset($settingsSection)) {
    return;
}
?>

<div class="wrap">
    <h1><?= esc_html($title) ?></h1>
    <form action="options.php" method="post">
        <?php
        settings_fields($settingsGroup);
        do_settings_sections($settingsSection);
        submit_button('Сохранить настройки');
        ?>
    </form>
</div>