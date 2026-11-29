param([ValidateSet('static','visual','functional','e2e','all')][string]$Profile='static')
$ErrorActionPreference='Stop'
Set-Location (Split-Path $PSScriptRoot -Parent)
& .\ui-lab\start.ps1
function Verify-Exit {if($LASTEXITCODE -ne 0){throw "Validation failed with exit $LASTEXITCODE; preserve evidence and inspect."}}
python ui-lab/static.py;Verify-Exit
node --check public/js/aireception-modern.js;Verify-Exit
node --check public/js/aireception-modern-agenda.js;Verify-Exit
if($Profile -in @('visual','all')){node ui-lab/capture.mjs --phase=after;Verify-Exit}
if($Profile -in @('functional','all')){node ui-lab/functional.mjs;Verify-Exit;node ui-lab/additional-forms.mjs;Verify-Exit;node ui-lab/edit-and-errors.mjs;Verify-Exit}
if($Profile -in @('e2e','all')){& .\ui-lab\start.ps1 -Gateway;python ui-lab/run-e2e.py;Verify-Exit}
