DUMRA BIKES RECRUITMENT WEBSITE

Files: PHP website + SQLite database + admin panel.

INSTALLATION:
1. Upload all files to a PHP hosting account with PHP 8+ and SQLite/PDO SQLite enabled.
2. Ensure the website folder is writable so data.sqlite and uploads/ can be created.
3. Edit config.php and CHANGE ADMIN_PASS before going live.
4. Open index.php.
5. Admin: /admin/ (default username: admin; default password: ChangeMe@123 — CHANGE IT).

PAYMENT:
The website is intentionally NOT marked as payment-successful without a real payment gateway. Add Razorpay credentials in config.php and connect the server-side order/signature verification before production. Never trust a client-side “payment successful” message.

IMPORTANT:
- Replace the default admin password.
- Add your legal business details, recruitment terms, eligibility, privacy policy and refund/fee policy before launch.
- Use HTTPS.
- Restrict upload types/sizes further if needed.
- For a real ₹100 payment, use a registered payment gateway and verify payment server-side.
