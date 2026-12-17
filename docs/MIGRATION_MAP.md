# ArenaHub — Base44 → Laravel Migration Map

Source of truth: `arena_hub/` (READ-ONLY) + live https://arena-tactful-hub-play.base44.app/
Target: Laravel `project-semester-3-arena-hub`.

## 0. Stack audit

### Base44 (`arena_hub/`)
- TanStack Start (React 19, JSX only), file-based routes in `src/routes/`.
- Tailwind CSS 3.4 (`tailwind.config.js`), `tailwindcss-animate`.
- shadcn/ui kit = Radix primitives (`src/components/auth/ui/*`), `class-variance-authority`, `tailwind-merge`, `clsx`.
- Icons: `lucide-react`.
- Animation: `framer-motion` (installed) + CSS keyframes `fade-up`/`fade-in`.
- Toast: `sonner` (`Toaster` in `__root.jsx`).
- Data: `@base44/sdk` browser client (`src/api/base44Client.js`), demo session in `src/lib/session.jsx`.
- Fonts: Sora (400–700) heading, Inter (400–600) body, IBM Plex Mono (400–600) label/number.
- Entities: `base44/entities/{Tournament,Participant,Transaction,Notification,EscrowWallet,User}.jsonc`.

> Note: `src/index.css` and `src/router.jsx` are empty in this export. Design tokens are read from `tailwind.config.js` and inline classes; global `.eyebrow` / `.money` helpers are reconstructed to match rendered live site.

### Laravel (current)
- Blade views (`resources/views/`), **no Livewire/Inertia/Vite**; Tailwind loaded from CDN in `layouts/app.blade.php`.
- No `package.json`, no `resources/css`, no `tailwind.config.js` (CDN inline config).
- Auth: manual session (`session('user')`) + `auth()->user()`; middleware `role`.
- Controllers: `PageController` (public pages + admin/peserta), `OrganizerController`.
- Models: `User`, `Tournament`, `Team`, `Registration`, `TournamentMatch`, `EscrowTransaction`, `AppNotification`.
- Migrations: 12 additive migrations, no fresh/wipe.

### Routes (`php artisan route:list`)
```
GET  /                              home                    PageController@home
GET  /daftar-turnamen               daftar-turnamen         PageController@daftarTurnamen
GET  /cari-turnamen                 cari-turnamen           PageController@cariTurnamen
GET  /turnamen/{id}                 detail-turnamen         PageController@detailTurnamen
GET  /turnamen/{id}/daftar          pendaftaran             PageController@pendaftaran
POST /turnamen/{id}/daftar          pendaftaran.store       PageController@simpanPendaftaran
GET  /turnamen/{id}/bayar           pembayaran              PageController@pembayaran
POST /turnamen/{id}/bayar           pembayaran.proses       PageController@prosesPembayaran
GET  /turnamen-saya                 turnamen-saya           PageController@turnamenSaya
GET  /jadwal                        jadwal                  PageController@jadwal
GET  /tentang                       tentang                 PageController@tentang
GET  /paket-penyelenggara           paket-penyelenggara     PageController@paketPenyelenggara
GET  /paket-penyelenggara/pilih/{paket}                     PageController@pilihPaket
GET  /profil                        profil                  PageController@profil
GET/POST /signin                    signin                   PageController@signIn
GET/POST /signup                    signup                   PageController@signUp
POST /logout                        logout                   PageController@logout
GET  /dashboard/admin               admin.dashboard          PageController@dashboardAdmin
POST /dashboard/admin/turnamen/{id}/verifikasi               PageController@verifikasiTurnamen
POST /dashboard/admin/pencairan/{id}/cairkan                 PageController@cairkanPencairan
GET  /dashboard/peserta             peserta.dashboard        PageController@dashboardPeserta
GET  /organizer/dashboard           organizer.dashboard      OrganizerController@dashboard
GET  /organizer/turnamen-saya       organizer.turnamen-saya  OrganizerController@turnamenSaya
GET  /organizer/turnamen/{id}/bracket                        OrganizerController@bracket
POST /organizer/turnamen/{id}/bracket                        OrganizerController@generateBracket
POST /organizer/turnamen/{id}/mulai                          OrganizerController@mulaiTurnamen
POST /organizer/match/{match}/room                           OrganizerController@simpanRoom
POST /organizer/match/{match}/winner                         OrganizerController@laporPemenang
GET  /organizer/buat-turnamen       organizer.buat-turnamen  OrganizerController@buatTurnamenForm
POST /organizer/buat-turnamen       organizer.simpan-turnamen OrganizerController@simpanTurnamen
POST /organizer/status-pembayaran   organizer.status-pembayaran OrganizerController@statusPembayaran
GET  /api/tournaments, /api/tournaments/{id}
```

