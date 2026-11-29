param([switch]$Gateway)
$ErrorActionPreference='Stop'
$uiRoot=Split-Path $PSScriptRoot -Parent
$uiRuntime=Join-Path $uiRoot '.native-runtime'
$uiSettings=Get-Content (Join-Path $uiRuntime 'settings.json') -Raw | ConvertFrom-Json
if($uiSettings.purpose -ne 'multifactura-ui-modern' -or $uiSettings.root -ne $uiRoot.Replace('\','/')){throw 'Wrong isolated UI runtime'}
function Port-Open([int]$Port){$client=New-Object Net.Sockets.TcpClient;try{$client.Connect('127.0.0.1',$Port);return $true}catch{return $false}finally{$client.Dispose()}}
if(!(Port-Open 13339)){
 $uiData=Join-Path $uiRuntime 'mysql-data'
 if(!(Test-Path (Join-Path $uiData 'auto.cnf'))){throw 'No initialized UI database; refusing automatic migrations or restore'}
 $args=@('--no-defaults','--basedir="C:\laragon\bin\mysql\mysql-8.4.3-winx64"',('--datadir="'+$uiData+'"'),'--port=13339','--bind-address=127.0.0.1','--mysqlx=0','--max-connections=32','--innodb-buffer-pool-size=64M','--restrict-fk-on-non-standard-key=OFF','--console')
 $uiProcess=Start-Process 'C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysqld.exe' -ArgumentList $args -WindowStyle Hidden -PassThru -RedirectStandardOutput (Join-Path $uiRuntime 'mysql-resume.out') -RedirectStandardError (Join-Path $uiRuntime 'mysql-resume.err')
 Set-Content (Join-Path $uiRuntime 'mysql.pid') $uiProcess.Id
}
if(!(Port-Open 8893)){
 $uiProcess=Start-Process 'C:\laragon\bin\php\php-7.4.33-Win32-vc15-x64\php.exe' -ArgumentList @('-S','127.0.0.1:8893','-t',('"'+(Join-Path $uiRoot 'public')+'"'),('"'+(Join-Path $uiRoot '.ui-harness/router.php')+'"')) -WorkingDirectory $uiRoot -WindowStyle Hidden -PassThru -RedirectStandardOutput (Join-Path $uiRuntime 'http-resume.out') -RedirectStandardError (Join-Path $uiRuntime 'http-resume.err')
 Set-Content (Join-Path $uiRuntime 'http.pid') $uiProcess.Id
}
if($Gateway -and !(Port-Open 8911)){
 $uiConfigPath=Join-Path $uiRuntime 'ollama-gateway.json';$uiConfig=Get-Content $uiConfigPath -Raw | ConvertFrom-Json
 if($uiConfig.port -ne 8911 -or $uiConfig.live -ne $false -or $uiConfig.root -ne $uiSettings.root){throw 'Unsafe gateway configuration'}
 $previousGatewayConfig=$env:AR_GATEWAY_CONFIG
 try{$env:AR_GATEWAY_CONFIG=$uiConfigPath;$uiProcess=Start-Process 'C:\Program Files\nodejs\node.exe' -ArgumentList 'gateway/server.mjs' -WorkingDirectory $uiRoot -WindowStyle Hidden -PassThru -RedirectStandardOutput (Join-Path $uiRuntime 'gateway-resume.out') -RedirectStandardError (Join-Path $uiRuntime 'gateway-resume.err');Set-Content (Join-Path $uiRuntime 'gateway.pid') $uiProcess.Id}finally{$env:AR_GATEWAY_CONFIG=$previousGatewayConfig}
}
Write-Output 'UI laboratory: http://dental.localhost:8893/aireception/overview. Existing services preserved. Bootstrap validates database identity.'
