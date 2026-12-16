# Starts the isolated Chronopost MariaDB and HTTP runtime.
# Every path is explicit; nothing global is touched and no service is registered.
$ErrorActionPreference = 'Stop'

$Base    = Split-Path $PSScriptRoot -Parent
$Local   = Join-Path $env:LOCALAPPDATA 'Chronopost'
$Php     = Join-Path $Local 'runtime\php-8.5.13\php.exe'
$PhpIni  = Join-Path $Local 'runtime\php-8.5.13\php.ini'
$DbDir   = Join-Path $Local 'mariadb'
$DbExe   = 'C:\Program Files\MariaDB 12.3\bin\mariadbd.exe'
$DbIni   = Join-Path $DbDir 'my.ini'
$DbPort  = 3307
$HttpPort = 8080

if (-not (Test-Path $Php))   { throw "PHP runtime missing: $Php" }
if (-not (Test-Path $DbExe)) { throw "MariaDB server missing: $DbExe" }
if (-not (Test-Path $DbIni)) { throw "MariaDB config missing: $DbIni" }

if (Get-NetTCPConnection -LocalPort $DbPort -State Listen -ErrorAction SilentlyContinue) {
    Write-Host "MariaDB already listening on $DbPort"
} else {
    Start-Process -FilePath $DbExe -ArgumentList @("--defaults-file=`"$DbIni`"", '--console') -WindowStyle Hidden
    $deadline = (Get-Date).AddSeconds(60)
    while (-not (Get-NetTCPConnection -LocalPort $DbPort -State Listen -ErrorAction SilentlyContinue)) {
        if ((Get-Date) -gt $deadline) { throw "MariaDB did not start on port $DbPort" }
        Start-Sleep -Seconds 1
    }
    Write-Host "MariaDB listening on 127.0.0.1:$DbPort"
}

if (Get-NetTCPConnection -LocalPort $HttpPort -State Listen -ErrorAction SilentlyContinue) {
    Write-Host "HTTP server already listening on $HttpPort"
} else {
    Start-Process -FilePath $Php -ArgumentList @('-c', "`"$PhpIni`"", '-S', "127.0.0.1:$HttpPort", '-t', "`"$Base\public`"", "`"$Base\scripts\router.php`"") -WindowStyle Hidden
    $deadline = (Get-Date).AddSeconds(30)
    while (-not (Get-NetTCPConnection -LocalPort $HttpPort -State Listen -ErrorAction SilentlyContinue)) {
        if ((Get-Date) -gt $deadline) { throw "HTTP server did not start on port $HttpPort" }
        Start-Sleep -Seconds 1
    }
    Write-Host "HTTP server listening on 127.0.0.1:$HttpPort"
}

Write-Host "Application: http://127.0.0.1:$HttpPort/"
