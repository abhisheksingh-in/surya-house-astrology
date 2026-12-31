# Surya House

An illustrated ten-page Vedic astrology website for Astrology Consultation. HTML, CSS, vanilla JavaScript and PHP 8.1+. No database or build step.

![Golden sun above a mountain lake](public/assets/sun.png)

## Preview on Windows

Open public/index.html to browse offline. For forms, open PowerShell in the extracted folder and run `php -S 127.0.0.1:8000 -t public`. Visit http://127.0.0.1:8000/ and stop with Ctrl+C. Use the private setup below to enable submissions. Use fictional data locally.

## New GitHub repository

Suggested name **surya-house-astrology**. Suggested description “Illustrated Vedic astrology guide, Amazon bookshelf, personal reading requests and manual Paytm payment verification.”

1. Go to https://github.com/new and create an empty repository. Choose your preferred visibility and skip automatic files.
2. Extract the ZIP. From the extracted folder containing this README run the following in PowerShell after replacing YOUR-USERNAME. Use the clean distribution before adding private files.

```powershell
git init -b main
git add README.md .gitignore config.example.php public
git status
git commit -m "Launch Surya House website"
git remote add origin https://github.com/YOUR-USERNAME/surya-house-astrology.git
git push -u origin main
```

Alternatively use GitHub's Upload files option with the unmodified extracted contents, including the public folder and .gitignore. Never use browser upload on a configured server copy. GitHub Pages cannot execute the PHP endpoint.

## HostMaza or another PHP host

Use a new subdomain and separate directory to preserve the existing site. For example, create surya under your hosting home **outside public_html** and point the new subdomain document root at its public subfolder. Only public should be web accessible. If the host fixes the document root, adjust $base in public/request.php to a separate private absolute directory containing both config files and requests. Enable HTTPS and PHP sessions.

1. Copy public and config.example.php into the new project. Create a private requests folder beside public, writable by PHP only. Copy config.example.php to config.php there. Keep config.php, requests, server backups and all ebook PDFs outside the web root. Do not publish the repository root.
2. In config.php set ready to true. The standard reading is ₹501 with no weekend discount. Change reading as needed. Set notify to a tested inbox if the host supports PHP mail. Only a request ID is emailed. This version does not reuse any SMTP credentials. Check requests manually even when notifications are enabled.
3. Use a verified variable-amount merchant QR as public/paytm.png. Set payee to the exact displayed recipient. Leave blank to disable payments. Check the recipient on a second device. The QR is public on the live website.
4. Leave sun at 0 until you have a PDF available for direct sale and have confirmed distribution rights and any exclusivity terms. Set sun to the whole rupee price to enable it. Amazon orders stay on Amazon. Verify the product and author links, edit searches in public/books.html as more titles become available.
5. Review the sample quotes in about.html, replace or remove sample addresses in contact.html, confirm the email throughout and update privacy, cancellation, refund and delivery information to match your practice. Set hosting rate limits for request.php, restrict folder permissions and establish a deletion schedule for personal data.

## Handling requests

Read private requests/ID.json as plain text. For a booking, email the client with their ID, time, format, fee, cancellation terms and payment page URL. Ask them to submit the same email and ID with their payment reference. Direct PDF buyers submit their name, email and reference.

Check each reference against settled payments in your merchant account. Verify amount and recipient and track already used references. A submitted ID never proves payment. Confirm the consultation or send the PDF manually by email only after matching the payment. No automatic scheduling, bank verification, refunds or ebook dispatch.

Before launch, submit test requests, check notifications, ensure private files cannot be reached by URL and confirm live QR details. Never collect a PIN or OTP.
