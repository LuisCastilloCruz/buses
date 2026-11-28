$ErrorActionPreference='Stop'
$root=(Resolve-Path (Join-Path $PSScriptRoot '..')).Path
Push-Location $root
try {
 $php='C:\laragon\bin\php\php-7.4.33-Win32-vc15-x64\php.exe';$node='C:\Program Files\nodejs\node.exe'
 & $node qa/ai-reception-evaluation/v71-preflight.mjs
 if($LASTEXITCODE -ne 0){throw 'Inference resource guard'}
 & $php native-lab/v71-e2e-real.php cuarta 1 prepare
 if($LASTEXITCODE -ne 0){throw 'Channel preparation failed'}
 & $php native-lab/finish-sync-local-channel.php cuarta
 if($LASTEXITCODE -ne 0){throw 'Channel configuration failed'}
 if(Get-NetTCPConnection -LocalPort 8901 -State Listen -ErrorAction SilentlyContinue){throw 'Gateway already running; inspect owner'}
 $env:AR_GATEWAY_CONFIG=Join-Path $root '.native-runtime/ollama-gateway.json'
 $gateway=Start-Process $node -ArgumentList 'gateway/server.mjs' -WorkingDirectory $root -WindowStyle Hidden -PassThru -RedirectStandardOutput '.native-runtime/generic-gateway.out' -RedirectStandardError '.native-runtime/generic-gateway.err'
 try {Start-Sleep -Seconds 1;& $php native-lab/v71-e2e-real.php cuarta 1;if($LASTEXITCODE -ne 0){throw 'Generic E2E failed'}}finally{$gateway.Refresh();if(!$gateway.HasExited){Stop-Process -Id $gateway.Id};Remove-Item Env:AR_GATEWAY_CONFIG}
}finally{Pop-Location}
