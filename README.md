# Lab01_Group13

FIT2104 A5 Group Repo

## Team

Add your team members and roles here.

## Getting Started

1. Clone this repository.
2. Create a branch for your work.
3. Commit regularly with clear messages.
4. Open a merge request when your work is ready for review.

## Repository Structure

Update this section as your project grows.

## Push the skeleton project to GitLab

The commands below use the HTTPS URL for **your team's repository**:

```text
https://git.infotech.monash.edu/fit2104/fit2104-2026-s2/fit2104-a5-group-repo/Lab01_Group13.git
```

> **Important:** Make sure you are pushing to your own team's repository. Do not copy another team's repository URL.

### 1. Configure your Git identity for this project only

Git records a name and email address with each commit. Configure these **locally inside this project** so the settings apply only to this repository and do not change your global Git configuration.

First, open Terminal and navigate into your project folder:

```bash
cd /path/to/your/project
```

Then set your name and Monash email address:

```bash
git config user.name "Your Name"
git config user.email "your.email@student.monash.edu"
```

You can check the identity configured for this repository with:

```bash
git config user.name
git config user.email
```

Do **not** add `--global` to these commands. Using `--global` would change your Git identity for all repositories on your computer.

### 2. Push an existing folder that is NOT already a Git repository

Use these steps if you already have the project files in a folder, but the folder has **not** been initialised with Git yet.

Open Terminal and navigate into the existing project folder:

```bash
cd /path/to/your/project
```

Initialise Git and configure your identity locally:

```bash
git init
git config user.name "Your Name"
git config user.email "your.email@monash.edu"
```

Add and commit the existing files:

```bash
git add .
git commit -m "Initial project commit"
```

Set the branch name to `main`, connect the folder to **your team's GitLab repository**, and push:

```bash
git branch -M main
git remote add origin https://git.infotech.monash.edu/fit2104/fit2104-2026-s2/fit2104-a5-group-repo/Lab01_Group13.git
git push -u origin main
```

### 3. Push an existing Git repository

Use these steps if your project folder is **already a Git repository** and already contains Git history/commits.

Open Terminal and navigate into the repository:

```bash
cd /path/to/your/project
```

Configure your Git identity locally for this repository:

```bash
git config user.name "Your Name"
git config user.email "your.email@monash.edu"
```

Check whether a remote repository is already configured:

```bash
git remote -v
```

If there is **no** `origin` remote, add your team's repository:

```bash
git remote add origin https://git.infotech.monash.edu/fit2104/fit2104-2026-s2/fit2104-a5-group-repo/Lab01_Group13.git
```

If `origin` already exists and points somewhere else, update it to your team's repository:

```bash
git remote set-url origin https://git.infotech.monash.edu/fit2104/fit2104-2026-s2/fit2104-a5-group-repo/Lab01_Group13.git
```

Then push the repository to GitLab:

```bash
git branch -M main
git push -u origin main
```

### HTTPS authentication

When GitLab asks you to authenticate over HTTPS, follow the GitLab authentication prompt. Depending on your GitLab setup, you may need to use a Personal Access Token instead of your account password.

## Notes

Keep your project work, documentation, setup instructions, and relevant artefacts in this repository.
Do not share this repository outside your group and the teaching team.
