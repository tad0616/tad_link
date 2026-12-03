<?php
use Xmf\Request;
use XoopsModules\Tadtools\CategoryHelper;
use XoopsModules\Tadtools\FancyBox;
use XoopsModules\Tadtools\FormValidator;
use XoopsModules\Tadtools\SweetAlert2;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tadtools\Ztree;
use XoopsModules\Tad_link\Tools;
/*-----------引入檔案區--------------*/
require __DIR__ . '/header.php';
$xoopsOption['template_main'] = 'tad_link_index.tpl';
require_once XOOPS_ROOT_PATH . '/header.php';

$now_uid = $xoopsUser ? $xoopsUser->uid() : 0;

/*-----------執行動作判斷區----------*/
$op      = Request::getString('op');
$mode    = 'batch' === Request::getString('mode') ? 'batch' : ''; //只收 batch，避免反射到表單屬性
$all_sn  = Request::getString('all_sn');
$cate_sn = Request::getInt('cate_sn');
$link_sn = Request::getInt('link_sn');

//寫入型動作一律限 POST 並驗證 token
if (in_array($op, ['insert_tad_link', 'update_tad_link', 'get_pic', 'delete_tad_link', 'delete_all_link'], true)) {
    if ('POST' !== Request::getMethod()) {
        redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
    }
    Utility::xoops_security_check();
}

switch ($op) {
    //新增資料
    case 'insert_tad_link':
        //轉到連結實際所屬分類（管理員可能同時新增了分類）
        $cate_sn = insert_tad_link();
        header("location: {$_SERVER['PHP_SELF']}?mode=$mode&cate_sn=$cate_sn");
        exit;

    //更新資料
    case 'update_tad_link':
        $cate_sn = update_tad_link($link_sn);
        header("location: {$_SERVER['PHP_SELF']}?mode=$mode&cate_sn=$cate_sn");
        exit;

    //重新抓圖
    case 'get_pic':
        if (Tools::can_edit_link($link_sn)) {
            get_pic($link_sn, true);
        }
        header("location: {$_SERVER['PHP_SELF']}");
        exit;

    //刪除資料
    case 'delete_tad_link':
        delete_tad_link($link_sn);
        header("location: {$_SERVER['PHP_SELF']}?mode=$mode&cate_sn=$cate_sn");
        exit;

    //批次刪除資料
    case 'delete_all_link':
        delete_all_link($all_sn);
        header("location: {$_SERVER['PHP_SELF']}?mode=$mode&cate_sn=$cate_sn");
        exit;

    case 'go':
        go_url($link_sn);
        exit;

    case 'tad_link_form':
        tad_link_form($link_sn, $mode);
        break;

    //預設動作
    default:
        if (empty($link_sn)) {
            list_tad_link($cate_sn, $mode);
            $op = 'list_tad_link';
        } else {
            show_one_tad_link($link_sn);
            $op = 'show_one_tad_link';
        }
        break;
}

/*-----------秀出結果區--------------*/
$xoTheme->addStylesheet('modules/tad_link/css/module.css');
$xoopsTpl->assign('toolbar', Utility::toolbar_bootstrap($interface_menu, false, $interface_icon));
$xoopsTpl->assign('now_uid', $now_uid);
$xoopsTpl->assign('now_op', $op);
$xoopsTpl->assign('tad_link_adm', $tad_link_adm);
require_once XOOPS_ROOT_PATH . '/footer.php';

/*-----------function區--------------*/

