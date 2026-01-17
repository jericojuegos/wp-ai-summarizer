---
description: A structured workflow for adding new plugin features
---
# Feature Addition Workflow

Follow these steps exactly to maintain project quality:

1. **Analysis**: Research the existing codebase to ensure the new feature doesn't conflict with existing logic.
2. **Logic Implementation**: 
   - Add the core functionality to `includes/class-summarizer.php` or a new file in `includes/`.
   - Ensure all new methods have proper docblocks.
3. **UI Integration**:
   - Update the admin pages or post editor as needed.
   - Enqueue any new CSS/JS files.
4. **Security Check**:
   - Ensure all AJAX handlers have nonce verification.
   - Sanitize all input data.
5. **Verification**:
   - Create a temporary test script or use the built-in UI to verify.
   - Update `task.md` and `walkthrough.md`.
