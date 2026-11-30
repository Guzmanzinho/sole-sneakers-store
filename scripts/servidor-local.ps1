param(
    [Parameter(Mandatory = $true)]
    [ValidateSet('Start', 'Stop')]
    [string]$Action,
    [switch]$OpenBrowser,
    [switch]$KeepAlive
)

$ErrorActionPreference = 'Stop'
$project = Split-Path -Parent $PSScriptRoot
$runtime = Join-Path $project '.sole-runtime'
$portable = $env:SOLE_TOOLS_DIR
if (!$portable) {
    $portable = Join-Path $env:USERPROFILE 'Documents\Codex\2026-11-28\files-pasted-by-the-user-proyecto\work'
}

function Read-Setting([string]$Name, [string]$Default) {
    $value = [Environment]::GetEnvironmentVariable($Name, 'Process')
    if ($value) { return $value }
    $dotEnv = Join-Path $project '.env'
    if (Test-Path -LiteralPath $dotEnv -PathType Leaf) {
        $pattern = '^' + [regex]::Escape($Name) + '\s*=\s*(.*?)\s*$'
        $match = Select-String -LiteralPath $dotEnv -Encoding UTF8 -Pattern $pattern | Select-Object -First 1
        if ($match) { return $match.Matches[0].Groups[1].Value.Trim().Trim('"').Trim("'") }
    }
    return $Default
}

function Parse-Port([string]$Value) {
    $number = 0
    if (![int]::TryParse($Value, [ref]$number) -or $number -lt 1 -or $number -gt 65535) {
        throw "Porta invalida: $Value"
    }
    return $number
}

function Test-Port([int]$Port) {
    $client = [Net.Sockets.TcpClient]::new()
    try {
        return $client.ConnectAsync('127.0.0.1', $Port).Wait(300) -and $client.Connected
    } catch {
        return $false
    } finally {
        $client.Dispose()
    }
}

function Get-Executable([string]$Override, [string]$Relative, [string]$Name) {
    $candidate = [Environment]::GetEnvironmentVariable($Override, 'Process')
    if ($candidate) {
        if (!(Test-Path -LiteralPath $candidate -PathType Leaf)) { throw "$Override aponta para um ficheiro inexistente." }
        return (Resolve-Path -LiteralPath $candidate).Path
    }
    $candidate = Join-Path $portable $Relative
    if (Test-Path -LiteralPath $candidate -PathType Leaf) { return (Resolve-Path -LiteralPath $candidate).Path }
    $installed = Get-Command -Name $Name -CommandType Application -ErrorAction SilentlyContinue | Select-Object -First 1
    if ($installed) { return $installed.Source }
    throw "$Name indisponivel. Consulte docs\INICIO_WINDOWS.md."
}

function State-Path([string]$Name) {
    return Join-Path $runtime ($Name + '.json')
}

function Get-Managed([string]$Name) {
    $file = State-Path $Name
    if (!(Test-Path -LiteralPath $file -PathType Leaf)) { return $null }
    $state = Get-Content -LiteralPath $file -Raw -Encoding UTF8 | ConvertFrom-Json
    $process = Get-Process -Id $state.Pid -ErrorAction SilentlyContinue
    if (!$process -or $process.Path -ne $state.Executable -or
        $process.StartTime.ToUniversalTime().ToString('o') -ne $state.Started) {
        return $null
    }
    return $state
}

function Start-Managed([string]$Name, [string]$Executable, [string]$Directory, [string[]]$Arguments, [int]$Port) {
    $stamp = Get-Date -Format 'yyyyMMdd-HHmmss-fff'
    $stderr = Join-Path $runtime "$Name-$stamp.stderr.log"
    $options = @{
        FilePath = $Executable
        ArgumentList = $Arguments
        WorkingDirectory = $Directory
        WindowStyle = 'Hidden'
        RedirectStandardOutput = Join-Path $runtime "$Name-$stamp.stdout.log"
        RedirectStandardError = $stderr
        PassThru = $true
    }
    $process = Start-Process @options
    if ($process.HasExited) { throw "$Name terminou no arranque. Consulte $stderr." }
    [pscustomobject]@{
        Pid = $process.Id
        Executable = $Executable
        Started = $process.StartTime.ToUniversalTime().ToString('o')
        Port = $Port
        ErrorLog = $stderr
    } | ConvertTo-Json | Set-Content -LiteralPath (State-Path $Name) -Encoding UTF8
    return $process
}

function Wait-ForPort([System.Diagnostics.Process]$Process, [int]$Port, [string]$Name) {
    $until = (Get-Date).AddSeconds(30)
    do {
        $Process.Refresh()
        if ($Process.HasExited) { throw "$Name terminou no arranque. Consulte .sole-runtime." }
        if (Test-Port $Port) { return }
        Start-Sleep -Milliseconds 300
    } while ((Get-Date) -lt $until)
    throw "$Name nao respondeu na porta $Port. Consulte .sole-runtime."
}

