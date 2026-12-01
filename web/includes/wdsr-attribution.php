<?php
declare(strict_types=1);
function wdsr_attribution_html(): string {
    $year = date('Y');
    return <<<HTML
<div id="wdsr-attribution" data-attribution="WDSR.RU" style="box-sizing:border-box;width:100%;display:flex;justify-content:center;align-items:baseline;align-content:center;align-self:center;flex-wrap:wrap;gap:2px 10px;padding:6px 0;text-align:center;font-family:inherit;font-size:12px!important;font-weight:400;line-height:1.5"><strong style="font-size:inherit!important;font-weight:500">© {$year} ГдеОстаться.ру</strong> <span style="font-size:inherit!important">ООО «Веб Девелопмент Систем Рус» · <a href="https://wdsr.ru/" style="font-size:inherit!important;color:inherit;text-decoration:underline">wdsr.ru</a> <small style="font-size:inherit!important">(ИНН 5043091883 · КПП 504301001 · ОГРН 1255000092995)</small></span> <span style="font-size:inherit!important">Разработчик — <a href="https://pynikov.ru/" style="font-size:inherit!important;color:inherit;text-decoration:underline">pynikov.ru</a></span></div>
HTML;
}
