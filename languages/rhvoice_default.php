<?php

/**
 * Default language file for RHVoice module
 *
 */
$dictionary = array(
    'ABOUT' => 'About',
    'SETTINGS' => 'Settings',
    'HELP' => 'Help',
    'VOICE' => 'Voice:',
    'USE_SPD' => 'Use Speech Dispatcher',
    'USE_CACHE' => 'Use caching',
    'RHVOICE_INSTALLATION' => 'RHVoice installation',
    'VOICE_ALEKSANDR' => 'Aleksandr Russian',
    'VOICE_ELENA' => 'Elena Russian',
    'VOICE_ANNA' => 'Anna Russian',
    'VOICE_CLB' => 'English women',
    'VOICE_SLT' => 'English men',
    'VOICE_NATALIA' => 'Natalia Ukrainian',
    'VOICE_ANATOL' => 'Anatol Ukrainian',
    'VOICE_MARIANNA' => 'Marianna Ukrainian',
    'VOICE_VOLODYMYR' => 'Volodymyr Ukrainian',
    'RHVOICE_RATE' => 'Speech rate, % (100 = normal):',
    'RHVOICE_CLOSE' => 'Close',
    'RHVOICE_ABOUT_MODULE' => 'RHVoice module.',
    'RHVOICE_DISCUSSION' => 'Module discussion',
    'RHVOICE_HERE' => 'here',
    'RHVOICE_OR' => 'or',
    'RHVOICE_ON_FORUM' => 'on the forum',
    'RHVOICE_HELP_INSTALL_DETAILS' => 'Read more about installation',
    'RHVOICE_HELP_DEPS' => 'First install the dependencies:',
    'RHVOICE_HELP_BUILD' => 'Then build RHVoice:',
    'RHVOICE_HELP_CHECK' => 'To check, run:',
    'RHVOICE_HELP_OR_ALT' => 'or like this:',
    'RHVOICE_USE_REST_API' => 'Use RESTAPI https://github.com/Aculeasis/rhvoice-rest',
    'RHVOICE_REST_API_IP' => 'Enter IP address of the device with RESTAPI and port:',
    'RHVOICE_LOG_PROCESSING' => 'Processing %s: %s',
);

foreach ($dictionary as $k => $v) {
    if (!defined('LANG_' . $k)) {
        define('LANG_' . $k, $v);
    }
}
?>
