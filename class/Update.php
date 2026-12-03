<?php

namespace XoopsModules\Tad_link;

use XoopsModules\Tadtools\Utility;

/*
Update Class Definition

You may not change or alter any portion of this comment or credits of
supporting developers from this source code or any supporting source code
which is considered copyrighted (c) material of the original comment or credit
authors.

This program is distributed in the hope that it will be useful, but
WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 */

/**
 * @license      http://www.fsf.org/copyleft/gpl.html GNU public license
 * @copyright    https://xoops.org 2001-2017 &copy; XOOPS Project
 * @author       Mamba <mambax7@gmail.com>
 */

/**
 * Class Update
 */
class Update
{
    // 移除訪客的發布權限設定
    public static function remove_guest_power()
    {
        global $xoopsDB;
        $sql = 'DELETE FROM `' . $xoopsDB->prefix('group_permission') . "`
        WHERE `gperm_name` = 'tad_link_post' AND  `gperm_groupid` = 3";
        //寫入型語句用 queryF，query() 會產生 mutating statement 警告
        $xoopsDB->queryF($sql);

    }

    //刪除錯誤的重複欄位及樣板檔
    public static function chk_tad_link_block()
    {
        global $xoopsDB;
        //die(var_export($xoopsConfig));
        include XOOPS_ROOT_PATH . '/modules/tad_link/xoops_version.php';

        //先找出該有的區塊以及對應樣板
        foreach ($modversion['blocks'] as $i => $block) {
            $show_func = $block['show_func'];
            $tpl_file_arr[$show_func] = $block['template'];
            $tpl_desc_arr[$show_func] = $block['description'];
        }

        //找出目前所有的樣板檔
        $sql = 'SELECT bid,name,visible,show_func,template FROM `' . $xoopsDB->prefix('newblocks') . "`
        WHERE `dirname` = 'tad_link' ORDER BY `func_num`";
        $result = $xoopsDB->query($sql);
        while (list($bid, $name, $visible, $show_func, $template) = $xoopsDB->fetchRow($result)) {
            $bid = (int) $bid;
            //假如現有的區塊和樣板對不上（含已不存在的區塊函式）就刪掉
            if (!isset($tpl_file_arr[$show_func]) || $template != $tpl_file_arr[$show_func]) {
                $sql = 'delete from ' . $xoopsDB->prefix('newblocks') . " where bid='{$bid}'";
                $xoopsDB->queryF($sql);

                //連同樣板以及樣板實體檔案也要刪掉
                //多表刪除需指明要刪的表（DELETE a, b FROM ...），否則是語法錯誤
                $sql = 'delete a, b from ' . $xoopsDB->prefix('tplfile') . ' as a
                left join ' . $xoopsDB->prefix('tplsource') . "  as b on a.tpl_id=b.tpl_id
                where a.tpl_refid='$bid' and a.tpl_module='tad_link' and a.tpl_type='block'";
                $xoopsDB->queryF($sql);
            } else {
                $sql = 'update ' . $xoopsDB->prefix('tplfile') . "
                set tpl_file=" . $xoopsDB->quoteString($template) . ' , tpl_desc=' . $xoopsDB->quoteString($tpl_desc_arr[$show_func]) . "
                where tpl_refid='{$bid}'";
                $xoopsDB->queryF($sql);
            }
        }
    }

    //新增檔案欄位
    public static function chk_chk1()
    {
        global $xoopsDB;
        //用 SHOW COLUMNS 判斷欄位是否存在，不依賴查詢失敗（mysqli 例外模式下會直接中斷）
        $result = $xoopsDB->queryF('SHOW COLUMNS FROM ' . $xoopsDB->prefix('tad_link_cate') . " LIKE 'cate_bg'");

        return $result && !$xoopsDB->fetchArray($result);
    }

