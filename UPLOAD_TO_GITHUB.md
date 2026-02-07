# Upload This Project to GitHub (Diab999/Warehouse)

Follow these steps to push this project to https://github.com/Diab999/Warehouse

## 1. Install Git (if not installed)

- Download: https://git-scm.com/download/win  
- Run the installer and use default options.  
- **Restart PowerShell/terminal** after installation.

## 2. Open terminal in the project folder

```powershell
cd D:\warhouse\warehouse-system
```

## 3. Initialize Git (only if this folder is not already a git repo)

```powershell
git init
```

## 4. Add the GitHub remote

```powershell
git remote add origin https://github.com/Diab999/Warehouse.git
```

If you already have a remote named `origin`, update it instead:

```powershell
git remote set-url origin https://github.com/Diab999/Warehouse.git
```

## 5. Stage all files (`.env` and `vendor` are ignored by .gitignore)

```powershell
git add .
```

## 6. Commit

```powershell
git commit -m "Initial commit: Laravel warehouse management system with Filament"
```

## 7. Set main branch and push

The repo is empty, so push and set upstream:

```powershell
git branch -M main
git push -u origin main
```

If GitHub asks for login, use:
- **Username:** your GitHub username  
- **Password:** a **Personal Access Token** (not your account password).  
  Create one: GitHub → Settings → Developer settings → Personal access tokens → Generate new token (with `repo` scope).

---

## Summary (copy-paste)

```powershell
cd D:\warhouse\warehouse-system
git init
git remote add origin https://github.com/Diab999/Warehouse.git
git add .
git commit -m "Initial commit: Laravel warehouse management system with Filament"
git branch -M main
git push -u origin main
```

**Note:** `.env` is in `.gitignore` and will **not** be uploaded (correct for security). New clones should copy `.env.example` to `.env` and configure it.
