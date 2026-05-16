# Copy repo git hooks into .git/hooks (run after clone)
$root = Split-Path -Parent $PSScriptRoot
$src = Join-Path $root ".githooks"
$dst = Join-Path $root ".git\hooks"
if (-not (Test-Path $src)) {
    Write-Error ".githooks folder not found at $src"
    exit 1
}
Get-ChildItem $src -File | ForEach-Object {
    Copy-Item $_.FullName (Join-Path $dst $_.Name) -Force
}
Write-Host "Installed git hooks from .githooks to .git/hooks"
