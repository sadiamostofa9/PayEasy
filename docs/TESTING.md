# Manual integration test checklist
Use an isolated demo database; never use production data.

| Test | Expected result |
|---|---|
| Register two unique demo phones | Both have 5000.00 |
| Duplicate phone | Rejected |
| Incorrect password | Rejected |
| Send 100 from A to B | A 4900, B 5100, one history row visible to each |
| Send to self or unknown phone | No debit |
| Send more than balance | No debit |
| Cash out 100 from A | A debited 101.50, agent credited 100 |
| Recharge 50 | Debit 50, matching recharge_requests row |
| Payment 100 | Debit 100, completed history row |
| Invalid CSRF token | Rejected without mutation |
| SQL injection-like mobile | Rejected |
| Negative or 3-decimal amount | Rejected |
| History date/type and pagination | Only own matching records |
| Password change | Old password rejected, new password works |
| Logout and visit protected URL | Redirect to login |

## Concurrent transfer test
Run `php tests/concurrency.php setup`, then open two terminals and run `php tests/concurrency.php worker` in both before running `php tests/concurrency.php verify`. Use only disposable demo DB; setup creates reserved test users and refuses to overwrite existing fixtures. Both workers attempt Tk 80 from the same Tk 100 wallet; expected one success and one rejection, sender Tk 20 and receiver Tk 80. If running sequentially this tests insufficient funds only; launch workers concurrently for concurrency coverage. The script does not prove all possible race conditions.
