# HijauIN Administrator Manual

**Audience:** HijauIN super administrators
**Platform:** [HijauIN](https://hijauinpbl.vercel.app/landpage/)

This manual explains the administrator tools currently available in HijauIN. For regular user features, see [USER_MANUAL.md](./USER_MANUAL.md).

## 1. Administrator access

The administration pages are available only to signed-in accounts marked as **super administrators**. Sign in with the authorized account, then use the administration links in the dashboard sidebar:

| Tool | Route | Purpose |
| --- | --- | --- |
| Articles | `/dashboard/articles` | Create and review educational articles |
| Categories | `/dashboard/articles/categories` | Add article categories |
| Challenges | `/dashboard/challenges` | Create and review user challenges |
| Form Submissions | `/dashboard/submissions` | Review landing-page form entries |

If an authorized administrator is redirected to the regular dashboard, sign out and back in. If the issue continues, ask the platform operator to verify that the account has the super-administrator role. Do not share administrator credentials or session cookies.

## 2. Managing article categories

Create categories before publishing articles so they are available in the article form.

1. Open **Categories** from the dashboard sidebar.
2. Enter a **Nama Kategori**.
3. Enter an **Ikon Kategori**. This may be an emoji or icon label.
4. Select **Tambah Kategori**.
5. Confirm the success message and check the category list.

The category list shows existing category names and icons. The current page supports adding categories; it does not provide category editing or deletion.

## 3. Creating an article

1. Open **Articles**.
2. Complete the article form:
   - **Judul Artikel:** the article title. HijauIN generates the URL slug from this title.
   - **Penulis:** the displayed author name; defaults to the signed-in administrator's name.
   - **Kategori:** choose an existing article category.
   - **Waktu Baca (menit):** estimated reading time, at least one minute.
   - **Thumbnail Artikel:** optional image. Supported formats are JPG, PNG, WEBP, and GIF; maximum size is 2 MB.
   - **Ringkasan:** a short introduction shown with the article.
   - **Konten:** the complete article text.
3. Select **Simpan Artikel**.
4. Read the result message. On success, verify the entry under **Artikel Terupload**.

The title, author, category, summary, and content are required. The generated slug must be unique; if HijauIN reports that it is already in use, choose a different title and submit again. The current article page supports creating and listing articles; it does not provide editing, unpublishing, or deletion controls.

Before publishing, check spelling, links, claims, image rights, and that the selected category is appropriate. The article page does not show a separate draft or approval workflow.

## 4. Creating a challenge

1. Open **Challenges**.
2. Complete **Buat Challenge Baru**:
   - **Judul Challenge:** required.
   - **Deskripsi:** required; explain the actions participants should take.
   - **Gambar Challenge:** optional image, maximum 2 MB. Supported formats are JPG, PNG, WEBP, and GIF.
   - **Kategori:** select Kebiasaan, Penghematan, Transportasi, or Lingkungan.
   - **Durasi (hari):** required, at least 1 day.
   - **Reward Point:** required, zero or greater.
   - **Reward Badge:** optional; choose an existing badge or leave **Tanpa badge** selected.
3. Select **Simpan Challenge**.
4. Confirm the success message, then find the challenge under **Challenge Terdaftar**.

New challenges are made available to users after creation. Review the title, action requirements, duration, and rewards before saving. The current page supports creating and listing challenges; it does not provide editing, pausing, or deletion controls.

## 5. Reviewing form submissions

1. Open **Form Submissions**.
2. Optionally filter by **Tipe form**:
   - Tiket bantuan
   - Permohonan kemitraan
   - Newsletter edukasi
   - Newsletter komunitas
3. Optionally filter by **Status**: new, reviewing, resolved, or closed.
4. Select **Filter**. Select **Reset** to clear the filters.
5. Review each entry's reference, submission date, status, and submitted fields.
6. If an attachment link is shown, open it only when needed and handle its contents as private information.

The page displays up to the 100 most recent matching submissions. Status is a filter only: the current page does not let administrators change a submission's status, reply to it, or delete it. Follow up through the appropriate support or partnership process outside this page, and record any resolution according to your team's procedures.

### Handling submitted information

Submissions may contain names, email addresses, phone numbers, message contents, or uploaded files. Access them only for their intended support or operational purpose. Do not copy personal details into public posts, screenshots, or unsecured documents.

## 6. Troubleshooting

| Issue | What to check |
| --- | --- |
| Administration link is missing | Confirm that you are signed in with an account authorized as a super administrator. Sign out and sign back in to refresh the account session. |
| A page redirects to the dashboard | Ask the platform operator to verify the account's super-administrator role. |
| Article save reports a duplicate slug | Change the title so its generated slug is unique, then submit again. |
| Category or badge is missing from a form | Confirm it exists in the relevant list. Article categories are added in **Categories**; challenge badges must already exist in the platform. |
| Image upload fails | Use JPG, PNG, WEBP, or GIF and keep the file at or below 2 MB. If it still fails, contact the platform operator to check storage configuration. |
| Submissions cannot be loaded | Retry later. If the page reports that `landing_form_submissions` is unavailable, contact the platform operator; the page depends on that database table and its access configuration. |
| A submission is not visible | Clear the type and status filters, then check whether it falls within the 100 most recent matching records. |

When escalating a problem, include the page route, approximate time, exact error message, and steps to reproduce it. Remove passwords, OTP codes, and personal submission data from screenshots.

## 7. Current administration scope

The current dashboard provides content creation and submission review, not general platform administration. It does not expose user or role management, article or category editing/deletion, challenge editing/deletion, or submission status updates. Contact the platform operator for tasks outside the listed controls; do not make direct database changes unless you are explicitly responsible for maintaining the platform and have an approved procedure.

---

**HijauIN**
*Administrator documentation*
