<?php
use Xmf\Request;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_link\Tools;
/*-----------引入檔案區--------------*/
require dirname(dirname(dirname(__DIR__))) . '/include/cp_header.php';
//用到 Tools，preload 尚未註冊自動載入時補上（已載入則略過）
require_once dirname(__DIR__) . '/preloads/autoloader.php';
xoops_loadLanguage('main', 'tadtools');
//_MA_TREETABLE_* 定義在 tadtools 的 admin 語系
xoops_loadLanguage('admin', 'tadtools');
xoops_loadLanguage('main', 'tad_link');
// 關閉除錯訊息
header('HTTP/1.1 200 OK');
$xoopsLogger->activated = false;
//限 POST + token；不清除 token（同一頁會連續送出多次）
if ('POST' !== Request::getMethod() || !$GLOBALS['xoopsSecurity']->check(false)) {
    //token 會隨 session 逾時，提示重新整理，否則畫面上的樹已移動卻沒存
    die(_MD_TADLINK_TOKEN_EXPIRED);
}
$of_cate_sn = (int) str_replace('node-_', '', Request::getString('of_cate_sn', '', 'POST'));
$cate_sn = (int) str_replace('node-_', '', Request::getString('cate_sn', '', 'POST'));
if ($cate_sn <= 0 || $of_cate_sn == $cate_sn) {
    die(_MA_TREETABLE_MOVE_ERROR1 . '(' . date('Y-m-d H:i:s') . ')');
} elseif (Tools::is_sub_cate($cate_sn, $of_cate_sn)) {
    die(_MA_TREETABLE_MOVE_ERROR2 . '(' . date('Y-m-d H:i:s') . ')');
}

$sql = 'UPDATE `' . $xoopsDB->prefix('tad_link_cate') . '` SET `of_cate_sn`=? WHERE `cate_sn`=?';
Utility::query($sql, 'ii', [$of_cate_sn, $cate_sn]) or die('Reset Fail! (' . date('Y-m-d H:i:s') . ')');

echo _MA_TREETABLE_MOVE_OK . ' (' . date('Y-m-d H:i:s') . ')';
