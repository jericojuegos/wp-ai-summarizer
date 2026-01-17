param (
    [string]$Text = "Hello world",
    [string]$TargetLanguage = "Spanish"
)

# Load API key from .env
$env_file = ".env"
if (!(Test-Path $env_file)) { die "Error: .env file not found." }
$api_key = (Get-Content $env_file | Select-String "GEMINI_API_KEY=").ToString().Split("=")[1].Trim()

$model = "gemini-2.5-flash-lite"
$url = "https://generativelanguage.googleapis.com/v1beta/models/$model:generateContent?key=$api_key"

$prompt = "Translate the following text into $TargetLanguage. Provide only the translation, no explanation:`n`n$Text"

$body = @{
    contents = @(
        @{
            parts = @(
                @{ text = $prompt }
            )
        }
    )
} | ConvertTo-Json -Depth 10

echo "Translating to $TargetLanguage..."
$response = Invoke-RestMethod -Uri $url -Method Post -Body $body -ContentType "application/json"

if ($response.candidates.content.parts.text) {
    echo "Translation: " $response.candidates.content.parts.text
} else {
    echo "Error during translation."
}
