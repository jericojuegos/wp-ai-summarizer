param (
    [string]$Version = "1.0.0"
)

$PluginName = "wp-ai-summarizer"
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
Compress-Archive -Path $Staging\* -DestinationPath $ZipName

# Cleanup
Remove-Item -Recurse -Force $Staging

echo "Project packaged successfully: $ZipName"
