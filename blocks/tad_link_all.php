<?php

use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_link\Tools;
//區塊可能出現在任何頁面，preload 尚未註冊自動載入時補上（已載入則略過）
require_once dirname(__DIR__) . '/preloads/autoloader.php';
//區塊主函式 (文字連結(tad_link_all))
function tad_link_all($options)
{
    global $xoopsDB, $xoTheme;
    if ($xoTheme) {
        $xoTheme->addStylesheet('modules/tadtools/css/vertical_menu.css');
        $xoTheme->addStylesheet('modules/tad_link/css/module.css');
    }
    $i = 0;
    $block = [];
    //今天日期
    $today = date('Y-m-d');
    //區塊選項直接串進 SQL，逐一轉整數
    $cate_ids = array_filter(array_map('intval', explode(',', (string) ($options[1] ?? ''))));
    $and_cate = empty($cate_ids) ? '' : 'WHERE `cate_sn` IN (' . implode(',', $cate_ids) . ')';
    $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_link_cate') . "` $and_cate ORDER BY `of_cate_sn`, `cate_sort`";
    $result = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $cates = [];
    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        $cates[(int) $all['cate_sn']] = $all;
    }
    if (empty($cates)) {
        return $block;
    }

    //一次撈出這些分類的可見連結，再依分類分組（避免每個分類各查一次）
    $sql2 = 'SELECT * FROM `' . $xoopsDB->prefix('tad_link') . '` WHERE `cate_sn` IN (' . implode(',', array_keys($cates)) . ") AND `enable`='1' AND (`unable_date`='0000-00-00' OR `unable_date` >= '$today') ORDER BY `link_sort`";
    $result2 = $xoopsDB->query($sql2) or Utility::web_error($sql2, __FILE__, __LINE__);
    $links = [];
    while (false !== ($all2 = $xoopsDB->fetchArray($result2))) {
        $links[(int) $all2['cate_sn']][] = $all2;
    }

    //option 的 value 已是完整網址，兩種模式都直接用
    $link_js = (1 == $options[0]) ? "if(this.value){window.open(this.value,'_blank');}" : 'if(this.value){location.href=this.value;}';

    $myts = MyTextSanitizer::getInstance();
    foreach ($cates as $cate_sn => $all) {
        if (empty($links[$cate_sn])) {
            continue;
        }

        $cate_title = $myts->htmlSpecialChars($all['cate_title']);
        $cate_color = $all['cate_color'];
        $cate_bg = $all['cate_bg'];

        $safe_color = Tools::safe_color($cate_color);
        $safe_bg    = Tools::safe_color($cate_bg);
        $block['data'][$i]['link_js'] = $link_js;
        $block['data'][$i]['cate_title'] = $cate_title;
        $block['data'][$i]['cate_sn'] = $cate_sn;
        $block['data'][$i]['cate_color'] = $safe_color;
        $block['data'][$i]['cate_bg'] = $safe_bg;
        $block['data'][$i]['contrast_style'] = Tools::safe_contrast_style($safe_bg, $safe_color, 7.0);
        $j = 0;
        foreach ($links[$cate_sn] as $all2) {
            $link_sn = (int) $all2['link_sn'];
            $link_url = $myts->htmlSpecialChars(Tools::safe_url($all2['link_url']));
            $link_title = $myts->htmlSpecialChars($all2['link_title']);

            //區塊會出現在其他模組頁，站內連結要用絕對網址；直接連結也經 op=go 轉址以累計點閱數
            $val = (1 == $options[0]) ? XOOPS_URL . "/modules/tad_link/index.php?op=go&amp;link_sn={$link_sn}" : XOOPS_URL . "/modules/tad_link/index.php?link_sn={$link_sn}";
            if (1 == $options[0] && '' === $link_url) {
                $val = '#';
            }
            $block['data'][$i]['item'][$j]['link_title'] = $link_title;
            $block['data'][$i]['item'][$j]['val'] = $val;
            $j++;
        }
        $i++;
    }
    $block['direct_link'] = (1 == $options[0]);
    $block['display_type'] = $options[2];
    $block['show_title'] = $options[3];
    // die(var_export($block));
    return $block;
}

//區塊編輯函式
function tad_link_all_edit($options)
{
    $chked0_0 = ('1' == $options[0]) ? 'checked' : '';
    $chked0_1 = ('0' == $options[0]) ? 'checked' : '';
    $chked3_0 = ('1' == $options[3]) ? 'checked' : '';
    $chked3_1 = ('0' == $options[3]) ? 'checked' : '';
    $opt2_dropdown = ('list' !== $options[2]) ? 'checked' : '';
    $opt2_list = ('list' === $options[2]) ? 'checked' : '';

    //分類清單回填到 HTML 屬性，先整理成整數
    $options[1] = implode(',', array_filter(array_map('intval', explode(',', (string) ($options[1] ?? '')))));
    $menu = Tools::block_link_cate($options[1]);

    $form = "{$menu['js']}
    <ol class='my-form'>
        <li class='my-row'>
            <fieldset class='border-0 p-0 m-0'>
                <legend class='my-label fs-6 mb-0'>" . _MB_TADLINK_TADLINK_ALL_EDIT_BITEM0 . "</legend>
                <div class='my-content'>
                    <label class='me-3'><input type='radio' $chked0_0 name='options[0]' value='1'> " . _YES . "</label>
                    <label class='me-3'><input type='radio' $chked0_1 name='options[0]' value='0'> " . _NO . "</label>
                </div>
            </fieldset>
        </li>
        <li class='my-row'>
            <fieldset class='border-0 p-0 m-0'>
                <legend class='my-label fs-6 mb-0'>" . _MB_TADLINK_TAD_CATE_MENU . "</legend>
                <div class='my-content'>
                    {$menu['form']}
                    <input type='hidden' name='options[1]' id='bb' value='{$options[1]}'>
                </div>
            </fieldset>
        </li>
        <li class='my-row'>
            <fieldset class='border-0 p-0 m-0'>
                <legend class='my-label fs-6 mb-0'>" . _MB_TADLINK_TADLINK_LIST_TYPE . "</legend>
                <div class='my-content'>
                    <label class='me-3'><input type='radio' $opt2_dropdown name='options[2]' value='dropdown'> " . _MB_TADLINK_TADLINK_DROPDOWN . "</label>
                    <label class='me-3'><input type='radio' $opt2_list name='options[2]' value='list'> " . _MB_TADLINK_TADLINK_LIST . "</label>
                </div>
            </fieldset>
        </li>
        <li class='my-row'>
            <fieldset class='border-0 p-0 m-0'>
                <legend class='my-label fs-6 mb-0'>" . _MB_TADLINK_SHOW_TITLE . "</legend>
                <div class='my-content'>
                    <label class='me-3'><input type='radio' $chked3_0 name='options[3]' value='1'> " . _YES . "</label>
                    <label class='me-3'><input type='radio' $chked3_1 name='options[3]' value='0'> " . _NO . "</label>
                </div>
            </fieldset>
        </li>
    </ol>";

    return $form;
}
