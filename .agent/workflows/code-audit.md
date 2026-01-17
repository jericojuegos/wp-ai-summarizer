---
description: Audits the plugin for security and WordPress standards
---
# Code Audit Workflow

This workflow performs a self-check on the codebase:

1. **Security Scan**:
   - Check all `wp_ajax_` hooks in `wp-ai-summarizer.php`.
   - Ensure `check_ajax_referer` is used.
   - Ensure `current_user_can('manage_options')` is checked.
2. **Data Integrity**:
   - Verify that `sanitize_text_field` or `sanitize_textarea_field` is used on all `$_POST` data.
3. **AI Configuration**:
   - Verify that the API URL is using the correct model (`gemini-2.5-flash-lite`).
4. **Environment Check**:
   - Ensure `.env` is listed in `.gitignore` (if git is used).
5. **Output**: Give a summary of any "Violations" or "Passed" checks.
