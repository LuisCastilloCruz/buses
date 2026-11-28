<?php
require __DIR__.'/schema-bootstrap.php';
if($name!=='mf_finish_system')throw new RuntimeException('System fixture only');
foreach(['websites','hostnames','clients'] as $table)echo $table.': '.$db->table($table)->count().PHP_EOL;
echo 'fourth hostname: '.$db->table('hostnames')->where('fqdn','cuarta.localhost')->count().PHP_EOL;