---

## 1. Design tokens

Exact from `arena_hub/tailwind.config.js`:

| Token | Hex | Usage |
|---|---|---|
| `arena-cream` | `#F7F3EE` | page background, navbar/footer bg (85% opacity + blur) |
| `arena-sand` | `#EFE8E0` | skeleton, secondary pill bg, progress track |
| `arena-line` | `#E7E0D8` | borders, dividers |
| `arena-ink` | `#2C2622` | headings, dark buttons/cards, logo box |
| `arena-mute` | `#7A7068` | body/muted text, mono labels |
| `arena-terra` | `#C4453C` | primary accent, primary button, active dot |
| `arena-sage` | `#6B8F71` | success/green dot, escrow/secure accents |
| `arena-amber` | `#C99A3C` | pending verification, warning |

Derived (from `lib/format.js`):
- Status chips: `menunggu_verifikasi` amber/`#8A6614`, `mencari_peserta` sage/`#42664A`, `berjalan` terra/`#9C322B`, `selesai` ink.
- Game accents: ML `#C4453C`, VAL `#6B8F71`, EFB `#C99A3C`.
- Hover primary: `#AF3A32`; primary shadow `0 16px 30px -16px rgba(196,69,60,.7)`.
- Hero poster shadow: `0 50px 90px -45px rgba(44,38,34,.65)`; small card `0 24px 50px -30px rgba(44,38,34,.5)`.
- Radii: `rounded-lg` buttons/inputs, `rounded-xl` cards, `rounded-full` pills/badges, `rounded-[11px]` logo.
- Fonts: `font-heading`/Sora, `font-body`/Inter, `font-mono`/IBM Plex Mono.
- Type scale: H1 `2.6rem → 3.6rem` (semibold, leading 1.03, tracking -0.035em); section H2 `1.75rem → 2.1rem`; body `13–14.5px`; mono label `9.5–10px`, uppercase, tracking `.14–.2em`.
- Container: `max-w-6xl` (1152px), padding `px-5 md:px-8`. Detail/bracket can use `max-w-[1240px]`.
- Breakpoints: default Tailwind (`sm 640`, `md 768`, `lg 1024`). Hero grid `md:grid-cols-[1.05fr_0.95fr]`; right posters hidden below `md`.
- Animations: `fade-up` 14px/opacity, `fade-in`, poster `group-hover:scale-[1.05]` 700ms, card `hover:-translate-y-0.5`, logo `group-hover:-rotate-6`.

Reconstructed global helpers:
```css
.eyebrow { font-mono; font-size:10px; text-transform:uppercase; letter-spacing:.18em; color:#7A7068; }
.money   { font-family:'IBM Plex Mono'; letter-spacing:-.01em; }
```

---

## 2. Pages / routes

