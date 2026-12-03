<div class="card card-body bg-light m-1 tad-link-single">
    <div class="row">
        <div class="col-sm-5 text-center">
            <img src="<{$pic|default:''}>" class="img-fluid" alt="<{if $link_title|default:false}><{$link_title}><{else}><{$link_url|default:''}><{/if}> <{$smarty.const._MD_TADLINK_THUMB_ALT}>">
        </div>
        <div class="col-sm-7">
            <h3 class="mb-3"><{if $link_title|default:false}><{$link_title|default:''}><{else}><{$smarty.const._MD_TADLINK_VISIT_SITE}><{/if}></h3>

            <p class="tad-link-meta">
                <{$smarty.const._MD_TADLINK_LINK_URL}><{$smarty.const._TAD_FOR}><span class="tad-link-muted text-break"><{$link_url|default:''}></span>
            </p>
            <div class="row align-items-center mb-3">
                <div class="col-sm-6 tad-link-meta">
                    <a href="index.php?cate_sn=<{$cate_sn|default:''}>"><{if $cate_sn && $cate_title}><{$cate_title|default:''}><{else}><{$smarty.const._MD_TADLINK_UNCATEGORIZED}><{/if}></a>
                    <span class="badge tad-link-badge-info ms-1" aria-label="<{$smarty.const._MD_TADLINK_POPULARITY_LABEL}>：<{$link_counter|default:0}>"><{$link_counter|default:0}></span>
                </div>

                <div class="col-sm-6 text-end d-flex flex-wrap justify-content-end gap-2">
                <{if $tad_link_adm or ($now_uid and $uid==$now_uid)}>
                    <a href="index.php?op=tad_link_form&amp;link_sn=<{$link_sn|default:''}>" class="btn btn-warning tad-link-btn-touch" aria-label="<{$smarty.const._TAD_EDIT}> <{$link_title|default:$link_url}>"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
                    <button type="button" onclick="delete_tad_link_func(<{$link_sn|default:''}>)" class="btn btn-danger tad-link-btn-touch" aria-label="<{$smarty.const._TAD_DEL}> <{$link_title|default:$link_url}>"><i class="fa-solid fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></button>
                <{/if}>
                <a href="index.php?cate_sn=<{$cate_sn|default:''}>" class="btn btn-info tad-link-btn-touch" aria-label="<{$smarty.const._MD_TADLINK_BACK_TO_CATE_LIST}>"><{$smarty.const._MD_TADLINK_CATE_INFO2}></a>
                </div>
            </div>
            <p class="my-3 d-grid">
                <a href="index.php?op=go&amp;link_sn=<{$link_sn|default:''}>" target="_blank" rel="noopener noreferrer" title="<{$smarty.const._MD_TADLINK_NEW_WINDOW}>" class="btn btn-primary tad-link-btn-touch">
                    <i class="fa-solid fa-up-right-from-square" aria-hidden="true"></i> <{$smarty.const._MD_TADLINK_GOTO_LINK}><{if $link_title|default:false}><{$link_title|default:''}><{else}><{$smarty.const._MD_TADLINK_VISIT_SITE}><{/if}>
                </a>
            </p>

            <{if $link_desc|default:false}>
                <hr>
                <div class="tad-link-desc"><{$link_desc|default:''}></div>
            <{/if}>
        </div>
    </div>
</div>

<div class="my-2 text-end"><{$push_url|default:''}></div>
