param([int]$Port = 8000)
$ErrorActionPreference = 'Stop'
$siteRoot = Split-Path -Parent $PSScriptRoot
$nodeCommand = Get-Command node -ErrorAction SilentlyContinue
if (-not $nodeCommand) {
    throw 'Node.js is required to run the SysArc local server.'
}
Write-Host "Local preview: http://localhost:$Port/index.html"
Write-Host 'Form submissions are validated in dry-run mode. No emails or business leads are sent.'
Push-Location -LiteralPath $siteRoot
try {
    $env:PORT = "$Port"
    $env:HOST = "127.0.0.1"
    & $nodeCommand.Source "server.js" "--preview"
} finally {
    Pop-Location
}
