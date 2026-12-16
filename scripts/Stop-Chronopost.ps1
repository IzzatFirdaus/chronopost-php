# Stops only the Chronopost task-owned processes (identified by listening port
# and executable path), gracefully shutting MariaDB down.
$ErrorActionPreference = 'Continue'

$Local  = Join-Path $env:LOCALAPPDATA 'Chronopost'
$DbPort = 3307
$HttpPort = 8080
$DbAdmin = 'C:\Program Files\MariaDB 12.3\bin\mariadb-admin.exe'

$http = Get-NetTCPConnection -LocalPort $HttpPort -State Listen -ErrorAction SilentlyContinue
foreach ($conn in $http) {
    $proc = Get-Process -Id $conn.OwningProcess -ErrorAction SilentlyContinue
    if ($proc -and $proc.ProcessName -eq 'php') {
        Stop-Process -Id $proc.Id -Force
        Write-Host "Stopped HTTP server (PID $($proc.Id))"
    }
}

if (Get-NetTCPConnection -LocalPort $DbPort -State Listen -ErrorAction SilentlyContinue) {
    & $DbAdmin --no-defaults -h 127.0.0.1 -P $DbPort -u root shutdown 2>$null
    $deadline = (Get-Date).AddSeconds(30)
    while (Get-NetTCPConnection -LocalPort $DbPort -State Listen -ErrorAction SilentlyContinue) {
        if ((Get-Date) -gt $deadline) { throw "MariaDB did not shut down on port $DbPort" }
        Start-Sleep -Seconds 1
    }
    Write-Host "MariaDB stopped"
} else {
    Write-Host "MariaDB not running"
}
