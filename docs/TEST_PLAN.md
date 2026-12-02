# Test Plan: KigaliCars (Reg. 224006671)

Environment: Local XAMPP (Apache, PHP 8.4.28, MySQL), seeded database. Executed 2026-12-02; test-only account, listing, report, and enquiry data were cleaned up afterward.

| # | Type | Feature | Steps | Expected result | Actual / Pass |
|---|---|---|---|---|---|
| 1 | Happy | Register | Register as `testbuyer`, valid email, password `Test1234` | Account created, redirected to login with success message | PASS — account was created and the login page showed the success message. Test account was removed after testing. |
| 2 | Failure | Register validation | Register with password `abc` and mismatched confirmation | Errors shown, no account created | PASS — password-length and mismatch errors appeared; no account was created. |
| 3 | Failure | Register duplicate | Register with existing username `admin` | "That username is taken." | PASS — duplicate username error appeared; no duplicate account was created. |
| 4 | Happy | Login | Log in as `kigali_motors` / `Seller@123` | Welcome message, nav shows My listings and Enquiries | PASS — login succeeded, welcome message appeared, and seller-only listing actions were available. |
| 5 | Failure | Login wrong password | Enter a wrong password 5 times, then try once more | Error each time, then "Too many failed attempts" for 60 s | PASS — first five attempts showed wrong credentials; the next attempt showed the 60-second lock message. |
| 6 | Happy | Live search (JSON API) | On Browse, type `toy` in search | Results update without page reload; only Toyota cars remain; URL updates | PASS — live results showed 8 Toyota listings and the URL updated to include `q=toy`. |
| 7 | Happy | Create car | As seller: List a car with valid data and a JPG photo | Listing published and shown on its detail page | PASS — a test listing with a JPG was published and its detail page displayed the car. It was deleted after testing. |
| 8 | Failure | Create car validation | Year `1900`, price `-5`, upload a `.txt` file | Field errors shown; nothing saved | PASS — invalid year and price produced validation errors; with otherwise valid fields, the `.txt` upload was rejected. No listing was saved. |
| 9 | Happy | Send enquiry (no login) | Logged out, open a car, fill name/phone/message, send | Success message; enquiry appears in the seller's inbox | PASS — success message appeared, the enquiry was saved, and the seller's listing showed the increased new-enquiry count. Test enquiry was removed after testing. |
| 10 | Failure | Enquiry validation | Phone `abc`, message `hi` | Validation errors, enquiry not stored | PASS — phone and message errors appeared; the invalid submission was not saved. |
| 11 | Failure | Authorisation | As `honore`, open `?page=cars&action=edit&id=1` (a car of `kigali_motors`) | 403 "This is not your listing." | PASS — request returned 403 with "This is not your listing." |
| 12 | Failure | CSRF | Submit any POST form after removing the `csrf` hidden field in dev tools | 419 "Security check failed" and nothing changes | FAIL — the request was rejected with "Security check failed" and logout did not occur, but the HTTP response was 500 instead of the expected 419. |
| 13 | Happy | Report + moderation | As `aline` report a car; as `admin` open Review reports and choose Review + hide car | Report marked reviewed; car no longer visible on Browse | PASS — report changed to reviewed; the hidden test car no longer appeared in Browse search. |
| 14 | Happy | Delete (CRUD) | As seller delete a listing | Confirmation dialog, listing and its enquiries removed | PASS — confirmation appeared, listing was deleted, and the associated test enquiry/report were removed. |
