# Compliance checklist: Air Force and UTSA web requirements

Reviewed December 2026. This is a working checklist for cadre review, not legal advice or an official determination.

## What this is based on
| Source | What it covers | How it was read |
|---|---|---|
| AFROTCI 36-2011 Vol 3, Cadet Operations | Detachment website duty, PII in lead management, advertising review, sponsorship | Copy hosted on manhattan.edu (dated Jan 2025 inside, filename says June 2023). Only the first ~100,000 of ~442,000 characters were read, so public affairs and social media sections may exist later in the document. |
| DoDI 8170.01, Online Information Management and Electronic Messaging (2 Jan 2019, Change 1, 24 Aug 2021) | Public website notices, privacy, cookies, accessibility, third-party sites | Full text read |
| UTSA HOP 11.09, Website Criteria and Requirements (3 Jul 2024) | UTSA hosting, domain, branding, student organization pages | Read |
| UTSA HOP 11.10, Web and Digital Accessibility Compliance (12 Mar 2024) | WCAG AA, alt text, PDFs, video | Read |
| UTSA MarCom Studio, Website Hosting | Exceptions for non-UTS hosting | Read |

**Not found / not checked:** AFI/DAFI 35-101 (Public Affairs) and the current AF social media guidance would not open here. HQ AFROTC may have its own detachment web guidance. I could not reach your earlier chats, so anything you were told there is not reflected. Please send those documents and I will add them.

## Two questions only cadre can answer
1. **Is the Det 842 site an "official" UTSA website?** If yes, HOP 11.09 says it must be on a UTSA server, use a UTSA.EDU address, and carry the UTSA header, footer and Google Tag Manager code. A non-UTSA host needs approval from the Web Steering Committee (webteam@utsa.edu).
2. **Where may it be hosted?** AFROTCI 36-2011 Vol 3, para 2.4.3 says the Recruiting Officer must "establish and maintain a detachment website on their host institution server IAW host institution guidance." Read together with HOP 11.09 sec. IX.2, hosting at GoDaddy or any outside company points to needing an exception. The hosting proposal should cite both and say how the exception will be requested.

## Status
**Done in this cleanup**
| Requirement | Source | What was done |
|---|---|---|
| Privacy and security notice, FOIA reference, external link disclaimer | DoDI 8170.01 3.20.c, 3.20.d(7) | New `privacy.php`, linked from every footer. **Draft: Det CC or Public Affairs must approve the wording.** |
| Do not collect or expose personal data carelessly | DoDI 8170.01 3.27-3.30; AFROTCI 2.5 | Passwords out of the repository; login lockout; GPS location data removed from 15 photos (4 were cadre portraits on a public page) |
| Only cleared information public | DoDI 8170.01 3.4.b | All pages except Home, About and Privacy require login. Resource PDFs could be downloaded without logging in; now they cannot |
| Don't send non-public info through outside services | DoDI 8170.01 3.24 | No change needed to code. See "Review these" below for the Google Drive links |
| Images need descriptive alt text | HOP 11.10 | Header logo was missing alt text; fixed. All other images already had it |
| Video must not autoplay with sound; needs captions | HOP 11.10 | Removed `controls=0` so viewers can pause, mute and turn on captions; every video now has a meaningful title. **Captions still need checking on YouTube** (below) |
| Moving content needs a pause control | WCAG 2.2.2 (part of WCAG AA, HOP 11.10) | Pause/play button on the home slideshow; no autoplay when the device asks for reduced motion |
| Pages need unique titles; page landmarks; skip link | WCAG 2.4.1, 2.4.2 | Every page has its own title; skip link and main region added; nav label fixed |
| No tracking without disclosure | DoDI 8170.01 3.35 | Confirmed the site sets only a login session cookie and has no analytics. Stated on the privacy page |

**Open, needs a person**
| Item | Source | What to do |
|---|---|---|
| Hosting and domain approval | AFROTCI 2.4.3; HOP 11.09 IX.2, IX.5 | See the two questions above |
| Contact information | DoDI 8170.01 3.14 | Add a real detachment contact (email, phone, address) to the privacy page and a Contact page. I did not invent one |
| Privacy Act advisory on sign-up forms | DoDI 8170.01 3.27-3.28 | The Google Forms linked from the home page collect names and contact details. Ask Public Affairs for the approved advisory text and paste it at the top of each form |
| Photo and name approval for public pages | AFROTCI 1.14.18 (Det/CC reviews promotional material); DoDI 3.4.b | Det CC or PA approves the public photos and the cadre names and photos on About. Keep a photo release on file |
| Video captions and audio description | HOP 11.10 | Open each of the 7 D&C videos on YouTube and check captions are accurate |
| PDFs | HOP 11.10 ("convert PDFs to HTML where possible; do not post scanned PDFs") | Check the 6 PDFs in `assets/resources/` are tagged and not scans. The 10 MB handbook is the biggest concern. They are login-protected, which helps |
| Color contrast | WCAG 1.4.3 | The UTSA orange (#F15A24) is 3.4:1 on white; text needs 4.5:1. It is used as text color in about 29 places. Use a darker orange for text (for example #C2410C) and keep the bright orange for bars and buttons |
| Reading level | HOP 11.10 (about grade 7-9 for public pages) | Read the Home and About copy |
| UTSA scan and review | HOP 11.10, 11.09 IX.3 | If UTSA scans the site, fix critical errors within 4 months and aim for 95%. Register the site annually if hosted outside UTSA |
| Rotate the old passwords | Security | The old passwords are in the git history. Treat them as known. Set new ones with the first-time setup |

**Review these (judgment calls)**
- The Google Drive folders and Docs linked from `pocjob.php`, `materials.php` and the home page are shared "anyone with the link." Make sure nothing in them is CUI, FOUO or personal data, and prefer moving unit documents to the UTSA/AFROTC systems if the host policy requires it.
- Do not add sponsors, fundraising or product endorsements (AFROTCI 1.8; DoDI 8170.01 3.3.c).
- Linking to Instagram and YouTube is fine as supplemental content, as long as the same information is on the site (DoDI 8170.01 3.24).
