---
description: Automated UI verification of the plugin's admin settings using the browser.
---
# Verify Plugin UI

This workflow uses the Antigravity browser to verify the plugin's administrator interface.

1. **Step**: Read `LOCAL_SITE_URL`, `WP_ADMIN_USER`, and `WP_ADMIN_PASS` from the `.env` file.
2. **Step**: Navigate to `${LOCAL_SITE_URL}/wp-admin/admin.php?page=ai-spark-summarizer`.
3. **Step**: If redirected to the login page, use the credentials from `.env` to log in automatically.
4. **Step**: Once logged in, verify that the "AI Spark Summarizer Settings" title is visible.
5. **Step**: Ensure the "Gemini API Key" input field and "Save Settings" button are present.
6. **Step**: Capture a screenshot for verification.

// turbo
Run: Use the browser_subagent to navigate to the plugin settings and verify the UI elements.
