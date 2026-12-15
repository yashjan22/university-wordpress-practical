# Git Workflow

This project follows the assessment branch flow:

```text
feature/programs-module -> dev -> uat -> main
```

Every arrow is a Pull Request. Do not push directly to `dev`, `uat`, or `main`.

## Branch purposes

- `feature/programs-module`: working branch for the Programs module.
- `dev`: integration and code review branch.
- `uat`: testing/staging branch.
- `main`: final production-ready branch.

## Feature branch commands

```bash
git switch feature/programs-module
git status
git add .
git status
git commit -m "feat: add university programs module"
git push origin feature/programs-module
```

Run `git status` after `git add .` and check the staged files before committing.

## Pull Request order

After pushing the feature branch, create:

```text
feature/programs-module -> dev
```

After review and merge, create:

```text
dev -> uat
```

Test the UAT branch. Confirm the homepage, programme pages, React fields, popup form, SMTP email, tracking, and responsive layout work correctly.

After UAT testing, create:

```text
uat -> main
```

## Updating branches

```bash
git fetch origin
git switch feature/programs-module
git pull origin feature/programs-module
```

Use Pull Requests to promote code between branches. Do not manually push feature code into `dev`, `uat`, or `main`.

## Commit examples

Use small, meaningful commits:

```text
feat: add program CPT and taxonomy
feat: add React program details editor
feat: add programme listing templates
feat: add interest form and SMTP delivery
fix: correct programme archive routing
docs: add assessment documentation
```

## Files not to commit

Never commit:

```text
node_modules/
wp-config.php
SMTP passwords
private credentials
wp-content/uploads/logs/
*.log
temporary files
```

Commit the React source and compiled build, but not dependencies:

```text
src/admin-metabox/
build/
package.json
package-lock.json
```

## GitHub security

Never share GitHub passwords, Gmail passwords, SMTP passwords, or access tokens in chat. Authenticate Git locally using GitHub Desktop, Git Credential Manager, or GitHub CLI.

## Final submission order

1. Push `feature/programs-module`.
2. Merge `feature/programs-module -> dev` through a Pull Request.
3. Merge `dev -> uat` through a Pull Request.
4. Test the UAT version.
5. Merge `uat -> main` through a Pull Request.
6. Submit the repository URL, README, Task Understanding document, AI prompts document, video, exports, and tracking-log sample.
