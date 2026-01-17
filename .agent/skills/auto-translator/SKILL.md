# Auto-Translator Skill

This skill enables the plugin to automatically translate AI-generated content or UI strings into multiple languages using the Gemini API.

## Capabilities
- Translates text into target languages defined in `resources/languages.json`.
- Maintains context and tone during translation.
- Can be triggered to localize the "Summary" result.

## Usage
When asked to "translate" the summary or a string:
1.  Load target languages from `resources/languages.json`.
2.  Send the text to Gemini with a specific "Translation Prompt".
3.  Format the output as a multilingual response.

## Prompting Strategy
Use the following system instruction for translation:
"You are a professional translator. Translate the following text into [TARGET_LANGUAGE]. Maintain the original tone and format."
