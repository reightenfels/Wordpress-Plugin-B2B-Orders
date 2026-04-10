<main class="main-wrapper">
    <section class="order-main">
        <div class="container">
            <h1 class="page-title">Оставить заявку</h1>
            <div class="order-main__content">
                <form action="" class="b2b-form" id="b2b-form">
                    <input type="hidden" name="nonce" value="<?= wp_create_nonce('create-b2b-order-nonce') ?>">
                    <div class="form-step">
                        <h3 class="step-title">Данные компании</h3>

                        <?php
                        $countriesList = \CrazyB2BOrders\PluginBuilder\Settings\SettingsRegistry::getCountriesArr();
                        ?>

                        <?php if (is_array($countriesList) && !empty($countriesList)): ?>
                            <div class="input-group">
                                <select name="country">                                
                                    <?php foreach ($countriesList as $country): ?>
                                        <option value="<?= esc_attr($country) ?>"><?= esc_html($country) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <label>Страна</label>
                            </div>
                        <?php endif; ?>

                        <div class="input-group">
                            <input type="text" class="input-style" name="companyName" required>
                            <label>Название компании</label>
                        </div>
                        <div class="input-row" data-column="2">
                            <div class="input-group">
                                <input type="number" class="input-style" name="uniqueCompanyNumber" required>
                                <label>Уникальный номер компании</label>
                            </div>
                            <div class="input-group">
                                <input type="text" class="input-style" name="activityType" required>
                                <label>Тип деятельности</label>
                            </div>
                        </div>
                        <div class="input-group">
                            <input type="text" class="input-style" name="paymentPurpose" required>
                            <label>Назначение платежа</label>
                        </div>
                        <div class="input-group">
                            <input type="text" class="input-style" name="senderBank" required>
                            <label>Банк, с которого будет осуществляться перевод</label>
                        </div>
                        <div class="input-row" data-column="3">
                            <div class="input-group">
                                <input type="tel" class="input-style" name="phone" required>
                                <label>Телефон</label>
                            </div>
                            <div class="input-group">
                                <input type="text" class="input-style" name="telegram" required>
                                <label>Telegram</label>
                            </div>
                            <div class="input-group">
                                <input type="email" class="input-style" name="email" required>
                                <label>E-mail</label>
                            </div>
                        </div>
                        <div class="input-group file-group">
                            <label>
                                <input type="file" name="attachment" class="file-input js-file-input">
                                <span class="label">Прикрепить файл</span>
                            </label>
                        </div>
                        <div class="input-group submit-group">
                            <div class="left-side">
                                <button type="submit" class="submit-btn btn primary-btn arrow-btn">Отправить заявку</button>
                            </div>
                            <div class="right-side">
                                <div class="input-group check-group">
                                    <label>
                                        <input type="checkbox" name="rules">
                                        <span class="label">Я прочитал и согласен с <a href="#" target="_blank">условиями обмена</a> и с правилами <a href="#" target="_blank">AML проверки</a></span>
                                    </label>
                                </div>
                                <div class="input-group check-group">
                                    <label>
                                        <input type="checkbox" name="remember">
                                        <span class="label">Не запоминать введенные данные</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <script>
        // Отправка данных формы на сервер
        document.querySelector('#b2b-form').addEventListener('submit', function (e) {
            e.preventDefault();

            if (!this.checkValidity()) {
                this.reportValidity();
                return;
            }

            const formData = new FormData(this);
            formData.append('action', 'create_order_b2b');

            fetch("<?= admin_url("admin-ajax.php") ?>", {
                method: 'POST',
                body: formData
            }).then(data => data.json())
            .then(response => {
                const status = response.data.status;
                
                if (status !== undefined && status == 1) {
                    alert('Заявка успешно создана');
                }
                else {
                    alert(status.data.message);
                }
            });
        });
    </script>
</main>