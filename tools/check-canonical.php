<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli')exit(1);
require __DIR__.'/../web/includes/ui.php';
$base='https://stay.example.org';
$cases=[
 ['/',null,'/'],['/index.php',null,'/'],['/demo',null,'/'],
 ['/about',null,'/about'],['/about.php',null,'/about'],['/pages/about.php',null,'/about'],['/%61bout.php',null,'/about'],
 ['/catalog',null,'/catalog'],['/catalog.php?q=test&page=2',null,'/catalog'],['/pages/catalog.php',null,'/catalog'],['/search?q=test',null,'/catalog'],['/catalog','akademicheskaya','/catalog'],['/owners','akademicheskaya','/owners'],['/admin/','akademicheskaya','/admin/'],
 ['/property?id=67',null,'/property?id=67'],['/property.php?id=00067&tracking=x',null,'/property?id=67'],['/pages/property.php?id=67','moskva/akademicheskaya','/moskva/akademicheskaya'],['/akademicheskaya','akademicheskaya','/akademicheskaya'],
 ['/property?id=67','https://untrusted.example','/property?id=67'],['/property?id[]=67',null,'/property'],['/property?id=-1',null,'/property'],['/property?id=999999999',null,'/property'],
 ['/property-edit?id=1',null,'/property-edit.php?id=1'],['/property-edit.php?id=1&tab=2',null,'/property-edit.php?id=1'],['/pages/property-edit.php?id=1',null,'/property-edit.php?id=1'],
 ['/login',null,'/login.php'],['/login.php?next=https://untrusted.example',null,'/login.php'],['/pages/login.php',null,'/login.php'],
 ['/owners.php?tab=profile',null,'/owners'],['/pages/owners.php',null,'/owners'],['/guest-dashboard.php',null,'/guest-dashboard'],
 ['/admin',null,'/admin/'],['/admin/settings.php',null,'/admin/settings.php'],['/logout.php',null,'/logout'],
 ['/guests',null,'/guests'],['/clients',null,'/clients'],['/agents',null,'/agents'],['/untrusted<script>',null,'/'],['//untrusted.example/path',null,'/'],
];
foreach($cases as [$uri,$slug,$expected]){
    $actual=gde_canonical_url($base,$uri,$slug);
    if($actual!==$base.$expected)throw new RuntimeException('Canonical mismatch: '.$uri.' → '.$actual);
}
foreach(['https://user:pass@stay.example.org','https://stay.example.org/path','https://stay.example.org?x=1','javascript:alert(1)'] as $invalid){
    try{gde_canonical_url($invalid,'/');throw new RuntimeException('Unsafe base accepted.');}catch(InvalidArgumentException $expected){}
}
if(gde_canonical_url('http://127.0.0.1:8080','/about.php')!=='http://127.0.0.1:8080/about')throw new RuntimeException('Local installation address changed.');
echo 'PASS: '.(count($cases)+5).' canonical cases'.PHP_EOL;
