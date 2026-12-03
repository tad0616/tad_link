<?php
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_link\Tools;
//區塊可能出現在任何頁面，preload 尚未註冊自動載入時補上（已載入則略過）
require_once dirname(__DIR__) . '/preloads/autoloader.php';
//區塊主函式 (圖片連結(tad_link_show))
function tad_link_show($options)
{
    global $xoopsDB, $xoTheme;
    if ($xoTheme) {
        $xoTheme->addStylesheet('modules/tad_link/css/module.css');
    }
    $options[0] = (int) $options[0] > 0 ? (int) $options[0] : 10;

    if ('new' === $options[4]) {
        $order = 'ORDER BY `post_date` desc';
    } elseif ('rand' === $options[4]) {
        $order = 'ORDER BY RAND()';
    } else {
        $order = 'ORDER BY `link_sort`';
    }

    //今天日期
    $today = date('Y-m-d');
    //區塊選項直接串進 SQL，逐一轉整數
    $cate_ids = array_filter(array_map('intval', explode(',', (string) ($options[6] ?? ''))));
    $and_cate = empty($cate_ids) ? '' : 'AND `cate_sn` IN(' . implode(',', $cate_ids) . ')';
    $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_link') . "` WHERE `enable`='1' AND (`unable_date`='0000-00-00' OR `unable_date` >= '{$today}') $and_cate $order LIMIT 0,{$options[0]}";
    $result = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $block = [];
    $i = 0;
    $myts = MyTextSanitizer::getInstance();
    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        //以下會產生這些變數： $link_sn , $cate_sn , $link_title , $link_url , $link_desc , $link_sort , $link_counter , $unable_date , $uid , $post_date , $enable
        foreach ($all as $k => $v) {
            $$k = $v;
        }

        $link_url = $myts->htmlSpecialChars(Tools::safe_url($link_url));
        $link_title = $myts->htmlSpecialChars($link_title);

        //直接連結也經 op=go 轉址以累計點閱數
        $link_go = ($options[5]) ? XOOPS_URL . "/modules/tad_link/index.php?op=go&amp;link_sn={$link_sn}" : XOOPS_URL . "/modules/tad_link/index.php?link_sn={$link_sn}";
        $thumb = get_show_block_pic($link_sn);

        $block['links'][$i]['link_go'] = $link_go;
        $block['links'][$i]['thumb'] = $thumb;
        $block['links'][$i]['link_title'] = $link_title;
        $block['links'][$i]['link_url'] = $link_url;
        $block['links'][$i]['show_pic'] = !empty($options[1]);
        $block['links'][$i]['show_title'] = !empty($options[2]);
        $block['links'][$i]['show_url'] = !empty($options[3]);
        $block['links'][$i]['open_new'] = !empty($options[5]);
        $i++;
    }
    //高度與欄寬會串進 style 與 class，只收整數；欄寬限 Bootstrap 可用值
    $block['height'] = max(0, (int) ($options[7] ?? 0));
    $col = (int) ($options[8] ?? 0);
    $block['col'] = in_array($col, [0, 1, 2, 3, 4, 6, 12], true) ? $col : 0;
    $block['cate_sn'] = implode(',', $cate_ids);

    return $block;
}

