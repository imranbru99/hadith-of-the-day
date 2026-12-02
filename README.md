# Hadithlamp

Hadithlamp files one hadith, the collection it comes from, the grade scholars give it, and the lesson you wrote underneath.

![List in Hadithlamp](docs/screenshots/list.svg)

![Form in Hadithlamp](docs/screenshots/form.svg)

![Pocket view of Hadithlamp](docs/screenshots/pocket.svg)

Hadithlamp is a Islam desk for **Hadith of the Day**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Hadith** and **Households**.

## Why it exists now

3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.

In Hadithlamp, that week is not a banner. You open **Hadith** and write **Opening words** while the date is still true. Hadithlamp files one hadith, the collection it comes from, the grade scholars give it, and the lesson you wrote underneath.

## Pictures

The three pictures are this product. The list shows saved hadith rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Opening words | `hadith_title` | string | written by the steward |
| Collection | `collection` | select | bukhari, muslim, abudawud, tirmidhi, nasai, ibnmajah |
| Grade | `grade_name` | select | sahih, hasan, daif |
| Studied | `studied_on` | date | written by the steward |
| Number | `number_ref` | string | written by the steward |
| Memorized | `memorized` | bool | written by the steward |
| Lesson | `lesson` | text | written by the steward |

**Opening words.** On the Hadith form this is the string a steward fills for Hadithlamp. A saved example from the seeder looks like: Opening words 1.

**Collection.** On the Hadith form this is the select a steward fills for Hadithlamp. A saved example from the seeder looks like: bukhari.

**Grade.** On the Hadith form this is the select a steward fills for Hadithlamp. A saved example from the seeder looks like: sahih.

**Studied.** On the Hadith form this is the date a steward fills for Hadithlamp. A saved example from the seeder looks like: 2026-12-02.

**Number.** On the Hadith form this is the string a steward fills for Hadithlamp. A saved example from the seeder looks like: Number 1.

**Memorized.** On the Hadith form this is the bool a steward fills for Hadithlamp. A saved example from the seeder looks like: yes.

**Lesson.** On the Hadith form this is the text a steward fills for Hadithlamp. A saved example from the seeder looks like: Notes for lesson on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Opening words | Collection | Grade | Studied | Number | Memorized | Lesson |
| --- | --- | --- | --- | --- | --- | --- |
| Opening words 1 | bukhari | sahih | 2026-12-02 | Number 1 | yes | Notes for lesson on record 1. |
| Opening words 2 | muslim | hasan | 2026-12-03 | Number 2 | no | Notes for lesson on record 2. |
| Opening words 3 | abudawud | daif | 2026-12-04 | Number 3 | yes | Notes for lesson on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Households** keeps the people around the practice: name, role, masjid, a way to reach them, whether they are active, and a short note. Roles for this faith are household, imam, teacher, student, guest. A record in Hadith can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Bring it up

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## After sign-in

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts hadith rows and households.
3. Open **Hadith**. Edit a seeded row or create one.
4. Fill Opening words, Collection, Grade, Studied, Number, Memorized, Lesson.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## What it will not decide

Moon sighting can move Ramadan, Shawwal, and Dhul Hijjah by a day. Calculation methods for salah differ by city. This desk stores the method and the time you used. It does not issue a fatwa.

Hadithlamp does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `hadith_cards` when a household asks for its own copy.
- Remind stewards the day before a dated **Collection** falls due.
- Let two people edit the same Hadithlamp row without overwriting each other’s last note.
- Keep a weekly digest that lists open hadith rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

