<?php
use Xmf\Request;
use XoopsModules\Tadtools\Utility;
require_once __DIR__ . '/header.php';
// 關閉除錯訊息
header('HTTP/1.1 200 OK');
$xoopsLogger->activated = false;
//排序僅限管理員（批次模式才有拖曳排序）；驗 token 但不清除（同一頁可多次拖曳）
if (!$tad_link_adm || 'POST' !== $_SERVER['REQUEST_METHOD']) {
    die(_TAD_PERMISSION_DENIED);
}
if (!$GLOBALS['xoopsSecurity']->check(false)) {
    die(_MD_TADLINK_TOKEN_EXPIRED);
}
$updateRecordsArray = Request::getVar('tr', [], null, 'array', 4);

$sort = 1;
foreach ($updateRecordsArray as $link_sn) {
    $link_sn = (int) $link_sn;
    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_link') . '` SET `link_sort`=? WHERE `link_sn`=?';
    Utility::query($sql, 'ii', [$sort, $link_sn]) or die(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')');

    $sort++;
}

echo _TAD_SORTED . "(" . date("Y-m-d H:i:s") . ")";
