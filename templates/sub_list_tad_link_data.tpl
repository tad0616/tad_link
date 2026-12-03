<{if $data|default:false}>
    <form action="main.php" method="post">
        <div class="table-responsive">
            <table class="table table-striped table-bordered align-middle">
                <caption style="caption-side: top;"><{$smarty.const._MA_TADLINK_LINK_LIST_CAPTION}></caption>
                <thead>
                    <tr>
                        <th scope="col" class="text-nowrap"><{$smarty.const._MA_TADLINK_CATE_TITLE}></th>
                        <th scope="col" class="text-nowrap"><{$smarty.const._MA_TADLINK_LINK_TITLE}></th>
                        <th scope="col" class="text-nowrap"><{$smarty.const._MA_TADLINK_LINK_URL}></th>
                        <th scope="col" class="text-nowrap"><{$smarty.const._TAD_FUNCTION}></th>
                    </tr>
                </thead>
                <tbody>
                    <{foreach from=$data item=link}>
                        <tr>
                            <td>
                                <a href="main.php?cate_sn=<{$link.cate_sn}>"><{$link.cate_title}></a>
                            </td>
                            <td>
                                <a href="<{$xoops_url}>/modules/tad_link/index.php?link_sn=<{$link.link_sn}>"><{$link.link_title}></a>
                                <span class="tad-link-muted">(<{$link.link_counter}>)</span>
                            </td>
                            <td class="text-break"><{$link.link_url}></td>
                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    <button type="button" onclick="delete_tad_link_func(<{$link.link_sn}>);" class="btn btn-danger tad-link-btn-touch" id="del<{$link.link_sn}>" aria-label="<{$smarty.const._TAD_DEL}> <{$link.link_title}>"><i class="fa-solid fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></button>
                                    <a href="<{$xoops_url}>/modules/tad_link/index.php?op=tad_link_form&amp;link_sn=<{$link.link_sn}>" class="btn btn-warning tad-link-btn-touch" id="update<{$link.link_sn}>" aria-label="<{$smarty.const._TAD_EDIT}> <{$link.link_title}>"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
                                </div>
                            </td>
                        </tr>
                    <{/foreach}>
                </tbody>
            </table>
        </div>
        <{$bar|default:''}>
    </form>
<{else}>
    <div class="alert alert-danger text-center" role="status">
        <p class="fs-5 fw-bold mb-0"><{$smarty.const._MA_TADLINK_EMPTY}></p>
    </div>
<{/if}>