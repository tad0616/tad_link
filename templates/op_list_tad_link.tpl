<{if $mode=="batch" and $tad_link_adm and $show_cate_sn}>

    <script type="text/javascript">
        function saveSortOrder() {
            var items = [];
            $('#sort tr').each(function() {
                var id = $(this).attr('id');
                if (id && id.indexOf('tr_') === 0) {
                    items.push('tr[]=' + encodeURIComponent(id.substring(3)));
                }
            });
            var order = items.join('&') + "&action=updateRecordsListings&XOOPS_TOKEN_REQUEST=<{$sort_token|default:''}>";
            $.post("save_sort.php", order, function(theResponse){
                $("#save_msg").html(theResponse);
            });
        }

        $(document).ready(function(){
            $("#sort").sortable({
                opacity: 0.6,
                cursor: "move",
                update: function() {
                    saveSortOrder();
                }
            });

            $(document).on('click', '.btn-move-up', function() {
                var $btn = $(this);
                var $row = $btn.closest('tr');
                var $prev = $row.prev('tr');
                if ($prev.length) {
                    $row.insertBefore($prev);
                    saveSortOrder();
                    $btn.focus();
                }
            });

            $(document).on('click', '.btn-move-down', function() {
                var $btn = $(this);
                var $row = $btn.closest('tr');
                var $next = $row.next('tr');
                if ($next.length) {
                    $row.insertAfter($next);
                    saveSortOrder();
                    $btn.focus();
                }
            });

            $("#clickAll").click(function() {
                if($("#clickAll").prop("checked")) {
                    $("input[name='link_sn[]']").each(function() {
                        $(this).prop("checked", true);
                    });
                } else {
                    $("input[name='link_sn[]']").each(function() {
                        $(this).prop("checked", false);
                    });
                }
                get_all_sn();
            });

            $("input[name='link_sn[]']").on('change', function() {
                get_all_sn();
            });
        });

        function get_all_sn(){
            var i = 0;
            var arr = [];
            $("input[name='link_sn[]']").each(function() {
                if($(this).prop("checked")){
                    arr[i] = $(this).val();
                    i++;
                }
            });
            $('#all_sn').val(arr.join(','));
        }

        function delete_all_link_func(){
            Swal.fire({
                title: '<{$smarty.const._TAD_DEL_CONFIRM}>',
                text: '<{$smarty.const._TAD_DEL_CONFIRM_TEXT}>',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DD6B55',
                confirmButtonText: '<{$smarty.const._TAD_DEL_CONFIRM_BTN}>',
                allowOutsideClick: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#batch_form').submit();
                }
            });
        }
    </script>

    <form action="index.php" method="get" class="row g-2 align-items-center mb-3">
        <div class="col-sm-2 text-sm-end">
            <label for="show_cate_sn" class="col-form-label"><{$smarty.const._MD_TADLINK_SHOW_CATE}><{$smarty.const._TAD_FOR}></label>
        </div>
        <div class="col-sm-5">
            <select name="cate_sn" class="form-select" id="show_cate_sn">
                <option value=""><{$smarty.const._MD_TADLINK_SELECT_CATE}></option>
                <{$get_tad_link_cate_options|default:''}>
            </select>
        </div>
        <div class="col-sm-5 d-flex flex-wrap gap-2">
            <input type="hidden" name="mode" value="batch">
            <button type="submit" class="btn btn-primary tad-link-btn-touch"><{$smarty.const._MD_TADLINK_FILTER_BTN}></button>
            <{if $tad_link_adm and $show_cate_sn!=""}>
                <a href="index.php?cate_sn=<{$show_cate_sn|default:''}>" class="btn btn-success tad-link-btn-touch"><{$smarty.const._MD_TADLINK_BACK}></a>
            <{/if}>
        </div>
    </form>

    <div class="row">
        <div class="col-sm-12">
            <form action="index.php" method="post" class="form" id="batch_form">
                <span class="badge bg-success mb-2" id="save_msg" role="status" aria-live="polite"></span>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <caption style="caption-side: top;"><{$smarty.const._MD_TADLINK_BATCH_TABLE_CAPTION}></caption>
                        <thead>
                            <tr>
                                <th scope="col">
                                    <div class="form-check mb-0">
                                        <input type="checkbox" id="clickAll" class="form-check-input">
                                        <label class="form-check-label" for="clickAll"><{$smarty.const._MD_TADLINK_SELECT_ALL}></label>
                                    </div>
                                </th>
                                <th scope="col"><{$smarty.const._TAD_FUNCTION}></th>
                            </tr>
                        </thead>
                        <tbody id="sort">
                        <{foreach item=link from=$all_content}>
                            <tr id="tr_<{$link.link_sn}>">
                                <td>
                                    <div class="form-check d-inline-block me-2">
                                        <input type="checkbox" name="link_sn[]" value="<{$link.link_sn}>" id="link_sn_<{$link.link_sn}>" class="form-check-input link_sn">
                                        <label class="form-check-label fw-semibold" for="link_sn_<{$link.link_sn}>"><{if $link.link_title|default:false}><{$link.link_title}><{else}><{$link.link_url}><{/if}></label>
                                    </div>
                                    <a href="index.php?op=go&amp;link_sn=<{$link.link_sn}>" target="_blank" rel="noopener noreferrer" title="<{$smarty.const._MD_TADLINK_NEW_WINDOW}>" aria-label="<{$smarty.const._MD_TADLINK_VISIT_SITE}>：<{$link.link_title|default:$link.link_url}>" class="badge tad-link-badge-info text-decoration-none ms-1"><{$smarty.const._MD_TADLINK_VISIT_SITE}></a>
                                    <{if $link.overdue|default:false}>
                                        <span class="badge bg-danger ms-1"><{$smarty.const._MD_TADLINK_OVERDUE}></span>
                                    <{/if}>
                                    <div class="tad-link-muted text-break"><{$link.link_url}></div>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-2">
                                        <button type="button" class="btn btn-outline-secondary tad-link-btn-touch btn-move-up" aria-label="<{$smarty.const._MD_TADLINK_MOVE_UP}> <{$link.link_title|default:$link.link_url}>"><i class="fa-solid fa-arrow-up" aria-hidden="true"></i><span class="sr-only visually-hidden"><{$smarty.const._MD_TADLINK_MOVE_UP}></span></button>
                                        <button type="button" class="btn btn-outline-secondary tad-link-btn-touch btn-move-down" aria-label="<{$smarty.const._MD_TADLINK_MOVE_DOWN}> <{$link.link_title|default:$link.link_url}>"><i class="fa-solid fa-arrow-down" aria-hidden="true"></i><span class="sr-only visually-hidden"><{$smarty.const._MD_TADLINK_MOVE_DOWN}></span></button>
                                        <button type="button" onclick="delete_tad_link_func(<{$link.link_sn}>)" class="btn btn-danger tad-link-btn-touch" aria-label="<{$smarty.const._TAD_DEL}> <{$link.link_title|default:$link.link_url}>"><i class="fa-solid fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></button>
                                        <a href="index.php?op=tad_link_form&amp;mode=batch&amp;link_sn=<{$link.link_sn}>" class="btn btn-warning tad-link-btn-touch" aria-label="<{$smarty.const._TAD_EDIT}> <{$link.link_title|default:$link.link_url}>"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
                                    </div>
                                </td>
                            </tr>
                        <{/foreach}>
                        </tbody>
                    </table>
                </div>
                <p class="form-text tad-link-muted"><{$smarty.const._MD_TADLINK_BATCH_SORT_HINT}></p>
                <input type="hidden" id="all_sn" name="all_sn">
                <input type="hidden" name="op" value="delete_all_link">
                <input type="hidden" name="mode" value="batch">
                <input type="hidden" name="cate_sn" value="<{$show_cate_sn|default:''}>">
                <{$token_form|default:''}>
                <button type="button" onclick="delete_all_link_func()" class="btn btn-danger tad-link-btn-touch"><{$smarty.const._MD_TADLINK_BATCH_DEL}></button>
            </form>
        </div>
    </div>
