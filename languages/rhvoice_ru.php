<?php

/**
 * Russian language file for RHVoice module
 *
 */
$dictionary = array(
    'ABOUT' => 'О модуле',
    'SETTINGS' => 'Настройки',
    'HELP' => 'Помощь',
    'VOICE' => 'Голос:',
    'USE_SPD' => 'Использовать Speech Dispatcher',
    'USE_CACHE' => 'Использовать кэширование',
    'RHVOICE_INSTALLATION' => 'Установка RHVoice',
    'VOICE_ALEKSANDR' => 'Александр',
    'VOICE_ELENA' => 'Елена',
    'VOICE_ANNA' => 'Анна',
    'VOICE_CLB' => 'Женский английский',
    'VOICE_SLT' => 'Мужской английский',
    'VOICE_NATALIA' => 'Наталия (украинский)',
    'VOICE_ANATOL' => 'Анатоль (украинский)',
    'VOICE_MARIANNA' => 'Марьяна (украинский)',
    'VOICE_VOLODYMYR' => 'Владимир (украинский)',
    'RHVOICE_RATE' => 'Скорость речи, % (100 = обычная):',
    'RHVOICE_CLOSE' => 'Закрыть',
    'RHVOICE_ABOUT_MODULE' => 'Модуль RHVoice.',
    'RHVOICE_DISCUSSION' => 'Обсуждение модуля',
    'RHVOICE_HERE' => 'здесь',
    'RHVOICE_OR' => 'или',
    'RHVOICE_ON_FORUM' => 'на форуме',
    'RHVOICE_HELP_INSTALL_DETAILS' => 'Подробнее про установку можно почитать',
    'RHVOICE_HELP_DEPS' => 'Сначала устанавливаем зависимости:',
    'RHVOICE_HELP_BUILD' => 'Затем собираем RHVoice:',
    'RHVOICE_HELP_CHECK' => 'Проверить можно так:',
    'RHVOICE_HELP_OR_ALT' => 'или так:',
    'RHVOICE_USE_REST_API' => 'Использовать RESTAPI https://github.com/Aculeasis/rhvoice-rest',
    'RHVOICE_REST_API_IP' => 'Введите IP-адрес устройства с RESTAPI и портом:',
    'RHVOICE_LOG_PROCESSING' => 'Обработка %s: %s',
);

foreach ($dictionary as $k => $v) {
    if (!defined('LANG_' . $k)) {
        define('LANG_' . $k, $v);
    }
}
?>
