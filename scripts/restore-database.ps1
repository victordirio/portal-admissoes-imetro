param(
    [Parameter(Mandatory = $true)]
    [ValidateScript({ Test-Path $_ -PathType Leaf })]
    [string]$BackupFile
)

$ErrorActionPreference = 'Stop'

Write-Warning "Esta operação substituirá os dados actuais da base $MARIADB_DATABASE."
$confirmation = Read-Host "Escreva RESTAURAR para continuar"
if ($confirmation -ne 'RESTAURAR') {
    throw 'Restauro cancelado.'
}

Get-Content -Raw $BackupFile | docker compose exec -T database sh -c 'mariadb -uroot -p"$MARIADB_ROOT_PASSWORD" "$MARIADB_DATABASE"'
Write-Output 'Restauro concluído.'
