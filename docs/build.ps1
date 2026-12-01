# Build every docs/*.md into docs/out/*.docx using Pandoc.
# Usage:  powershell -ExecutionPolicy Bypass -File docs/build.ps1
$ErrorActionPreference = 'Stop'

$docs = $PSScriptRoot
$out = Join-Path $docs 'out'

$pandoc = $null
$cmd = Get-Command pandoc -ErrorAction SilentlyContinue
if ($cmd) {
    $pandoc = $cmd.Source
}
if (-not $pandoc) {
    $candidate = Join-Path $env:LOCALAPPDATA 'Programs\pandoc\pandoc.exe'
    if (Test-Path $candidate) {
        $pandoc = $candidate
    }
}
if (-not $pandoc) {
    throw "pandoc not found. Install it or place it at $env:LOCALAPPDATA\Programs\pandoc\pandoc.exe"
}

New-Item -ItemType Directory -Path $out -Force | Out-Null

$reference = Join-Path $docs '_reference.docx'
$skip = @('README.md', 'ATTRIBUTION.md')
$sources = Get-ChildItem -Path $docs -Filter '*.md' -File |
    Where-Object { $skip -notcontains $_.Name } |
    Sort-Object Name

$built = 0
foreach ($source in $sources) {
    $target = Join-Path $out ($source.BaseName + '.docx')

    # Title, author and date come from each file's YAML front matter.
    # The templates number their own sections, so --number-sections is not used.
    $pandocArgs = @(
        $source.FullName,
        '--output', $target,
        '--from', 'gfm+smart',
        '--toc',
        '--toc-depth', '3',
        '--resource-path', $docs
    )
    if (Test-Path $reference) {
        $pandocArgs += @('--reference-doc', $reference)
    }

    & $pandoc @pandocArgs
    if ($LASTEXITCODE -ne 0) {
        throw "pandoc failed on $($source.Name) with exit code $LASTEXITCODE"
    }

    $size = (Get-Item $target).Length
    Write-Output ("built {0} -> {1} ({2:N0} bytes)" -f $source.Name, (Split-Path $target -Leaf), $size)
    $built++
}

Write-Output "done: $built document(s) rendered into $out"
