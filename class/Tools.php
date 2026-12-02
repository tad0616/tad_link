<?php
namespace XoopsModules\Tad_link;

use XoopsModules\Tadtools\Utility;

class Tools
{

//只允許 http/https 網址，其餘（javascript:、file:、php:// 等）回傳空字串
    public static function safe_url($url)
    {
        $url = trim((string) $url);
        //含控制字元（\r\n 等）一律拒絕，避免標頭注入或瀏覽器解析差異
        if (preg_match('/[\x00-\x1f\x7f]/', $url)) {
            return '';
        }

        //接受 http(s):// 與站內絕對路徑（/uploads/x.pdf）；擋 // 與 /\ 開頭（瀏覽器會當成外站）
        return preg_match('#^(https?://|/(?![/\\\\]))#i', $url) ? $url : '';
    }

//只抓公開網路上的 http/https 網址，擋內網與保留位址（防 SSRF）
//每次轉址都重新檢查，並把連線鎖定在檢查過的 IP（防 DNS rebinding）
    public static function fetch_public_url($url, $max_redirects = 3)
    {
        if (!function_exists('curl_init')) {
            return '';
        }
        for ($i = 0; $i <= $max_redirects; $i++) {
            $url   = self::safe_url($url);
            $parts = parse_url($url);
            if ('' === $url || empty($parts['host'])) {
                return '';
            }
            $port = (int) ($parts['port'] ?? ('https' === strtolower($parts['scheme']) ? 443 : 80));
            if (!in_array($port, [80, 443], true)) {
                return '';
            }
            $host    = trim($parts['host'], '[]');
            $is_ip   = false !== filter_var($host, FILTER_VALIDATE_IP);
            $ip      = $is_ip ? $host : gethostbyname($host); // ponytail: 只解析 IPv4，純 IPv6 網域會抓不到
            if (false === filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_GLOBAL_RANGE)) {
                return '';
            }

            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => false,
                CURLOPT_PROTOCOLS      => CURLPROTO_HTTP | CURLPROTO_HTTPS,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_TIMEOUT        => 10,
                CURLOPT_USERAGENT      => 'Mozilla/5.0',
                //沿用原本不驗憑證的行為，只用來抓標題與描述
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => 0,
                //超過 1MB 就中斷，只需要 <head> 的標題與描述
                CURLOPT_NOPROGRESS       => false,
                CURLOPT_XFERINFOFUNCTION => static fn($ch, $dl_total, $dl_now) => $dl_now > 1048576 ? 1 : 0,
            ]);
            if (!$is_ip) {
                curl_setopt($ch, CURLOPT_RESOLVE, ["{$host}:{$port}:{$ip}"]);
            }
            $body = curl_exec($ch);
            $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
            $next = (string) curl_getinfo($ch, CURLINFO_REDIRECT_URL);
            unset($ch);

            if ($code >= 300 && $code < 400 && '' !== $next) {
                $url = $next;
                continue;
            }

            return is_string($body) ? $body : '';
        }

        return '';
    }

//目前使用者可否修改某筆連結（管理員或發布者本人）
    public static function can_edit_link($link_sn)
    {
        global $xoopsDB, $xoopsUser, $tad_link_adm;
        if ($tad_link_adm) {
            return true;
        }
        $uid = $xoopsUser ? (int) $xoopsUser->uid() : 0;
        if (empty($uid) || empty($link_sn)) {
            return false;
        }
        $sql    = 'SELECT `uid` FROM `' . $xoopsDB->prefix('tad_link') . '` WHERE `link_sn`=?';
        $result = Utility::query($sql, 'i', [(int) $link_sn]) or Utility::web_error($sql, __FILE__, __LINE__);
        list($owner) = $xoopsDB->fetchRow($result);

        return (int) $owner === $uid;
    }

//連結是否可對外瀏覽／轉址：已啟用且未過期；管理員與發布者本人不受限（要能檢視後再編輯）
    public static function link_available(array $link)
    {
        $unable = (string) ($link['unable_date'] ?? '0000-00-00');
        if ('1' === (string) ($link['enable'] ?? '') && ('0000-00-00' === $unable || $unable >= date('Y-m-d'))) {
            return true;
        }

        return self::can_edit_link($link['link_sn'] ?? 0);
    }

