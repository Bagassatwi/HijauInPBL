# <span style="color:#11773D">HijauIN</span>: User Manual & Platform Guide

<div align="center">

**Digital Environmental Lifestyle & Community Platform**

**User Manual and Platform Guide**

![HijauIN](assets/icon.webp)

### A single green step, every day.

**Document version:** 1.0  
**Release date:** December 2026  
**Prepared for:** HijauIN users and community administrators

**Live platform:** https://hijauinpbl.vercel.app/landpage/

</div>

---

## Opening Hook

**Turn one intention into one recorded action, then let that action become a visible habit.**

HijauIN converts everyday environmental actions into Eco Score, XP, levels, badges, challenges, and community activity. It gives users a practical place to record actions such as bringing a tumbler, saving water, using public transport, sorting waste, and planting trees.

The platform combines daily tracking, environmental education, an AI Green Coach, waste identification, gamification, and community collaboration. Use this manual to move from your first account setup to a complete eco-action workflow.

---

## Table of Contents

1. [Platform Overview](#1-platform-overview)
2. [Visual and Navigation Guide](#2-visual-and-navigation-guide)
3. [Getting Started](#3-getting-started)
4. [User Dashboard](#4-user-dashboard)
5. [Eco Activity Tracking](#5-eco-activity-tracking)
6. [Eco Score, XP, Levels, and Streaks](#6-eco-score-xp-levels-and-streaks)
7. [Challenges and Rewards](#7-challenges-and-rewards)
8. [AI Green Coach](#8-ai-green-coach)
9. [Educational Library](#9-educational-library)
10. [Community Features](#10-community-features)
11. [Leaderboard](#11-leaderboard)
12. [User Profile](#12-user-profile)
13. [Notifications](#13-notifications)
14. [Help Center and Support Tickets](#14-help-center-and-support-tickets)
15. [Common Problems and Solutions](#15-common-problems-and-solutions)
16. [Administrator Functions](#16-administrator-functions)
17. [Privacy and Account Safety](#17-privacy-and-account-safety)
18. [Quick Reference](#18-quick-reference)

---

# 1. Platform Overview

## What HijauIN provides

| User need                   | HijauIN response                                                                            |
| --------------------------- | ------------------------------------------------------------------------------------------- |
| Record sustainable behavior | Eco activity log with category, date, time, location, description, and optional proof photo |
| Measure progress            | Eco Score, XP, levels, streaks, weekly charts, and category summaries                       |
| Stay motivated              | Missions, challenges, points, badges, and a leaderboard                                     |
| Learn practical habits      | Articles, categories, infographics, videos, and educational topics                          |
| Identify waste              | AI-assisted waste photo analysis and waste-management guidance                              |
| Ask for guidance            | Eco AI chat with saved conversation history                                                 |
| Work with others            | Community memberships, posts, likes, comments, events, and member lists                     |
| Get support                 | FAQ, knowledge categories, direct contact details, and support-ticket submission            |

## Platform areas

| Area                | URL or menu                                                                                                                          | Primary user                    |
| ------------------- | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------- |
| Public landing page | `/landpage/`                                                                                                                         | Visitors and registered users   |
| Registration        | `/register.php`                                                                                                                      | New users                       |
| Login               | `/login.php`                                                                                                                         | Existing users                  |
| Password recovery   | `/forgot_password.php`                                                                                                               | Users who forgot their password |
| User dashboard      | `/dashboard`                                                                                                                         | Registered users                |
| Administration      | `/dashboard/articles`, `/dashboard/articles/categories`, `/dashboard/challenges`, `/dashboard/submissions`, `/dashboard/leaderboard` | Super administrators            |

---

# 2. Visual and Navigation Guide

HijauIN uses a clean eco-minimalist interface:

- Primary green: `#11773D`
- Deep emerald: `#076635`
- Dark text: `#0B0F1F`
- Secondary text: `#667085`
- Pale green surfaces: `#F1F8F3` and `#F8FBF8`
- White cards, rounded corners, thin gray borders, and generous whitespace
- Green, Earth, leaf, and nature imagery

## 2.1 Public landing-page navigation

Open the live platform at https://hijauinpbl.vercel.app/landpage/.

The top navigation contains:

| Menu item    | Purpose                                                                                    |
| ------------ | ------------------------------------------------------------------------------------------ |
| Beranda      | Introduces HijauIN, impact statistics, workflows, features, testimonials, and the main CTA |
| Fitur        | Describes platform capabilities and the activity-to-impact workflow                        |
| Cara Kerja   | Explains how to start and complete a green-action journey                                  |
| Edukasi      | Opens education topics, articles, videos, infographics, and newsletter signup              |
| Komunitas    | Presents public community activity and ways to participate                                 |
| Tentang Kami | Describes HijauIN's purpose, team, values, and platform direction                          |

The header also contains:

- **Masuk:** Opens the login page.
- **Daftar Gratis:** Opens account registration.
- **Mobile menu:** The hamburger icon opens the same navigation links on narrow screens.

> **Implementation note:** Some public links show demo or fallback content, and some support article cards are presentation components rather than complete database-backed article pages.

## 2.2 Landing-page callouts

| Component         | Location          | Use                                                                  |
| ----------------- | ----------------- | -------------------------------------------------------------------- |
| Hero CTA          | Top of Beranda    | Register or view the demo                                            |
| Impact counters   | Under the hero    | Display activity, CO₂, planting, user, and community totals          |
| How It Works      | Middle of Beranda | Follow the five-step action journey                                  |
| Featured Features | Middle of Beranda | Review activity, Eco Score, AI, challenges, community, and reporting |
| Community preview | Lower half        | View community actions and testimonials                              |
| Final CTA         | Bottom of Beranda | Register or learn the workflow                                       |

---

# 3. Getting Started

## 3.1 Create an account

1. Open https://hijauinpbl.vercel.app/register.php.
2. Enter a full name.
3. Enter an active email address.
4. Create a password with at least eight characters.
5. Confirm the password.
6. Select the terms and privacy checkbox.
7. Select **Daftar Sekarang**.

Alternative:

- Select **Google** to use Google OAuth.
- If an account already exists, select **Masuk**.

Registration is complete when the platform creates the user profile and redirects the user into the application.

## 3.2 Log in

1. Open https://hijauinpbl.vercel.app/login.php.
2. Enter the registered email.
3. Enter the password.
4. Select **Masuk**.
5. Alternatively, select **Google** for Google sign-in.

Use **Lupa kata sandi?** if password access is lost.

## 3.3 Reset a password

1. Open **Lupa kata sandi?** from the login page.
2. Enter the registered email.
3. Submit the request to receive a six-digit OTP.
4. Enter the OTP.
5. Enter a new password of at least eight characters.
6. Confirm the new password.
7. Select **Ubah Kata Sandi**.

Use **Kirim ulang kode OTP** if the code is missing or expired.

## 3.4 First dashboard flow

After login:

1. Open **Dashboard** for today's statistics and recent activity.
2. Open **Aktivitas** to record a green action.
3. Open **AI Assistant** for advice or waste scanning.
4. Open **Challenge** to join a multi-day program.
5. Open **Komunitas** to join or create a group.
6. Open **Profil** to complete identity and impact information.

The left sidebar changes for super administrators. Regular users see the six standard menu items:

- Dashboard
- Aktivitas
- AI Assistant
- Challenge
- Komunitas
- Profil

---

# 4. User Dashboard

Purpose: Give users a daily overview of actions, progress, missions, challenges, and recent activity.

## Dashboard components

| Component                   | What it shows                                                          |
| --------------------------- | ---------------------------------------------------------------------- |
| Greeting and profile header | Name, level, and welcome message                                       |
| Today's action summary      | Number of actions, points, and estimated CO₂, water, and energy impact |
| Daily progress              | Progress toward the example five-action daily target                   |
| Seven-day Eco chart         | Eco points earned during the last seven days                           |
| Seven-day CO₂ chart         | Estimated CO₂ impact during the last seven days                        |
| Recent activities           | The latest recorded actions                                            |
| Today's missions            | Example green missions and completion status                           |
| Active challenge            | One active challenge, progress, target, and reward                     |
| Sidebar profile             | Avatar, level title, XP, and next-level progress                       |
| Notifications               | Header bell menu with unread status                                    |

## How to use the dashboard

1. Sign in and open **Dashboard**.
2. Review the current Eco Score and XP.
3. Check today's action count.
4. Open an action from the recent list to view its details.
5. Select **Aktivitas** to add or review actions.
6. Select **Challenge** to check active programs.
7. Open the bell icon to read notifications.

> **Data behavior:** Dashboard impact estimates are calculated from stored action data and, in this codebase, include back-end estimates for each category. The dashboard refreshes Eco Score and challenge progress when it loads.

---

# 5. Eco Activity Tracking

Purpose: Convert real daily behavior into measurable records and gamification rewards.

## 5.1 Open the activity recorder

1. Open **Aktivitas** from the sidebar.
2. Review the category summary, weekly insight, and history.
3. Select **Catat Aktivitas Baru** or the equivalent create button.

## 5.2 Select a category

Choose one category:

| Category     | Example title          | Default XP              |
| ------------ | ---------------------- | ----------------------- |
| Kebiasaan    | Membawa Tumbler        | Category-defined points |
| Penghematan  | Hemat Air 20 Liter     | Category-defined points |
| Transportasi | Naik Transportasi Umum | Category-defined points |
| Lingkungan   | Menanam Pohon          | Category-defined points |

The category selection updates the title, description, XP, Eco Score reward, and estimated impact.

## 5.3 Complete the activity form

Enter:

- **Judul Aktivitas:** Required.
- **Ceritakan Aktivitasmu:** Required description.
- **Upload Bukti Aktivitas:** Optional JPG or PNG image, maximum 2 MB.
- **Tanggal Aktivitas:** Required; defaults to today.
- **Waktu Aktivitas:** Required; defaults to the current time.
- **Lokasi:** Optional text, such as a city or site name.

Select **Simpan Aktivitas**. Select **Batal** to close without saving.

## 5.4 Activity history

The activity page groups entries by date and provides:

- Category badge
- Date and time
- Title and description
- XP
- Optional location
- Optional proof photo
- Estimated CO₂, water, or energy impact
- Verification status
- Activity detail modal
- Category filtering

Open an activity card to view its full detail modal.

## 5.5 Category filter

1. Open the category filter.
2. Select **Semua Kategori** or one named category.
3. The page hides entries outside the selected category.

## 5.6 Impact estimates

HijauIN displays estimated impact for activities. These values help users compare behavior; they are not direct scientific measurements or guaranteed real-world offsets.

---

# 6. Eco Score, XP, Levels, and Streaks

## 6.1 Eco Score

Eco Score reflects a user's accumulated positive environmental activity. Verified activities add the category point value to Eco Score and XP.

## 6.2 XP and levels

XP is used to determine the current level. The sidebar and profile show:

- Current level
- Level title
- XP progress
- XP required for the next level
- `MAX` status after the highest level

## 6.3 Streaks

The profile and dashboard show consecutive activity data such as daily streaks and challenge streaks. A streak requires continued qualifying activity.

## 6.4 Leaderboard relationship

Eco Score and XP help determine leaderboard rank. Rank is calculated by Eco Score first, XP second, and name alphabetically as a tie-breaker.

---

# 7. Challenges and Rewards

Purpose: Provide a structured routine through a multi-day environmental challenge.

## 7.1 Challenge tabs

The Challenge page uses these tabs:

- **Challenge Aktif**
- **Semua Challenge**
- **Challenge Selesai**
- **Badge Saya**
- **Ringkasan Mingguan**

## 7.2 Join a challenge

1. Open **Challenge**.
2. Open **Semua Challenge**.
3. Review the duration, reward points, reward badge, tag, and description.
4. Select **Ikuti Challenge** or the available join button.
5. Open **Challenge Aktif** to track progress.

## 7.3 Complete a challenge

1. Perform eco actions that match the challenge.
2. Record the actions under **Aktivitas**.
3. Confirm that challenge progress updates.
4. Reach the target to change the challenge status to completed.
5. Open **Challenge Selesai** to review the completion record.

## 7.4 Challenge workflow

1. **Pilih Challenge**
2. **Lakukan Aksi**
3. **Dapatkan Poin**
4. **Raih Reward**

Badges remain visible in the profile and challenge badge area after they are earned.

---

# 8. AI Green Coach

Purpose: Answer environmental questions, identify waste types, and return practical recommendations.

## 8.1 Eco AI chat

1. Open **AI Assistant**.
2. Read the greeting or select a suggested prompt.
3. Enter a question in **Ketik pesan kamu...**
4. Select the send button.
5. Review the AI response in the chat panel.

Eco AI retains the latest conversation context for the signed-in user. Chat history is stored in the platform database.

Suggested prompts include:

- Cara mengurangi sampah plastik
- Tips hemat energi di rumah
- Manfaat naik sepeda
- Request for additional green-lifestyle recommendations

## 8.2 Waste scanning

1. Open the **Scan Sampah** widget.
2. Select or upload a clear photograph.
3. Submit the photo.
4. Read the identified waste type and management suggestion.

The system asks Gemini to classify the image as organic, inorganic, plastic, paper, metal, electronic, or another relevant category, then return handling guidance.

## 8.3 AI feature cards

The AI page presents:

- Scan Sampah
- Analisis Aktivitas
- Tanya Green Coach
- Insight Mingguan
- Rekomendasi

## 8.4 AI troubleshooting

Use a clear, bright, focused image. If the service is unavailable, check:

- Internet connectivity
- Gemini API configuration
- Selected model configuration
- User session validity
- Browser network errors

The platform may return a generic explanation if the image or AI service is not usable.

---

# 9. Educational Library

Purpose: Help users learn environmental practices and turn knowledge into action.

## 9.1 Landing-page education

Open **Edukasi** to access:

- Environmental article search
- Popular topics
- Recommended articles
- Education categories
- Selected education videos
- Popular infographics
- Newsletter signup

Education categories include:

- Sampah & Daur Ulang
- Hemat Energi
- Hemat Air
- Gaya Hidup Hijau
- Konservasi Alam
- Kesehatan Lingkungan

## 9.2 Search articles

1. Open **Edukasi**.
2. Enter a keyword in the article search field.
3. Submit the search.
4. Open an article card to read its detail page.

Search matches article title, description, and category.

## 9.3 Subscribe to the newsletter

1. Locate the newsletter form.
2. Enter a valid email address.
3. Submit.
4. Read the success or validation message.

## 9.4 Article detail

An article detail can contain:

- Thumbnail
- Title
- Author
- Reading time
- Publication date
- Category
- Main content
- Related or recommended material

---

# 10. Community Features

Purpose: Enable collaboration around environmental interests and activities.

## 10.1 Community page tabs

Open **Komunitas** to use:

| Tab               | Purpose                                          |
| ----------------- | ------------------------------------------------ |
| Beranda           | Popular communities, latest posts, and discovery |
| Komunitas Saya    | Communities joined and communities owned         |
| Temukan Komunitas | Search and filter available communities          |

## 10.2 Join or open a community

1. Locate a community card.
2. Select **Bergabung** to join.
3. Select **Lihat Komunitas** to open an existing membership.
4. On a community detail page, select **+ Gabung ✓** if the user is not yet a member.

## 10.3 Create a community

1. Select **Buat Komunitas**.
2. Enter the community name.
3. Add a description and optional caption.
4. Enter the city.
5. Choose category tags.
6. Add a cover or image value if supported.
7. Save or publish the community.

The creator becomes the community owner and receives owner controls.

## 10.4 Community detail tabs

The detail page provides:

- **Postingan**
- **Tentang**
- **Event**
- **Anggota**
- **Leaderboard**
- **Pengaturan**, only for the community owner

## 10.5 Create a post

1. Join the community.
2. Open **Postingan**.
3. Enter text in **Apa aksi hijaumu hari ini?**
4. Add an optional image URL.
5. Select **Posting**.

## 10.6 Like and comment

- Select the heart button to like or unlike a post.
- Enter a reply in **Tulis balasan...** and select **Balas**.
- Open the post from comments or the detail view for the complete comment list.

## 10.7 Create or join an event

Community owners can create an event with:

- Event title
- Description
- Location
- Event date and time
- Optional image

Community members can join listed events and the system records the membership.

## 10.8 Invite or share

Use **Undang Teman** or **share** to send or copy a community link. The available methods depend on browser support.

> **Current interface note:** The community post filter is marked as coming soon. Share functionality may vary by browser and page implementation.

---

# 11. Leaderboard

Purpose: Compare environmental progress across registered users.

## 11.1 Leaderboard content

The leaderboard shows:

- Current rank
- Top three podium cards
- User avatar
- Level
- XP
- Eco Score
- Ten highest-ranked profiles

## 11.2 Read the ranking

1. Open **Leaderboard**.
2. Review **Peringkatmu**.
3. Review the top-three cards.
4. Scroll the table for position, user, level, XP, and Eco Score.

Ranking is based on Eco Score, XP, and name order.

---

# 12. User Profile

Purpose: Manage identity, visible status, and personal environmental progress.

## 12.1 Profile information

The profile contains:

- Avatar
- Full name
- Eco role or level title
- Joining date
- City
- Bio
- XP and level progress
- Completed challenge count
- Earned badges
- Recent activities

## 12.2 Edit the profile

1. Open **Profil**.
2. Select **Edit Profil** or the pencil button.
3. Update:
   - Full name
   - City
   - Bio
   - Avatar URL
4. Save the changes.

Full name is required.

## 12.3 Profile tabs

Use the profile summary area to review:

- Ringkasan
- Aktivitas
- Achievement or badge information

---

# 13. Notifications

Purpose: Inform users about challenge, activity, and platform updates.

## Use notifications

1. Open the bell icon in the dashboard header.
2. Review unread and read entries.
3. Select **Mark as read** or the available read action.
4. Confirm that the unread indicator is removed.

The notification system loads stored notification records for the signed-in user.

---

# 14. Help Center and Support Tickets

## 14.1 Pusat Bantuan

Open **Pusat Bantuan** for knowledge categories:

- Memulai di HijauIn
- Pencatatan Aksi & AI Coach
- Eco Points & Badges
- Komunitas & Event
- Bibit Pohon & CSR
- Teknis & Keamanan Akun

Use the category cards to browse article titles and guide summaries.

## 14.2 FAQ

Open **FAQ** for quick answers about:

- Free registration
- Account creation
- Password recovery
- Eco Point calculation
- Community joining
- Community creation
- Event participation
- Green rewards

## 14.3 Submit a support ticket

1. Open **Pusat Bantuan**, then select **Buat Tiket Bantuan**.
2. Enter **Nama Lengkap**.
3. Enter a valid **Alamat Email Aktif**.
4. Enter **Nomor WhatsApp / Telepon**.
5. Select a category:
   - Bantuan Teknis & Aplikasi
   - Pencatatan Aksi & Eco Point
   - Kolaborasi & Kemitraan Komunitas
   - Corporate CSR & Sponsorship
6. Enter a short **Subjek Pesan**.
7. Enter at least 20 characters in **Deskripsi Pesan / Kendala**.
8. Optionally upload PDF, PNG, or JPG evidence up to 5 MB.
9. Accept the privacy and community-policy checkbox.
10. Select **Kirim Tiket Bantuan**.

Include the activity date, location, account email, screenshot, or file name for faster troubleshooting.

## 14.4 Direct contact

The Contact page provides:

- WhatsApp
- Official email
- Operating hours
- Secretariat and hub address
- Google Maps link
- Support form

Hours shown by the live interface:

- Monday-Friday: 08:00-18:00 WIB
- Saturday: 09:00-15:00 WIB

---

# 15. Common Problems and Solutions

| Problem                                  | Check and resolve                                                                                                            |
| ---------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------- |
| Password not accepted                    | Verify the email, caps lock, and password length. Use password reset for a new password.                                     |
| Registration blocked                     | Complete all required fields, confirm matching passwords, and accept the terms checkbox.                                     |
| Google login fails                       | Retry OAuth and confirm the Google account is allowed to access the application.                                             |
| OTP not received                         | Check spam, confirm the email address, and request a new OTP.                                                                |
| Activity not saved                       | Confirm required category, title, description, date, and time fields are complete.                                           |
| Photo upload rejected                    | Use JPG or PNG, keep it under 2 MB for activity proof, or 5 MB for support tickets.                                          |
| Activity reward missing                  | Confirm the action was submitted successfully and refreshed from the server.                                                 |
| Dashboard data looks empty               | Complete at least one activity and refresh the page.                                                                         |
| Challenge progress unchanged             | Confirm the recorded activity matches the challenge conditions and reload the challenge page.                                |
| AI response is unavailable               | Confirm API configuration and internet connection, then retry with a shorter prompt.                                         |
| Waste scan cannot identify the item      | Use a clear, centered, bright photo and avoid excessive blur or glare.                                                       |
| Community join button fails              | Refresh, confirm login status, and retry.                                                                                    |
| Post cannot be created                   | Confirm community membership and required caption text.                                                                      |
| Event cannot be created                  | Confirm owner permission and required event title.                                                                           |
| Ticket is not submitted                  | Complete required fields, provide at least 20 description characters, accept consent, and verify attachment format and size. |
| Page returns a session or database error | Sign out, sign in again, and retry. Preserve the URL and error time before contacting support.                               |

## Escalation checklist

Before submitting a ticket:

1. Record the exact page and action.
2. Record the error message.
3. Capture the time and date.
4. Capture a screenshot.
5. Remove passwords and private codes from screenshots.
6. Attach only PDF, PNG, or JPG evidence.
7. Submit under the correct category.

---

# 16. Administrator Functions

Super administrators see a separate sidebar:

- Articles
- Categories
- Challenges
- Form Submissions

## 16.1 Manage article categories

1. Open **Categories**.
2. Enter the category name.
3. Enter the category icon.
4. Save the category.

## 16.2 Manage articles

1. Open **Articles**.
2. Enter title, slug, thumbnail, summary, content, author, reading time, and category.
3. Publish or save the article.

## 16.3 Manage challenges

Open **Challenges** to maintain challenge records and reward relationships.

## 16.4 Review form submissions

Open **Form Submissions** to review landing-page form submissions, including:

- Support tickets
- Newsletter registrations
- Other stored landing-page submissions

## 16.5 Monitor leaderboard

Open **Leaderboard** to verify the user ranking and Eco Score order.

---

# 17. Privacy and Account Safety

- Use a unique password with at least eight characters.
- Do not share OTP codes or password reset links.
- Do not publish private or sensitive contact details in public posts.
- Remove confidential information from activity or support screenshots.
- Accept support privacy consent only after reviewing the policy.
- Support attachments are limited to PDF, PNG, or JPG and 5 MB.
- Activity proof photos are limited to JPG or PNG and 2 MB.
- Keep API keys and database credentials out of source control.

---

# 18. Quick Reference

## Fastest path to impact

1. Register or sign in.
2. Open **Dashboard**.
3. Open **Aktivitas**.
4. Select **Catat Aktivitas Baru**.
5. Choose a category.
6. Add a title and description.
7. Enter date, time, and location.
8. Add proof if available.
9. Save the activity.
10. Open **Challenge** and join a matching challenge.
11. Open **Komunitas** and find a local or topic-based group.
12. Use **AI Assistant** for advice or waste identification.
13. Review progress in **Profil** and **Leaderboard**.

## Primary routes

| Task           | Page                                  |
| -------------- | ------------------------------------- |
| Register       | `/register.php`                       |
| Login          | `/login.php`                          |
| Reset password | `/forgot_password.php`                |
| Dashboard      | `/dashboard`                          |
| Activities     | `/dashboard/aktivitas`                |
| AI Assistant   | `/dashboard/ai-assistant`             |
| Challenges     | `/dashboard/challenge`                |
| Community      | `/dashboard/komunitas`                |
| Profile        | `/dashboard/profil`                   |
| Leaderboard    | `/dashboard/leaderboard`              |
| Education      | `/landpage/edukasi/index.php`         |
| Help Center    | `/landpage/bantuan/pusat-bantuan.php` |
| FAQ            | `/landpage/bantuan/faq.php`           |
| Support Ticket | `/landpage/bantuan/hubungi-kami.php`  |

---

## Start Your First Eco-Action

Your first action does not need to be large. Bring a tumbler, switch off an unused lamp, use public transport, sort one bag of waste, or save water. Record it in HijauIN, join a challenge, and share the process with a community.

**Join the HijauIN movement. Start your first eco-action on the live platform. Contribute to the community and build one measurable habit at a time.**

<div align="center">

### [Open HijauIN](https://hijauinpbl.vercel.app/landpage/)

### [Create a Free Account](https://hijauinpbl.vercel.app/register.php)

</div>

---

<div align="center">

**HijauIN**  
**Satu Langkah Hijau Setiap Hari**

*© 2026 HijauIN. User Manual documentation.*

</div>
