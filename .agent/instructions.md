# AI Spark Summarizer - Project Rules

## Environment
- **Operating System**: Windows
- **Terminal**: PowerShell
- **Local Server**: Laragon
- **WordPress Environment**: Local Development

## Coding Standards
- Follow WordPress PHP Coding Standards.
- Use native PowerShell commands for file operations when running workflows.
- Always verify path existence before creating new files.

## Available Workflows
- **Automation**: `init-plugin`
- `/verify-setup`: Verifies the plugin structure.
- `/plugin-packager`: Packages the plugin into a ZIP file.
- `/verify-ui`: Performs automated UI testing using the browser.
- **Maintenance**: `doc-sync`
- **Development**: `feature-add`

## Available Skills
- **Distribution**: `plugin-packager`
- **Quality**: `security-sentinel`
