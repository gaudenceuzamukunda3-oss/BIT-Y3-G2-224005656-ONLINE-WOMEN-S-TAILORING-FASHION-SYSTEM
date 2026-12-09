## Test plan and evidence

Run these checks in a fresh local database after setup. Record the date, actual result and pass/fail for the demonstration. The application behavior has not been browser-tested in this workspace; the cases below are the manual acceptance plan, not claimed execution results.

| # | Case / action | Expected result | Evidence to record |
|---:|---|---|---|
| 1 | Sign in with the seeded admin credentials | Dashboard loads and a session is established | Page URL and dashboard screenshot |
| 2 | Sign in with an incorrect password | Generic error appears; no authenticated page opens | Login page screenshot |
| 3 | Open an entity route without signing in | Redirect to sign-in | Redirect URL |
| 4 | Add a tailor with all valid fields | One tailor appears in the list after redirect | List and `SELECT` result |
| 5 | Submit a tailor without a name | Required-field feedback; valid submitted values remain | Form screenshot |
| 6 | Edit a customer and change measurements | Existing row is updated, not duplicated | List and before/after SQL query |
| 7 | Create an order with an existing customer/tailor | Order is saved with both joined names | Order list and joined query |
| 8 | Submit an order with a nonexistent customer ID | Validation rejects the reference; no order is inserted | Form error and row count |
| 9 | Try to delete a customer/tailor referenced by an order | Friendly constraint message; related records remain | Flash message and SQL query |
| 10 | Add a team account with the administrator role | New account is listed; its password is stored as a hash | Team list and password-hash check |
| 11 | Edit an order status, then delete an unreferenced order | Status changes once and the selected order is removed | Order list and row counts |
| 12 | Delete a team account other than the signed-in administrator | Account is removed; current session remains active | Team list and dashboard |
| 13 | Search orders using Fetch, then search quickly with a second term | Debounced JSON results update the table; newest term wins | Network response and result count |
| 14 | Search with a term that has no matches | Empty-state message appears without a page reload | Browser screenshot |
| 15 | Attempt a save/delete without a valid CSRF token | HTTP 403; database remains unchanged | Response status and row count |
| 16 | Enter `<script>alert(1)</script>` as a customer name | Text is escaped in the page; no script executes | Rendered DOM and browser console |
| 17 | A staff account requests `?route=users` | HTTP 403; no account details are returned | Response status |
| 18 | Edit the currently signed-in admin account and submit a blank password | Other fields update; existing password still works | Sign-in verification |
| 19 | Change the only administrator's role to staff | Validation blocks the change so team management remains available | Role error and account query |
| 20 | Refresh after a successful create/update/delete | The mutation is not repeated | Row count before/after refresh |
| 21 | Sign out, then request the dashboard | Session is cleared and sign-in is required | Redirect URL |