//列出所有tad_link資料
function list_tad_link($show_cate_sn = '', $mode = '')
{
    global $xoopsDB, $xoopsModuleConfig, $xoopsTpl, $tad_link_adm, $now_uid, $xoTheme;
    //列表下方有快速新增表單，下架日欄位要用
    $xoTheme->addScript('modules/tadtools/My97DatePicker/WdatePicker.js');

    //判斷某人在哪些類別中有發表(post)的權利
    $post_cate_arr = Utility::get_gperm_cate_arr('tad_link_post', 'tad_link');
    $xoopsTpl->assign('post_cate_arr', $post_cate_arr);
    // die(var_export($post_cate_arr));
    //批次模式會列出已過期連結，僅限管理員
    if (!$tad_link_adm) {
        $mode = '';
    }
    $show_num = empty($xoopsModuleConfig['show_num']) ? 10 : $xoopsModuleConfig['show_num'];
    $cate     = get_tad_link_cate_all();

    $and_cate = empty($show_cate_sn) ? 'order by post_date desc' : "and cate_sn='$show_cate_sn' order by link_sort";

    //今天日期
    $today = date('Y-m-d');
    $now   = time();

    $and_unable = ('batch' === $mode) ? '' : "and (unable_date='0000-00-00' or unable_date >='$today')";
    $sql        = 'select * from ' . $xoopsDB->prefix('tad_link') . " where enable='1' $and_unable  $and_cate";
    $bar        = '';
    if ('batch' !== $mode) {
        //Utility::getPageBar($原sql語法, 每頁顯示幾筆資料, 最多顯示幾個頁數選項);
        $PageBar = Utility::getPageBar($sql, $show_num, 10);
        $bar     = $PageBar['bar'];
        $sql     = $PageBar['sql'];
        $total   = $PageBar['total'];
    }

    $result = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $all_content = [];
    $i           = 0;
    $myts        = MyTextSanitizer::getInstance();
    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        foreach ($all as $k => $v) {
            $$k = $v;
        }
        //避免截掉半個中文字
        //換行交給下面 displayTarea 的 br 參數處理，這裡不再 nl2br（否則 <br /> 會被跳脫成文字）
        $link_desc = xoops_substr(strip_tags($link_desc), 0, 180);

        $thumb = get_show_pic($link_sn, 'thumb', $link_url);
        $pic   = get_show_pic($link_sn, 'big', $link_url);

        $unable_time = strtotime($unable_date);
        $overdue     = ($now > $unable_time and '0000-00-00' != $unable_date) ? true : false;

        $link_url   = $myts->htmlSpecialChars(Tools::safe_url($link_url));
        $link_title = $myts->htmlSpecialChars($link_title);
        $link_desc  = $myts->displayTarea($link_desc, 0, 0, 0, 0, 1);

        $all_content[$i]['link_sn']      = $link_sn;
        $all_content[$i]['pic']          = $pic;
        $all_content[$i]['thumb']        = $thumb;
        $all_content[$i]['cate_sn']      = $cate_sn;
        $all_content[$i]['cate_title']   = empty($cate_sn) ? '' : $myts->htmlSpecialChars($cate[$cate_sn]['cate_title'] ?? '');
        $all_content[$i]['link_title']   = $link_title;
        $all_content[$i]['link_url']     = $link_url;
        $all_content[$i]['link_desc']    = $link_desc;
        $all_content[$i]['link_counter'] = $link_counter;
        $all_content[$i]['overdue']      = $overdue;
        $all_content[$i]['uid']          = $uid;
        $i++;
    }

    $FormValidator = new FormValidator('#myForm', true);
    $FormValidator->render();

    $xoopsTpl->assign('get_tad_link_cate_options', get_tad_link_cate_options('', 'show', $show_cate_sn));
    $xoopsTpl->assign('all_content', $all_content);
    $xoopsTpl->assign('bar', $bar);

    $xoopsTpl->assign('next_op', 'insert_tad_link');
    $xoopsTpl->assign('pic', 'images/pic_thumb.png');
    $xoopsTpl->assign('show_cate_sn', $show_cate_sn);
    $xoopsTpl->assign('mode', $mode);

    $categoryHelper = new CategoryHelper('tad_link_cate', 'cate_sn', 'of_cate_sn', 'cate_title');
    //cate_sn=0 時 getCategory 會對 false 寫入而觸發 Deprecated
    $show_cate      = $show_cate_sn ? $categoryHelper->getCategory($show_cate_sn, 'tad_link') : [];
    $show_cate['cate_title'] = $myts->htmlSpecialChars($show_cate['cate_title'] ?? '');
    $xoopsTpl->assign('cate', $show_cate);
    // $xoopsTpl->assign('cate', get_tad_link_cate($show_cate_sn));

    $xoopsTpl->assign('count', ++$i);

    $FancyBox = new FancyBox('.fancybox');
    $FancyBox->set_type('image');
    $FancyBox->render();
    $path     = $categoryHelper->getCategoryPath($show_cate_sn, 'tad_link');
    $path_arr = array_keys($path);
    $sql      = 'SELECT `cate_sn`, `of_cate_sn`, `cate_title` FROM `' . $xoopsDB->prefix('tad_link_cate') . '` ORDER BY `cate_sort`';
    $result   = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $count  = Tools::tad_link_cate_count();
    $data[] = "{ id:0, pId:0, name:'" . _MD_TADLINK_CATE_ROOT . "', url:'index.php', target:'_self', open:true}";
    while (list($cate_sn, $of_cate_sn, $cate_title) = $xoopsDB->fetchRow($result)) {
        $font_style      = $show_cate_sn == $cate_sn ? ", font:{'background-color':'yellow', 'color':'black'}" : '';
        $open            = in_array($cate_sn, $path_arr) ? 'true' : 'false';
        $display_counter = empty($count[$cate_sn]) ? '' : " ({$count[$cate_sn]})";
        $data[]          = "{ id:{$cate_sn}, pId:{$of_cate_sn}, name:" . json_encode($cate_title . $display_counter, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) . ", url:'index.php?cate_sn={$cate_sn}', target:'_self', open:{$open} {$font_style}}";
    }
    $json = implode(',', $data);

    $Ztree      = new Ztree('link_tree', $json, '', '', 'of_cate_sn', 'cate_sn');
    $ztree_code = $Ztree->render();
    $xoopsTpl->assign('ztree_code', $ztree_code);

    //登入者都可能是某些連結的發布者（即使之後被拿掉發布權限），刪除鈕要有對應的 JS
    if ($tad_link_adm or $now_uid) {
        $token       = $GLOBALS['xoopsSecurity']->createToken();
        $SweetAlert2 = new SweetAlert2();
        $SweetAlert2->setVar('method', 'post');
        $SweetAlert2->render('delete_tad_link_func', "index.php?op=delete_tad_link&mode={$mode}&cate_sn={$show_cate_sn}&XOOPS_TOKEN_REQUEST={$token}&link_sn=", 'link_sn');
    }
    if ($tad_link_adm or $post_cate_arr) {
        Utility::token_form();
        //批次模式拖曳排序用
        $xoopsTpl->assign('sort_token', $GLOBALS['xoopsSecurity']->createToken());
    }
}

