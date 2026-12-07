# Test Plan

| No. | Test | Steps | Expected result |
|---|---|---|---|
| 1 | Login success | Login with `admin@nsf.rw` / `password123` | Dashboard opens and session starts |
| 2 | Login failure | Enter a wrong password | Login rejected with an error |
| 3 | Registration validation | Submit an invalid email or short password | Server returns validation errors |
| 4 | Register account | Submit unique username, email, and valid password | Account is created with a password hash |
| 5 | Create pupil | Open `/pupils/new`, enter valid pupil and parent data | Pupil appears in pupil list |
| 6 | Edit pupil | Change a pupil name and save | Pupil record updates |
| 7 | Pupil validation | Submit without name or parent | Error is shown and no row is created |
| 8 | Delete pupil | Delete an unlinked pupil | Pupil is removed |
| 9 | Create parent | Add a unique valid parent | Parent appears in parent list |
| 10 | Edit parent | Change parent phone or email | Parent record updates |
| 11 | Parent duplicate | Enter an existing email | Submission is rejected |
| 12 | Create fee | Create a fee for an existing pupil | Fee appears in fee list |
| 13 | Fee validation | Enter a negative amount or missing term | Fee is rejected |
| 14 | Edit fee | Change amount paid and status | Fee record updates |
| 15 | Delete fee | Delete a fee | Fee record is removed |
| 16 | Live fee search | Type a pupil name in fee search | Matching cards refresh without page reload |
| 17 | Status filter | Select `Paid` | Only paid fee records remain |
| 18 | JSON API | Open `/api/fees?q=Maya&status=Paid` | Valid JSON is returned |
| 19 | CSRF protection | Submit a mutation without the hidden token | Request is rejected |
| 20 | XSS protection | Enter `<script>` in a text field | Script is displayed as text, not executed |
