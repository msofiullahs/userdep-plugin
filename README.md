# User Department

A small WordPress plugin that adds a **Department** field to the WordPress user management system.

Pick a department on the user profile screen, see it as a column in the Users list, and (optionally) filter the list by department. Activate and go — no manual database setup needed.

## Features

- **Department dropdown** on the user's own profile screen *and* on the admin "Edit User" screen.
- **Saved as user meta** (`user_department`) on profile update, with nonce and capability checks.
- **Users list column** showing the department for each user.
- **Filter** the Users list by department (above the table, next to the role filter).
- **Settings page** under *Users → Departments* to edit the available list.
- **Self-contained**: no tables to create, no manual setup. The default departments appear out of the box; the option is created when the admin saves the settings page.
- **Clean uninstall**: the option is removed on plugin deletion; user meta is preserved so reinstalling keeps existing assignments aligned.

### Default departments

Management, Designer, Developer, SEO Team, Finance, Operations.

These can be customised at *Users → Departments*.

## Requirements

- WordPress 6.0 or newer
- PHP 7.4 or newer

## Installation

### From a ZIP

1. Download or build a ZIP of this folder (the ZIP should contain a top-level `user-department/` directory).
2. In WordPress admin, go to **Plugins → Add New → Upload Plugin**.
3. Choose the ZIP file and click **Install Now**.
4. Click **Activate Plugin**.

### Manual install

1. Copy the `user-department/` folder into `wp-content/plugins/` of your WordPress install.
2. In WordPress admin, go to **Plugins** and click **Activate** under "User Department".

### From git

```bash
cd wp-content/plugins
git clone <repository-url> user-department
```

Then activate it from the Plugins screen.

## Usage

### Assign a department to a user

1. Go to **Users → All Users**.
2. Click **Edit** on any user (or open your own profile).
3. Scroll to the **Department** section.
4. Pick a department from the dropdown and click **Update Profile**.

### See departments in the Users list

The Users list table (`wp-admin/users.php`) gains a **Department** column automatically. Users without a department show "—".

### Filter the Users list by department

Above the Users list, alongside the existing role filter, there is a **department dropdown**. Pick one and click **Filter** to restrict the table to users in that department.

### Customise the list of departments

1. Go to **Users → Departments**.
2. Edit the list — one label per line.
3. Click **Save Departments**.

Slugs are derived from labels via `sanitize_title`, so "SEO Team" becomes `seo-team`. Renaming a department changes its slug; existing users assigned to the old slug will fall back to displaying the raw stored value in the Users list column.

## File structure

```
user-department/
├── user-department.php       # Plugin header, constants, bootstrap
├── uninstall.php             # Cleans up the option on uninstall
├── readme.txt                # WordPress.org plugin directory readme
├── README.md                 # This file
└── includes/
    ├── class-profile-field.php   # Dropdown render + save handler
    ├── class-users-list.php      # Users list column + filter
    └── class-settings.php        # Users → Departments settings page
```

## Data model

| Where | Key | Shape |
|---|---|---|
| User meta | `user_department` | string slug, e.g. `"developer"` |
| Option | `user_department_list` | associative array `slug => label` |

The option is read lazily: if it is not present, the plugin returns the default list. This is what makes the plugin self-contained — activation alone is enough to start using it.

## Uninstall

Deleting the plugin from the Plugins screen runs `uninstall.php`, which removes the `user_department_list` option. User meta is left untouched on purpose, so reinstalling and rebuilding the same list will keep existing user assignments aligned.

## License

GPL-2.0-or-later. See the `License URI` in the plugin header.