| Base44 route (React) | Laravel route | Laravel view | Status |
|---|---|---|---|
| `_site/home` → `/` | `/` `home` | `pages.home` | convert |
| `_site/daftar-turnamen` | `/daftar-turnamen` | `pages.tournaments.index` | convert |
| `_site/tournament/$id` | `/turnamen/{id}` | `pages.detail-turnamen` | convert |
| `_site/tentang` | `/tentang` | `pages.tentang` | convert |
| `_site/paket-penyelenggara` | `/paket-penyelenggara` | `pages.paket-penyelenggara` | convert |
| `_site/peserta/dashboard` | `/dashboard/peserta` | `participant/dashboard/index` | convert |
| `_site/organizer/dashboard` | `/organizer/dashboard` | `organizer/dashboard/index` | convert |
| `_site/organizer/buat-turnamen` | `/organizer/buat-turnamen` | `organizer/tournaments/create` | convert |
| `_site/organizer/status-pembayaran` | `/organizer/status-pembayaran` (POST only) | `organizer/tournaments/payment-status` | keep + restyle |
| `_site/organizer/bracket/$id` | `/organizer/turnamen/{id}/bracket` | `organizer/brackets/show` | keep + restyle |
| `_site/admin/dashboard` | `/dashboard/admin` | `superadmin/dashboard/index` | convert |
| `/login` | `/signin` | `pages.signin` | restyle |
| `/register` | `/signup` | `pages.signup` | restyle |
| `/forgot-password`, `/reset-password`, `/mfa` | — | — | out of scope (no Laravel backend) |
| (Laravel extra) `/cari-turnamen`, `/jadwal`, `/turnamen-saya`, `/profil`, `/turnamen/{id}/daftar`, `/turnamen/{id}/bayar` | — | existing | keep, restyle inherited tokens |

---

## 3. Components inventory

| Base44 (`components/arenahub/*`) | Laravel Blade | Notes |
|---|---|---|
| `Navbar.jsx` | `components/navbar.blade.php` | cream/blur header, 4 menu incl. **Turnamen**, bell, guest black "Masuk", logged profile (avatar, name, role, chevron), mobile sheet |
| `Footer.jsx` | `components/footer.blade.php` | 3-col, eyebrow labels, bottom bar |
| `NotificationBell.jsx` | inside navbar partial | audience-filtered, unread count, dropdown |
| `PosterCard.jsx` | `components/poster-card.blade.php` | 3:4 poster, package pill, gradient, pool, hover zoom |
| `GridCard.jsx` | `components/grid-card.blade.php` | horizontal 2-col row card, game mark, status badge |
| `StatusBadge.jsx` | `components/status-badge.blade.php` | mono pill + dot |
| `DashboardNav.jsx` | `components/dashboard-nav.blade.php` | 4 quick links |
| `bracket/BracketBoard.jsx`, `MatchBox.jsx` | existing organizer bracket view | keep logic |
| `PrizeCalculator.jsx` | inside buat-turnamen view | JS money split editing |
| shadcn Dialog | Alpine.js modal / native details | daftar, verify, delete |
| sonner toast | Laravel flash message banner | `session('success'/'error')` |
| skeleton | Tailwind `animate-pulse bg-arena-sand` | loading/empty states |
| `ui/image` | `<img>` + `onerror` fallback | poster images |

Icon strategy: inline Lucide SVG paths (same geometry: `bell`, `chevron-down`, `menu`, `x`, `arrow-right`, `arrow-up-right`, `shield-check`, `swords`, `trophy`, `check`, `plus`, `layout-dashboard`, `list-checks`, `log-out`, `loader-2`, `calendar-days`, `users`, `wallet`, `clock`, `play`, `shuffle`, `check-circle-2`, `heart-handshake`, `sparkles`, `map-pin`, `arrow-left`, `upload`).

---

## 4. User flows

### Guest
- `/` → navbar logo/menu; "Jelajahi Turnamen" smooth-scroll `#turnamen`; "Gelar Turnamen" → `/organizer/buat-turnamen` (login gate).
- Card click → `/turnamen/{id}` detail; detail CTA "Daftar & Bayar ke Escrow" → registration (requires login).
- "Masuk" (black) → `/signin`.
- `/daftar-turnamen` shows open tournaments; if guest, banner offers demo/login.

