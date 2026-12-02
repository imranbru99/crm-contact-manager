# Rolodex

Rolodex is a work contact: the company, the role, and the best way to reach them.

![List of Contact Manager records in Rolodex](docs/screenshots/list.svg)

![New Contacts form in Rolodex](docs/screenshots/form.svg)

![Pocket view of Rolodex](docs/screenshots/pocket.svg)

Rolodex is the Contact Manager for a person in Medellin. The only working list in the admin is **Contacts**. Records live in `crm_contacts`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Rolodex when they need name written down before the day moves on. Rolodex is a work contact: the company, the role, and the best way to reach them. The city on the home page is Medellin because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Contacts, and add a row. Each row is one contact manager entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Rolodex screens, not a shared mock. The list shows saved rows. The form shows a new contacts entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Name, Company, Role, Best reach.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Name | `name` | string | free value |
| Company | `company` | string | free value |
| Role | `role` | string | free value |
| Best reach | `reach` | select | email, phone, whatsapp |

- **Name** (`name`) is the string a person fills when they are working in Rolodex. On the Contacts screen it is not optional decoration. Example: Name 1.
- **Company** (`company`) is the string a person fills when they are working in Rolodex. On the Contacts screen it is not optional decoration. Example: Company 1.
- **Role** (`role`) is the string a person fills when they are working in Rolodex. On the Contacts screen it is not optional decoration. Example: Role 1.
- **Best reach** (`reach`) is the select a person fills when they are working in Rolodex. On the Contacts screen it is not optional decoration. Example: email.

## A worked week

| Name | Company | Role | Best reach |
| --- | --- | --- | --- |
| Name 1 | Company 1 | Role 1 | email |
| Name 2 | Company 2 | Role 2 | phone |
| Name 3 | Company 3 | Role 3 | whatsapp |

Read the first row as a real entry a person in Medellin would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many contacts rows exist.
3. Open **Contacts**.
4. Create a row. Start with **Name**.
5. Fill Company, Role, Best reach.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Rolodex does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on contact manager.

## Road ahead

- Export the `crm_contacts` table when a person asks for their own copy.
- Remind Medellin users the day before a dated **Company** falls due.
- Let two people share one Rolodex login without overwriting each other's last edit.
- Add a quiet weekly email that lists open contacts rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

