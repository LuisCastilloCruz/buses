<?php
require __DIR__.'/test-bootstrap.php';
$options=config('dompdf.options');
if($options['enable_remote']!==false || $options['enable_php']!==false)throw new RuntimeException('Unsafe local PDF options');
$pdf=new Dompdf\Dompdf($options);$pdf->loadHtml('<html><body><h1>Documento FICTICIO NO FISCAL</h1><table><tr><td>Servicio ficticio</td><td>S/ 47.00</td></tr></table></body></html>');$pdf->render();
$bytes=$pdf->output();if(substr($bytes,0,5)!=='%PDF-'||strlen($bytes)<500)throw new RuntimeException('PDF rendering failed');
echo 'PASS local PDF remote/PHP disabled; non-fiscal rendering '.strlen($bytes).' bytes'.PHP_EOL;