### Peserta
- Sign in → session user role `peserta`.
- Navbar bell → notifications audience `peserta`; profile → Dashboard Peserta + Daftar Turnamen + Keluar.
- `/daftar-turnamen` → open tournaments not full; "Daftar" opens team form (name, captain, contact/e-wallet) → creates registration + escrow transaction → toast + count increments.
- `/dashboard/peserta` → joined tournaments, team status, fee, e-wallet, "Lihat Bracket" when running/finished.
- Detail page → register form when `mencari_peserta` and not full.

### Penyelenggara
- `/organizer/dashboard` → metrics (pool, escrow, teams, commission), tournament list, "Buat Turnamen".
- `/organizer/buat-turnamen` 2 steps: detail (game/mode/slots/date/prize calculator/banner upload) → payment (QRIS/bank + payout account) → creates tournament `menunggu_verifikasi`, escrow wallet, platform transaction, admin notification → status page.
- `/organizer/turnamen/{id}/bracket` → auto bracket from participants, pick winners, set room ID/password, start tournament, champion triggers `selesai` + commission notification.

### Admin
- `/dashboard/admin` → verify pending tournaments (`menunggu_verifikasi` → `mencari_peserta`, platform transaction lunas, organizer notification), filter by status, escrow metrics, payout (`pencairan`) action.

---

## 5. Data mapping (Base44 entity → Laravel)

| Base44 entity.field | Laravel model/table.field | Status |
|---|---|---|
| Tournament.title | tournaments.title | ✅ |
| Tournament.game (`ML/VAL/EFB`) | tournaments.game (`mlbb/valorant/efootball`) | ⚠️ value mapping |
| Tournament.mode | tournaments.game_mode | ⚠️ name |
| Tournament.slots | tournaments.quota | ⚠️ name |
| Tournament.participants_count | derived `paid_registrations_count` | ✅ derived |
| Tournament.package (`reguler/promosi/premium`) | tournaments.package | ✅ |
| Tournament.status | tournaments.status | ✅ (`upcoming` legacy kept) |
| Tournament.pool_prize | tournaments.pool_prize | ✅ |
| Tournament.prize_1/2/mvp | — | ❌ missing (compute 50/30/20 or add) |
| Tournament.commission | — | ❌ missing (derive entry×slots−pool) |
| Tournament.entry_fee | tournaments.price | ⚠️ name |
| Tournament.platform_fee | tournaments.platform_fee | ✅ |
| Tournament.start_date | tournaments.start_date | ✅ |
| Tournament.poster_url | tournaments.custom_banner_reference (storage) | ⚠️ |
| Tournament.description | tournaments.description | ✅ |
| Tournament.brochure_description | tournaments.custom_banner_description | ⚠️ name |
| Tournament.design_reference_uri | tournaments.custom_banner_reference | ⚠️ |
| Tournament.is_spotlight | derived from package ≠ reguler | ✅ derive |
| Tournament.organizer_id/name/email | users via `organizer_id`? | ❌ missing on tournaments (registrations/verified_by exist) |
| Tournament.payment_method | tournaments.payment_method | ✅ |
| Tournament.payout_account_type/number | tournaments.payment_account (string) | ⚠️ combined |
| Tournament.room_id/password | tournament_matches.room_id/room_password | ⚠️ per match |
| Tournament.bracket | tournament_matches rows | ⚠️ model shape differs |
| Participant.tournament_id | registrations.tournament_id | ✅ |
| Participant.team_name | registrations.team_name / teams.name | ✅ |
| Participant.captain_name | registrations.captain_name / teams.captain_name | ✅ |
| Participant.contact | registrations.whatsapp | ⚠️ name |
| Participant.owner_email | registrations.user_id → users.email | ⚠️ |
| Participant.seed | teams.seed / matches | ⚠️ |
| Participant.status | registrations.status / teams.status | ⚠️ |
| Transaction.type (`biaya_platform/pendaftaran/pencairan_hadiah`) | escrow_transactions.type | ✅ concept |
| Transaction.amount/status/reference | amount/status/description | ⚠️ no reference column |
| Transaction.method/account_* | description/payment fields | ⚠️ |
| Notification.title/message/audience/recipient_email/tournament_id/read | app_notifications.user_id/title/message/read_at | ⚠️ audience/recipient/tournament missing |
| EscrowWallet.held/released/balance/status | escrow_transactions aggregate + tournament.pool_prize | ⚠️ no wallet table |
| User role (`admin/organizer/peserta`) | users.role + users.roles | ✅ |

