# Test Plan: KigaliCars (Reg. 224006671)

Environment: PHP 8.1+, MySQL, seeded database. Mark **Pass/Fail** and add a screenshot name after running.

| # | Type | Feature | Steps | Expected result | Actual / Pass |
|---|---|---|---|---|---|
| 1 | Happy | Register | Register as `testbuyer`, valid email, password `Test1234` | Account created, redirected to login with success message | |
| 2 | Failure | Register validation | Register with password `abc` and mismatched confirmation | Errors shown, no account created | |
| 3 | Failure | Register duplicate | Register with existing username `admin` | "That username is taken." | |
| 4 | Happy | Login | Log in as `kigali_motors` / `Seller@123` | Welcome message, nav shows My listings and Enquiries | |
| 5 | Failure | Login wrong password | Wrong password 5 times | Error each time, then "Too many failed attempts" for 60 s | |
| 6 | Happy | Live search (JSON API) | On Browse, type `toy` in search | Results update without page reload; only Toyota cars remain; URL updates | |
| 7 | Happy | Create car | As seller: List a car with valid data and a JPG photo | Listing published and shown on its detail page | |
| 8 | Failure | Create car validation | Year `1900`, price `-5`, upload a `.txt` file | Field errors shown; nothing saved | |
| 9 | Happy | Send enquiry (no login) | Logged out, open a car, fill name/phone/message, send | Success message; enquiry appears in the seller's inbox | |
| 10 | Failure | Enquiry validation | Phone `abc`, message `hi` | Validation errors, enquiry not stored | |
| 11 | Failure | Authorisation | As `honore`, open `?page=cars&action=edit&id=1` (a car of `kigali_motors`) | 403 "This is not your listing." | |
| 12 | Failure | CSRF | Submit any POST form after removing the `csrf` hidden field in dev tools | 419 "Security check failed" and nothing changes | |
| 13 | Happy | Report + moderation | As `aline` report a car; as `admin` open Review reports and choose Review + hide car | Report marked reviewed; car no longer visible on Browse | |
| 14 | Happy | Delete (CRUD) | As seller delete a listing | Confirmation dialog, listing and its enquiries removed | |
