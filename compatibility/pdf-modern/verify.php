<?php
$mode=$argv[1]??'';if(!in_array($mode,['legacy','modern'],true))throw new RuntimeException('Choose explicit compatibility mode');
$argv=[__FILE__,'comercio','1'];require __DIR__.'/../../native-lab/test-bootstrap.php';
$root=realpath(__DIR__.'/../..');$runtime=$root.'/.native-runtime/pdf-modern';
if(class_exists('Dompdf\Dompdf',false))throw new RuntimeException('Renderer loaded before isolation boundary');
if($mode==='modern')require $runtime.'/vendor/autoload.php';
class PdfFictionalDocument {public $data=[];function __get($key){return $this->data[$key]??null;}function __isset($key){return isset($this->data[$key]);}}
$doc=new PdfFictionalDocument();$fields=['account_number','additional_information','contact','date_of_due','delivery_date','description','guides','legends','payment_method_type','phone','sale_opportunity','shipping_address'];foreach($fields as $k)$doc->data[$k]=null;
$location=(object)['logo'=>null,'address'=>'Avenida Ficticia 100','district_id'=>'-','province_id'=>'-','department_id'=>'-','telephone'=>'-','email'=>'-'];
$customer=(object)['name'=>'Cliente FICTICIO de compatibilidad','number'=>'00000000','address'=>'','telephone'=>null,'identity_document_type'=>(object)['description'=>'DNI']];
$company=(object)['name'=>'Empresa FICTICIA SIN VALIDEZ FISCAL','number'=>'00000000000','logo'=>null];
$doc->data+=['id'=>1,'document_type_id'=>'COT','prefix'=>'COT-PRUEBA','establishment'=>$location,'customer'=>$customer,'date_of_issue'=>Carbon\Carbon::parse('2026-11-28'),'currency_type'=>(object)['symbol'=>'S/','description'=>'Soles'],'seller'=>(object)['name'=>'Vendedor ficticio'],'user'=>(object)['name'=>'Vendedor ficticio'],'payments'=>collect([])];
foreach(['total_discount','total_exportation','total_free','total_unaffected','total_taxed','total_igv','total_prepayment'] as $k)$doc->data[$k]=0;
$doc->data['total_exonerated']=47;$doc->data['total']=47;
$doc->data['items']=collect([(object)['item_id'=>1,'quantity'=>1,'unit_price'=>47,'total'=>47,'attributes'=>null,'discounts'=>null,'item'=>(object)['unit_type_id'=>'NIU','description'=>'Servicio FICTICIO no fiscal','is_set'=>0,'lots_group'=>[],'brand'=>'Prueba']]]);
view()->addLocation(app_path('CoreFacturalo/Templates'));$html=view('pdf.default.quotation_a4',['company'=>$company,'document'=>$doc])->render();
file_put_contents($runtime.'/quotation.html',$html);
if(strpos($html,'Servicio FICTICIO no fiscal')===false||strpos($html,'47.00')===false)throw new RuntimeException('Original quotation template did not render fixture facts');
$options=config('dompdf.options');$options['enable_remote']=false;$options['enable_php']=false;
if(!is_dir($runtime.'/assets'))mkdir($runtime.'/assets',0700,true);
if($mode==='modern'){$options['chroot']=[public_path(),app_path('CoreFacturalo/Templates'),$runtime.'/assets'];$options['enable_javascript']=false;}
config(['dompdf.options'=>$options]);$wrapper=app('dompdf.wrapper');$wrapper->loadHTML($html)->setPaper('a4');$pdf=$wrapper->output(['compress'=>0]);
if(substr($pdf,0,5)!=='%PDF-'||strlen($pdf)<1000)throw new RuntimeException('Original Laravel wrapper failed');
file_put_contents($runtime.'/'.$mode.'-quotation.pdf',$pdf);
$probe=$runtime.'/private-probe.png';$image=imagecreatetruecolor(8,8);$red=imagecolorallocate($image,200,10,10);imagefill($image,0,0,$red);imagepng($image,$probe);imagedestroy($image);copy($probe,$runtime.'/assets/allowed.png');
$counts=[];foreach(['private-probe.png','assets/allowed.png'] as $file){$asset=new Dompdf\Dompdf($options);$asset->setBasePath($root.'/');$asset->loadHtml('<html><body>Asset probe<img src=".native-runtime/pdf-modern/'.$file.'" /></body></html>');$asset->render();$counts[$file]=substr_count($asset->output(['compress'=>0]),'/Subtype /Image');}
$images=$counts['private-probe.png'];if($mode==='modern'&&$counts['assets/allowed.png']<1)throw new RuntimeException('Positive allowed asset control failed');
if($mode==='modern'&&$images!==0)throw new RuntimeException('Private asset escaped chroot');
$active=new Dompdf\Dompdf($options);$active->loadHtml('<html><body><script type="text/javascript">app.alert("fictitious PDF probe");</script><p>Active content probe</p></body></html>');$active->render();$javascript=strpos($active->output(),'/JavaScript')!==false;if($mode==='modern'&&$javascript)throw new RuntimeException('PDF active script enabled');
$sentinel=$runtime.'/php-executed-'.$mode.'-'.bin2hex(random_bytes(4));$php=new Dompdf\Dompdf($options);$php->loadHtml('<html><body><script type="text/php">file_put_contents('.var_export($sentinel,true).',"fixture");</script><p>PHP disabled</p></body></html>');$php->render();if(file_exists($sentinel))throw new RuntimeException('Embedded PHP executed');
if($mode==='modern'){
 $positiveOptions=$options;$positiveOptions['enable_php']=true;$positiveOptions['enable_javascript']=true;
 $positive=new Dompdf\Dompdf($positiveOptions);$positive->loadHtml('<html><body>Controlled positive guard fixture</body></html>');$positive->render();
 $known=$runtime.'/controlled-canary-'.bin2hex(random_bytes(4));(new Dompdf\PhpEvaluator($positive->getCanvas()))->evaluate('file_put_contents('.var_export($known,true).',"fixture");');if(!is_file($known))throw new RuntimeException('PHP positive guard fixture not exercised');
 (new Dompdf\PhpEvaluator($php->getCanvas()))->evaluate('file_put_contents('.var_export($sentinel,true).',"fixture");');if(is_file($sentinel))throw new RuntimeException('PHP disabled guard bypass');
 $dom=new DOMDocument();$node=$dom->createElement('script','app.alert("fixture");');$frame=new Dompdf\Frame($node);
 (new Dompdf\JavascriptEmbedder($positive))->render($frame);if(strpos($positive->output(),'/JavaScript')===false)throw new RuntimeException('Javascript positive guard fixture not exercised');
 (new Dompdf\JavascriptEmbedder($active))->render($frame);if(strpos($active->output(),'/JavaScript')!==false)throw new RuntimeException('Javascript disabled guard bypass');
}
$reflection=new ReflectionClass(Dompdf\Dompdf::class);$report=['mode'=>$mode,'original_template'=>'pdf.default.quotation_a4','original_laravel_wrapper'=>true,'local_asset_control_valid'=>$counts['assets/allowed.png']>0,'renderer_from_isolated_vendor'=>strpos(str_replace('\\','/',$reflection->getFileName()),'/.native-runtime/pdf-modern/vendor/')!==false,'pdf_bytes'=>strlen($pdf),'pdf_sha256'=>hash('sha256',$pdf),'private_asset_images'=>$images,'allowed_asset_images'=>$counts['assets/allowed.png'],'active_pdf_javascript'=>$javascript,'embedded_php_executed'=>false,'remote_resources_enabled'=>false,'positive_script_controls_exercised'=>$mode==='modern','fiscal_emission'=>false];
file_put_contents($root.'/audit/finish-local/PDF_COMPAT_'.$mode.'.json',json_encode($report,JSON_PRETTY_PRINT));echo json_encode($report).PHP_EOL;if($mode==='legacy'&&$counts['assets/allowed.png']<1)exit(2);