**Additive migration candidates (Phase 4, not required for visual parity):**
- `tournaments`: `organizer_id`, `is_spotlight`, `prize_1`, `prize_2`, `prize_mvp`, `commission`, `payout_account_type`, `payout_account_number`, `brochure_description`, `design_reference_uri`.
- `app_notifications`: `audience`, `recipient_email`, `tournament_id`.
- `escrow_transactions`: `reference`, `method`, `account_type`, `account_number`.
- Optional `escrow_wallets` table mirroring `EscrowWallet`.

---

## 6. Logic mapping (Base44 SDK → Laravel)

| Base44 | Laravel |
|---|---|
| `entities.Tournament.filter(query)` | `Tournament::query()->where(...)->latest('created_at')->get()` in `PageController@daftarTurnamenData`/`formatTurnamen` |
| `entities.Tournament.get(id)` | `Tournament::find($id)` + `formatTurnamen` |
| `entities.Tournament.create(payload)` | `OrganizerController@simpanTurnamen` (creates tournament + escrow + notification) |
| `entities.Tournament.update(status)` | `PageController@verifikasiTurnamen`, `OrganizerController@mulaiTurnamen` |
| `entities.Participant.filter(owner_email)` | `Registration::where('user_id', auth()->id())` |
| `Participant.create` / `registerTeam` | `PageController@simpanPendaftaran` (+ `EscrowTransaction` type `pendaftaran`, status paid) |
| `Transaction.create` | `EscrowTransaction::create` |
| `Notification.create` | `AppNotification::create(['user_id' => ...])` (audience mapping per role) |
| `Notification.filter(audience)` | `AppNotification::where('user_id', auth()->id())` filtered by role in `navbar` |
| `updateMany` status | Eloquent `where(...)->update(...)` |
| `base44.auth.me` | `auth()->user()` / `session('user')` |
| `UploadPrivateFile` | Laravel `Storage::disk('local')->putFile(...)` in organizer create |
| `signInDemo(persona)` | seeded users (`peserta`, `organizer`, `super_admin`) + `/signin` |
| `startTournament` | `OrganizerController@mulaiTurnamen` (status `berjalan`) |
| `pickWinner` + bracket normalize | `OrganizerController@laporPemenang` + `generateBracket` (existing) |
| `verifyTournament` | `PageController@verifikasiTurnamen` |
| payout escrow | `PageController@cairkanPencairan` |

---

## 7. Current visual differences (Laravel vs Base44)

| Area | Current Laravel | Base44 target |
|---|---|---|
| Navbar bg | white (recent iteration) | `arena-cream/85` + `backdrop-blur-xl`, border `arena-line/80` |
| Navbar menu | 3 items ("Turnamen" removed) | **4 items incl. "Turnamen"** (→ `/home#turnamen`) |
| Guest CTA | red "Masuk" | **black `arena-ink` "Masuk"**, text cream |
| Logo | red square "A" | ink square, cream "A" stroke + terra middle bar, lowercase `arenahub` |
| Profile | shown as demo even guest | only when session; `BW`/name/role/chevron |
| Hero right | one dark escrow card / device PNG | **two tilted poster cards (ML/VAL) + small white escrow card overlap** |
| Hero badge | red dot, gray text | sage dot, mono 10px, `.18em`, ink/60 |
| Hero H1 | `text-5xl md:text-6xl font-bold` | `2.6rem/3.6rem` semibold, `leading-[1.03]`, tracking `-0.035em` |
| Hero buttons | `#C63030` + red outline | `arena-terra` + white/ink-outline; hover `#AF3A32` + shadow |
| Stats | 3 white cards | horizontal row separated by top border, mono numbers `19px` |
| Tournament cards | poster card grid 4-col + gradient fallback | PosterCard 248/286px horizontal scroll + GridCard 2-col list |
| Feature grid | separate cards + button | joined `gap-px` bordered grid, no button |
| CTA | dark card (close) | same, exact spacing/colors |
| Fonts | Plus Jakarta Sans heading | Sora heading, Inter body, IBM Plex Mono labels |
| Background | `#F9F6F0` | `#F7F3EE` |

