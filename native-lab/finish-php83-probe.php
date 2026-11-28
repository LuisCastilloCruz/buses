<?php
register_shutdown_function(function(){ $e=error_get_last();if($e)echo json_encode(['last_error_type'=>$e['type'],'file'=>basename($e['file']),'line'=>$e['line'],'message'=>substr(preg_replace('/[A-Za-z]:[^ ]+/','[path]',$e['message']),0,350)]).PHP_EOL; });
require __DIR__.'/test-bootstrap.php';
echo 'BOOT_OK'.PHP_EOL;
