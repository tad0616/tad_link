<{if $xoops_isuser|default:false}>
    <script type="text/javascript">
        $(document).ready(function(){
            $('#LinkGet').click(function() {
                $.post("link_ajax.php", { url: $('#LinkUrl').val()},
                function(obj) {
                    if (obj.title) { $('#LinkTitle').val(obj.title); }
                    if (obj.description) { $('#LinkDesc').val(obj.description); }
                    preview_thumb();
                }, 'json');
            });

            $('#ThumbPreviewBtn').click(preview_thumb);

            //站內相對路徑無法截圖，只預覽 http(s) 網址
            function preview_thumb() {
                var url = $('#LinkUrl').val();
                if (/^https?:\/\//i.test(url)) {
                    $('#thumb').attr("src","https://capture.heartrails.com/400x300/border?"+url);
                }
            }
        });
    </script>

    <fieldset class="border border-dark-subtle bg-body-tertiary rounded shadow-sm p-3 mb-3">
        <legend class="float-none w-auto border bg-info-subtle text-dark py-1 px-3 fs-5 rounded"><{$smarty.const._MD_TADLINK_FORM}></legend>
        <form action="index.php" method="post" id="myForm" enctype="multipart/form-data" aria-label="<{$smarty.const._MD_TADLINK_FORM}>">
            <div class="row mb-3">
                <div class="col-sm-12">
                    <label for="LinkUrl" class="form-label"><{$smarty.const._MD_TADLINK_LINK_URL}> <span class="tad-link-danger-text" aria-hidden="true">*</span></label>
                    <input type="url" name="link_url" id="LinkUrl" class="validate[required] form-control form-control-lg" required aria-required="true" placeholder="https://..." value="<{$link_url|default:''}>">
                </div>
            </div>

            <div class="row g-3 mb-3 align-items-start">
                <div class="col-sm-6">
                    <label for="LinkTitle" class="form-label"><{$smarty.const._MD_TADLINK_LINK_TITLE}> <span class="tad-link-danger-text" aria-hidden="true">*</span></label>
                    <input type="text" name="link_title" id="LinkTitle" class="validate[required] form-control" required aria-required="true" placeholder="<{$smarty.const._MD_TADLINK_LINK_TITLE}>" value="<{$link_title|default:''}>">
                </div>
                <div class="col-sm-4">
                    <label for="unable_date" class="form-label"><{$smarty.const._MD_TADLINK_UNABLE_DATE}></label>
                    <input type="text" name="unable_date" class="form-control" value="<{$unable_date|default:''}>" id="unable_date" aria-describedby="unable_date_help" placeholder="YYYY-MM-DD" onClick="WdatePicker({dateFmt:'yyyy-MM-dd' , startDate:'%y-%M-%d'})">
                    <div id="unable_date_help" class="form-text tad-link-muted"><{$smarty.const._MD_TADLINK_DATE_HINT}></div>
                </div>
                <div class="col-sm-2 d-flex align-items-end pt-sm-4">
                    <button type="button" id="LinkGet" class="btn btn-primary tad-link-btn-touch w-100"><i class="fa-solid fa-cloud-arrow-down" aria-hidden="true"></i> <{$smarty.const._MD_TADLINK_AUTOGET}></button>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <{if $get_tad_link_cate_options|default:false}>
                    <div class="col-sm-6">
                        <label for="cate_sn" class="form-label"><{$smarty.const._MD_TADLINK_CATE}> <span class="tad-link-danger-text" aria-hidden="true">*</span></label>
                        <select name="cate_sn" size="1" id="cate_sn" class="validate[required] form-select" required aria-required="true">
                            <{if $tad_link_adm|default:false}>
                                <option value=""><{$smarty.const._MD_TADLINK_SELECT_CATE}></option>
                            <{/if}>
                            <{$get_tad_link_cate_options|default:''}>
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <{if $tad_link_adm|default:false}>
                            <label for="new_cate" class="form-label"><{$smarty.const._MD_TADLINK_NEW_CATE}></label>
                            <input type="text" name="new_cate" class="form-control" id="new_cate" placeholder="<{$smarty.const._MD_TADLINK_NEW_CATE}>">
                        <{/if}>
                    </div>
                <{elseif $tad_link_adm}>
                    <div class="col-sm-12">
                        <label for="new_cate" class="form-label"><{$smarty.const._MD_TADLINK_ADD_NEW_CATE}> <span class="tad-link-danger-text" aria-hidden="true">*</span></label>
                        <input type="text" name="new_cate" class="validate[required] form-control" id="new_cate" required aria-required="true" placeholder="<{$smarty.const._MD_TADLINK_ADD_NEW_CATE}>">
                    </div>
                <{/if}>
            </div>

            <div class="row g-3 mb-3 align-items-start">
                <div class="col-sm-6">
                    <label for="LinkDesc" class="form-label"><{$smarty.const._MD_TADLINK_LINK_DESC}></label>
                    <textarea name="link_desc" class="form-control" rows="3" id="LinkDesc" placeholder="<{$smarty.const._MD_TADLINK_LINK_DESC}>"><{$link_desc|default:''}></textarea>
                </div>
                <div class="col-sm-2 text-center">
                    <button type="button" id="ThumbPreviewBtn" class="btn btn-outline-secondary p-1 tad-link-btn-touch" aria-label="<{$smarty.const._MD_TADLINK_PREVIEW_THUMB}>">
                        <img src="<{$pic|default:''}>" id="thumb" class="img-fluid" alt="<{$smarty.const._MD_TADLINK_THUMB_ALT}>">
                    </button>
                </div>
                <div class="col-sm-4">
                    <label for="LinkPic" class="form-label"><{$smarty.const._MD_TADLINK_UPLOAD_PIC}></label>
                    <input type="file" name="pic" id="LinkPic" class="form-control" accept="image/gif,image/jpeg,image/png,image/webp">
                </div>
            </div>

            <div class="bar">
                <input type="hidden" name="enable" value="1">
                <input type="hidden" name="mode" value="<{$mode|default:''}>">
                <input type="hidden" name="link_sn" value="<{$link_sn|default:''}>">
                <input type="hidden" name="op" value="<{$next_op|default:''}>">
                <{$token_form|default:''}>
                <button type="submit" class="btn btn-info tad-link-btn-touch"><i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> <{if $link_sn|default:false}><{$smarty.const._TAD_SAVE}><{else}><{$smarty.const._MD_TADLINK_QUICK_ADD}><{/if}></button>
            </div>
        </form>
    </fieldset>

    <div role="status" aria-live="polite" class="mt-2"><{$chk_msg|default:''}></div>
    <div class="clearfix"></div>
<{/if}>