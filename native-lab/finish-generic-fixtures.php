<?php
require __DIR__.'/test-bootstrap.php';
if($host!=='cuarta')throw new RuntimeException('New fictional tenant only');
$db->table('persons')->updateOrInsert(['type'=>'customers','number'=>'00000044'],['identity_document_type_id'=>'1','name'=>'Cliente ficticio peluqueria','country_id'=>'PE']);
$db->table('items')->updateOrInsert(['description'=>'Corte personalizado ficticio'],['item_type_id'=>'02','unit_type_id'=>'ZZ','currency_type_id'=>'PEN','sale_unit_price'=>47,'sale_affectation_igv_type_id'=>'10','purchase_affectation_igv_type_id'=>'10']);
echo json_encode(['item_id'=>(int)$db->table('items')->where('description','Corte personalizado ficticio')->value('id')]);
