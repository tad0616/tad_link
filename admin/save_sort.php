<?php
use Xmf\Request;
use XoopsModules\Tadtools\Utility;
/*-----------引入檔案區--------------*/
require dirname(dirname(dirname(__DIR__))) . '/include/cp_header.php';
//preload 尚未註冊自動載入時補上（已載入則略過）
require_once dirname(__DIR__) . '/preloads/autoloader.php';
xoops_loadLanguage('main', 'tadtools');
xoops_loadLanguage('main', 'tad_link');
// 關閉除錯訊息
header('HTTP/1.1 200 OK');
$xoopsLogger->activated = false;
//限 POST + token；不清除 token（拖曳排序會對每個節點各送一次）
if ('POST' !== Request::getMethod() || !$GLOBALS['xoopsSecurity']->check(false)) {
    //token 會隨 session 逾時，提示重新整理，否則畫面上的樹已移動卻沒存
    die(_MD_TADLINK_TOKEN_EXPIRED);
}
$cate_sn = Request::getInt('cate_sn', 0, 'POST');
$cate_sort = Request::getInt('sort', 0, 'POST');
if ($cate_sn <= 0) {
    die(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')');
}
$sql = 'UPDATE `' . $xoopsDB->prefix('tad_link_cate') . '` SET `cate_sort`=? WHERE `cate_sn`=?';
Utility::query($sql, 'ii', [$cate_sort, $cate_sn]) or die(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')');

echo _TAD_SORTED . "(" . date("Y-m-d H:i:s") . ")";
