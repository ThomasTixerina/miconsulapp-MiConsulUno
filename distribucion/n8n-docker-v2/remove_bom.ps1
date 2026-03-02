param(
    [string]$FileName
)
$content = Get-Content -Path $FileName -Raw
$outName = $FileName.Replace(".json", "_nobom.json")
[System.IO.File]::WriteAllText($outName, $content, (New-Object System.Text.UTF8Encoding $False))
Write-Host "BOM removed from $FileName to $outName"
