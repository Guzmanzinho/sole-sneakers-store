# Restaurar o histórico Git em Windows

Estes passos destinam-se à cópia do projeto que tem o ficheiro SOLE-historial.bundle e ainda não tem a pasta .git. Corra-os no PowerShell normal do Windows, a partir da sua própria conta. Conserve primeiro uma cópia privada dos ficheiros atuais, incluindo o .env. A restauração preenche os metadados e o índice de Git. As alterações existentes na árvore aparecem no estado Git.

~~~powershell
$ErrorActionPreference = 'Stop'
$project = Join-Path ([Environment]::GetFolderPath('Desktop')) 'UMa\ACR\projeto_loja_de_sapatilhas'
Set-Location -LiteralPath $project
if (Test-Path -LiteralPath '.git') { throw 'O projeto ja tem metadados Git. Inspecione git status antes de prosseguir.' }
$bundle = (Resolve-Path -LiteralPath 'SOLE-historial.bundle').Path
$expected = '95397a8c6200591471e9b9610bcbe22eb7f72ebb'
$expectedBundle = '859490C79F4F10400E6848D71FDE6651FF48580FB9251AE8FCB795CFA7B714EA'
if ((Get-FileHash -LiteralPath $bundle).Hash -ne $expectedBundle) { throw 'O bundle tem um SHA-256 diferente.' }
$envBefore = (Get-FileHash -LiteralPath '.env').Hash
$gitCommand = Get-Command git.exe -ErrorAction SilentlyContinue
$git = if ($gitCommand) { $gitCommand.Source } else {
    'C:\Program Files\WindowsApps\OpenAI.CodexPrimaryRuntime.v26-1123-915-0_26.1123.915.0_x64__3k8sg7r9htsxt\dependencies\native\git\cmd\git.exe'
}
if (!(Test-Path -LiteralPath $git -PathType Leaf)) { throw 'Instale Git for Windows e abra um novo PowerShell.' }

& $git init --initial-branch=main
if ($LASTEXITCODE) { throw 'Falhou git init.' }
& $git bundle verify $bundle
if ($LASTEXITCODE) { throw 'Falhou a verificacao do bundle.' }
& $git fetch --no-tags $bundle refs/heads/main
if ($LASTEXITCODE) { throw 'Falhou o fetch do bundle.' }
$received = (& $git rev-parse FETCH_HEAD).Trim()
if ($LASTEXITCODE -ne 0 -or $received -ne $expected) { throw 'O commit recebido nao corresponde ao original.' }
& $git update-ref refs/heads/main $expected
if ($LASTEXITCODE) { throw 'Falhou update-ref.' }
& $git read-tree HEAD
if ($LASTEXITCODE) { throw 'Falhou a criacao do indice.' }
& $git fsck --full --strict
if ($LASTEXITCODE) { throw 'Falhou git fsck.' }
if ((& $git rev-list --count HEAD) -ne '13') { throw 'A contagem de commits e diferente.' }
if ((Get-FileHash -LiteralPath '.env').Hash -ne $envBefore) { throw 'O .env mudou.' }
& $git status --short --branch
& $git log --oneline -13
~~~

Se surgir um erro a meio, conserve a pasta e o bundle e inspecione o estado antes de reexecutar comandos. Os novos recursos da auditoria podem aparecer como alterações locais após restaurar os 13 commits. Reveja o diff antes de criar um novo commit.