---

## 8. Assumptions / questions

1. **Turnamen menu**: latest Base44 source includes "Turnamen"; re-added despite earlier removal request. Confirm.
2. **Guest vs profile**: Base44 renders profile only for a session (demo persona). Guest sees black "Masuk". Confirm target screenshot's "BW" is a logged-in peserta, not static.
3. **Hero images**: Base44 uses two remote poster images (`GAME_POSTERS.ML/VAL` on `media.base44.com`), not a device mockup PNG. Using those URLs with local fallback. Provide local assets if offline required.
4. **Vite**: Laravel has no `package.json`/Vite; Tailwind is CDN. `npm run build` not applicable unless we scaffold Vite (not done to avoid breaking).
5. **Data gaps**: organizer fields, prize split, is_spotlight, notification audience not all persisted. UI derives where possible; full parity needs additive migrations (Phase 4).
6. **Auth pages**: Base44 uses Base44 auth boilerplate (`/login`, `/register`, MFA). Laravel keeps manual `/signin` `/signup`; MFA/forgot/reset out of scope.
7. **Bracket model**: Base44 stores JSON bracket on Tournament; Laravel stores `tournament_matches`. Visual parity possible, data shape differs; no destructive migration.

---

## 9. Implementation progress (updated)

- Done: Phase 0 audit, Phase 1 map, Phase 2 tokens/layout/navbar/footer/components.
- Done public pages: home, daftar-turnamen, detail-turnamen, tentang, paket-penyelenggara.
- Done dashboards: peserta, organizer, admin (Base44 layout + existing Laravel data).
- Done: organizer status-pembayaran, signin.
- Partial: organizer buat-turnamen (logic works, older markup), bracket (logic works, older markup), signup, cari-turnamen, jadwal, profil, pendaftaran, pembayaran.
- Pending Phase 4 additive migrations: organizer_id, is_spotlight, prize split, notification audience, escrow wallet table.
- Tailwind via CDN; no Vite/npm build.

- Round 2: converted peserta/organizer/admin dashboards, organizer status-pembayaran, signin, signup. Normalized remaining organizer/public views to arena tokens (buat-turnamen, bracket, cari, jadwal, profil, pendaftaran, pembayaran, turnamen-saya, 404). Logic unchanged; markup for buat-turnamen/bracket still Laravel-specific, not full Base44 component tree.

- Round 3 (Phase 4): added additive migration 2026_12_02_000001_add_base44_fields_to_tables.php (tournaments: organizer_*, is_spotlight, prize_1/2/mvp, commission, payout_account_*, brochure/design_reference; app_notifications: audience/recipient_email/tournament_id; escrow_transactions: reference/method/account_*). Wired OrganizerController create paths (base44Fields), PageController notifications audience, formatTurnamen organizer+prize fields, home spotlight prefers non-reguler packages, detail uses organizer_name + stored prize split. Migration applied (additive), tests pass.

- Round 4: restyled buat-turnamen header (eyebrow + step indicator, max-w-5xl) and bracket header (eyebrow, semibold h1, mono meta, arena status chip + CTA buttons). Logic, field names, and JS IDs unchanged. Bracket and buat-turnamen now visually aligned with arena tokens; structure remains Laravel-specific rather than byte-identical Base44 components.
