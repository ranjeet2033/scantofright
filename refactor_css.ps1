$files = Get-ChildItem -Path "c:\xampp\htdocs\transportglobal\resources\views\pages\intl" -Filter "*.blade.php"
foreach ($f in $files) {
    $content = [System.IO.File]::ReadAllText($f.FullName)
    $newContent = $content -replace '(?s)<style>.*?</style>', '<link rel="stylesheet" href="{{ asset(''assets/css/intl-services.css'') }}">'
    [System.IO.File]::WriteAllText($f.FullName, $newContent)
    Write-Host "Updated $($f.Name)"
}
