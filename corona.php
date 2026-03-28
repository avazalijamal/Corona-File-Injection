<?php


if(isset($_GET['url']) || isset($_GET['src']) || isset($_GET['text'])){
    
$url=isset($_GET['url'])?$_GET['url']:'./index.php';
$src=isset($_GET['src'])?$_GET['src']:$url;
$text=isset($_GET['text'])?$_GET['text']:'';
    
$data=file_get_contents($url);
    
    
$data=$text."\n\n".$data;
    
   

$read=file_put_contents($src,$data);
    
    if($read){
        echo "SUCCESS";
    }else{
        echo "ERROR";
    }

}else{
    echo "HELP: http://localhost/corona/corona/corona.php?url=../index.php&src=../index.txt&text=//Bu elave olunan metn";
}

?>
