# Weekleaf

Weekleaf places personal work on a named day and a time of day, not a shared team board.

![List of Personal Task Planner records in Weekleaf](docs/screenshots/list.svg)

![New Plan form in Weekleaf](docs/screenshots/form.svg)

![Pocket view of Weekleaf](docs/screenshots/pocket.svg)

Weekleaf is the Personal Task Planner for a person in Nairobi. The only working list in the admin is **Plan**. Records live in `planned_tasks`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Weekleaf when they need task written down before the day moves on. Weekleaf places personal work on a named day and a time of day, not a shared team board. The city on the home page is Nairobi because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Plan, and add a row. Each row is one personal task planner entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Weekleaf screens, not a shared mock. The list shows saved rows. The form shows a new plan entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Task, Weekday, Daypart, Planned.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Task | `task` | string | free value |
| Weekday | `weekday` | select | mon, tue, wed, thu, fri, sat, sun |
| Daypart | `daypart` | select | morning, afternoon, evening |
| Planned | `planned` | bool | free value |
| Detail | `detail` | text | free value |

- **Task** (`task`) is the string a person fills when they are working in Weekleaf. On the Plan screen it is not optional decoration. Example: Task 1.
- **Weekday** (`weekday`) is the select a person fills when they are working in Weekleaf. On the Plan screen it is not optional decoration. Example: mon.
- **Daypart** (`daypart`) is the select a person fills when they are working in Weekleaf. On the Plan screen it is not optional decoration. Example: morning.
- **Planned** (`planned`) is the bool a person fills when they are working in Weekleaf. On the Plan screen it is not optional decoration. Example: yes.
- **Detail** (`detail`) is the text a person fills when they are working in Weekleaf. On the Plan screen it is not optional decoration. Example: Notes for detail on record 1..

## Three saved records

| Task | Weekday | Daypart | Planned | Detail |
| --- | --- | --- | --- | --- |
| Task 1 | mon | morning | yes | Notes for detail on record 1. |
| Task 2 | tue | afternoon | no | Notes for detail on record 2. |
| Task 3 | wed | evening | yes | Notes for detail on record 3. |

Read the first row as a real entry a person in Nairobi would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many plan rows exist.
3. Open **Plan**.
4. Create a row. Start with **Task**.
5. Fill Weekday, Daypart, Planned, Detail.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Weekleaf does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on personal task planner.

## What ships next

- Export the `planned_tasks` table when a person asks for their own copy.
- Remind Nairobi users the day before a dated **Weekday** falls due.
- Let two people share one Weekleaf login without overwriting each other's last edit.
- Add a quiet weekly email that lists open plan rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

