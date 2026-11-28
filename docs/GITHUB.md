# Three-person collaboration
This ZIP is a shared AI-assisted starter, not proof of completed individual work. Do not create commits impersonating another member or claim generated code as independently authored. Each member should review, implement improvements, test and commit their own changes. Disclose AI assistance according to course policy.

## Initial repository
One member creates an empty GitHub repository named PayEasy, adds the two others as collaborators under Settings > Collaborators. Extract this project and run:

```bash
git init -b main
git add .
git commit -m "Add shared AI-assisted PayEasy starter"
git remote add origin https://github.com/OWNER/PayEasy.git
git push -u origin main
```

Everyone clones the repository using their own GitHub account, sets their own name and GitHub verified email (or account noreply address):

```bash
git clone https://github.com/OWNER/PayEasy.git
cd PayEasy
git config user.name "YOUR NAME"
git config user.email "YOUR VERIFIED EMAIL"
```

## Dipannita Roy Dutti
Branch `feature/auth-security`. Owns app/auth.php, app/bootstrap.php. Suggested substantive tasks: login throttling, stronger session logout, auth validation tests, security checklist. Commit each completed change, not empty/artificial commits.

## Atia Sanjida Saba
Branch `feature/database-transactions`. Owns database/schema.sql, app/transactions.php, tests/money.php and tests/concurrency.php. Suggested tasks: run integration and concurrency tests, add idempotency protection, add transaction test coverage, document schema.

## Mst. Sadia Mostofa
Branch `feature/frontend-ui`. Owns app/view.php, assets/, README.md and documentation. Suggested tasks: improve responsive layout, add accessible transaction receipts and history target display, validate UI on mobile, document screenshots.

## Each member's commands
```bash
git switch main
git pull origin main
git switch -c feature/YOUR-BRANCH
# Edit and test your assigned files in VS Code
git status
git add PATHS_YOU_CHANGED
git commit -m "Describe actual change"
git push -u origin feature/YOUR-BRANCH
```
Open a pull request on GitHub. Have a teammate review it. Merge into main, then pull updated main before subsequent work. Use separate commits for meaningful completed changes. Verified author email and merge into default branch are important for contribution attribution. GitHub Insights > Contributors can be used to inspect merged contributions. Each member should retain PR links, test evidence and commit links for presentation.
