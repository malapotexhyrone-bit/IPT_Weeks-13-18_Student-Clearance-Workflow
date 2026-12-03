$ErrorActionPreference = 'Stop'
$projectRoot = Split-Path -Parent $PSScriptRoot
$apache = 'C:\xampp\apache\bin\httpd.exe'
$mainConfig = 'C:\xampp\apache\conf\httpd.conf'
$week16Config = Join-Path $PSScriptRoot 'week16-httpd-ssl.conf'
$certificate = Join-Path $projectRoot 'backend\storage\https\server.crt'
$database = Join-Path $projectRoot 'backend\database\week16-performance.sqlite'

foreach ($requiredPath in @($apache, $mainConfig, $week16Config, $certificate, $database)) {
    if (-not (Test-Path -LiteralPath $requiredPath)) {
        throw "Required Week 16 deployment file is missing: $requiredPath"
    }
}

$includeDirective = "Include `"$($week16Config.Replace('\', '/'))`""
& $apache -t -f $mainConfig -c $includeDirective
if ($LASTEXITCODE -ne 0) {
    throw 'Apache rejected the controlled Week 16 HTTPS configuration.'
}

$existingListener = Get-NetTCPConnection -State Listen -LocalPort 8443 -ErrorAction SilentlyContinue
if ($existingListener) {
    Write-Output 'HTTPS listener is already available on port 8443.'
    exit 0
}

Start-Process -FilePath $apache `
    -ArgumentList @('-f', $mainConfig, '-c', $includeDirective) `
    -WindowStyle Hidden

Write-Output 'Started the controlled Week 16 HTTPS endpoint at https://localhost:8443.'
