param([int]$Port = 8000)
$ErrorActionPreference = 'Stop'
$siteRoot = Split-Path -Parent $PSScriptRoot
$phpCommand = Get-Command php -ErrorAction SilentlyContinue
$phpExecutable = if ($env:SYSARC_PHP) { $env:SYSARC_PHP } elseif ($phpCommand) { $phpCommand.Source } else { Join-Path $siteRoot 'scratch\runtime\php\php.exe' }
if (-not (Test-Path -LiteralPath $phpExecutable)) {
    throw 'PHP is required. Install PHP or set SYSARC_PHP to the full path to php.exe.'
}
Write-Host "Local preview: http://localhost:$Port/index.html"
Write-Host 'Form submissions are validated in dry-run mode. No emails or business leads are sent.'
Push-Location -LiteralPath $siteRoot
try {
    & $phpExecutable -S "127.0.0.1:$Port" -t $siteRoot (Join-Path $PSScriptRoot 'preview-router.php')
} finally {
    Pop-Location
}
