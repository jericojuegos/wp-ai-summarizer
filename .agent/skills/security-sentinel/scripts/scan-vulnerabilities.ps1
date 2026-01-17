# Security-Sentinel: Vulnerability Scanner
$ProjectRoot = Get-Location
$Rules = Get-Content ".agent/skills/security-sentinel/resources/security-rules.json" | ConvertFrom-Json

$Findings = @()

# Scan PHP files
$Files = Get-ChildItem -Path . -Recurse -Include *.php -Exclude "node_modules", "vendor", "brain"

foreach ($File in $Files) {
    $Content = Get-Content $File.FullName -Raw
    
    foreach ($Rule in $Rules) {
        if ($Content -match $Rule.pattern) {
            $Findings += [PSCustomObject]@{
                File = $File.FullName.Replace($ProjectRoot.Path, "")
                Issue = $Rule.id
                Description = $Rule.description
                Severity = $Rule.severity
            }
        }
    }
}

if ($Findings.Count -eq 0) {
    echo "No critical vulnerabilities detected. Security Sentinel gives a clean bill of health! ✅"
} else {
    echo "🚨 Security Sentinel detected $($Findings.Count) potential issues:"
    $Findings | Format-Table -AutoSize
}
