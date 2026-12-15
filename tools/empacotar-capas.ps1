<#
Converte as capas PNG em JPG e gera um ZIP por curso, pronto para enviar ao Moodle.

Uso (Windows PowerShell):
  powershell -ExecutionPolicy Bypass -File tools\empacotar-capas.ps1 -Origem "..\" -Destino "dist\capas"

A pasta de origem contém uma pasta por curso. Os ZIPs mantêm a pasta do curso na raiz:
  Análise e Desenvolvimento de Sistemas.zip -> Análise e Desenvolvimento de Sistemas/1º Semestre/Disciplina.jpg
#>
param(
    [string]$Origem = (Join-Path $PSScriptRoot '..\..'),
    [string]$Destino = (Join-Path $PSScriptRoot '..\dist\capas'),
    [int]$Qualidade = 80,
    # Course images show at ~400 px; 1024 px keeps them sharp and halves the upload.
    [int]$Largura = 1024
)
$ErrorActionPreference = 'Stop'
Add-Type -AssemblyName System.Drawing
Add-Type -AssemblyName System.IO.Compression.FileSystem

$Origem = (Resolve-Path $Origem).Path
$tmp = Join-Path $Destino '_jpg'
if (Test-Path $tmp) { Remove-Item $tmp -Recurse -Force }
$codec = [System.Drawing.Imaging.ImageCodecInfo]::GetImageEncoders() | Where-Object MimeType -eq 'image/jpeg'
$params = New-Object System.Drawing.Imaging.EncoderParameters 1
$params.Param[0] = New-Object System.Drawing.Imaging.EncoderParameter ([System.Drawing.Imaging.Encoder]::Quality), ([long]$Qualidade)

$total = 0
Get-ChildItem $Origem -Recurse -Filter *.png | ForEach-Object {
    $rel = $_.FullName.Substring($Origem.TrimEnd('\').Length + 1)
    $out = Join-Path $tmp ([IO.Path]::ChangeExtension($rel, '.jpg'))
    New-Item -ItemType Directory -Force (Split-Path $out) | Out-Null
    $img = [System.Drawing.Image]::FromFile($_.FullName)
    $w = [math]::Min($Largura, $img.Width)
    $h = [int]($img.Height * $w / $img.Width)
    $bmp = New-Object System.Drawing.Bitmap $w, $h
    $g = [System.Drawing.Graphics]::FromImage($bmp)
    $g.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic
    try { $g.DrawImage($img, 0, 0, $w, $h); $bmp.Save($out, $codec, $params) }
    finally { $g.Dispose(); $bmp.Dispose(); $img.Dispose() }
    $total++
}

Get-ChildItem $tmp -Directory | ForEach-Object {
    $zip = Join-Path $Destino ($_.Name + '.zip')
    if (Test-Path $zip) { Remove-Item $zip }
    # includeBaseDirectory = true: the course folder stays at the root of the ZIP.
    [System.IO.Compression.ZipFile]::CreateFromDirectory($_.FullName, $zip,
        [System.IO.Compression.CompressionLevel]::Optimal, $true, [System.Text.Encoding]::UTF8)
}
Remove-Item $tmp -Recurse -Force
"$total capas convertidas; ZIPs em $((Resolve-Path $Destino).Path)"
Get-ChildItem $Destino -Filter *.zip | Select-Object Name, @{n='MB'; e={[math]::Round($_.Length / 1MB, 1)}} | Format-Table -AutoSize
