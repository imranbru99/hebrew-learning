# Alephbet

Alephbet plans a Hebrew lesson, the letters or the prayer you are learning to read, and the homework line.

![List in Alephbet](docs/screenshots/list.svg)

![Form in Alephbet](docs/screenshots/form.svg)

![Pocket view of Alephbet](docs/screenshots/pocket.svg)

Alephbet is a Judaism desk for **Hebrew Learning**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Hebrew** and **Households**.

## December 2026

Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.

In Alephbet, that week is not a banner. You open **Hebrew** and write **Lesson** while the date is still true. Alephbet plans a Hebrew lesson, the letters or the prayer you are learning to read, and the homework line.

## How it looks

The three pictures are this product. The list shows saved hebrew rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Lesson | `lesson_title` | string | written by the steward |
| Focus | `focus_text` | string | written by the steward |
| Taught | `taught_on` | date | written by the steward |
| Homework | `homework` | string | written by the steward |
| Level | `level` | select | letters, vowels, siddur, chumash |
| Ready | `ready` | bool | written by the steward |
| Note | `note` | text | written by the steward |

**Lesson.** On the Hebrew form this is the string a steward fills for Alephbet. A saved example from the seeder looks like: Lesson 1.

**Focus.** On the Hebrew form this is the string a steward fills for Alephbet. A saved example from the seeder looks like: Focus 1.

**Taught.** On the Hebrew form this is the date a steward fills for Alephbet. A saved example from the seeder looks like: 2026-12-02.

**Homework.** On the Hebrew form this is the string a steward fills for Alephbet. A saved example from the seeder looks like: Homework 1.

**Level.** On the Hebrew form this is the select a steward fills for Alephbet. A saved example from the seeder looks like: letters.

**Ready.** On the Hebrew form this is the bool a steward fills for Alephbet. A saved example from the seeder looks like: yes.

**Note.** On the Hebrew form this is the text a steward fills for Alephbet. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Lesson | Focus | Taught | Homework | Level | Ready | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Lesson 1 | Focus 1 | 2026-12-02 | Homework 1 | letters | yes | Notes for note on record 1. |
| Lesson 2 | Focus 2 | 2026-12-03 | Homework 2 | vowels | no | Notes for note on record 2. |
| Lesson 3 | Focus 3 | 2026-12-04 | Homework 3 | siddur | yes | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## Households

**Households** keeps the people around the practice: name, role, shul, a way to reach them, whether they are active, and a short note. Roles for this faith are member, rabbi, gabbai, teacher, guest. A record in Hebrew can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts hebrew rows and households.
3. Open **Hebrew**. Edit a seeded row or create one.
4. Fill Lesson, Focus, Taught, Homework, Level, Ready, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Boundaries

Candle lighting and Shabbat end times depend on the city. This desk stores the plan you made. It does not replace a local calendar or a rabbi.

Alephbet does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `hebrew_lessons` when a household asks for its own copy.
- Remind stewards the day before a dated **Focus** falls due.
- Let two people edit the same Alephbet row without overwriting each other’s last note.
- Keep a weekly digest that lists open hebrew rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

