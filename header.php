<?php
require_once dirname(dirname(__DIR__)) . '/mainfile.php';
//模組類別的自動載入原由 preload 註冊；模組更新後第一次請求 preload 可能尚未載入，這裡補上（已載入則略過）
require_once __DIR__ . '/preloads/autoloader.php';
require_once __DIR__ . '/function.php';
require_once __DIR__ . '/interface.php';
