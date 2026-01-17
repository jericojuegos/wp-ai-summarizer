---
description: Tests the Gemini AI API connection
---
1. Check if the `.env` file exists.
2. Check if the `GEMINI_API_KEY` constant is defined after loading `.env`.
2. Run a test request to the Gemini API using `wp_remote_get` or a similar method via a temporary test script.
3. Check for a `200 OK` response or a specific error message.
4. Clean up any temporary test files.