//下架日只收 YYYY-MM-DD 且為有效日期，其餘視為不下架
    public static function safe_date($date)
    {
        $date = trim((string) $date);
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $m) && checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
            return $date;
        }

        return '0000-00-00';
    }

//分類顏色會輸出到 style 與 JS，只收 #hex、rgb()/rgba() 或色彩名稱
    public static function safe_color($color)
    {
        $color = trim((string) $color);

        return preg_match('/^(#[0-9a-f]{3,8}|rgba?\([\d\s.,%]+\)|[a-z]+)$/i', $color) ? $color : '';
    }

//刪除連結的圖片與縮圖
    public static function del_pic($link_sn)
    {
        $link_sn = (int) $link_sn;
        foreach ([_TADLINK_PIC_PATH, _TADLINK_THUMB_PIC_PATH] as $dir) {
            if (is_file("{$dir}/{$link_sn}.jpg")) {
                unlink("{$dir}/{$link_sn}.jpg");
            }
        }
    }

//$to_cate_sn 是否為 $cate_sn 的子孫分類（搬移分類時防止形成迴圈）
    public static function is_sub_cate($cate_sn, $to_cate_sn)
    {
        global $xoopsDB;
        $sql    = 'SELECT `cate_sn` FROM `' . $xoopsDB->prefix('tad_link_cate') . '` WHERE `of_cate_sn`=?';
        $result = Utility::query($sql, 'i', [(int) $cate_sn]) or Utility::web_error($sql, __FILE__, __LINE__);

        while (list($sub_cate_sn) = $xoopsDB->fetchRow($result)) {
            if ($sub_cate_sn == $to_cate_sn || self::is_sub_cate($sub_cate_sn, $to_cate_sn)) {
                return true;
            }
        }

        return false;
    }

//分類底下的連結數
    public static function tad_link_cate_count()
    {
        $all = [];
        global $xoopsDB;
        $sql    = 'SELECT `cate_sn`, COUNT(*) FROM `' . $xoopsDB->prefix('tad_link') . '` GROUP BY `cate_sn`';
        $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

        while (list($cate_sn, $count) = $xoopsDB->fetchRow($result)) {
            $all[$cate_sn] = (int) ($count);
        }

        return $all;
    }

//取得所有類別標題
    public static function block_link_cate($selected = '')
    {
        global $xoopsDB;
        $counter = self::tad_link_cate_count();
        $sc      = [];
        if (! empty($selected)) {
            $sc = explode(',', $selected);
        }

        $js = '<script>
        function bbv(){
        i=0;
        var arr = new Array();';

        $sql    = 'SELECT `cate_sn`,`cate_title` FROM `' . $xoopsDB->prefix('tad_link_cate') . '` ORDER BY `of_cate_sn`,`cate_sort`';
        $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

        $option = '';
        while (list($cate_sn, $cate_title) = $xoopsDB->fetchRow($result)) {
            $cate_title   = htmlspecialchars((string) $cate_title, ENT_QUOTES);
            $cate_counter = isset($counter[$cate_sn]) ? '(' . $counter[$cate_sn] . ')' : '';
            $js .= "if(document.getElementById('c{$cate_sn}').checked){
                arr[i] = document.getElementById('c{$cate_sn}').value;
                i++;
            }";
            $ckecked = (in_array($cate_sn, $sc)) ? 'checked' : '';
            $option .= "
            <span style='white-space:nowrap;'>
                <input type='checkbox' id='c{$cate_sn}' value='{$cate_sn}' class='bbv' onChange=bbv() $ckecked><label for='c{$cate_sn}'>$cate_title {$cate_counter}</label>
            </span> ";
        }

        $js .= "document.getElementById('bb').value=arr.join(',');
        }
        </script>";

        $main['js']   = $js;
        $main['form'] = $option;

        return $main;
    }

}
