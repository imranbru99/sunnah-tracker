# Sunnahmark

Sunnahmark names one daily sunnah, whether you kept it, and the hadith you are trying to follow without adding to it.

![List in Sunnahmark](docs/screenshots/list.svg)

![Form in Sunnahmark](docs/screenshots/form.svg)

![Pocket view of Sunnahmark](docs/screenshots/pocket.svg)

Sunnahmark is a Islam desk for **Sunnah Tracker**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Sunnah** and **Households**.

## December 2026

3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.

In Sunnahmark, that week is not a banner. You open **Sunnah** and write **Sunnah** while the date is still true. Sunnahmark names one daily sunnah, whether you kept it, and the hadith you are trying to follow without adding to it.

## How it looks

The three pictures are this product. The list shows saved sunnah rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Sunnah | `sunnah_name` | string | written by the steward |
| Day | `acted_on` | date | written by the steward |
| Kept | `kept` | bool | written by the steward |
| Hadith | `hadith_ref` | string | written by the steward |
| Streak | `streak` | int | written by the steward |
| When | `time_of_day` | select | morning, day, evening, sleep |
| Note | `note` | text | written by the steward |

**Sunnah.** On the Sunnah form this is the string a steward fills for Sunnahmark. A saved example from the seeder looks like: Sunnah 1.

**Day.** On the Sunnah form this is the date a steward fills for Sunnahmark. A saved example from the seeder looks like: 2026-12-02.

**Kept.** On the Sunnah form this is the bool a steward fills for Sunnahmark. A saved example from the seeder looks like: yes.

**Hadith.** On the Sunnah form this is the string a steward fills for Sunnahmark. A saved example from the seeder looks like: Hadith 1.

**Streak.** On the Sunnah form this is the int a steward fills for Sunnahmark. A saved example from the seeder looks like: 3.

**When.** On the Sunnah form this is the select a steward fills for Sunnahmark. A saved example from the seeder looks like: morning.

**Note.** On the Sunnah form this is the text a steward fills for Sunnahmark. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Sunnah | Day | Kept | Hadith | Streak | When | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Sunnah 1 | 2026-12-02 | yes | Hadith 1 | 3 | morning | Notes for note on record 1. |
| Sunnah 2 | 2026-12-03 | no | Hadith 2 | 7 | day | Notes for note on record 2. |
| Sunnah 3 | 2026-12-04 | yes | Hadith 3 | 11 | evening | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## Households

**Households** keeps the people around the practice: name, role, masjid, a way to reach them, whether they are active, and a short note. Roles for this faith are household, imam, teacher, student, guest. A record in Sunnah can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Daily use

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts sunnah rows and households.
3. Open **Sunnah**. Edit a seeded row or create one.
4. Fill Sunnah, Day, Kept, Hadith, Streak, When, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Boundaries

Moon sighting can move Ramadan, Shawwal, and Dhul Hijjah by a day. Calculation methods for salah differ by city. This desk stores the method and the time you used. It does not issue a fatwa.

Sunnahmark does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `sunnah_acts` when a household asks for its own copy.
- Remind stewards the day before a dated **Day** falls due.
- Let two people edit the same Sunnahmark row without overwriting each other’s last note.
- Keep a weekly digest that lists open sunnah rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

