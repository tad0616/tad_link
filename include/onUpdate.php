<?php

use XoopsModules\Tad_link\Update;

if (!class_exists('XoopsModules\Tad_link\Update')) {
    include dirname(__DIR__) . '/preloads/autoloader.php';
}
function xoops_module_update_tad_link(&$module, $old_version)
{

    Update::chk_tad_link_block();
    Update::remove_guest_power();

    if (Update::chk_chk1()) {
        Update::go_update1();
    }

    if (Update::chk_chk2()) {
        Update::go_update2();
    }

    if (Update::chk_chk3()) {
        Update::go_update3();
    }

    return true;
}
