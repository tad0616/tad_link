<{if $block.data|default:false}>
    <div class="tad-link-block">
        <{if $block.display_type=='list'}>
            <{foreach from=$block.data item=cate}>
                <{if $cate.item|default:false}>
                    <{if $block.show_title=='1' && $cate.cate_title}>
                        <h4><a href="<{$xoops_url}>/modules/tad_link/index.php?cate_sn=<{$cate.cate_sn}>"><{$cate.cate_title}></a></h4>
                    <{/if}>
                    <ul class="vertical_menu">
                    <{foreach from=$cate.item item=link}>
                        <li>
                            <i class="fa-solid fa-up-right-from-square" aria-hidden="true"></i>
                            <a href="<{$link.val}>" <{if $block.direct_link|default:false}>target="_blank" rel="noopener noreferrer" title="<{$smarty.const._MB_TADLINK_NEW_WINDOW}>"<{/if}>><{if $link.link_title|default:false}><{$link.link_title}><{else}><{$smarty.const._MB_TADLINK_VISIT_SITE}><{/if}></a>
                        </li>
                    <{/foreach}>
                    </ul>
                <{/if}>
            <{/foreach}>
        <{else}>
            <{foreach from=$block.data item=cate}>
                <div class="input-group mb-2">
                    <label for="tad_link_cate_<{$cate.cate_sn}>" class="sr-only visually-hidden"><{$smarty.const._MB_TADLINK_SELECT_LINK_IN_CATE}>：<{$cate.cate_title}></label>
                    <select id="tad_link_cate_<{$cate.cate_sn}>" class="form-select" <{if $cate.contrast_style|default:false}>style="<{$cate.contrast_style}>"<{/if}>>
                        <option value=""><{$cate.cate_title}></option>
                        <{foreach from=$cate.item item=link}>
                            <option value="<{$link.val}>"><{if $link.link_title|default:false}><{$link.link_title}><{else}><{$smarty.const._MB_TADLINK_VISIT_SITE}><{/if}></option>
                        <{/foreach}>
                    </select>
                    <button type="button" class="btn btn-primary tad-link-btn-touch tad-link-go-btn" data-select="tad_link_cate_<{$cate.cate_sn}>" data-new-window="<{if $block.direct_link|default:false}>1<{else}>0<{/if}>" aria-label="<{$smarty.const._MB_TADLINK_GO}> <{$cate.cate_title}>"><{$smarty.const._MB_TADLINK_GO}></button>
                </div>
            <{/foreach}>
            <script type="text/javascript">
            if (!window._tadLinkBlockGoInit) {
                window._tadLinkBlockGoInit = true;
                document.addEventListener('click', function (e) {
                    var btn = e.target.closest ? e.target.closest('.tad-link-go-btn') : null;
                    if (!btn) return;
                    var group = btn.closest('.input-group');
                    var selectId = btn.getAttribute('data-select');
                    var sel = group ? group.querySelector('select') : (selectId ? document.getElementById(selectId) : null);
                    if (!sel || !sel.value) return;
                    if (btn.getAttribute('data-new-window') === '1') {
                        window.open(sel.value, '_blank', 'noopener,noreferrer');
                    } else {
                        location.href = sel.value;
                    }
                });
            }
            </script>
        <{/if}>

        <div class="text-end mt-2">
            <a href="<{$xoops_url}>/modules/tad_link/index.php"><{$smarty.const._MB_TADLINK_MORE_LINKS}></a>
        </div>
    </div>
<{/if}>