function Get-RootPasswordFile {
    if ($env:SOLE_MYSQL_ROOT_FILE) { return $env:SOLE_MYSQL_ROOT_FILE }
    return Join-Path $portable 'sole-mysql\root-password.txt'
}

function Stop-Web {
    $state = Get-Managed 'php'
    if (!$state) { return }
    Stop-Process -Id $state.Pid -ErrorAction Stop
    $until = (Get-Date).AddSeconds(5)
    while ((Get-Managed 'php') -and (Get-Date) -lt $until) { Start-Sleep -Milliseconds 150 }
    if (Get-Managed 'php') { throw 'O servidor PHP continua ativo.' }
    Write-Host 'Servidor PHP parado.'
}

function Stop-Database {
    $state = Get-Managed 'mysql'
    if (!$state) { return }
    $admin = Join-Path (Split-Path -Parent $state.Executable) 'mysqladmin.exe'
    $password = Get-RootPasswordFile
    if (!(Test-Path -LiteralPath $admin -PathType Leaf) -or !(Test-Path -LiteralPath $password -PathType Leaf)) {
        throw 'Falta mysqladmin.exe ou o ficheiro privado do operador local. Consulte docs\INICIO_WINDOWS.md.'
    }
    $previous = $env:MYSQL_PWD
    try {
        $env:MYSQL_PWD = (Get-Content -LiteralPath $password -Raw).Trim()
        & $admin --no-defaults --protocol=tcp --host=127.0.0.1 "--port=$($state.Port)" --user=root shutdown
        if ($LASTEXITCODE -ne 0) { throw 'O MySQL recusou o pedido de encerramento normal.' }
    } finally {
        $env:MYSQL_PWD = $previous
    }
    $until = (Get-Date).AddSeconds(20)
    while ((Get-Managed 'mysql') -and (Get-Date) -lt $until) { Start-Sleep -Milliseconds 250 }
    if (Get-Managed 'mysql') { throw 'O MySQL continua ativo.' }
    Write-Host 'MySQL local parado normalmente.'
}

function Start-Database([int]$Port) {
    $owned = Get-Managed 'mysql'
    if ($owned -and $owned.Port -ne $Port) {
        throw 'Pare a instancia MySQL da SOLE antes de mudar a porta.'
    }
    if (Test-Port $Port) {
        Write-Host "A usar o MySQL que ja escuta em 127.0.0.1:$Port."
        return
    }
    if ($owned) { throw 'O MySQL regista um processo ativo. Aguarde ou execute detener.bat.' }
    $data = $env:SOLE_MYSQL_DATA
    if (!$data) { $data = Join-Path $portable 'sole-mysql\data' }
    if (!(Test-Path -LiteralPath (Join-Path $data 'mysql') -PathType Container) -or
        !(Test-Path -LiteralPath (Get-RootPasswordFile) -PathType Leaf)) {
        throw 'Inicie o seu servico MySQL local ou configure os dados portateis conforme docs\INICIO_WINDOWS.md.'
    }
    $data = (Resolve-Path -LiteralPath $data).Path
    $mysqld = Get-Executable 'SOLE_MYSQLD' 'sole-mysql\mysql-8.4.13-winx64\bin\mysqld.exe' 'mysqld.exe'
    $basedir = Split-Path -Parent (Split-Path -Parent $mysqld)
    $mysqlError = Join-Path $runtime 'mysql-server.log'
    $arguments = @('--no-defaults', ('--basedir="{0}"' -f $basedir), ('--datadir="{0}"' -f $data),
        ('--log-error="{0}"' -f $mysqlError), "--port=$Port", '--bind-address=127.0.0.1', '--mysqlx=OFF')
    $proc = Start-Managed 'mysql' $mysqld $basedir $arguments $Port
    Wait-ForPort $proc $Port 'MySQL'
    Write-Host "MySQL local a escutar em 127.0.0.1:$Port."
}

function Start-Web([int]$Port) {
    $owned = Get-Managed 'php'
    if ($owned) {
        if ($owned.Port -ne $Port -or !(Test-Port $Port)) {
            throw 'O servidor da SOLE ja tem um processo ativo. Execute detener.bat antes de alterar a porta.'
        }
        return
    }
    if (Test-Port $Port) { throw "A porta $Port pertence a outro processo. Defina SOLE_HTTP_PORT ou liberte a porta." }
    foreach ($item in @('.env', 'vendor\autoload.php', 'public\build\manifest.json')) {
        if (!(Test-Path -LiteralPath (Join-Path $project $item) -PathType Leaf)) {
            throw "Falta $item. Consulte docs\INICIO_WINDOWS.md."
        }
    }
    if ((Read-Setting 'DB_CONNECTION' 'mysql') -ne 'mysql' -or
        (Read-Setting 'DB_HOST' '127.0.0.1') -notin @('127.0.0.1', 'localhost')) {
        throw 'Este lancador requer MySQL local. Reveja DB_CONNECTION e DB_HOST no .env.'
    }
    $php = Get-Executable 'SOLE_PHP' 'sole-toolchain\php.exe' 'php.exe'
    $dbPort = Parse-Port (Read-Setting 'DB_PORT' '3306')
    $router = Join-Path $project 'vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php'
    if (!(Test-Path -LiteralPath $router -PathType Leaf)) { throw 'O router local de Laravel esta em falta. Execute composer install.' }
    $previousDb = Get-Managed 'mysql'
    try {
        Start-Database $dbPort
        $env:APP_URL = "http://127.0.0.1:$Port"
        $env:SESSION_COOKIE = 'sole_windows_session'
        $public = Join-Path $project 'public'
        $proc = Start-Managed 'php' $php $public @('-S', "127.0.0.1:$Port", ('"{0}"' -f $router)) $Port
        Wait-ForPort $proc $Port 'PHP'
    } catch {
        Stop-Web
        if (!$previousDb) { Stop-Database }
        throw
    }
}

