<?php

/**
 * Ukrainian language file for RHVoice module
 *
 */
$dictionary = array(
    'ABOUT' => 'Про модуль',
    'SETTINGS' => 'Налаштування',
    'HELP' => 'Допомога',
    'VOICE' => 'Голос:',
    'USE_SPD' => 'Використовувати Speech Dispatcher',
    'USE_CACHE' => 'Використовувати кешування',
    'RHVOICE_INSTALLATION' => 'Встановлення RHVoice',
    'VOICE_ALEKSANDR' => 'Олександр (російська)',
    'VOICE_ELENA' => 'Олена (російська)',
    'VOICE_ANNA' => 'Анна (російська)',
    'VOICE_CLB' => 'Англійська жіноча',
    'VOICE_SLT' => 'Англійська чоловіча',
    'VOICE_NATALIA' => 'Наталія (українська)',
    'VOICE_ANATOL' => 'Анатоль (українська)',
    'VOICE_MARIANNA' => 'Мар’яна (українська)',
    'VOICE_VOLODYMYR' => 'Володимир (українська)',
    'RHVOICE_RATE' => 'Швидкість мовлення, % (100 = звичайна):',
    'RHVOICE_CLOSE' => 'Закрити',
    'RHVOICE_ABOUT_MODULE' => 'Модуль RHVoice.',
    'RHVOICE_DISCUSSION' => 'Обговорення модуля',
    'RHVOICE_HERE' => 'тут',
    'RHVOICE_OR' => 'або',
    'RHVOICE_ON_FORUM' => 'на форумі',
    'RHVOICE_HELP_INSTALL_DETAILS' => 'Детальніше про встановлення можна прочитати',
    'RHVOICE_HELP_DEPS' => 'Спочатку встановлюємо залежності:',
    'RHVOICE_HELP_BUILD' => 'Потім збираємо RHVoice:',
    'RHVOICE_HELP_CHECK' => 'Перевірити можна так:',
    'RHVOICE_HELP_OR_ALT' => 'або так:',
    'RHVOICE_USE_REST_API' => 'Використовувати RESTAPI https://github.com/Aculeasis/rhvoice-rest',
    'RHVOICE_REST_API_IP' => 'Введіть IP-адресу пристрою з RESTAPI і портом:',
    'RHVOICE_LOG_PROCESSING' => 'Обробка %s: %s',
);

foreach ($dictionary as $k => $v) {
    if (!defined('LANG_' . $k)) {
        define('LANG_' . $k, $v);
    }
}
?>