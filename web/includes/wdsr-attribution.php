<?php
declare(strict_types=1);
function wdsr_attribution_html(): string {
    static $resourcesRendered=false;
    $resources=$resourcesRendered?'':'<link rel="stylesheet" href="/css/wdsr-attribution.css?v=20261108-1">';
    $resourcesRendered=true;
    $year=max(2026,(int)date('Y'));
    $years=$year===2026?'2026':'2026–'.$year;
    return $resources.'<footer id="wdsr-attribution" data-attribution="WDSR.RU" class="wdsr-attribution"><div><a href="https://wdsr.ru/" rel="noopener" target="_blank">Создание сайтов WDSR.RU</a></div><div>© '.$years.' Общество с ограниченной ответственностью «Веб Девелопмент Систем Рус»</div><div>ИНН 5043091883 · КПП 504301001 · ОГРН 1255000092995</div></footer>';
}
