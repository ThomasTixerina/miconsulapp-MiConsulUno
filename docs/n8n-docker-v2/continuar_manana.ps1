# Continuar manana - Verificacion n8n + orchestrator (MiConsul)
#
# Uso (PowerShell):
#   powershell -NoProfile -ExecutionPolicy Bypass -File .\continuar_manana.ps1

$ErrorActionPreference = 'Stop'

$ProjectRoot = 'C:\Users\user\n8n-miconsul\n8n-docker-v2'
$HandoffFile = 'C:\Users\user\n8n-miconsul\docs\n8n-docker-v2\HANDOFF_2026-02-27.md'

function Write-Section([string]$Title) {
  Write-Host ''
  Write-Host '============================================================' -ForegroundColor Cyan
  Write-Host ("  " + $Title) -ForegroundColor Cyan
  Write-Host '============================================================' -ForegroundColor Cyan
}

Write-Section 'Continuar manana: contexto + verificacion rapida'

Write-Host "Proyecto: $ProjectRoot" -ForegroundColor Gray
Write-Host "Handoff:  $HandoffFile" -ForegroundColor Gray

Write-Section '1) Contexto guardado (handoff)'
if (Test-Path $HandoffFile) {
  Get-Content $HandoffFile
} else {
  Write-Host 'No se encontro el archivo handoff. (Sigue igual, solo faltara el contexto impreso.)' -ForegroundColor Yellow
}

Write-Section '2) Docker basico'
try {
  docker ps *> $null
} catch {
  Write-Host 'Docker no esta corriendo o no esta disponible. Inicia Docker Desktop y reintenta.' -ForegroundColor Red
  exit 1
}
Write-Host 'Docker OK' -ForegroundColor Green

if (-not (Test-Path $ProjectRoot)) {
  Write-Host "No existe ProjectRoot: $ProjectRoot" -ForegroundColor Red
  exit 1
}

Set-Location $ProjectRoot

Write-Section '3) Levantar servicios (docker-compose.yml)'
Write-Host 'Ejecutando: docker-compose up -d' -ForegroundColor Yellow
docker-compose up -d | Out-Null

Start-Sleep -Seconds 15

Write-Section '4) Estado de contenedores principales'
$services = @('n8n-v2', 'miconsul-redis', 'miconsul-postgres', 'n8n-tunnel', 'miconsul-orchestrator')
foreach ($service in $services) {
  $status = docker ps --filter "name=$service" --format "{{.Status}}" 2>$null
  if ($status -match 'Up') {
    Write-Host ("OK  " + $service + " - " + $status) -ForegroundColor Green
  } else {
    Write-Host ("WARN " + $service + " - no esta Up (revisar: docker logs $service)") -ForegroundColor Yellow
  }
}

Write-Section '5) Health checks (local)'

function Try-Http([string]$Url, [string]$Name) {
  try {
    $resp = Invoke-WebRequest -UseBasicParsing -TimeoutSec 5 -Uri $Url
    Write-Host ("OK  " + $Name + " - " + $Url + " - HTTP " + $resp.StatusCode) -ForegroundColor Green
    return $true
  } catch {
    Write-Host ("WARN " + $Name + " - no responde: " + $Url) -ForegroundColor Yellow
    return $false
  }
}

Try-Http -Url 'http://localhost:5678/healthz' -Name 'n8n healthz' | Out-Null
Try-Http -Url 'http://localhost:3000/api/dashboard/status' -Name 'orchestrator status' | Out-Null

Write-Section '6) URL publica (tunnel)'
try {
  $log = docker logs n8n-tunnel 2>&1
  $match = $log | Select-String -Pattern 'https://.*\.trycloudflare\.com' | Select-Object -Last 1
  if ($match) {
    $url = $match.Line -replace '.*?(https://[^\s]+\.trycloudflare\.com).*', '$1'
    $url = $url.Trim()
    Write-Host "URL detectada: $url" -ForegroundColor Green
    Write-Host "Editor n8n:     $url" -ForegroundColor Gray
    Write-Host "Healthz:        $url/healthz" -ForegroundColor Gray
  } else {
    Write-Host 'No se detecto URL trycloudflare en logs aun. Reintenta en 1 minuto.' -ForegroundColor Yellow
  }
} catch {
  Write-Host 'No se pudo leer logs de n8n-tunnel.' -ForegroundColor Yellow
}

Write-Section '7) Validacion de workflows exportados (JSON en el repo)'

$jsonFiles = Get-ChildItem -Path $ProjectRoot -Filter '*.json' | Where-Object {
  $_.Name -notlike 'package*.json' -and
  $_.Name -notlike 'tsconfig*.json'
}

if (-not $jsonFiles -or $jsonFiles.Count -eq 0) {
  Write-Host 'No se encontraron .json para validar en el root del proyecto.' -ForegroundColor Yellow
  exit 0
}

$valid = 0
$invalid = 0

foreach ($file in $jsonFiles) {
  try {
    $null = (Get-Content -Raw -Path $file.FullName) | ConvertFrom-Json
    $valid++
  } catch {
    $invalid++
    Write-Host ("INVALID JSON: " + $file.Name) -ForegroundColor Red
  }
}

Write-Host "Validos: $valid" -ForegroundColor Green
if ($invalid -gt 0) {
  Write-Host "Invalidos: $invalid (corrige antes de importar/verificar en n8n)" -ForegroundColor Yellow
} else {
  Write-Host 'Todos los workflows JSON del root son validos.' -ForegroundColor Green
}

Write-Section 'Listo para empezar la verificacion de flujos'
Write-Host 'Siguiente (manual en n8n):' -ForegroundColor Cyan
Write-Host '1) Abrir el Editor n8n (URL del tunnel o http://localhost:5678)' -ForegroundColor Gray
Write-Host '2) Importar/abrir cada workflow JSON y ejecutar pruebas (webhook/test nodes)' -ForegroundColor Gray
Write-Host '3) Revisar logs si un flujo falla: docker logs n8n-v2 --tail 200' -ForegroundColor Gray
Write-Host '4) Revisar orchestrator: http://localhost:3000/api/dashboard' -ForegroundColor Gray
