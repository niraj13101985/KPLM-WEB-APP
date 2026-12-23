# KPLM Solutions website

## Before upload
1. Replace `assets/logo.svg` with your real logo if you like (keep the name, or save as `assets/logo.png` and update the references in `index.html`).
2. In `contact.php`, set `$to` (inbox for enquiries) and `$from` (an address on your domain).
3. In `index.html` contact section, replace the placeholder email, phone and location.

## Deploy on GoDaddy (Linux hosting with cPanel)
1. Open cPanel > File Manager > `public_html`.
2. Upload `index.html`, `styles.css`, `script.js`, `contact.php` and the `assets` folder.
3. Visit your domain. Submit the form once to test that the email arrives.

Note: the contact form needs PHP, which Linux hosting plans include. Windows hosting or the Website Builder plan will not run `contact.php`.
