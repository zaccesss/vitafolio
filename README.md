# Vitafolio

[![CI](https://github.com/zaccesss/vitafolio/actions/workflows/ci.yml/badge.svg)](https://github.com/zaccesss/vitafolio/actions/workflows/ci.yml)
[![Markdown Lint](https://github.com/zaccesss/vitafolio/actions/workflows/markdownlint.yml/badge.svg)](https://github.com/zaccesss/vitafolio/actions/workflows/markdownlint.yml)
[![Gitleaks](https://github.com/zaccesss/vitafolio/actions/workflows/gitleaks-scan.yml/badge.svg)](https://github.com/zaccesss/vitafolio/actions/workflows/gitleaks-scan.yml)
[![Release](https://img.shields.io/github/v/release/zaccesss/vitafolio?label=release)](https://github.com/zaccesss/vitafolio/releases/latest)
[![Licence: MIT](https://img.shields.io/badge/licence-MIT-green.svg)](LICENSE)
[![Uptime](https://incidents.betterstack.com/status-badges/v2/monitor/2zqfn.svg)](https://vitafolio.isaacadjei.me)

Build, store and share every version of a CV, each with its own theme, privacy setting and link.

![Vitafolio: every version of your CV, in one place](resources/brand/social-preview.png)

Vitafolio gives each person a profile and as many named CVs as they need: one for software roles, one
for research, one for a part-time job. Each CV can be public, unlisted or private. A CV can be built
in the editor or uploaded as a PDF or Word file. It can also be written in LaTeX and compiled in the
browser.

## See it in action

Short clips of the interface, recorded with made-up demo data. Each clip follows the light or dark
theme GitHub is showing, shows a still frame when reduced motion is turned on and links to a
full-quality video.

### Create an account

Sign up with an email address or with Google, Microsoft or GitHub, then confirm the email address from the link that arrives.

<a href="public/demo/signup.mp4"><picture><source media="(prefers-reduced-motion: reduce) and (prefers-color-scheme: dark)" srcset="public/demo/signup-dark-still.webp"><source media="(prefers-reduced-motion: reduce)" srcset="public/demo/signup-still.webp"><source media="(prefers-color-scheme: dark)" srcset="public/demo/signup-dark.webp"><img src="public/demo/signup.webp" alt="The sign-up form is filled in, the Google, GitHub and Microsoft buttons are shown, the account is created, the email address is confirmed and the dashboard opens with a first CV ready" width="960"></picture></a>

### Build a CV

Create a named CV, write each section in plain text and save it. The completeness meter fills in as sections are added.

<a href="public/demo/build.mp4"><picture><source media="(prefers-reduced-motion: reduce) and (prefers-color-scheme: dark)" srcset="public/demo/build-dark-still.webp"><source media="(prefers-reduced-motion: reduce)" srcset="public/demo/build-still.webp"><source media="(prefers-color-scheme: dark)" srcset="public/demo/build-dark.webp"><img src="public/demo/build.webp" alt="A new CV called Embedded software roles is created, then its headline, profile, skills, experience and education are typed into the editor and saved" width="960"></picture></a>

### Style and share it

Choose a layout, accent colour and font, decide who can see the CV, then share one link that always shows the latest version.

<a href="public/demo/share.mp4"><picture><source media="(prefers-reduced-motion: reduce) and (prefers-color-scheme: dark)" srcset="public/demo/share-dark-still.webp"><source media="(prefers-reduced-motion: reduce)" srcset="public/demo/share-still.webp"><source media="(prefers-color-scheme: dark)" srcset="public/demo/share-dark.webp"><img src="public/demo/share.webp" alt="The Look and privacy tab is set to the Modern layout with a teal accent and public visibility, then the published CV page with its QR code and the Browse CVs directory are shown" width="960"></picture></a>

### Compile a PDF from LaTeX

Start from a template and compile it in the browser. Nothing leaves the device until the PDF is saved to the CV.

<a href="public/demo/compile.mp4"><picture><source media="(prefers-reduced-motion: reduce) and (prefers-color-scheme: dark)" srcset="public/demo/compile-dark-still.webp"><source media="(prefers-reduced-motion: reduce)" srcset="public/demo/compile-still.webp"><source media="(prefers-color-scheme: dark)" srcset="public/demo/compile-dark.webp"><img src="public/demo/compile.webp" alt="The LaTeX editor compiles the classic template in the browser, the PDF appears in the preview pane and is then saved to the CV" width="960"></picture></a>

### Photo, handle and sign-ins

Upload a photo and frame it in the circle, choose the handle in the profile address and connect the sites used to sign in.

<a href="public/demo/profile.mp4"><picture><source media="(prefers-reduced-motion: reduce) and (prefers-color-scheme: dark)" srcset="public/demo/profile-dark-still.webp"><source media="(prefers-reduced-motion: reduce)" srcset="public/demo/profile-still.webp"><source media="(prefers-color-scheme: dark)" srcset="public/demo/profile-dark.webp"><img src="public/demo/profile.webp" alt="A photo is chosen, zoomed and dragged into the circle, then uploaded. The handle changes to alex-morgan and Connected accounts shows Google and GitHub connected with Microsoft ready to connect" width="960"></picture></a>

### Check a CV

See a CV the way an applicant tracking system reads it, with a score out of 100, what is missing and the keywords a job advert asks for.

<a href="public/demo/check.mp4"><picture><source media="(prefers-reduced-motion: reduce) and (prefers-color-scheme: dark)" srcset="public/demo/check-dark-still.webp"><source media="(prefers-reduced-motion: reduce)" srcset="public/demo/check-still.webp"><source media="(prefers-color-scheme: dark)" srcset="public/demo/check-dark.webp"><img src="public/demo/check.webp" alt="A Vitafolio CV is chosen and a job advert is pasted in. The report shows the overall score, the score for each area, suggestions and which advert keywords the CV has and lacks" width="960"></picture></a>

### Find and track jobs

Filter student roles by kind, field and location, save one in a click and track every application, including roles found elsewhere.

<a href="public/demo/jobs.mp4"><picture><source media="(prefers-reduced-motion: reduce) and (prefers-color-scheme: dark)" srcset="public/demo/jobs-dark-still.webp"><source media="(prefers-reduced-motion: reduce)" srcset="public/demo/jobs-still.webp"><source media="(prefers-color-scheme: dark)" srcset="public/demo/jobs-dark.webp"><img src="public/demo/jobs.webp" alt="The Jobs page is filtered to hardware internships and a role is saved. On My applications its status changes to Applied and a role found elsewhere is added by hand" width="960"></picture></a>

### Get help

Open a support ticket with or without an account, then follow the conversation until it is sorted.

<a href="public/demo/support.mp4"><picture><source media="(prefers-reduced-motion: reduce) and (prefers-color-scheme: dark)" srcset="public/demo/support-dark-still.webp"><source media="(prefers-reduced-motion: reduce)" srcset="public/demo/support-still.webp"><source media="(prefers-color-scheme: dark)" srcset="public/demo/support-dark.webp"><img src="public/demo/support.webp" alt="A support ticket about the order of CV sections is opened and given a reference. The tickets list and an earlier conversation with a reply from the support team are then shown" width="960"></picture></a>

### Screenshots

Each screenshot follows the light or dark theme GitHub is showing.

| Finding and sharing | Building and editing |
| --- | --- |
| <picture><source media="(prefers-color-scheme: dark)" srcset="docs/assets/screenshots/directory-dark.webp"><img src="docs/assets/screenshots/directory-light.webp" alt="The Browse CVs directory with search, filters and public CVs" width="480"></picture><br>Browse CVs | <picture><source media="(prefers-color-scheme: dark)" srcset="docs/assets/screenshots/editor-dark.webp"><img src="docs/assets/screenshots/editor-light.webp" alt="The CV editor's Content tab with the completeness meter" width="480"></picture><br>The editor |
| <picture><source media="(prefers-color-scheme: dark)" srcset="docs/assets/screenshots/public-cv-dark.webp"><img src="docs/assets/screenshots/public-cv-light.webp" alt="A public CV page with share and download buttons and a QR code" width="480"></picture><br>A public CV | <picture><source media="(prefers-color-scheme: dark)" srcset="docs/assets/screenshots/look-and-privacy-dark.webp"><img src="docs/assets/screenshots/look-and-privacy-light.webp" alt="The Look and privacy tab with visibility, layout, accent colour and font choices" width="480"></picture><br>Look and privacy |
| <picture><source media="(prefers-color-scheme: dark)" srcset="docs/assets/screenshots/dashboard-dark.webp"><img src="docs/assets/screenshots/dashboard-light.webp" alt="The My CVs dashboard listing a CV with its views, skills and file" width="480"></picture><br>My CVs | <picture><source media="(prefers-color-scheme: dark)" srcset="docs/assets/screenshots/latex-compiled-dark.webp"><img src="docs/assets/screenshots/latex-compiled-light.webp" alt="The LaTeX editor with source on the left and the compiled PDF on the right" width="480"></picture><br>LaTeX editor |
| <picture><source media="(prefers-color-scheme: dark)" srcset="docs/assets/screenshots/signup-dark.webp"><img src="docs/assets/screenshots/signup-light.webp" alt="The sign-up form with Google, GitHub and Microsoft buttons" width="480"></picture><br>Sign up | <picture><source media="(prefers-color-scheme: dark)" srcset="docs/assets/screenshots/connected-dark.webp"><img src="docs/assets/screenshots/connected-light.webp" alt="Connected accounts with Google and GitHub connected and Microsoft ready to connect" width="480"></picture><br>Connected accounts |
| <picture><source media="(prefers-color-scheme: dark)" srcset="docs/assets/screenshots/check-dark.webp"><img src="docs/assets/screenshots/check-light.webp" alt="A Check a CV report with the score, the area scores and advert keywords" width="480"></picture><br>Check a CV | <picture><source media="(prefers-color-scheme: dark)" srcset="docs/assets/screenshots/jobs-dark.webp"><img src="docs/assets/screenshots/jobs-light.webp" alt="The Jobs page with search, field and location filters and tabs for each kind of role" width="480"></picture><br>Jobs |
| <picture><source media="(prefers-color-scheme: dark)" srcset="docs/assets/screenshots/applications-dark.webp"><img src="docs/assets/screenshots/applications-light.webp" alt="My applications with status tabs and tracked roles" width="480"></picture><br>My applications | <picture><source media="(prefers-color-scheme: dark)" srcset="docs/assets/screenshots/support-dark.webp"><img src="docs/assets/screenshots/support-light.webp" alt="A support ticket conversation with a reply from the support team" width="480"></picture><br>A support ticket |

## Features

| Area | What it does |
| --- | --- |
| Profiles | A handle at `/@name`, a photo with a crop tool, a headline, links with recognised sites and a visibility setting |
| CVs | Up to ten per account, each with its own address, theme, accent colour, font, section order and visibility |
| Content | Rich sections, skills as tags, projects with images or short videos, an optional cover letter with templates for internships, placements, graduate roles and part-time jobs, JSON Resume import and export |
| Files | Uploaded PDF and Word files. LaTeX compiled in the browser with pdfLaTeX, XeLaTeX or LuaLaTeX |
| Sharing | A clean link, a QR code, generated PDF and Word files and a share image for each CV, plus private view counts. Generated PDFs are tagged PDF/UA-1 files that screen readers can follow. A cover letter shares its CV's link and privacy |
| CV check | Scores any CV out of 100 the way an applicant tracking system reads it: a Vitafolio CV or an uploaded PDF or Word file. It shows what was found, what is missing, layout problems and fixes. A pasted job advert shows which of its keywords the CV has. Uploads are never stored. `php artisan cv:analyse resume.pdf` writes `parsed.json` and `report.md` |
| Jobs | Internships, placement years, spring weeks, graduate roles, apprenticeships and part-time jobs for the current cycle, gathered nightly from Adzuna and from employers' own hiring systems. Filters by kind of role, field and location, with one listing per role and a View and apply link counted per day without recording who clicked |
| My applications | A private tracker: save jobs with one click or add roles found elsewhere, then move each from saved to offer with dates and notes |
| Support | Tickets with Markdown, up to three private screenshots, a reference and email updates, for visitors and signed-in people alike, plus an admin queue |
| Endorsements | People who know the owner's work can endorse a CV. Each one shows only after the owner approves it and only where the CV is visible |
| Directory | Public CVs listed with search, skill tags, availability and university filters |
| Sign-in | Email and password, passkeys, two-factor authentication, plus Google, GitHub and Microsoft |
| Safety | Ownership checks on every change, reports with a moderation queue, suspensions and a strict content security policy |
| Languages | The interface in English, Spanish, French, Brazilian Portuguese, Simplified Chinese, Arabic and Urdu, picked from the browser and a language menu, with right-to-left layouts for Arabic and Urdu. Each CV has its own document language for its labels, PDF and Word file |
| Accessibility | WCAG 2.2 AA colours in light and dark themes, full keyboard use, reduced motion and a plain CV layout |

## The name

Vitafolio is pronounced VEE-ta-FOH-lee-oh and joins two Latin words.

| Part | Root | Meaning |
| --- | --- | --- |
| VITA- | *vita*, as in *curriculum vitae* | life, the course of a life |
| -FOLIO | *folium* | a leaf or sheet of paper, the root behind *portfolio* |

Together they mean "the pages of a life": one place that holds every version of the record a CV tells.

## Stack

### Application

| <img src="docs/assets/stack/laravel.svg" alt="Laravel" width="60"> | <img src="docs/assets/stack/php.svg" alt="PHP 8.4" width="60"> | <img src="https://cdn.jsdelivr.net/gh/qkrdmstlr3/techstack-generator@1a8656741692dfe08effc82600f4d0d4bb87d420/static/mysql-icon.svg" alt="MySQL" width="60"> | <img src="docs/assets/stack/latex.svg" alt="LaTeX" width="60"> |
| :---: | :---: | :---: | :---: |
| **Laravel** | **PHP 8.4** | **MySQL** | **LaTeX** |

### Front end

| <img src="docs/assets/stack/vuedotjs.svg" alt="Vue" width="60"> | <img src="docs/assets/stack/alpinedotjs.svg" alt="Alpine.js" width="60"> | <img src="docs/assets/stack/tailwindcss.svg" alt="Tailwind CSS" width="60"> | <img src="docs/assets/stack/vite.svg" alt="Vite" width="60"> |
| :---: | :---: | :---: | :---: |
| **Vue** | **Alpine.js** | **Tailwind CSS** | **Vite** |

### Hosting and storage

| <img src="https://cdn.jsdelivr.net/gh/qkrdmstlr3/techstack-generator@1a8656741692dfe08effc82600f4d0d4bb87d420/static/docker-icon.svg" alt="Docker" width="60"> | <img src="docs/assets/stack/render.svg" alt="Render" width="60"> | <img src="docs/assets/stack/cloudflare.svg" alt="Cloudflare" width="60"> | <img src="docs/assets/stack/cloudinary.svg" alt="Cloudinary" width="60"> |
| :---: | :---: | :---: | :---: |
| **Docker** | **Render** | **Cloudflare** | **Cloudinary** |

### Email, monitoring and delivery

| <img src="docs/assets/stack/resend.svg" alt="Resend" width="60"> | <img src="docs/assets/stack/sentry.svg" alt="Sentry" width="60"> | <img src="docs/assets/stack/githubactions.svg" alt="GitHub Actions" width="60"> |
| :---: | :---: | :---: |
| **Resend** | **Sentry** | **GitHub Actions** |

Laravel Fortify handles accounts, two-factor authentication and passkeys. Laravel Socialite handles
the sign-in providers. Tagged PDFs come from Typst, images from GD and the server is FrankenPHP on Alpine
Linux. Each choice is explained in the [design decisions](docs/DOCUMENTATION.md#design-decisions).

## Architecture

```mermaid
flowchart LR
    subgraph PEOPLE["People"]
        OWNER["CV owners<br/>build and share"]
        VISITOR["Visitors and recruiters<br/>read, download, message"]
    end
    subgraph EDGE["Cloudflare"]
        CF["DNS, Turnstile spam checks<br/>and cookieless analytics"]
    end
    subgraph HOST["Render"]
        APP["FrankenPHP<br/>Laravel 13 on PHP 8.4"]
    end
    PEOPLE --> CF --> APP
    APP --> DB[("TiDB Cloud (MySQL compatible)<br/>accounts, CVs, photos")]
    APP -- "signed requests" --> MEDIA[("Cloudinary<br/>CV files and project media")]
    APP -- "verification and alerts" --> MAIL["Resend"]
    APP -. "errors" .-> SENTRY["Sentry"]
    OWNER -- "first compile only" --> TEX["LaTeX engine on GitHub Pages<br/>runs in the browser"]
    CRON["Nightly scheduler"] -- "POST /cron" --> APP
    MONITOR["Uptime monitor<br/>and status page"] -- "GET /up every 3 minutes" --> APP
    APP -- "public page changed" --> SEARCH["Search engines<br/>sitemap and IndexNow"]
```

## Running it locally

You need PHP 8.4 with the `gd`, `intl`, `pdo_mysql`, `zip` and `bcmath` extensions, Composer,
Node.js 26 and MySQL 8.

```sh
git clone https://github.com/zaccesss/vitafolio.git
cd vitafolio
composer install
npm ci
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```

Then open `http://localhost:8000`, create an account and confirm it from the email written to
`storage/logs/laravel.log` (mail is logged rather than sent until a mailer is configured). Run
`php artisan vitafolio:make-admin you@example.com` to reach the moderation page.

> [!TIP]
> Every outside service is optional. Without its keys, a feature switches itself off: no sign-in
> buttons for unset providers, no media uploads without Cloudinary and no LaTeX compiling without
> the engine files. The rest of the site works as normal.

## Checks

```sh
php artisan test            # feature and unit tests on an in-memory database
vendor/bin/pint --test      # code style
vendor/bin/phpstan analyse  # static analysis
npm run build               # front-end build
```

## Documentation

- [Threat model](docs/threat-model.md): what is protected, who might attack it and the test behind each lock
- [Documentation](docs/DOCUMENTATION.md): architecture, data model, security, configuration, deployment and operations
- [Changelog](CHANGELOG.md), [roadmap](ROADMAP.md) and [accessibility](ACCESSIBILITY.md)
- [Contributing](CONTRIBUTING.md), [security policy](SECURITY.md) and [support](SUPPORT.md)

## Licence

Released under the [MIT Licence](LICENSE). The in-browser LaTeX engine is a separate component under
its own licence; see [NOTICE.md](NOTICE.md).
