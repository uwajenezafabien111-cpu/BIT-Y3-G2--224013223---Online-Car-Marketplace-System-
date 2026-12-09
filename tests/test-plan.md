# Test Plan — Online Car Marketplace System

> **Instructions:** Complete this table by running each test against your
> local XAMPP installation. Do NOT mark PASS until you actually see the
> expected behavior. Update the "Actual Output" and "Status" columns.

| # | ID | Description | Test Input | Expected Output | Actual Output | Status |
|---|----|-------------|------------|-----------------|---------------|--------|
| 1 | T01 | Successful registration | Valid username/email/password, role=buyer | Redirect to login with success message | — | — |
| 2 | T02 | Duplicate email | Same email twice | Error "Email already registered" | — | — |
| 3 | T03 | Invalid email | "abc" as email | Error "Invalid email address" | — | — |
| 4 | T04 | Successful login | Valid credentials | Redirected to role dashboard | — | — |
| 5 | T05 | Incorrect password | Wrong password | Error "Invalid email or password" | — | — |
| 6 | T06 | Logout | Click logout | Session destroyed, redirected to home | — | — |
| 7 | T07 | Add car (valid) | All fields valid | Car appears in "My Cars" | — | — |
| 8 | T08 | Update car (valid) | Change price | Table shows new price | — | — |
| 9 | T09 | Delete car | Click delete | Car removed from table | — | — |
| 10 | T10 | Unauthorized edit | Log in as seller A, access edit URL of seller B's car | "Unauthorized" flash + redirect | — | — |
| 11 | T11 | Live search | Enter "Toyota" in make | Results filter without reload | — | — |
| 12 | T12 | Submit enquiry | Valid enquiry on car | Success flash + row in buyer's enquiries | — | — |
| 13 | T13 | Report a car | Valid reason | Report appears in admin reports | — | — |
| 14 | T14 | Update report status | Change pending→resolved | Status updates in table | — | — |
| 15 | T15 | Invalid CSRF token | Submit POST with tampered token | "Invalid CSRF" flash, no DB change | — | — |
| 16 | T16 | Buyer accesses admin URL | Buyer tries `?route=admin_users` | 403 Forbidden | — | — |
| 17 | T17 | Login with SQL injection | `uwajenezafabien111@gmail.com ' OR 1=1 --` | Login rejected (prepared statements) | — | — |
| 18 | T18 | XSS attempt in car model | Model = `<script>alert(1)</script>` | Displayed as text, not executed | — | — |