    public static function go_update1()
    {
        global $xoopsDB;
        $sql = 'ALTER TABLE ' . $xoopsDB->prefix('tad_link_cate') . "
        ADD `cate_bg` varchar(255) NOT NULL COMMENT '背景色',
        ADD `cate_color` varchar(255) NOT NULL COMMENT '文字顏色'
        ";
        $xoopsDB->queryF($sql) or redirect_header(XOOPS_URL . '/modules/system/admin.php?fct=modulesadmin', 30, $xoopsDB->error());

        $sql = 'select cate_sn from ' . $xoopsDB->prefix('tad_link_cate') . " order by of_cate_sn,cate_sort";
        $result = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__);
        while (list($cate_sn) = $xoopsDB->fetchRow($result)) {
            $color = self::cate_sn2color($cate_sn);

            $sql2 = 'update ' . $xoopsDB->prefix('tad_link_cate') . " set `cate_bg`='$color', `cate_color`='rgb(0,0,0)' where `cate_sn` = '{$cate_sn}' ";
            $xoopsDB->queryF($sql2) or die($sql2);
        }
    }

    //舊版欄位為 smallint（上限 65535），uid 與人氣會溢位；順便補常用查詢索引
    public static function chk_chk2()
    {
        global $xoopsDB;
        $result = $xoopsDB->queryF('SHOW COLUMNS FROM ' . $xoopsDB->prefix('tad_link') . " LIKE 'uid'");
        $col    = $result ? $xoopsDB->fetchArray($result) : false;

        return $col && false !== stripos($col['Type'], 'smallint');
    }

    public static function go_update2()
    {
        global $xoopsDB;
        $sql = 'ALTER TABLE ' . $xoopsDB->prefix('tad_link') . "
        MODIFY `link_sn` int(10) unsigned NOT NULL auto_increment COMMENT '連結編號',
        MODIFY `cate_sn` smallint(5) unsigned NOT NULL COMMENT '所屬分類',
        MODIFY `link_url` varchar(1000) NOT NULL COMMENT '網站連結',
        MODIFY `link_sort` int(10) unsigned NOT NULL COMMENT '網站排序',
        MODIFY `link_counter` int(10) unsigned NOT NULL COMMENT '人氣',
        MODIFY `uid` mediumint(8) unsigned NOT NULL COMMENT '發布者'";
        $xoopsDB->queryF($sql) or redirect_header(XOOPS_URL . '/modules/system/admin.php?fct=modulesadmin', 30, $xoopsDB->error());
    }

    //常用查詢索引：各自檢查，已存在就不重建（可重跑）
    private static $indexes = [
        ['tad_link', 'cate_sort', '(`cate_sn`, `link_sort`)'],
        //前台列表、搜尋與圖片連結區塊依發布日排序
        ['tad_link', 'post_date', '(`post_date`)'],
        ['tad_link_cate', 'of_cate_sort', '(`of_cate_sn`, `cate_sort`)'],
    ];

    private static function has_index($table, $key_name)
    {
        global $xoopsDB;
        $result = $xoopsDB->queryF('SHOW INDEX FROM ' . $xoopsDB->prefix($table) . ' WHERE `Key_name` = ' . $xoopsDB->quoteString($key_name));

        return $result && $xoopsDB->fetchArray($result);
    }

    public static function chk_chk3()
    {
        foreach (self::$indexes as [$table, $key_name]) {
            if (!self::has_index($table, $key_name)) {
                return true;
            }
        }

        return false;
    }

    public static function go_update3()
    {
        global $xoopsDB;
        foreach (self::$indexes as [$table, $key_name, $cols]) {
            if (self::has_index($table, $key_name)) {
                continue;
            }
            $sql = 'ALTER TABLE ' . $xoopsDB->prefix($table) . " ADD INDEX `{$key_name}` {$cols}";
            $xoopsDB->queryF($sql) or redirect_header(XOOPS_URL . '/modules/system/admin.php?fct=modulesadmin', 30, $xoopsDB->error());
        }
    }

    //自動取得顏色
    private static function cate_sn2color($cate_sn = '')
    {
        $R = $G = $B = 255;
        $m = ceil($cate_sn / 6);
        $n = $cate_sn % 6;
        //分類多時會超過 255 變負數，夾在 255 內
        $degree = min(255, (int) ($cate_sn) * 3 * $m);

        if (0 == $n) {
            $R -= $degree;
        } elseif (1 == $n) {
            $G -= $degree;
        } elseif (2 == $n) {
            $B -= $degree;
        } elseif (3 == $n) {
            $R -= $degree;
            $G -= $degree;
        } elseif (4 == $n) {
            $R -= $degree;
            $B -= $degree;
        } elseif (5 == $n) {
            $G -= $degree;
            $B -= $degree;
        } elseif (6 == $n) {
            $R -= $degree;
            $G -= $degree;
            $B -= $degree;
        }

        return "rgb({$R},{$G},{$B})";
    }
}
