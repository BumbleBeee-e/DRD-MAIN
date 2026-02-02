---
description: Git commit and push workflow for PHP file changes
---

# Git Commit and Push Workflow

This workflow helps you automatically commit and push changes to PHP files with proper version control.

## Steps:

1. **Check for PHP file changes**: The system will automatically detect when PHP files have been modified
2. **Ask for commit message**: You'll be prompted to provide a descriptive commit message
3. **Stage PHP files**: Only PHP files will be staged for commit
4. **Create commit**: Uses your provided commit message
5. **Push to remote**: Automatically pushes changes to the remote repository

## Usage:
- Run this workflow whenever you've made changes to PHP files
- Always provide a clear, descriptive commit message
- The commit message should help you identify what changes were made for easy rollback if needed

## Commands used:
```bash
git add *.php **/*.php  # Stage all PHP files
git commit -m "your-commit-message"
git push origin main
```

## Safety notes:
- Only PHP files are automatically staged
- You'll always be asked for commit message approval before committing
- Changes are pushed immediately after committing