//以流水號秀出某筆tad_link資料內容
function show_one_tad_link($link_sn = '')
{
    global $xoopsModuleConfig, $xoopsTpl, $now_uid, $tad_link_adm;
    $push_url = '';
    $push_url = Utility::push_url($xoopsModuleConfig['use_social_tools']);

    $width = empty($xoopsModuleConfig['pic_width']) ? 400 : $xoopsModuleConfig['pic_width'];

    $all = get_tad_link($link_sn);
    if (empty($all)) {
        redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
    }
    if (!Tools::link_available($all)) {
        redirect_header('index.php', 3, _MD_TADLINK_LINK_UNAVAILABLE);
    }
    foreach ($all as $k => $v) {
        $$k = $v;
    }
    $cate       = get_tad_link_cate_all();
    $cate_title = $cate[$cate_sn]['cate_title'] ?? '';

    $myts       = MyTextSanitizer::getInstance();
    $link_url   = $myts->htmlSpecialChars(Tools::safe_url($link_url));
    $link_title = $myts->htmlSpecialChars($link_title);
    $cate_title = $myts->htmlSpecialChars($cate_title);
    $link_desc  = $myts->displayTarea($link_desc, 0, 0, 0, 0, 1);

    $pic = get_show_pic($link_sn, 'big');

    $xoopsTpl->assign('link_url', $link_url);
    $xoopsTpl->assign('link_title', $link_title);
    $xoopsTpl->assign('cate_title', $cate_title);
    $xoopsTpl->assign('pic', $pic);
    $xoopsTpl->assign('link_desc', $link_desc);
    $xoopsTpl->assign('link_sn', $link_sn);
    $xoopsTpl->assign('cate_sn', $cate_sn);
    $xoopsTpl->assign('uid', $uid);
    $xoopsTpl->assign('link_counter', $link_counter);
    $xoopsTpl->assign('push_url', $push_url);
    $xoopsTpl->assign('op', 'show_one_tad_link');

    if ($tad_link_adm or ($now_uid and $now_uid == $uid)) {
        $token       = $GLOBALS['xoopsSecurity']->createToken();
        $SweetAlert2 = new SweetAlert2();
        $SweetAlert2->setVar('method', 'post');
        $SweetAlert2->render('delete_tad_link_func', "index.php?op=delete_tad_link&XOOPS_TOKEN_REQUEST={$token}&link_sn=", 'link_sn');
    }
}

