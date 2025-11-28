# GitHub Authentication Setup

Your Git is now configured! To push to GitHub, you need to create a **Personal Access Token (PAT)**.

## Steps to Create a Personal Access Token:

1. **Go to GitHub Settings:**
   - Visit: https://github.com/settings/tokens
   - Or: GitHub → Your Profile Picture → Settings → Developer settings → Personal access tokens → Tokens (classic)

2. **Generate New Token:**
   - Click "Generate new token" → "Generate new token (classic)"
   - Give it a name: e.g., "Workflow Project Access"
   - Set expiration: Choose your preference (90 days, 1 year, or no expiration)
   - **Select scopes:**
     - ✅ `repo` (Full control of private repositories) - **REQUIRED**
     - ✅ `workflow` (if you plan to use GitHub Actions)

3. **Generate and Copy Token:**
   - Click "Generate token" at the bottom
   - **IMPORTANT:** Copy the token immediately (you won't see it again!)
   - It will look like: `ghp_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx`

## Using the Token:

When you push, Git will prompt for credentials:
- **Username:** `lubabaloboya`
- **Password:** Paste your Personal Access Token (NOT your GitHub password)

The Windows Credential Manager will save these credentials for future use.

## Quick Push Command:

After creating your token, run:
```bash
git push -u origin master
```

When prompted:
- Username: `lubabaloboya`
- Password: `[paste your token here]`

---

## Alternative: SSH Authentication (Optional)

If you prefer SSH instead of HTTPS:

1. Generate SSH key: `ssh-keygen -t ed25519 -C "lubabaloboya@gmail.com"`
2. Add to GitHub: https://github.com/settings/keys
3. Change remote URL: `git remote set-url origin git@github.com:lubabaloboya/Laravel-angular-docker.git`

