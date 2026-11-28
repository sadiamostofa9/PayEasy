# PayEasy
Academic simulated MFS wallet. No real money, gateway, or mobile operator integration. Use fictitious information only.

## XAMPP setup (Windows)
1. Extract PayEasy into `C:\xampp\htdocs\PayEasy`.
2. Start Apache and MySQL in XAMPP. Open http://localhost/phpmyadmin/ and import `database/schema.sql`.
3. Open http://localhost/PayEasy/ in your browser. Default connection is localhost root with empty password (local development only). For other installations configure PAYEASY_DSN, PAYEASY_DB_USER, PAYEASY_DB_PASS in the server environment or edit app/bootstrap.php locally; do not commit credentials.
4. Register two fictitious users, e.g. 01000000003 and 01000000004, each with a unique demo password of at least eight characters. Each starts with Tk 5000. Agents are seeded as 01000000001 and 01000000002.
5. Send Tk 100 to the second user. Check both wallets and history. Cash out, recharge, payment and password change are also available.

## Design decisions
Demo starting balance Tk 5000; cash-out fee 1.5% rounded half-up to nearest paisa; maximum single transaction Tk 100000. Merchant payments and recharge are simulated sinks. Cash-out principal is credited to the agent; fees are recorded but not credited to a separate revenue account. Proposal mentions payment in objectives but not in scope list; this prototype includes it. Admin-seeded data uses SQL, not an admin dashboard.

## Security
PDO prepared statements, password hashing, session regeneration, CSRF checks, escaped HTML, InnoDB row locks in deterministic order, rollback, DECIMAL storage with integer-paisa arithmetic. Local academic prototype only; no professional security audit, login rate limiting, or idempotency keys. Repeated independently submitted valid transactions can each execute.

## Testing
Run `php tests/money.php` from the project root (or `C:\xampp\php\php.exe tests\money.php`). See docs/TESTING.md for integration and concurrency test instructions. PHP lint and money unit tests passed during packaging; database and browser tests must be run in XAMPP.

## Team
See docs/GITHUB.md for authentic contributions and branch workflow.