//區塊編輯函式
function tad_link_show_edit($options)
{

    $chked1_1 = ('1' == $options[1]) ? 'checked' : '';
    $chked1_0 = ('0' == $options[1]) ? 'checked' : '';
    $chked2_1 = ('1' == $options[2]) ? 'checked' : '';
    $chked2_0 = ('0' == $options[2]) ? 'checked' : '';
    $chked3_1 = ('1' == $options[3]) ? 'checked' : '';
    $chked3_0 = ('0' == $options[3]) ? 'checked' : '';
    $chked4_1 = ('new' === $options[4]) ? 'checked' : '';
    $chked4_0 = ('rand' === $options[4]) ? 'checked' : '';
    $chked4_2 = ('sort' === $options[4]) ? 'checked' : '';
    $chked5_1 = ('1' == $options[5]) ? 'checked' : '';
    $chked5_0 = ('0' == $options[5]) ? 'checked' : '';
    $s12 = ('12' == $options[8]) ? 'selected' : '';
    $s6 = ('6' == $options[8]) ? 'selected' : '';
    $s4 = ('4' == $options[8]) ? 'selected' : '';
    $s3 = ('3' == $options[8]) ? 'selected' : '';
    $s2 = ('2' == $options[8]) ? 'selected' : '';
    $s1 = ('1' == $options[8]) ? 'selected' : '';
    $sno = ('0' == $options[8]) ? 'selected' : '';

    //選項值回填到 HTML 屬性，先整理成整數
    $options[0] = (int) ($options[0] ?? 10);
    $options[6] = implode(',', array_filter(array_map('intval', explode(',', (string) ($options[6] ?? '')))));
    $options[7] = (int) ($options[7] ?? 0);
    $options[8] = (string) ($options[8] ?? '0');

    $menu = Tools::block_link_cate($options[6]);

    $form = "{$menu['js']}
    <ol class='my-form'>
        <li class='my-row'>
            <label for='tad_link_show_opt0' class='my-label'>" . _MB_TADLINK_SHOW_EDIT_BITEM0 . "</label>
            <div class='my-content'>
                <input type='text' id='tad_link_show_opt0' name='options[0]' class='my-input' value='{$options[0]}' size='3'>
            </div>
        </li>
        <li class='my-row'>
            <fieldset class='border-0 p-0 m-0'>
                <legend class='my-label fs-6 mb-0'>" . _MB_TADLINK_SHOW_EDIT_BITEM1 . "</legend>
                <div class='my-content'>
                    <label class='me-3'><input type='radio' name='options[1]' value='1' $chked1_1> " . _YES . "</label>
                    <label class='me-3'><input type='radio' name='options[1]' value='0' $chked1_0> " . _NO . "</label>
                </div>
            </fieldset>
        </li>
        <li class='my-row'>
            <fieldset class='border-0 p-0 m-0'>
                <legend class='my-label fs-6 mb-0'>" . _MB_TADLINK_SHOW_EDIT_BITEM2 . "</legend>
                <div class='my-content'>
                    <label class='me-3'><input type='radio' name='options[2]' value='1' $chked2_1> " . _YES . "</label>
                    <label class='me-3'><input type='radio' name='options[2]' value='0' $chked2_0> " . _NO . "</label>
                </div>
            </fieldset>
        </li>
        <li class='my-row'>
            <fieldset class='border-0 p-0 m-0'>
                <legend class='my-label fs-6 mb-0'>" . _MB_TADLINK_SHOW_EDIT_BITEM3 . "</legend>
                <div class='my-content'>
                    <label class='me-3'><input type='radio' name='options[3]' value='1' $chked3_1> " . _YES . "</label>
                    <label class='me-3'><input type='radio' name='options[3]' value='0' $chked3_0> " . _NO . "</label>
                </div>
            </fieldset>
        </li>
        <li class='my-row'>
            <fieldset class='border-0 p-0 m-0'>
                <legend class='my-label fs-6 mb-0'>" . _MB_TADLINK_TADLINK_LIST_TYPE . "</legend>
                <div class='my-content'>
                    <label class='me-3'><input type='radio' name='options[4]' value='new' $chked4_1> " . _MB_TADLINK_SHOW_EDIT_BITEM4 . "</label>
                    <label class='me-3'><input type='radio' name='options[4]' value='rand' $chked4_0> " . _MB_TADLINK_SHOW_EDIT_BITEM5 . "</label>
                    <label class='me-3'><input type='radio' name='options[4]' value='sort' $chked4_2> " . _MB_TADLINK_SHOW_EDIT_BITEM7 . "</label>
                </div>
            </fieldset>
        </li>
        <li class='my-row'>
            <fieldset class='border-0 p-0 m-0'>
                <legend class='my-label fs-6 mb-0'>" . _MB_TADLINK_SHOW_EDIT_BITEM6 . "</legend>
                <div class='my-content'>
                    <label class='me-3'><input type='radio' name='options[5]' value='1' $chked5_1> " . _YES . "</label>
                    <label class='me-3'><input type='radio' name='options[5]' value='0' $chked5_0> " . _NO . "</label>
                </div>
            </fieldset>
        </li>
        <li class='my-row'>
            <fieldset class='border-0 p-0 m-0'>
                <legend class='my-label fs-6 mb-0'>" . _MB_TADLINK_TAD_CATE_MENU . "</legend>
                <div class='my-content'>
                    {$menu['form']}
                    <input type='hidden' name='options[6]' id='bb' value='{$options[6]}'>
                </div>
            </fieldset>
        </li>
        <li class='my-row'>
            <label for='tad_link_show_opt7' class='my-label'>" . _MB_TADLINK_SHOW_HEIGHT . "</label>
            <div class='my-content'>
                <input type='text' id='tad_link_show_opt7' name='options[7]' class='my-input' value='{$options[7]}' size='4'> px
            </div>
        </li>
        <li class='my-row'>
            <label for='tad_link_show_opt8' class='my-label'>" . _MB_TADLINK_BOOTSTRAP_COL . "</label>
            <div class='my-content'>
                <select id='tad_link_show_opt8' name='options[8]' class='my-input'>
                    <option value='0' $sno>" . _MB_TADLINK_NO_BOOTSTRAP_COL . "</option>
                    <option value='12' $s12>1</option>
                    <option value='6' $s6>2</option>
                    <option value='4' $s4>3</option>
                    <option value='3' $s3>4</option>
                    <option value='2' $s2>6</option>
                    <option value='1' $s1>12</option>
                </select>
            </div>
        </li>
    </ol>";

    return $form;
}

if (!function_exists('get_show_block_pic')) {
    //顯示圖片
    function get_show_block_pic($link_sn)
    {
        $pic = XOOPS_URL . "/uploads/tad_link/{$link_sn}.jpg";
        $pic_path = XOOPS_ROOT_PATH . "/uploads/tad_link/{$link_sn}.jpg";
        $empty = XOOPS_URL . '/modules/tad_link/images/pic_thumb.png';

        if (file_exists($pic_path)) {
            return $pic;
        }

        return $empty;
    }
}
