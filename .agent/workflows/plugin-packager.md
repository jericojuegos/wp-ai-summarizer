---
description: Packages the plugin into a versioned ZIP file (Uses Skills)
---
# Run Plugin Packager

This workflow triggers the `plugin-packager` skill to bundle the project.

1. **Step**: Locate the `plugin-packager` skill in `/.agent/skills/`.
2. **Step**: Run the `scripts/zip-plugin.ps1` PowerShell script.
3. **Step**: Report the final ZIP filename to the user.

// turbo
Run: powershell -ExecutionPolicy Bypass -File .agent/skills/plugin-packager/scripts/zip-plugin.ps1
