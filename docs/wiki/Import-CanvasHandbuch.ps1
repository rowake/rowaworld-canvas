[CmdletBinding(SupportsShouldProcess)]
param(
    [Parameter(Mandatory)]
    [string] $WikiRoot,
    [string[]] $BundleRoot = @($PSScriptRoot)
)

$ErrorActionPreference = 'Stop'
$wiki = (Resolve-Path -LiteralPath $WikiRoot).Path
if (!(Test-Path -LiteralPath (Join-Path $wiki 'doku.php') -PathType Leaf)) {
    throw 'WikiRoot muss auf das DokuWiki-Hauptverzeichnis zeigen.'
}

$plan = foreach ($bundle in $BundleRoot) {
    $root = (Resolve-Path -LiteralPath $bundle).Path
    foreach ($kind in 'pages', 'media') {
        $source = Join-Path $root "$kind/canvas_handbuch"
        if (!(Test-Path -LiteralPath $source -PathType Container)) { continue }
        foreach ($file in Get-ChildItem -LiteralPath $source -File -Recurse) {
            $relative = [IO.Path]::GetRelativePath($source, $file.FullName).Replace('\', '/')
            if ($relative -cnotmatch '^(?:[a-z0-9_]+/)*[a-z0-9_]+\.(?:txt|png)$' -or
                ($kind -eq 'pages' -and $file.Extension -ne '.txt') -or
                ($kind -eq 'media' -and $file.Extension -ne '.png')) {
                throw "Unerwartete Handbuchdatei: $relative"
            }
            [pscustomobject]@{
                Source = $file.FullName
                Relative = "data/$kind/canvas_handbuch/$relative"
                Destination = Join-Path $wiki "data/$kind/canvas_handbuch/$relative"
            }
        }
    }
}

if (!$plan) { throw 'Keine Handbuchdateien gefunden.' }
foreach ($entry in $plan) {
    $parent = Split-Path -Parent $entry.Destination
    while ($parent -ne $wiki) {
        if (Test-Path -LiteralPath $parent) {
            $directory = Get-Item -LiteralPath $parent -Force
            if (!$directory.PSIsContainer -or ($directory.Attributes -band [IO.FileAttributes]::ReparsePoint)) {
                throw "Zielordner ist kein regulärer Ordner: $parent"
            }
        }
        $parent = Split-Path -Parent $parent
    }
    if (Test-Path -LiteralPath $entry.Destination) {
        $existing = Get-Item -LiteralPath $entry.Destination -Force
        if (!$existing.PSIsContainer -and !($existing.Attributes -band [IO.FileAttributes]::ReparsePoint) -and
            (Get-FileHash -LiteralPath $entry.Source).Hash -eq (Get-FileHash -LiteralPath $entry.Destination).Hash) {
            Write-Output "Unverändert: $($entry.Relative)"
        } else {
            Write-Warning "Vorhandene Datei bleibt erhalten: $($entry.Relative)"
        }
        continue
    }
    if ($PSCmdlet.ShouldProcess($entry.Relative, 'Wiki-Handbuchdatei anlegen')) {
        New-Item -ItemType Directory -Force -Path (Split-Path -Parent $entry.Destination) | Out-Null
        [IO.File]::Copy($entry.Source, $entry.Destination, $false)
        Write-Output "Importiert: $($entry.Relative)"
    }
}
