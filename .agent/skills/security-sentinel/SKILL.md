# Security-Sentinel Skill

This skill provides automated static analysis to identify potential security vulnerabilities in the WordPress plugin codebase.

## Capabilities
- Scans for missing AJAX nonces (`check_ajax_referer`).
- Identifies un-sanitized input from `$_POST`, `$_GET`, or `$_REQUEST`.
- Flags usage of dangerous PHP functions like `eval()`, `exec()`, or `shell_exec()`.
- Verifies capability checks (`current_user_can`).

## Usage
When asked to "audit security" or "run sentinel":
1.  Load security patterns from `resources/security-rules.json`.
2.  Run `scripts/scan-vulnerabilities.ps1` to perform the analysis.
3.  Report all findings with file paths and line numbers.
4.  Provide "Remediation Advice" for each finding.

## Resources
- `security-rules.json`: Regex patterns for common vulnerabilities.

## Scripts
- `scan-vulnerabilities.ps1`: Static analysis engine.
