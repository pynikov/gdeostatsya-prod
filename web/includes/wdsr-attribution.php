<?php
declare(strict_types=1);
function wdsr_attribution_html(): string {
    $year = date('Y');
    return <<<HTML
<div id="wdsr-attribution" data-attribution="WDSR.RU" style="box-sizing:border-box;width:100%;display:flex;justify-content:center;align-items:baseline;flex-wrap:wrap;gap:.35rem 1rem;padding:1rem;text-align:center;font:inherit;font-size:.875rem;line-height:1.55"><strong>© {$year} ГдеОстаться.ру</strong> <span>ООО «Веб Девелопмент Систем Рус» · <a href="https://wdsr.ru/" style="color:inherit;text-decoration:underline">wdsr.ru</a> <small>(ИНН 5043091883 · КПП 504301001 · ОГРН 1255000092995)</small></span> <span>Разработчик — <a href="https://pynikov.ru/" style="color:inherit;text-decoration:underline">pynikov.ru</a></span></div>
HTML;
}
