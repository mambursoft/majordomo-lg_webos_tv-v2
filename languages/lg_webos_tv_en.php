<?php
$dictionary=array(
'LG_WEBOS_TV_ENDPOINT'=>'API endpoint',
'LG_WEBOS_TV_METHOD'=>'HTTP method',
'LG_WEBOS_TV_TOKEN'=>'Access token',
'LG_WEBOS_TV_REGION'=>'Region / route',
'LG_WEBOS_TV_TRACKING'=>'Tracking number',
'LG_WEBOS_TV_PAYLOAD'=>'POST payload template',
'LG_WEBOS_TV_HINT'=>'Local-first module. No data leaves the system until api() is called.',
'LG_WEBOS_TV_LAST'=>'Last result'
);
foreach($dictionary as $k=>$v){if(!defined('LANG_'.$k))define('LANG_'.$k,$v);}