//新增資料到tad_link_cate中
function new_tad_link_cate($of_cate_sn = 0, $cate_title = '')
{
    global $xoopsDB, $tad_link_adm;

    if (!$tad_link_adm) {
        return;
    }
    $cate_sort = tad_link_cate_max_sort($of_cate_sn);

    $sql = 'INSERT INTO `' . $xoopsDB->prefix('tad_link_cate') . '` (`of_cate_sn`, `cate_title`, `cate_sort`) VALUES (?, ?, ?)';
    Utility::query($sql, 'isi', [$of_cate_sn, $cate_title, $cate_sort]) or Utility::web_error($sql, __FILE__, __LINE__);

    //取得最後新增資料的流水編號
    $cate_sn = $xoopsDB->getInsertId();

    return $cate_sn;
}

//新增資料到tad_link中
function insert_tad_link()
{
    global $xoopsDB, $xoopsUser, $tad_link_adm;
    $link_title  = Request::getString('link_title', '', 'POST');
    $link_url    = Tools::safe_url(Request::getString('link_url', '', 'POST'));
    //描述允許原始文字（輸出時再跳脫），getString 會剝除標籤，改用 getText
    $link_desc   = Request::getText('link_desc', '', 'POST');
    $new_cate    = Request::getString('new_cate', '', 'POST');
    $unable_date = Tools::safe_date(Request::getString('unable_date', '', 'POST'));
    $enable      = '0' === Request::getString('enable', '1', 'POST') ? '0' : '1';
    if ('' === $link_url) {
        redirect_header('index.php?op=tad_link_form', 3, _MD_TADLINK_URL_INVALID);
    }
    $cate_sn     = Request::getInt('cate_sn', 0, 'POST');

    //新分類只限管理員（new_tad_link_cate 對非管理員回 null，會把原選分類蓋掉）
    if ($tad_link_adm && !empty($new_cate)) {
        $cate_sn = new_tad_link_cate($cate_sn, $new_cate);
    }

    $post_cate_arr = Utility::get_gperm_cate_arr('tad_link_post', 'tad_link');
    if (!$tad_link_adm and !in_array($cate_sn, $post_cate_arr)) {
        redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
    }

    //取得使用者編號
    $uid = ($xoopsUser) ? $xoopsUser->uid() : '';

    $link_sort = tad_link_max_sort();

    $sql = 'INSERT INTO `' . $xoopsDB->prefix('tad_link') . '`
    (`cate_sn`, `link_title`, `link_url`, `link_desc`, `link_sort`, `link_counter`, `unable_date`, `uid`, `post_date`, `enable`)
    VALUES (?, ?, ?, ?, ?, 0, ?, ?, NOW(), ?)';
    Utility::query($sql, 'isssisis', [$cate_sn, $link_title, $link_url, $link_desc, $link_sort, $unable_date, $uid, $enable]) or Utility::web_error($sql, __FILE__, __LINE__);

    //取得最後新增資料的流水編號
    $link_sn = $xoopsDB->getInsertId();

    get_pic($link_sn, true);

    return $cate_sn;
}

//自動取得tad_link的最新排序
function tad_link_max_sort()
{
    global $xoopsDB;
    $sql    = 'SELECT MAX(`link_sort`) FROM `' . $xoopsDB->prefix('tad_link') . '`';
    $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    list($sort) = $xoopsDB->fetchRow($result);

    return ++$sort;
}

