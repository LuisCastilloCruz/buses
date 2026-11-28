$ErrorActionPreference='Stop'
Add-Type -AssemblyName System.Windows.Forms.DataVisualization
$root=(Resolve-Path (Join-Path $PSScriptRoot '../..')).Path
$report=Get-Content (Join-Path $root 'audit/finish-local/SOAK_20261128.json') -Raw | ConvertFrom-Json
$out=Join-Path $root 'audit/finish-local/charts'
New-Item -ItemType Directory -Path $out -Force | Out-Null
function New-Plot([string]$title,[string]$ylabel) {
 $chart=New-Object System.Windows.Forms.DataVisualization.Charting.Chart
 $chart.Width=1100;$chart.Height=500;$chart.BackColor=[System.Drawing.Color]::White
 $area=New-Object System.Windows.Forms.DataVisualization.Charting.ChartArea
 $area.AxisX.Title='Segundos desde el inicio';$area.AxisY.Title=$ylabel
 $area.AxisX.MajorGrid.LineColor=[System.Drawing.Color]::Gainsboro;$area.AxisY.MajorGrid.LineColor=[System.Drawing.Color]::Gainsboro
 $chart.ChartAreas.Add($area);$chart.Titles.Add($title) | Out-Null
 $series=New-Object System.Windows.Forms.DataVisualization.Charting.Series
 $series.ChartType='Line';$series.BorderWidth=2;$series.Color=[System.Drawing.Color]::SteelBlue
 $chart.Series.Add($series);return $chart
}
foreach($field in @('memory_free_mb','cpu_percent')) {
 $label=if($field -eq 'memory_free_mb'){'RAM libre (MiB)'}else{'CPU muestreada (%)'}
 $chart=New-Plot 'Resistencia local de 10 minutos: un lector HTTP y pruebas Ollama' $label
 $start=$report.resources[0].timestamp
 foreach($row in $report.resources){if($null -ne $row.$field){$chart.Series[0].Points.AddXY(($row.timestamp-$start),$row.$field)|Out-Null}}
 $chart.SaveImage((Join-Path $out ('soak-'+$field+'.png')),'Png');$chart.Dispose()
}
$chart=New-Plot '340 solicitudes locales, cero errores; no representa capacidad productiva' 'Latencia (ms)'
$chart.ChartAreas[0].AxisX.Title='Percentil';$chart.Series[0].ChartType='Column';$chart.Series[0].IsValueShownAsLabel=$true
foreach($p in @('p50','p95','p99')){$chart.Series[0].Points.AddXY($p,[math]::Round($report.level.($p+'_ms'),1))|Out-Null}
$chart.SaveImage((Join-Path $out 'soak-latency.png'),'Png');$chart.Dispose()
Write-Output 'Rendered 3 plots from measured soak results.'
