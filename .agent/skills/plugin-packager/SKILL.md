# Plugin Packager Skill

This skill allows me (the agent) to professionally bundle your WordPress plugin for distribution, ensuring all required files are present and properly formatted.

## Capabilities
- Generates a WordPress-compliant `readme.txt`.
- Excludes development files (like `.env`, `.git`, `.agent`) from the final package.
- Creates a versioned ZIP file of the plugin.

## Usage
When the user asks to "package" or "zip" the plugin:
1.  Check the `README.md` for the current version number.
2.  Use `resources/readme-template.txt` to generate a `readme.txt` if it doesn't exist.
3.  Run the `scripts/zip-plugin.ps1` script to create the distribution bundle.
4.  Report the location of the final ZIP file.

## Resources
- `readme-template.txt`: Standard WordPress.org readme format.

## Scripts
- `zip-plugin.ps1`: PowerShell script for packaging.
