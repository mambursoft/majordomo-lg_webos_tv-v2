<?php
$dictionary=array(
'LG_WEBOS_TV_ENDPOINT'=>'Адреса API',
'LG_WEBOS_TV_METHOD'=>'HTTP-метод',
'LG_WEBOS_TV_TOKEN'=>'Токен доступу',
'LG_WEBOS_TV_REGION'=>'Регіон / маршрут',
'LG_WEBOS_TV_TRACKING'=>'Номер відправлення',
'LG_WEBOS_TV_PAYLOAD'=>'Шаблон POST-запиту',
'LG_WEBOS_TV_HINT'=>'Локальний модуль. Дані не надсилаються, доки сценарій не викличе api().',
'LG_WEBOS_TV_LAST'=>'Останній результат'
);
foreach($dictionary as $k=>$v){if(!defined('LANG_'.$k))define('LANG_'.$k,$v);}