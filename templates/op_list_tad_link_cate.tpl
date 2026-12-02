<div class="row">
    <div class="col-sm-3">
        <div id="save_msg" role="status" aria-live="polite"></div>
        <{$ztree_code|default:''}>
        <div class="d-grid gap-2 mt-2">
            <a href="main.php?op=tad_link_cate_form" class="btn btn-info tad-link-btn-touch"><{$smarty.const._MA_TADLINK_ADD_CATE}></a>
        </div>
    </div>
    <div class="col-sm-9">

        <{if $cate_sn > 0 and $op|default:''!='tad_link_cate_form'}>
            <div class="row mb-2">
                <div class="col-sm-12 d-flex flex-wrap align-items-center gap-2">
                    <h3 class="my d-inline-block me-2"><{$cate.cate_title}></h3>
                    <button type="button" onclick="delete_tad_link_cate_func(<{$cate.cate_sn}>);" class="btn btn-danger tad-link-btn-touch" <{if $cate_count.$cate_sn|default:0 > 0}>disabled aria-disabled="true"<{/if}> aria-label="<{$smarty.const._TAD_DEL}> <{$cate.cate_title}>"><i class="fa-solid fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></button>
                    <a href="main.php?op=tad_link_cate_form&amp;cate_sn=<{$cate_sn|default:''}>" class="btn btn-warning tad-link-btn-touch" aria-label="<{$smarty.const._TAD_EDIT}> <{$cate.cate_title}>"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
                </div>
            </div>
        <{/if}>

        <{if $op|default:''=='tad_link_cate_form'}>
            <{include file="$xoops_rootpath/modules/tad_link/templates/sub_tad_link_cate_form.tpl"}>
        <{else}>
            <{include file="$xoops_rootpath/modules/tad_link/templates/sub_list_tad_link_data.tpl"}>
        <{/if}>

    </div>
</div>