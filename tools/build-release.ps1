# Build MegaWoo release packages.
# Source zip always. Encoded zip only when a licensed ionCube Encoder is present.
# Do not download unofficial or cracked encoders.

param(
    [string]$Php = 'D:\wamp\bin\php\php7.4.9\php.exe',
    [string]$Encoder = ''
)

$ErrorActionPreference = 'Stop'
$root = Split-Path -Parent $PSScriptRoot
$version = (Get-Content (Join-Path $root 'VERSION') -Raw).Trim()
$dist = Join-Path $root 'dist'
$stage = Join-Path $dist 'megawoo'
$sourceZip = Join-Path $dist ("megawoo-{0}.zip" -f $version)
$encodedDir = Join-Path $dist 'megawoo-encoded'
$encodedZip = Join-Path $dist ("megawoo-{0}-ioncube.zip" -f $version)

function Find-Encoder {
    param([string]$Hint)
    $candidates = @()
    if ($Hint) { $candidates += $Hint }
    if ($env:IONCUBE_ENCODER) { $candidates += $env:IONCUBE_ENCODER }
    $candidates += @(
        'ioncube_encoder.exe',
        'ioncube_encoder',
        'C:\ioncube\ioncube_encoder.exe',
        'C:\Program Files\ionCube\ioncube_encoder.exe',
        'D:\ioncube\ioncube_encoder.exe'
    )
    foreach ($item in $candidates) {
        if (-not $item) { continue }
        $cmd = Get-Command $item -ErrorAction SilentlyContinue
        if ($cmd) { return $cmd.Source }
        if (Test-Path $item) { return (Resolve-Path $item).Path }
    }
    return $null
}

function Copy-Plugin([string]$Target) {
    if (Test-Path $Target) { Remove-Item $Target -Recurse -Force }
    New-Item -ItemType Directory -Path $Target | Out-Null
    $exclude = @('.git', 'dist', 'tests', 'tools', '.cursor')
    Get-ChildItem $root -Force | Where-Object { $exclude -notcontains $_.Name } | ForEach-Object {
        Copy-Item $_.FullName -Destination (Join-Path $Target $_.Name) -Recurse -Force
    }
}

function Zip-Folder([string]$Folder, [string]$ZipPath) {
    if (Test-Path $ZipPath) { Remove-Item $ZipPath -Force }
    Compress-Archive -Path $Folder -DestinationPath $ZipPath -Force
}

if (-not (Test-Path $dist)) { New-Item -ItemType Directory -Path $dist | Out-Null }

Copy-Plugin $stage
Zip-Folder $stage $sourceZip
Write-Output "SOURCE_ZIP=$sourceZip"

$encoderPath = Find-Encoder -Hint $Encoder
if (-not $encoderPath) {
    $notice = Join-Path $dist 'IONCUBE-NEEDED.txt'
    @(
        'MegaWoo encoded package was not built.',
        'A licensed ionCube Encoder is required.',
        'Install the official encoder, then rerun:',
        'powershell -ExecutionPolicy Bypass -File tools\build-release.ps1',
        'The destination PHP must have the free ionCube Loader.',
        'The public GitHub repository stays the GPL source.'
    ) | Set-Content -Path $notice -Encoding UTF8
    Write-Output "ENCODER=missing"
    Write-Output "NOTICE=$notice"
    exit 0
}

Copy-Plugin $encodedDir
$encodeTargets = @(
    (Join-Path $encodedDir 'includes'),
    (Join-Path $encodedDir 'admin'),
    (Join-Path $encodedDir 'templates'),
    (Join-Path $encodedDir 'languages'),
    (Join-Path $encodedDir 'uninstall.php')
)
foreach ($target in $encodeTargets) {
    if (-not (Test-Path $target)) { continue }
    & $encoderPath --encode $target --replace-target --ignore-strict-warnings
    if ($LASTEXITCODE -ne 0) {
        throw "ionCube Encoder failed for $target"
    }
}
Set-Content -Path (Join-Path $encodedDir 'ENCODED') -Value "ionCube encoded MegaWoo $version" -Encoding ASCII
Zip-Folder $encodedDir $encodedZip
Write-Output "ENCODER=$encoderPath"
Write-Output "ENCODED_ZIP=$encodedZip"
