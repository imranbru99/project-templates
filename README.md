# Projectstencil

Projectstencil is a reusable project shape: the name, the steps, and the typical days.

![List of Project Templates records in Projectstencil](docs/screenshots/list.svg)

![New Templates form in Projectstencil](docs/screenshots/form.svg)

![Pocket view of Projectstencil](docs/screenshots/pocket.svg)

Projectstencil is the Project Templates for a person in Osaka. The only working list in the admin is **Templates**. Records live in `project_stencils`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Projectstencil when they need template written down before the day moves on. Projectstencil is a reusable project shape: the name, the steps, and the typical days. The city on the home page is Osaka because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Templates, and add a row. Each row is one project templates entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Projectstencil screens, not a shared mock. The list shows saved rows. The form shows a new templates entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Template, Steps, Typical days, Active.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Template | `name` | string | free value |
| Steps | `steps` | text | free value |
| Typical days | `typical_days` | int | free value |
| Active | `active` | bool | free value |

- **Template** (`name`) is the string a person fills when they are working in Projectstencil. On the Templates screen it is not optional decoration. Example: Template 1.
- **Steps** (`steps`) is the text a person fills when they are working in Projectstencil. On the Templates screen it is not optional decoration. Example: Notes for steps on record 1..
- **Typical days** (`typical_days`) is the int a person fills when they are working in Projectstencil. On the Templates screen it is not optional decoration. Example: 3.
- **Active** (`active`) is the bool a person fills when they are working in Projectstencil. On the Templates screen it is not optional decoration. Example: yes.

## Three saved records

| Template | Steps | Typical days | Active |
| --- | --- | --- | --- |
| Template 1 | Notes for steps on record 1. | 3 | yes |
| Template 2 | Notes for steps on record 2. | 7 | no |
| Template 3 | Notes for steps on record 3. | 11 | yes |

Read the first row as a real entry a person in Osaka would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many templates rows exist.
3. Open **Templates**.
4. Create a row. Start with **Template**.
5. Fill Steps, Typical days, Active.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Projectstencil does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on project templates.

## What ships next

- Export the `project_stencils` table when a person asks for their own copy.
- Remind Osaka users the day before a dated **Steps** falls due.
- Let two people share one Projectstencil login without overwriting each other's last edit.
- Add a quiet weekly email that lists open templates rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

