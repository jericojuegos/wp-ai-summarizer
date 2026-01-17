param (
    [string]$Version = ""
)

$PluginName = "wp-ai-summarizer"
$MainFile = "wp-ai-summarizer.php"

# Auto-detect version from plugin header if not provided
if ([string]::IsNullOrEmpty($Version)) {
    echo "No version provided. Attempting to auto-detect from $MainFile..."
    if (Test-Path $MainFile) {
        $VersionLine = Get-Content $MainFile | Select-String "Version:" | Select-Object -First 1
        if ($VersionLine -match "Version:\s*([0-9.]+)") {
            $Version = $Matches[1]
            echo "Detected version: $Version"
        }
    }
}

if ([string]::IsNullOrEmpty($Version)) {
    $Version = "1.0.0" # Fallback
    echo "Could not detect version. Falling back to $Version"
}
$ZipName = "$PluginName-v$Version.zip"
$OutputPath = "..\" # Root of the plugin folder

echo "Packaging $PluginName v$Version into $ZipName..."

# Exclude list
$Excludes = @(".git*", ".env", ".agent*", "node_modules", "package-lock.json", "brain", "*.zip")

# Get all files except excludes
$Files = Get-ChildItem -Path . -Recurse -Exclude $Excludes

if (Test-Path $ZipName) { Remove-Item $ZipName }

# Create a temporary folder for staging
$Staging = "temp_dist"
if (Test-Path $Staging) { Remove-Item -Recurse -Force $Staging }
mkdir $Staging

# Copy files
foreach ($file in $Files) {
    if ($file.PSIsContainer) { continue }
    $Dest = Join-Path $Staging ($file.FullName.Replace((Get-Location).Path + "\", ""))
    $Parent = Split-Path $Dest
    if (!(Test-Path $Parent)) { New-Item -ItemType Directory -Path $Parent }
    Copy-Item $file.FullName -Destination $Dest
}

# Compress
Compress-Archive -Path $Staging\* -DestinationPath $ZipName -Force

# Small delay to ensure handles are released
Start-Sleep -Seconds 1

# Cleanup
if (Test-Path $Staging) {
    Remove-Item -Recurse -Force $Staging -ErrorAction SilentlyContinue
}

echo "Project packaged successfully: $ZipName"
