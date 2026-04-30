# 🌸 Zarin-Track — To-Do List Project
### A beautiful task management website built with HTML, CSS, PHP & MySQL

---

## 📁 Project Files Explained

| File           | Purpose                                      |
|----------------|----------------------------------------------|
| `db.php`       | Connects PHP to the MySQL database            |
| `database.sql` | SQL to create the database and table          |
| `index.php`    | Home page — shows all tasks                  |
| `add_task.php` | Form to add a new task                        |
| `edit_task.php`| Form to edit an existing task                 |
| `style.css`    | All the pink & white beautiful styling        |

---

## ⚙️ How to Run the Project (Step by Step)

### Step 1 — Install XAMPP
Download from: https://www.apachefriends.org  
Install it and open the XAMPP Control Panel.

### Step 2 — Start Apache and MySQL
In XAMPP Control Panel, click **Start** next to:
- ✅ Apache
- ✅ MySQL

### Step 3 — Copy project folder
Copy the `zarin-track` folder into:
```
C:\xampp\htdocs\zarin-track
```

### Step 4 — Create the database
1. Open your browser and go to: `http://localhost/phpmyadmin`
2. Click **SQL** tab
3. Copy and paste everything from `database.sql`
4. Click **Go**

### Step 5 — Run the project
Open your browser and go to:
```
http://localhost/zarin-track/index.php
```

---

## ✨ Features

- ✅ Add tasks with title, description, category, priority
- 🔔 Set reminders (date & time) for each task
- ✏️ Edit any task
- 🗑️ Delete tasks
- ✓ Mark tasks as Done / Undo
- 🎨 Beautiful pink & white theme
- 📊 Live stats (Total / Done / Pending)

---

## 🗄️ Database Structure

**Table: `tasks`**

| Column          | Type         | Description                     |
|-----------------|--------------|---------------------------------|
| `id`            | INT (AUTO)   | Unique task ID                  |
| `title`         | VARCHAR(255) | Task name (required)            |
| `description`   | TEXT         | Extra details                   |
| `category`      | VARCHAR(100) | e.g. Study, Work, Personal      |
| `priority`      | ENUM         | low / medium / high             |
| `reminder_date` | DATETIME     | When to be reminded             |
| `is_done`       | TINYINT(1)   | 0 = pending, 1 = completed      |
| `created_at`    | TIMESTAMP    | Auto-set when task is created   |

---

## 🧑‍💻 Technologies Used

| Tech  | Role                          |
|-------|-------------------------------|
| HTML  | Page structure & forms        |
| CSS   | Styling, layout, animations   |
| PHP   | Server-side logic (CRUD)      |
| MySQL | Database storage of tasks     |

---

*Made with 💗 — Zarin-Track*
