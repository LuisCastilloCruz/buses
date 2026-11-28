param([switch]$Ollama)
$ErrorActionPreference='Stop'
$root=(Resolve-Path (Join-Path $PSScriptRoot '..')).Path
Push-Location $root
try {
 & powershell -NoProfile -File native-lab/resume-v6.ps1
 if($LASTEXITCODE -ne 0){throw 'Local service preflight failed'}
 if($Ollama){
  $runtime=Join-Path $root '.native-runtime'
  $existing=Get-NetTCPConnection -LocalPort 8901 -State Listen -ErrorAction SilentlyContinue
  $reuse=$false
  if($existing){
   $pidFile=Join-Path $runtime 'gateway.pid'
   if(!(Test-Path -LiteralPath $pidFile)){throw 'Occupied gateway has no owned PID marker'}
   $ownedId=[int](Get-Content -LiteralPath $pidFile -Raw)
   $owned=Get-CimInstance Win32_Process -Filter ('ProcessId='+$ownedId)
   $marker=(Get-Item -LiteralPath $pidFile).LastWriteTime
   if(!$owned -or $owned.ExecutablePath -ne 'C:\Program Files\nodejs\node.exe' -or $owned.CommandLine -notmatch 'gateway/server\.mjs' -or @($existing | Where-Object {$_.OwningProcess -ne $ownedId -or $_.LocalAddress -notin @('127.0.0.1','::1')}).Count -gt 0 -or [Math]::Abs(($marker-$owned.CreationDate).TotalSeconds) -gt 15){throw 'Occupied gateway identity differs from owned startup marker'}
   $reuse=$true
  }
  $php='C:\laragon\bin\php\php-7.4.33-Win32-vc15-x64\php.exe'
  & $php native-lab/configure-ollama-v7.php dental 1 enable
  if($LASTEXITCODE -ne 0){throw 'Local inference authorization failed'}
  & $php native-lab/finish-sync-local-channel.php cuarta
  if($LASTEXITCODE -ne 0){throw 'Fourth business channel not prepared'}
  $env:AR_GATEWAY_CONFIG=Join-Path $runtime 'ollama-gateway.json'
  try {
   if(!$reuse){
   $stamp=Get-Date -Format yyyyMMdd-HHmmss
   $node='C:\Program Files\nodejs\node.exe'
   $p=Start-Process $node -ArgumentList 'gateway/server.mjs' -WorkingDirectory $root -WindowStyle Hidden -PassThru -RedirectStandardOutput "$runtime/gateway-$stamp.out.log" -RedirectStandardError "$runtime/gateway-$stamp.err.log"
   $p.Id | Set-Content "$runtime/gateway.pid"
   Start-Sleep -Milliseconds 750
   $p.Refresh();if($p.HasExited){throw 'Local gateway exited; inspect private log'}
   }else{Write-Output 'Verified owned loopback gateway reused; no process replaced.'}
  }finally{Remove-Item Env:AR_GATEWAY_CONFIG -ErrorAction SilentlyContinue}
 }
 Write-Output 'MultiFactura: http://localhost:8883 ; businesses tattoo/dental/comercio/cuarta.localhost:8883. Credentials remain in private ACCESS.txt.'
 Write-Output 'Ollama is optional and expires after 24 hours. Enable Local mode per fictional business in AiReception settings. Meta/OpenAI remain disconnected.'
}finally{Pop-Location}
