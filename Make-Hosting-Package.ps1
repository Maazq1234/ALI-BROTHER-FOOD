# Builds ali-site-hosting.zip (a clean copy to upload). Run from the project folder:
#   powershell -ExecutionPolicy Bypass -File .\Make-Hosting-Package.ps1 [-IncludeDatabase]
param([switch]$IncludeDatabase)
$ErrorActionPreference = 'Stop'
$src = $PSScriptRoot
if (-not (Test-Path (Join-Path $src 'artisan'))) { throw 'Run this from the Laravel project folder (the one with "artisan").' }
$parent = Split-Path $src -Parent
$stage = Join-Path $parent 'ali-site-hosting-stage'
$zip = Join-Path $parent 'ali-site-hosting.zip'
if (Test-Path $stage) { Remove-Item $stage -Recurse -Force }
if (Test-Path $zip) { Remove-Item $zip -Force }
New-Item -ItemType Directory -Path $stage | Out-Null

Write-Host 'Copying files ...'
robocopy $src $stage /E /NFL /NDL /NJH /NJS /NP `
  /XD node_modules .git .idea .vscode tests 'views_backup*' '{*' `
  /XF .env '.env.backup*' '.env.production' '*.bak' '*.bak-*' '.phpunit.result.cache' 'CLAUDE.md' 'AGENTS.md' `
      'Start-Website.bat' 'Stop-Website.bat' 'Open-Website.html' 'website-link.txt' 'public-link.txt' 'Share-Website.bat' 'Share-Website.ps1' 'Make-Hosting-Package.ps1' '*.log' 'database.backup*' | Out-Null
if ($LASTEXITCODE -ge 8) { throw "robocopy failed ($LASTEXITCODE)" }

# empty runtime folders but keep their structure
foreach ($d in 'storage\logs', 'storage\framework\cache\data', 'storage\framework\sessions', 'storage\framework\views') {
    $p = Join-Path $stage $d
    if (Test-Path $p) { Get-ChildItem $p -Force -Exclude '.gitignore' | Remove-Item -Recurse -Force -ErrorAction SilentlyContinue } else { New-Item -ItemType Directory -Path $p -Force | Out-Null }
}
foreach ($f in 'public\hot') { $p = Join-Path $stage $f; if (Test-Path $p) { Remove-Item $p -Force } }

# the database holds customer data: only included when you ask for it
$db = Join-Path $stage 'database\database.sqlite'
if ($IncludeDatabase) {
    Copy-Item (Join-Path $src 'database\database.sqlite') $db -Force
    Write-Host 'Database INCLUDED (contains customer data: handle the zip with care).' -ForegroundColor Yellow
} elseif (Test-Path $db) { Remove-Item $db -Force }

# production vendor folder without dev packages (tests tools), if composer is available
if (Get-Command composer -ErrorAction SilentlyContinue) {
    Write-Host 'Preparing production vendor folder (composer --no-dev) ...'
    Push-Location $stage; composer install --no-dev --optimize-autoloader --no-interaction --no-scripts | Out-Null; Pop-Location
} else { Write-Host 'composer not found: vendor is copied as it is (works, just larger).' -ForegroundColor Yellow }

Write-Host 'Creating the zip ...'
Compress-Archive -Path (Join-Path $stage '*') -DestinationPath $zip -Force
Remove-Item $stage -Recurse -Force
Write-Host "Done: $zip" -ForegroundColor Green
Write-Host 'Next: follow HOSTING-GUIDE.md (upload, set .env, run the first-time commands).'