//更新tad_link某一筆資料
function update_tad_link($link_sn = '')
{
    global $xoopsDB, $xoopsUser, $tad_link_adm;
    //只有管理員或發布者本人可修改
    if (!Tools::can_edit_link($link_sn)) {
        redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
    }
    $link_title  = Request::getString('link_title', '', 'POST');
    $link_url    = Tools::safe_url(Request::getString('link_url', '', 'POST'));
    $link_desc   = Request::getText('link_desc', '', 'POST');
    $new_cate    = Request::getString('new_cate', '', 'POST');
    $unable_date = Tools::safe_date(Request::getString('unable_date', '', 'POST'));
    $cate_sn     = Request::getInt('cate_sn', 0, 'POST');
    if ('' === $link_url) {
        redirect_header("index.php?op=tad_link_form&link_sn={$link_sn}", 3, _MD_TADLINK_URL_INVALID);
    }

    //新分類只限管理員（new_tad_link_cate 對非管理員回 null，會把原選分類蓋掉）
    if ($tad_link_adm && !empty($new_cate)) {
        $cate_sn = new_tad_link_cate($cate_sn, $new_cate);
    }

    $post_cate_arr = Utility::get_gperm_cate_arr('tad_link_post', 'tad_link');
    if (!$tad_link_adm and !in_array($cate_sn, $post_cate_arr)) {
        redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
    }

    $old_url = get_tad_link($link_sn)['link_url'] ?? '';

    //不改 uid，保留原發布者（管理員代改後，發布者仍可改刪）
    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_link') . '` SET
    `cate_sn` = ?,
    `link_title` = ?,
    `link_url` = ?,
    `link_desc` = ?,
    `unable_date` = ?,
    `post_date` = now()
    WHERE `link_sn` = ?';

    Utility::query($sql, 'issssi', [$cate_sn, $link_title, $link_url, $link_desc, $unable_date, $link_sn]) or Utility::web_error($sql, __FILE__, __LINE__);

    //有上傳新圖、網址改了、或原本沒圖才重抓，避免沒換圖時用截圖蓋掉使用者上傳的圖
    if (UPLOAD_ERR_OK === ($_FILES['pic']['error'] ?? null) || $old_url !== $link_url || !file_exists(_TADLINK_PIC_PATH . "/{$link_sn}.jpg")) {
        get_pic($link_sn, true);
    }

    return $cate_sn;
}

//批次刪除tad_link某筆資料資料
function delete_all_link($all_sn = '')
{
    //all_sn 來自請求，只取正整數；逐筆走 delete_tad_link（含權限檢查與刪圖）
    // ponytail: 一筆一次查詢，批次量是單頁連結數，夠用
    foreach (array_filter(array_map('intval', explode(',', (string) $all_sn))) as $link_sn) {
        delete_tad_link($link_sn);
    }
}

function go_url($link_sn)
{
    $data = get_tad_link($link_sn);
    if (!$data || !Tools::link_available($data)) {
        redirect_header('index.php', 3, _MD_TADLINK_LINK_UNAVAILABLE);
    }
    //只導向 http/https，避免 fopen 讀取本機檔案（file://、php:// 或相對路徑）
    $data['link_url'] = Tools::safe_url($data['link_url'] ?? '');
    if ('' === $data['link_url']) {
        redirect_header('index.php', 3, _MD_TADLINK_URL_INVALID);
    }
    add_tad_link_counter($link_sn);

    //一律 302 轉址，不由伺服器代理下載（避免 SSRF）
    header("Location: {$data['link_url']}", true, 302);
    exit;
}

//編輯表單
function tad_link_form($link_sn = '', $mode = '')
{
    global $xoopsTpl, $xoTheme;

    $xoTheme->addScript('modules/tadtools/My97DatePicker/WdatePicker.js');
    $data    = [];
    $next_op = 'insert_tad_link';
    $pic     = 'images/pic_thumb.png';

    if (!empty($link_sn)) {
        if (!Tools::can_edit_link($link_sn)) {
            redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
        }
        $data    = get_tad_link($link_sn);
        $next_op = 'update_tad_link';
        $pic     = get_show_pic($link_sn);
    }

    if ('0000-00-00' == ($data['unable_date'] ?? '')) {
        $data['unable_date'] = '';
    }
    //表單值放進 HTML 屬性與 textarea，需跳脫
    $myts = MyTextSanitizer::getInstance();
    foreach (['link_title', 'link_url', 'link_desc', 'unable_date'] as $k) {
        $data[$k] = $myts->htmlSpecialChars($data[$k] ?? '');
    }
    Utility::token_form();
    (new FormValidator('#myForm', true))->render();

    // die(var_dump($data));
    $xoopsTpl->assign('get_tad_link_cate_options', get_tad_link_cate_options('', 'show', $data['cate_sn'] ?? ''));
    $xoopsTpl->assign('op', 'tad_link_form');
    $xoopsTpl->assign('next_op', $next_op);
    $xoopsTpl->assign('pic', $pic);
    $xoopsTpl->assign('link_sn', $data['link_sn'] ?? '');
    $xoopsTpl->assign('link_title', $data['link_title']);
    $xoopsTpl->assign('link_url', $data['link_url']);
    $xoopsTpl->assign('link_desc', $data['link_desc']);
    $xoopsTpl->assign('unable_date', $data['unable_date']);
    $xoopsTpl->assign('uid', $data['uid'] ?? '');
    $xoopsTpl->assign('mode', $mode);
}

//新增tad_link計數器
function add_tad_link_counter($link_sn = '')
{
    global $xoopsDB;
    $sql = 'UPDATE ' . $xoopsDB->prefix('tad_link') . '
    SET `link_counter` = `link_counter` + 1
    WHERE `link_sn` = ?';
    Utility::query($sql, 'i', [$link_sn]) or Utility::web_error($sql, __FILE__, __LINE__);

}

//顯示圖片
//圖片不存在時不在瀏覽時抓圖（截圖只在新增／修改時抓）：
//開啟 direct_link 就讓瀏覽器直接載入外部截圖網址，否則回預設圖
function get_show_pic($link_sn, $mode = 'thumb', $link_url = null)
{
    global $xoopsModuleConfig;
    if ('thumb' === $mode) {
        $pic      = _TADLINK_THUMB_PIC_URL . "/{$link_sn}.jpg";
        $pic_path = _TADLINK_THUMB_PIC_PATH . "/{$link_sn}.jpg";
        $empty    = XOOPS_URL . '/modules/tad_link/images/pic_thumb.png';
        $size     = '120x90';
    } else {
        $pic      = _TADLINK_PIC_URL . "/{$link_sn}.jpg";
        $pic_path = _TADLINK_PIC_PATH . "/{$link_sn}.jpg";
        $empty    = XOOPS_URL . '/modules/tad_link/images/pic_big.png';
        $size     = '400x300';
    }

    if (file_exists($pic_path)) {
        return $pic;
    }
    if (empty($xoopsModuleConfig['direct_link'])) {
        return $empty;
    }
    if (null === $link_url) {
        $link     = get_tad_link($link_sn);
        $link_url = $link['link_url'] ?? '';
    }
    $link_url = Tools::safe_url($link_url);
    if ('' === $link_url || '/' === $link_url[0]) {
        return $empty;
    }

    //輸出在 img src 屬性，需跳脫
    return htmlspecialchars("https://capture.heartrails.com/{$size}/border?{$link_url}", ENT_QUOTES);
}

//遠端擷取圖片
function get_pic($link_sn = '', $allow_upload = false)
{
    //表單是 multipart，沒選檔時 $_FILES['pic'] 仍存在（error=4），需確認真的有上傳才走上傳，否則改抓截圖
    if ($allow_upload && UPLOAD_ERR_OK === ($_FILES['pic']['error'] ?? null)) {
        require_once XOOPS_ROOT_PATH . '/modules/tadtools/upload/class.upload.php';

        $handle = new \Verot\Upload\Upload($_FILES['pic'], 'zh_TW'); // 將上傳物件實體化
        //只收 GD 能轉檔的點陣圖；Verot 預設允許 image/*，SVG 會原樣存檔造成 Stored XSS
        $handle->allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if ($handle->uploaded) {
            // 如果檔案已經上傳到 tmp
            $handle->file_new_name_body = $link_sn; // 重新設定新檔名
            $handle->file_overwrite     = true;
            $handle->image_resize       = true; // 重設圖片大小
            $handle->image_x            = 400; // 設定寬度為 400 px
            $handle->image_ratio_y      = true; // 按比例縮放高度
            $handle->image_convert      = 'jpg';
            $handle->process(_TADLINK_PIC_PATH); // 檔案搬移到目的地
            $handle->clean(); // 若搬移成功，則釋放記憶體
        }
    } else {
        $link = get_tad_link($link_sn);
        //站內相對路徑無法截圖
        if (!preg_match('#^https?://#i', $link['link_url'] ?? '')) {
            return;
        }
        Utility::copyemz("https://capture.heartrails.com/400x300/border?{$link['link_url']}", _TADLINK_PIC_PATH . "/{$link_sn}.jpg");
    }
    Utility::generateThumbnail(_TADLINK_PIC_PATH . "/{$link_sn}.jpg", _TADLINK_THUMB_PIC_PATH . "/{$link_sn}.jpg", 120);
}

//以流水號取得某筆tad_link資料
function get_tad_link($link_sn = '')
{
    global $xoopsDB;
    if (empty($link_sn)) {
        return [];
    }
    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_link') . '` WHERE `link_sn`=?';
    $result = Utility::query($sql, 'i', [$link_sn]) or Utility::web_error($sql, __FILE__, __LINE__);

    //查無資料時 fetchArray 回 false/null，統一回空陣列，避免呼叫端 foreach(false) 或 false 轉陣列
    return $xoopsDB->fetchArray($result) ?: [];
}

//取得tad_link_cate所有資料陣列
function get_tad_link_cate_all()
{
    global $xoopsDB;
    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_link_cate') . '`';
    $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $data_arr = [];
    while (false !== ($data = $xoopsDB->fetchArray($result))) {
        $cate_sn            = (int) ($data['cate_sn']);
        $data_arr[$cate_sn] = $data;
    }

    return $data_arr;
}
