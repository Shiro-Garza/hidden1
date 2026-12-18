# December 2026 cleanup: what changed and why

## Security
| Change | Files |
|---|---|
| Passwords removed from code; stored as hashes in a git-ignored `poc_secrets.php`. Added hash generator and example file | `poc_config.php`, `poc_secrets.example.php`, `tools/make-password-hash.php`, `.gitignore` |
| Login lockout: 5 wrong passwords in 15 minutes blocks that address for 15 minutes | `poc_config.php`, `poc_check.php`, `assets/js/poc_login.js` |
| Fixed open redirect: a crafted login link could send a fresh login token to another website | `poc_config.php` (`poc_safe_target`), `poc_login.php`, `assets/js/poc_login.js` |
| Resource PDFs were downloadable by direct URL with no login. Now served by `file.php` after the login check; direct access blocked | `file.php`, `assets/resources/.htaccess`, `poc_resources.php` |
| Login redirect works from any folder (fixes the redirect loop seen with the supply store) | `poc_guard.php` |
| `?vol_debug=1` on the volunteer page now needs staff login | `volunteer.php` |
| Security headers on every page; hidden files blocked on Apache | `header.php`, `.htaccess` |
| Removed GPS location data from 15 photos | `assets/images/` |
| Removed personal Google account IDs (`ouid`, `rtpof`, `sd`) from shared links | `materials.php`, `pocjob.php` and others |
| Added `rel="noopener noreferrer"` to links that open a new tab | all pages |

## Bugs fixed
- `poc_resources.php` pointed to `s26feedback.JPG` but the file is `s26feedback.jpg`. Worked on Windows, broken on Linux hosting
- `clubs.php`: Silver Wings logo pointed to a file that does not exist
- `materials.php`: Public Affairs card image `magandi.JPG` was never committed. Temporarily uses `pastpaalbums.jpg`. **Replace with the photo you meant**
- `materials.php`: undefined variable warning on every load
- `header.php`: unclosed list elements in the nav; `<title>` printed twice on 10 pages
- `footer.php`: called `gmc_logout.php`, which does not exist; GMC code removed

## Accessibility
Skip link, main region, nav label, header logo alt text, pause button on the slideshow, video controls restored and video titles fixed, visible keyboard focus, unique page titles.

## Cleanup and speed
- The 38 oversized images shrank from 89 MB to 15 MB with no visible loss (one home page photo was 11 MB)
- Moved the footer's inline script to `assets/js/tab-auth.js`
- Deleted unused files: `assets/js/home.js`, `assets/css/home.css`, `assets/css/bootstrap-grid.min.css` (already included in `bootstrap.min.css`)
- Rewrote `README.md` (the old one ended in corrupted characters); task list moved to `docs/TASKS.md`
- New `privacy.php` (draft for approval), `docs/COMPLIANCE.md`

## How it could be better (not done yet)
1. **Real accounts instead of one shared password.** Everyone with the password is the same person, and a leaked password means changing it for 276 cadets. A small login table (PHP and MySQL, already on your task list) lets you remove one person and see who logged in.
2. **Keep the login token out of the URL.** It currently rides in the address (`?poc_token=`), so it appears in browser history and copied links. Moving to a cookie-only login fixes this.
3. **`about.php` has about 350 lines of CSS inline marked `!important`.** Move it into `about.css`.
4. **Repeated card markup.** `clubs.php`, `materials.php`, `odts.php` and `pdt.php` repeat the same card HTML. One data list and one loop per page, as `poc_resources.php` already does, makes updates a one-line change each semester.
5. **Continuity pages repeat every semester by hand** (`pocjob.php`, 270 lines). A data file per semester would make adding Fall 2026 simple.
6. **Two Google Sheets and an Apps Script** feed `volunteer.php`. Keep the handoff notes (`VOLUNTEER_HANDOFF.md` is mentioned in the code but is not in the repo) and give a second person ownership of the Google account.
7. **PDFs.** Replace the 10 MB handbook with an accessible HTML page or a tagged, compressed PDF.
8. **Mixed paths.** Some images use `/assets/...` and others `assets/...`. Pick one so the site works in a subfolder.
9. **Automatic checks.** A GitHub Action that runs `php -l` and checks every image link exists would have caught the broken images above.
10. **Add a Contact page and a News page** (both on your idea list). Contact information is also a requirement for official public sites.

## Not changed on purpose
- Colors and layout. The orange text contrast issue is listed in `COMPLIANCE.md` because it is a design decision.
- The Google Form and Drive links themselves.
- The nav structure and page content.
