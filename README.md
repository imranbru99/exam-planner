# Examdate

Examdate names an exam, the date, the topics left, and a calm flag.

![List of Exam Planner records in Examdate](docs/screenshots/list.svg)

![New Exams form in Examdate](docs/screenshots/form.svg)

![Pocket view of Examdate](docs/screenshots/pocket.svg)

Examdate is the Exam Planner for a person in Auckland. The only working list in the admin is **Exams**. Records live in `exam_plans`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Examdate when they need exam written down before the day moves on. Examdate names an exam, the date, the topics left, and a calm flag. The city on the home page is Auckland because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Exams, and add a row. Each row is one exam planner entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Examdate screens, not a shared mock. The list shows saved rows. The form shows a new exams entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Exam, Date, Topics left, Plan feels calm.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Exam | `exam` | string | free value |
| Date | `on_date` | date | free value |
| Topics left | `topics_left` | text | free value |
| Plan feels calm | `calm` | bool | free value |

- **Exam** (`exam`) is the string a person fills when they are working in Examdate. On the Exams screen it is not optional decoration. Example: Exam 1.
- **Date** (`on_date`) is the date a person fills when they are working in Examdate. On the Exams screen it is not optional decoration. Example: 2026-12-02.
- **Topics left** (`topics_left`) is the text a person fills when they are working in Examdate. On the Exams screen it is not optional decoration. Example: Notes for topics left on record 1..
- **Plan feels calm** (`calm`) is the bool a person fills when they are working in Examdate. On the Exams screen it is not optional decoration. Example: yes.

## Three saved records

| Exam | Date | Topics left | Plan feels calm |
| --- | --- | --- | --- |
| Exam 1 | 2026-12-02 | Notes for topics left on record 1. | yes |
| Exam 2 | 2026-12-03 | Notes for topics left on record 2. | no |
| Exam 3 | 2026-12-04 | Notes for topics left on record 3. | yes |

Read the first row as a real entry a person in Auckland would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many exams rows exist.
3. Open **Exams**.
4. Create a row. Start with **Exam**.
5. Fill Date, Topics left, Plan feels calm.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Examdate does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on exam planner.

## What ships next

- Export the `exam_plans` table when a person asks for their own copy.
- Remind Auckland users the day before a dated **Date** falls due.
- Let two people share one Examdate login without overwriting each other's last edit.
- Add a quiet weekly email that lists open exams rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

