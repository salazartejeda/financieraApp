param(
  [Parameter(Mandatory = $true)]
  [string]$RemoteUrl,

  [string]$CommitMessage = "Initial commit"
)

$ErrorActionPreference = "Stop"
$ProjectRoot = Split-Path -Parent $MyInvocation.MyCommand.Path
Set-Location $ProjectRoot

if (Test-Path ".\application\config\database.php") {
  throw "No se puede publicar: application\config\database.php contiene credenciales. Usa database.php.example."
}

if (-not (Test-Path ".\.git")) {
  git init
}

if (Test-Path ".\.git\index.lock") {
  Remove-Item ".\.git\index.lock" -Force
}

git add .
git commit -m $CommitMessage
git branch -M main

$origin = git remote 2>$null | Where-Object { $_ -eq "origin" }
if ($origin) {
  git remote set-url origin $RemoteUrl
} else {
  git remote add origin $RemoteUrl
}

git push -u origin main
