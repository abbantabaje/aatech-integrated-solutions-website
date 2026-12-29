# Administrator manual

AATech Integrated Solutions Ltd — admin dashboard

Sign in at `https://your-domain/admin/login` with the administrator account you
created during installation.

The left sidebar groups everything by purpose: **Portfolio**, **Website**,
**Customers** and **System**.

---

## Dashboard

The home screen shows, at a glance:

- Total projects, published projects and draft projects
- Total enquiries and new enquiries
- Quotation requests, services and blog articles
- **Latest uploads** (your most recent projects)
- **Recent enquiries**
- **Recent activity** (an audit trail of who changed what)

---

## 1. Projects (Portfolio)

**Portfolio → Projects**

- **Add Project** opens the project form.
- Tabs at the top filter by All / Published / Drafts.

### Adding or editing a project

| Field | Notes |
| --- | --- |
| Project title | Required. The URL slug is generated automatically (you can override it). |
| Short description | One line shown in listings. |
| Full description | Basic HTML allowed (headings, lists, links, paragraphs). |
| Technologies used | Comma-separated, e.g. `PHP, MySQL, Bootstrap`. |
| Images | Upload **multiple** images at once. They appear in the project gallery. |
| Video | Upload a video file **or** paste an embed URL (e.g. a YouTube embed link). |
| Category | One of your project categories. |
| Client name / industry | Leave blank if not applicable. |
| Client authorised | Tick **only** when the client has agreed to public display. |
| Location | Optional (shown when appropriate). |
| Completion date | Date the project was finished. |
| Live project URL | Link to a working demo/site. |
| GitHub repository URL | Link to the source repository. |
| Status | Draft (hidden) or Published (live). |
| Featured | Show on the homepage "Featured projects". |
| Mark as demonstration | Use for sample/placeholder work only. |

### Row actions

- **Pencil** — edit.
- **Eye / Eye-slash** — publish or unpublish.
- **Star** — toggle "featured".
- **Trash** — delete (removes the project and its media). Administrators only.

> **Important:** only publish real, completed work. Use *Mark as demonstration*
> for samples so visitors are never misled.

---

## 2. Services

**Portfolio → Services**

- Add/edit each of your services (Software Development, Networking, CCTV, Solar,
  IT Support, Drone Technology, AI & Emerging Technology, or any others).
- **Feature list** — enter each bullet on its own line.
- **Icon** — an optional Bootstrap Icons class such as `bi-hdd-network`.
- **Display order** — use the ↑ / ↓ arrows in the list; the order saves automatically.
- **Publish/Unpublish** with the eye button; delete with the trash button.

---

## 3. Categories

**Portfolio → Categories**

- Separate lists for **project** and **blog** categories.
- Add, rename, re-order and delete. Deleting a category leaves its projects
  uncategorised (it does not delete the projects).

---

## 4. Website content

### Homepage — *Website → Homepage*
Edit the hero eyebrow/title/subtitle and hero image, the company introduction,
the homepage statistics, and the **Why choose AATech** and **Our working
process** lists (click *Add item* / *Add step* to add rows).

> Only publish statistics you can verify.

### Company Info — *Website → Company Info*
Company name, tagline, CAC number, company type, registration date, status,
country/state, address, director, mission, vision, default meta description, and
the site **logo**, **about image** and **favicon**.

### Contact Info — *Website → Contact Info*
Official email, phone, WhatsApp number, working hours, address and an optional
map embed. These appear in the header, footer and contact page, and are used
when replying to enquiries.

### Social Links — *Website → Social Links*
Facebook, X/Twitter, LinkedIn, Instagram and GitHub URLs. Leave a field empty to
hide that icon.

### Legal Pages — *Website → Legal Pages*
Edit the **Privacy Policy** and **Terms & Conditions** text.

---

## 5. Blog & News — *Website → Blog & News*

Write articles with title, slug, excerpt, content (basic HTML), category,
featured image, publish date and status. Publish/unpublish or delete from the
list. Demo articles are labelled.

---

## 6. Testimonials — *Website → Testimonials*

Add a testimonial with the client's name, position, company, quote, rating,
optional photo and display order. Toggle visibility with the eye icon.

> Only publish testimonials you have genuinely received and are authorised to
> display.

---

## 7. Enquiries — *Customers → Enquiries*

Two kinds are collected automatically:

- **Contact** messages from the Contact page.
- **Quotation requests** from the Request a Quotation page.

The list shows the sender, subject, type, status and date. Use the filters
(All / Contact / Quotations and New / In progress / Replied / Closed).

Open an enquiry to:

- Read the full message and the customer's details.
- **Update status** (New → In progress → Replied → Closed).
- **Reply by email** — the message is sent to the customer using your configured
  company email and saved against the enquiry.
- **Delete** it (administrators only).

A red badge next to *Enquiries* in the sidebar shows how many are still **new**.

---

## 8. Administrators (System) — *System → Administrators*

Visible to `admin` accounts only.

- **Add Administrator** — set name, email, role and password.
- **Roles:**
  - `Editor` — manage content, projects, services, blog and enquiries.
  - `Admin` — full access including categories/users and destructive actions.
- Activate/deactivate with the pause/play button; edit to change details or reset
  a password.

Safety rules built in: you cannot delete your own account, cannot remove the
last administrator, and cannot disable yourself.

---

## 9. Your profile — top-right menu → *My Profile*

Update your own name, email and password.

---

## Security tips

- Use a long, unique password and never share it.
- Always access the dashboard over **HTTPS**.
- Give staff `Editor` accounts rather than sharing the main `admin` login.
- Delete `public/install.php` from the server after installation.
- Sign out when finished (top-right menu → **Sign out**).
