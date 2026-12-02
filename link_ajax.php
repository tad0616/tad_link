<?php
use Xmf\Request;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_link\Tools;
require_once __DIR__ . '/header.php';

// 關閉除錯訊息
header('HTTP/1.1 200 OK');
header('Content-Type: application/json; charset=utf-8');
$xoopsLogger->activated = false;
//僅限有發布權限者（含被授權的訪客群組），只抓公開 http/https，避免被當成匿名代理或讀取本機檔案（file://）
if (!$tad_link_adm && !Utility::get_gperm_cate_arr('tad_link_post', 'tad_link')) {
    die(json_encode(['error' => _TAD_PERMISSION_DENIED]));
}
$url = Tools::safe_url(Request::getString('url'));

//一律回 JSON；抓不到或沒有 description 時給空字串
$date = empty($url) ? false : getUrlData($url);
echo json_encode([
    'title'       => (string) ($date['title'] ?? ''),
    'description' => (string) ($date['metaTags']['description']['value'] ?? ''),
]);

function getUrlData($url)
{
    $result = false;
    $contents = getUrlContents($url);
    if (isset($contents) && is_string($contents)) {
        $title = null;
        $metaTags = null;
        preg_match('/<title>([^>]*)<\/title>/si', $contents, $match);
        if (isset($match) && is_array($match) && count($match) > 0) {
            $title = strip_tags($match[1]);
        }
        preg_match_all('/<[\s]*meta[\s]*name="?' . '([^>"]*)"?[\s]*' . 'content="?([^>"]*)"?[\s]*[\/]?[\s]*>/si', $contents, $match);
        if (isset($match) && is_array($match) && 3 == count($match)) {
            $originals = $match[0];
            $names = $match[1];
            $values = $match[2];
            if (count($originals) == count($names) && count($names) == count($values)) {
                $metaTags = [];
                for ($i = 0, $limiti = count($names); $i < $limiti; $i++) {
                    $metaTags[$names[$i]] = [
                        'html' => htmlentities($originals[$i]),
                        'value' => $values[$i],
                    ];
                }
            }
        }
        $result = [
            'title' => $title,
            'metaTags' => $metaTags,
        ];
    }

    return $result;
}

function getUrlContents($url, $maximumRedirections = 3, $currentRedirection = 0)
{
    //只抓公開網路位址，擋內網（含轉址與 meta refresh 的下一站）
    $contents = Tools::fetch_public_url($url);
    // Check if we need to go somewhere else
    if (isset($contents) && is_string($contents)) {
        preg_match_all('/<[\s]*meta[\s]*http-equiv="?REFRESH"?' . '[\s]*content="?[0-9]*;[\s]*URL[\s]*=[\s]*([^>"]*)"?' . '[\s]*[\/]?[\s]*>/si', $contents, $match);
        if (isset($match) && is_array($match) && 2 == count($match) && 1 == count($match[1])) {
            if (!isset($maximumRedirections) || $currentRedirection < $maximumRedirections) {
                $next = Tools::safe_url($match[1][0]);
                if ('' !== $next) {
                    return getUrlContents($next, $maximumRedirections, ++$currentRedirection);
                }
            }
        }
    }

    return $contents;
}
