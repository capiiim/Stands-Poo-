<?php
return [
 'name'=>env('APP_NAME','FILEY'), 'env'=>env('APP_ENV','local'), 'debug'=>(bool) env('APP_DEBUG',false),
 'url'=>env('APP_URL','http://127.0.0.1:8000'), 'timezone'=>'America/Merida', 'locale'=>'es', 'fallback_locale'=>'en',
 'faker_locale'=>'en_US', 'cipher'=>'AES-256-CBC', 'key'=>env('APP_KEY'), 'previous_keys'=>[],
 'maintenance'=>['driver'=>'file','store'=>'database'],
];
