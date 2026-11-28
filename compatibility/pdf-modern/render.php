<?php
// Isolated CLI only. No application bootstrap, network credentials, or output path from callers.
if(PHP_SAPI!=='cli'){http_response_code(404);exit(1);}
$root=realpath(__DIR__.'/../..');$runtime=$root.'/.native-runtime/pdf-modern';
$settings=json_decode(file_get_contents($root.'/.native-runtime/settings.json'),true);
if(($settings['purpose']??'')!=='multifactura-finish-local'||realpath($settings['root']??'')!==$root)throw new RuntimeException('Isolated laboratory required');
require $runtime.'/vendor/autoload.php';
$input=stream_get_contents(STDIN,2097153);if(strlen($input)>2097152)throw new RuntimeException('Input limit');
$v=json_decode($input,true,32,JSON_THROW_ON_ERROR);if(!is_array($v)||array_diff(array_keys($v),['html','paper'])||!is_string($v['html']??null)||!in_array($v['paper']??'a4',['a4','a5','letter'],true))throw new RuntimeException('Invalid render contract');
$options=new Dompdf\Options(['isRemoteEnabled'=>false,'isPhpEnabled'=>false,'isJavascriptEnabled'=>false,'chroot'=>[$root.'/public',$root.'/app/CoreFacturalo/Templates'],'tempDir'=>$runtime]);
$pdf=new Dompdf\Dompdf($options);$pdf->loadHtml($v['html'],'UTF-8');$pdf->setPaper($v['paper']??'a4');$pdf->render();$out=$pdf->output();if(strlen($out)>10485760)throw new RuntimeException('Output limit');fwrite(STDOUT,$out);

