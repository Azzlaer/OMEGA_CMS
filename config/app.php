<?php
use Omega\Core\Env;
return [
 'name'=>Env::get('APP_NAME','SkynetMU'),
 'server_version'=>Env::get('MU_SERVER_VERSION','0.97k'),
 'exp_rate'=>Env::get('MU_EXP_RATE',''),
 'drop_rate'=>Env::get('MU_DROP_RATE',''),
 'env'=>Env::get('APP_ENV','production'),
 'debug'=>Env::bool('APP_DEBUG',false),
 'game_driver'=>Env::get('GAME_DRIVER','muemu097k_kayito'),
];
