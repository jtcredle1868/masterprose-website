# Master Prose — IONOS WordPress Setup Guide

Complete step-by-step instructions for building the Master Prose website on IONOS hosting.
Follow these steps in order. No coding required.

---

## Before You Begin

You should already have:
- [ ] An IONOS account with a hosting plan and domain registered
- [ ] The `MSwebsite/page-content/` folder with all 9 HTML mockup files (your visual references)
- [ ] Your Master Prose logo files (PNG with transparent background)
- [ ] Your founder headshot photo

**Estimated total setup time:** 3–4 hours (spread over multiple sessions is fine)

---

## Part 1 — IONOS Domain & Hosting Setup

### 1.1 Log in to IONOS

1. Go to [my.ionos.com](https://my.ionos.com) and sign in
2. From the dashboard, click **Hosting** in the left sidebar

### 1.2 Activate SSL (Do This First)

SSL must be active before WordPress is installed to avoid mixed-content errors.

1. In your IONOS dashboard, go to **Domains & SSL**
2. Find your domain in the list (e.g., `masterprose.com`)
3. Click the domain → then click **SSL Certificate**
4. Select **Free Let's Encrypt SSL** → click **Activate**
5. Wait 5–10 minutes for activation. You'll see a green padlock icon when done.

### 1.3 Point Your Domain (Skip if Domain Was Registered Through IONOS)

If your domain is registered elsewhere (e.g., GoDaddy, Namecheap), update DNS:

- Log in to your domain registrar
- Set **Nameservers** to IONOS nameservers:
  - `ns1065.ui-dns.biz`
  - `ns1065.ui-dns.com`
  - `ns1065.ui-dns.de`
  - `ns1065.ui-dns.org`
- DNS changes take up to 48 hours to fully propagate

---

## Part 2 — Install WordPress

### 2.1 One-Click WordPress Install

1. In IONOS dashboard, click **Hosting** → **Manage** next to your hosting plan
2. Look for **WordPress** under the **Apps** or **Web Space** section
3. Click **Install WordPress**
4. Fill in:
   - **Domain**: select your domain from the dropdown
   - **Directory**: leave blank (installs at root `masterprose.com/`)
   - **Site Title**: `Master Prose`
   - **Admin Username**: choose something other than "admin" (e.g., `mp_admin`)
   - **Admin Password**: use a strong unique password — save it in a password manager
   - **Admin Email**: your email address
5. Click **Install** — IONOS creates the database automatically (you never need to touch it)
6. Wait 2–3 minutes for installation to complete

### 2.2 Log In to WordPress

1. Go to `https://masterprose.com/wp-admin`
2. Enter the admin username and password you set above
3. You're now in the WordPress Dashboard

---

## Part 3 — Install and Configure Astra Theme

### 3.1 Install Astra

1. In WordPress Dashboard: **Appearance → Themes → Add New**
2. Search for **Astra**
3. Click **Install** → then **Activate**

### 3.2 Install Starter Templates (Astra Companion Plugin)

1. A banner will appear: "Astra requires the Starter Templates plugin" — click **Install Plugin**
2. OR go to **Plugins → Add New**, search **Starter Templates**, install and activate
3. When prompted, choose **Elementor** as your page builder (you'll install Elementor next)

### 3.3 Configure Global Colors

1. Go to **Appearance → Customize**
2. Click **Global → Colors**
3. Set these values:

| Setting | Color Code |
|---------|-----------|
| Primary Color | `#c9a84c` (Gold) |
| Secondary Color | `#1a3055` (Navy) |
| Text Color | `#3d4a5c` (Body) |
| Link Color | `#1a3055` (Navy) |
| Link Hover Color | `#c9a84c` (Gold) |
| Background Color | `#f0ebe0` (Cream) |

4. Click **Publish** to save

### 3.4 Configure Global Typography

1. In Customizer: **Global → Typography**
2. Set **Base Font**: IBM Plex Sans (search Google Fonts)
3. Set **Headings Font**: Playfair Display (search Google Fonts)
4. Font sizes:
   - Body: 16px
   - H1: 52px
   - H2: 36px
   - H3: 24px
5. Click **Publish**

---

## Part 4 — Install Elementor Pro

### 4.1 Purchase and Download

1. Go to [elementor.com](https://elementor.com) and purchase the **Pro** plan (~$99/year)
2. Download the `elementor-pro.zip` file from your Elementor account

### 4.2 Install Free Elementor First

1. In WordPress: **Plugins → Add New**
2. Search **Elementor**
3. Install and activate the free **Elementor Website Builder**

### 4.3 Upload Elementor Pro

1. **Plugins → Add New → Upload Plugin**
2. Upload the `elementor-pro.zip` file you downloaded
3. Click **Install Now** → **Activate Plugin**
4. When prompted, enter your Elementor license key (from your elementor.com account)

### 4.4 Configure Elementor

1. Go to **Elementor → Settings**
2. Under **Advanced**, enable **Improved CSS Loading**
3. Set **Editing Handles** to your preference
4. Click **Save Changes**

---

## Part 5 — Install Remaining Plugins

Install these one by one via **Plugins → Add New → Search**:

| Plugin Name | Search For | Cost | Purpose |
|-------------|-----------|------|---------|
| Yoast SEO | `Yoast SEO` | Free | Search engine optimization |
| WPForms Lite | `WPForms` | Free | Contact form on Contact page |
| UpdraftPlus | `UpdraftPlus` | Free | Automated backups |
| Wordfence Security | `Wordfence` | Free | Security firewall |
| Easy Table of Contents | `Easy Table of Contents` | Free | Blog post navigation |
| WP Rocket | purchased at wp-rocket.me | $59/yr | Page speed (upload like Elementor Pro) |

**After installing all plugins:**

1. **Yoast SEO**: Go to **SEO → General → Configuration Wizard** and complete the setup wizard
2. **UpdraftPlus**: Go to **Settings → UpdraftPlus** → set schedule to **Daily** backups
3. **Wordfence**: Go to **Wordfence → Dashboard** → click **Start Scan** once to establish baseline
4. **WPForms**: Go to **WPForms → Add New** → create a "Simple Contact Form" (First Name, Last Name, Email, Message) → note the form ID number (you'll need it for the Contact page)

---

## Part 6 — Install the Master Prose Child Theme

The `masterprose-child` theme applies your exact brand colors and fonts globally. This must be installed.

### 6.1 Upload the Child Theme

1. In WordPress Dashboard: **Appearance → Themes → Add New → Upload Theme**
2. Zip the folder: `MSwebsite/wp-content/themes/masterprose-child/` into a file called `masterprose-child.zip`
   - On Windows: right-click the `masterprose-child` folder → **Compress to ZIP file**
3. Upload the ZIP file via the WordPress uploader
4. Click **Install Now** → then **Activate**

> The child theme loads after Astra and overrides all colors/fonts to your navy/gold/cream brand system without touching Astra's core files. This means Astra can update freely without breaking your design.

### 6.2 Verify the Child Theme Is Active

1. Go to **Appearance → Themes** — you should see "Masterprose Child" listed as the active theme
2. Visit your site's homepage (`https://masterprose.com`) — the background should be cream (#f0ebe0)

---

## Part 7 — Configure Navigation

### 7.1 Create Menu Items

1. **Appearance → Menus → Create a new menu** — name it "Primary Navigation"
2. Add pages in this order:
   - Home
   - Applications (create as a custom link → `#` placeholder → you'll link to overview page later)
   - About (custom link → `#`)
   - Blog
   - Pricing
   - Contact
3. Under **Menu Settings**, check **Primary Menu**
4. Click **Save Menu**

### 7.2 Add Dropdown Items

Under **Applications**, add sub-items:
- Forge (`/forge/`)
- Refinery (`/refinery/`)
- Guttenberg (`/guttenberg/`)
- Scrybe (`/scrybe/`)

Under **About**, add sub-items:
- Our Story (`/about/`)
- Founders (`/founders/`)

---

## Part 8 — Build Pages in Elementor

Each page is built by:
1. Creating the WordPress page (Dashboard → Pages → Add New)
2. Setting the page title
3. Clicking **Edit with Elementor**
4. Using the corresponding HTML file from `page-content/` as your visual reference

Open the HTML file in a browser (double-click it) to see exactly how each section should look.

### Page Building Order

Build in this sequence (easiest to hardest):

#### 8.1 Home Page (`01-home.html`)

1. **Pages → Add New** → Title: **Home**
2. Under **Page Attributes**, set Template to **Elementor Canvas** or **Full Width**
3. Click **Edit with Elementor**
4. Sections to build (reference `01-home.html`):

| Section | Elementor Widget | Key Settings |
|---------|-----------------|--------------|
| Hero | Heading + Button | Playfair Display, `#1a3055` bg band |
| App Grid | Icon Box (×4) | 4-column, cream card bg, gold icon color |
| Journey (How It Works) | Image + Text (×3) | Numbered steps, navy→gold gradient line |
| Philosophy Quote | Text | Navy-dark bg, Playfair Display italic |
| Testimonials | Testimonial widget | White cards, gold star color |
| Newsletter | WPForms widget | Enter your form ID |
| CTA Band | Heading + Button (×2) | Navy bg, gold primary btn, white outline btn |

5. **Publish** when done
6. Go to **Settings → Reading** → set **Homepage displays**: Static page → select **Home**

#### 8.2 Application Pages (`02–05`)

For each app (Forge, Refinery, Guttenberg, Scrybe):
1. Create a new page with the app name as title
2. Reference the corresponding HTML file
3. Key sections: Hero → Features (3-col) → Demo/Screenshot → Pricing Preview → Ecosystem Integration → Launch CTA
4. The **Launch App** button should link to the app's hosted URL (add this later when apps go live)

#### 8.3 About / Founders (`06-about-founders.html`)

1. Create page titled **Founders**
2. Sections: Page header → Mission statement → Timeline → Founder profiles → Team CTA
3. Upload founder headshot(s) via the Elementor image widget
4. Replace all `[FOUNDER NAME]`, `[TITLE]`, `[BIO]` placeholders with real content

#### 8.4 Pricing (`07-pricing.html`)

1. Create page titled **Pricing**
2. Sections: Pricing toggle (monthly/annual) → 3-column plan cards → Feature comparison table → FAQ → CTA
3. Featured (Pro) plan card: set background to `#1a3055` (navy), text white
4. Update all placeholder pricing (`$X/mo`) with actual prices when finalized

#### 8.5 Contact (`08-contact.html`)

1. Create page titled **Contact**
2. Left column: Info cards (email, location, response time) + social links
3. Right column: WPForms widget — enter the form ID from Step 5 (WPForms setup)
4. Replace all placeholders:
   - `[YOUR EMAIL ADDRESS]` → your real contact email
   - `[YOUR CITY, STATE]` → Athens, GA (or wherever)
   - `[YOUR TWITTER HANDLE]` → your Twitter/X handle
   - `[YOUR LINKEDIN URL]` → your LinkedIn profile URL
   - `[YOUR GITHUB URL]` → your GitHub profile URL

#### 8.6 Blog (`09-blog.html`)

The Blog page is partially handled by WordPress automatically:

1. Create page titled **Blog** — WordPress generates the archive at `/blog/`
2. Go to **Settings → Reading** → set **Posts page** to **Blog**
3. In Elementor, build the **Blog Index** layout using the Posts widget:
   - **Featured Post**: Elementor Posts widget → filter to "sticky posts" → 1 column → large card layout
   - **Post Grid**: Posts widget → 3 columns → card layout → 6 posts per page
4. **Create blog categories** via **Posts → Categories**:
   - Writing Tips
   - Publishing
   - AI & Writing
   - Product Updates
   - Author Stories
5. Write your first 3 blog posts under **Posts → Add New**

---

## Part 9 — Upload Logo and Images

### 9.1 Upload Logo

1. **Appearance → Customize → Header → Site Identity**
2. Upload your Master Prose logo PNG (transparent background)
3. Set **Site Title** visibility to "hidden" (logo replaces text)
4. Set **Logo Width**: 180px recommended
5. **Publish**

### 9.2 Upload Header/Hero Images

Via **Media → Add New**, upload any images referenced in Elementor widgets.

Recommended minimum images to upload:
- Logo (PNG, transparent bg) — 400×120px minimum
- Founder headshot — 400×400px minimum, square crop
- App screenshots for each of the 4 app pages — 1200×800px minimum
- Blog post featured images — 680×400px each (see `functions.php` for registered sizes)

---

## Part 10 — Final Configuration

### 10.1 Permalink Structure

1. **Settings → Permalinks**
2. Select **Post name** (`/%postname%/`)
3. Click **Save Changes** (required — do not skip)

### 10.2 Disable Comments on Pages

1. **Settings → Discussion**
2. Uncheck **Allow people to submit comments on new posts**
3. Click **Save Changes**

### 10.3 Delete Default Content

1. **Posts** → trash the default "Hello World" post
2. **Pages** → trash the default "Sample Page"

### 10.4 Configure Yoast SEO

1. **SEO → Search Appearance → General**
2. Set **Site name**: Master Prose
3. Set **Tagline**: Where Perfect Prose Begins
4. **SEO → Search Appearance → Content Types**: enable SEO for Posts and Pages
5. **SEO → Sitemaps**: enable XML sitemap

### 10.5 Submit to Google

1. Go to [Google Search Console](https://search.google.com/search-console)
2. Add property for `masterprose.com`
3. Verify ownership via the **HTML tag method**: Yoast SEO → General → Webmaster Tools → paste Google verification code
4. Submit sitemap: `https://masterprose.com/sitemap_index.xml`

---

## Part 11 — Pre-Launch Checklist

Run through this checklist before announcing the site:

### Technical
- [ ] SSL padlock appears in browser (https://)
- [ ] All pages load without error on desktop (Chrome, Safari, Edge)
- [ ] All pages load without error on mobile (iPhone + Android)
- [ ] Contact form sends a test email to your inbox
- [ ] UpdraftPlus shows a completed backup
- [ ] Google PageSpeed Insights score ≥ 80 for homepage

### Content
- [ ] All `[PLACEHOLDER]` text replaced with real content
- [ ] Logo uploaded and displaying correctly
- [ ] Founder headshot uploaded
- [ ] At least 3 blog posts published with real content
- [ ] All app "Launch" buttons have correct URLs (or are hidden until apps go live)

### SEO
- [ ] Homepage has meta title and description set in Yoast
- [ ] Sitemap submitted to Google Search Console
- [ ] Privacy Policy page published (Settings → Privacy in WP Dashboard)
- [ ] Terms of Service page published

---

## Quick Reference: Brand Colors

Always use these exact values in Elementor color pickers:

| Token | Hex | Use |
|-------|-----|-----|
| Navy | `#1a3055` | Primary buttons, headers, featured cards |
| Navy Dark | `#0f1f38` | Footer, dark section backgrounds |
| Gold | `#c9a84c` | Secondary buttons, accents, icons |
| Gold Dark | `#a8872e` | Gold hover states, text on light bg |
| Cream | `#f0ebe0` | Page backgrounds |
| Cream Card | `#f7f4ed` | Card backgrounds, form fields |
| Border | `#d4cdc0` | Dividers, card borders |
| Body Text | `#3d4a5c` | Paragraph text |
| Muted Text | `#6b7280` | Labels, captions, secondary text |

---

## Quick Reference: Typography

| Use | Font | Weight | Where to Select |
|-----|------|--------|----------------|
| Display headings, hero text | Playfair Display | 600 | Elementor → Style → Typography |
| Body text, UI, nav | IBM Plex Sans | 400/500/600 | Elementor → Style → Typography |
| Blog post body, quotes | IBM Plex Serif | 400/500 | Elementor → Style → Typography |

All three fonts are available as Google Fonts within Elementor's Typography selector.

---

## Need Help?

- **IONOS Support**: 1-844-296-2059 (24/7) or live chat at ionos.com
- **Elementor Docs**: elementor.com/help
- **Astra Docs**: wpastra.com/docs
- **WordPress Codex**: wordpress.org/documentation

The HTML mockup files in `page-content/` are your source of truth for design decisions. When in doubt about how something should look, open the corresponding HTML file in a browser.