function Request-SupervisorStop([string]$LockFile) {
    try {
        $probe = [IO.File]::Open($LockFile, 'OpenOrCreate', 'ReadWrite', 'None')
        $probe.Dispose()
        return $null
    } catch [IO.IOException] {
        $token = [IO.File]::ReadAllText((Join-Path $runtime 'supervisor.id')).Trim()
        if ($token -notmatch '^[a-f0-9]{32}$') { throw 'O identificador de arranque e invalido.' }
        $request = Join-Path $runtime ("stop-" + $token + '.request')
        [IO.File]::WriteAllText($request, 'stop')
        return Join-Path $runtime ("stop-" + $token + '.result')
    }
}

function Wait-SupervisorStop([string]$ResultFile) {
    $until = (Get-Date).AddSeconds(45)
    do {
        if (Test-Path -LiteralPath $ResultFile -PathType Leaf) {
            $result = [IO.File]::ReadAllText($ResultFile)
            if ($result -ne 'OK') { throw $result }
            Write-Host 'Paragem confirmada pelo lancador.'
            return
        }
        Start-Sleep -Milliseconds 250
    } while ((Get-Date) -lt $until)
    throw 'O lancador nao confirmou a paragem. Consulte a janela de arranque.'
}

function Watch-Servers([string]$Token) {
    $request = Join-Path $runtime ("stop-" + $Token + '.request')
    $result = Join-Path $runtime ("stop-" + $Token + '.result')
    while (!(Test-Path -LiteralPath $request -PathType Leaf) -and (Get-Managed 'php')) {
        Start-Sleep -Milliseconds 250
    }
    $outcome = 'OK'
    try {
        Stop-Web
        Stop-Database
    } catch {
        $outcome = $_.Exception.Message
        throw
    } finally {
        $scratch = $result + '.tmp'
        [IO.File]::WriteAllText($scratch, $outcome)
        [IO.File]::Move($scratch, $result)
    }
}

$supervisor = $null
$reply = $null
try {
    if ($Action -eq 'Stop' -and !(Test-Path -LiteralPath $runtime -PathType Container)) {
        Write-Host 'Nenhum servidor gerido por este lancador.'
        exit 0
    }
    New-Item -ItemType Directory -Path $runtime -Force | Out-Null
    $supervisorPath = Join-Path $runtime 'supervisor.lock'
    $lock = [IO.File]::Open((Join-Path $runtime 'launcher.lock'), 'OpenOrCreate', 'ReadWrite', 'None')
    try {
        if ($Action -eq 'Stop') {
            $reply = Request-SupervisorStop $supervisorPath
            if (!$reply) {
                Stop-Web
                Stop-Database
                Write-Host 'Paragem concluida para os processos geridos pela SOLE.'
            }
        } else {
            if ($KeepAlive) {
                $supervisor = [IO.File]::Open($supervisorPath, 'OpenOrCreate', 'ReadWrite', 'None')
            }
            $port = Parse-Port (Read-Setting 'SOLE_HTTP_PORT' '8094')
            Start-Web $port
            if ($supervisor) {
                $token = [guid]::NewGuid().ToString('N')
                [IO.File]::WriteAllText((Join-Path $runtime 'supervisor.id'), $token)
            }
            $url = "http://127.0.0.1:$port/"
            Write-Host "SOLE disponivel em $url"
            if ($OpenBrowser -and $env:SOLE_NO_BROWSER -ne '1') {
                try { Start-Process $url } catch { Write-Warning "Abra $url no navegador." }
            }
        }
    } finally {
        $lock.Dispose()
    }
    if ($reply) { Wait-SupervisorStop $reply }
    if ($supervisor) {
        Write-Host 'Mantenha esta janela aberta. Execute detener.bat para parar.'
        Watch-Servers $token
    }
} catch {
    [Console]::Error.WriteLine($_.Exception.Message)
    exit 1
} finally {
    if ($supervisor) { $supervisor.Dispose() }
}
