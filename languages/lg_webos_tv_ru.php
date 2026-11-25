<?php
$dictionary=array(
'LG_WEBOS_TV_ENDPOINT'=>'Адрес API',
'LG_WEBOS_TV_METHOD'=>'HTTP-метод',
'LG_WEBOS_TV_TOKEN'=>'Токен доступа',
'LG_WEBOS_TV_REGION'=>'Регион / маршрут',
'LG_WEBOS_TV_TRACKING'=>'Номер отправления',
'LG_WEBOS_TV_PAYLOAD'=>'Шаблон POST-запроса',
'LG_WEBOS_TV_HINT'=>'Локальный модуль. Данные не отправляются, пока сценарий не вызовет api().',
'LG_WEBOS_TV_LAST'=>'Последний результат'
);
foreach($dictionary as $k=>$v){if(!defined('LANG_'.$k))define('LANG_'.$k,$v);}