<{else}>

    <{if $all_content|default:false}>

        <h3 class="mb-3"><{if $cate.cate_sn|default:false}><{$cate.cate_title}><{else}><{$smarty.const._MD_TADLINK_UNCATEGORIZED}><{/if}></h3>
        <div class="row">
            <div class="col-sm-3">
                <{$ztree_code|default:''}>
                <{if $tad_link_adm && $show_cate_sn}>
                    <div class="text-center mt-2">
                        <a href="index.php?mode=batch&amp;cate_sn=<{$show_cate_sn|default:''}>" class="btn btn-success tad-link-btn-touch"><{$smarty.const._MD_TADLINK_BATCH}><{if $cate.cate_sn|default:false}><{$cate.cate_title}><{else}><{$smarty.const._MD_TADLINK_UNCATEGORIZED}><{/if}></a>
                    </div>
                <{/if}>
            </div>

            <div class="col-sm-9">
                <{foreach item=link from=$all_content}>
                    <div class="row tad-link-item" id="link<{$link.link_sn}>">
                        <div class="col-sm-3 text-center">
                            <a href="<{$link.pic}>" class="fancybox d-inline-block" aria-label="<{$smarty.const._MD_TADLINK_ENLARGE_PIC}>：<{$link.link_title|default:$link.link_url}>"><img src="<{$link.thumb}>" class="img-fluid" alt="<{$link.link_title|default:$link.link_url}> <{$smarty.const._MD_TADLINK_THUMB_ALT}>"></a>
                        </div>

                        <div class="col-sm-9">

                            <{if $tad_link_adm or ($now_uid and $link.uid==$now_uid)}>
                                <div class="float-end d-flex gap-2 mb-2">
                                    <button type="button" onclick="delete_tad_link_func(<{$link.link_sn}>)" class="btn btn-danger tad-link-btn-touch" aria-label="<{$smarty.const._TAD_DEL}> <{$link.link_title|default:$link.link_url}>"><i class="fa-solid fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></button>
                                    <a href="index.php?op=tad_link_form&amp;link_sn=<{$link.link_sn}>" class="btn btn-warning tad-link-btn-touch" aria-label="<{$smarty.const._TAD_EDIT}> <{$link.link_title|default:$link.link_url}>"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
                                </div>
                            <{/if}>

                            <h4 class="fs-4 mb-2">
                                <a href="index.php?link_sn=<{$link.link_sn}>"><{if $link.link_title|default:false}><{$link.link_title}><{else}><{$smarty.const._MD_TADLINK_VISIT_SITE}><{/if}></a>
                            </h4>

                            <div class="tad-link-meta">
                                <{if $link.cate_sn && $link.cate_title}><a href="index.php?cate_sn=<{$link.cate_sn}>"><{$link.cate_title}></a><{else}><span class="tad-link-danger-text"><{$smarty.const._MD_TADLINK_UNCATEGORIZED}></span><{/if}> |
                                <a href="index.php?op=go&amp;link_sn=<{$link.link_sn}>" target="_blank" rel="noopener noreferrer" title="<{$smarty.const._MD_TADLINK_NEW_WINDOW}>" aria-label="<{$smarty.const._MD_TADLINK_VISIT_SITE}>：<{$link.link_title|default:$link.link_url}>"><{$smarty.const._MD_TADLINK_VISIT_SITE}></a>
                                <span class="tad-link-muted text-break ms-1">(<{$link.link_url}>)</span>
                            </div>

                            <div class="tad-link-desc"><{$link.link_desc}></div>

                        </div>
                    </div>
                <{/foreach}>
            </div>
        </div>

        <{if $bar|default:false}>
            <nav class="my-4" aria-label="Pagination">
                <{$bar}>
            </nav>
        <{/if}>
    <{/if}>

    <{if $post_cate_arr or $tad_link_adm}>
        <{include file="$xoops_rootpath/modules/tad_link/templates/op_tad_link_form.tpl"}>
    <{/if}>
<{/if}>