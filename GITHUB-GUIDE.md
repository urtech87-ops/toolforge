# Git + GitHub workflow for ToolForge

This theme folder is already a Git repository with two tagged checkpoints:
`v0.1` (foundation) and `v0.2` (ads + SEO). Here's how to push it to GitHub and
keep versioning each phase.

## One-time setup

1. **Install Git** (if you haven't): https://git-scm.com/downloads
2. **Create a GitHub account** at github.com.
3. **Create a new empty repository** on GitHub (e.g. `toolforge-theme`).
   - Do NOT initialise it with a README (this folder already has one).
4. **Connect this folder to it** — open a terminal in the theme folder and run:

   ```bash
   git remote add origin https://github.com/YOUR-USERNAME/toolforge-theme.git
   git push -u origin main
   git push origin --tags
   ```

   That uploads all code plus the v0.1 and v0.2 version tags.

> If GitHub asks for a password, use a **Personal Access Token** (GitHub →
> Settings → Developer settings → Tokens), not your account password.

## The per-phase routine (do this at the end of every phase)

```bash
git add -A                         # stage all changes
git commit -m "Phase 3: core text tools"   # describe what changed
git tag v0.3                       # mark the version
git push origin main               # upload code
git push origin v0.3               # upload the tag
```

Each tag is a restore point. To go back to any phase later:

```bash
git checkout v0.2     # look at the v0.2 version
git checkout main     # return to latest
```

## Recommended habits
- Commit small and often, not just at phase end — every working change.
- Write clear commit messages ("Add password generator tool" beats "update").
- Update `CHANGELOG.md` each phase so you have human-readable history.
- Never commit secrets (API keys, passwords). `.gitignore` already blocks
  `wp-config.php` and database dumps.
- Keep this repo to the **theme only** — not the whole WordPress install.

## Optional: editing on your computer with VS Code
VS Code has Git built in — you can stage, commit, and push with buttons instead
of the command line. Install it, open this folder, and use the Source Control
panel on the left.
