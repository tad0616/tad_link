<{if $block.links|default:false}>
    <div class="tad-link-block">
        <{if $block.col|default:0 == 0}>
            <div class="d-flex flex-wrap gap-3">
                <{foreach from=$block.links item=web}>
                    <div class="tad-link-card tad-link-card-grid-item" <{if $block.height|default:0 > 0}>style="min-height: <{$block.height}>px;"<{/if}>>
                        <{if $web.show_pic|default:false or $web.show_title|default:false}>
                            <a href="<{$web.link_go|default:'#'}>" class="d-block" <{if $web.open_new|default:false}>target="_blank" rel="noopener noreferrer" title="<{$smarty.const._MB_TADLINK_NEW_WINDOW}>"<{/if}>>
                                <{if $web.show_pic|default:false}>
                                    <{if $web.show_title|default:false}>
                                        <img src="<{$web.thumb|default:''}>" alt="" class="img-fluid">
                                    <{else}>
                                        <img src="<{$web.thumb|default:''}>" alt="<{if $web.link_title|default:false}><{$web.link_title}><{else}><{$smarty.const._MB_TADLINK_VISIT_SITE}><{/if}> <{$smarty.const._MB_TADLINK_THUMB_ALT}>" class="img-fluid">
                                    <{/if}>
                                <{/if}>
                                <{if $web.show_title|default:false}>
                                    <span class="tad-link-card-title d-block mt-1"><{if $web.link_title|default:false}><{$web.link_title}><{else}><{$smarty.const._MB_TADLINK_VISIT_SITE}><{/if}></span>
                                <{/if}>
                            </a>
                        <{/if}>
                        <{if $web.show_url|default:false and $web.link_url|default:false}>
                            <p class="tad-link-card-url tad-link-muted text-break"><{$web.link_url}></p>
                        <{/if}>
                    </div>
                <{/foreach}>
            </div>
        <{else}>
            <div class="row g-3">
                <{foreach from=$block.links item=web}>
                    <div class="col-sm-<{$block.col}>">
                        <div class="tad-link-card my-2" <{if $block.height|default:0 > 0}>style="min-height: <{$block.height}>px;"<{/if}>>
                            <{if $web.show_pic|default:false or $web.show_title|default:false}>
                                <a href="<{$web.link_go|default:'#'}>" class="d-block" <{if $web.open_new|default:false}>target="_blank" rel="noopener noreferrer" title="<{$smarty.const._MB_TADLINK_NEW_WINDOW}>"<{/if}>>
                                    <{if $web.show_pic|default:false}>
                                        <{if $web.show_title|default:false}>
                                            <img src="<{$web.thumb|default:''}>" alt="" class="img-fluid">
                                        <{else}>
                                            <img src="<{$web.thumb|default:''}>" alt="<{if $web.link_title|default:false}><{$web.link_title}><{else}><{$smarty.const._MB_TADLINK_VISIT_SITE}><{/if}> <{$smarty.const._MB_TADLINK_THUMB_ALT}>" class="img-fluid">
                                        <{/if}>
                                    <{/if}>
                                    <{if $web.show_title|default:false}>
                                        <span class="tad-link-card-title d-block mt-1"><{if $web.link_title|default:false}><{$web.link_title}><{else}><{$smarty.const._MB_TADLINK_VISIT_SITE}><{/if}></span>
                                    <{/if}>
                                </a>
                            <{/if}>
                            <{if $web.show_url|default:false and $web.link_url|default:false}>
                                <p class="tad-link-card-url tad-link-muted text-break"><{$web.link_url}></p>
                            <{/if}>
                        </div>
                    </div>
                <{/foreach}>
            </div>
        <{/if}>

        <{if $block.cate_sn|default:false}>
            <div class="text-end mt-2">
                <a href="<{$xoops_url}>/modules/tad_link/index.php?cate_sn=<{$block.cate_sn}>"><{$smarty.const._MB_TADLINK_MORE_LINKS}></a>
            </div>
        <{/if}>
    </div>
<{/if}>