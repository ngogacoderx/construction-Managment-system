# Quick Start Guide - Construction Management System

## 🚀 5-Minute Setup

### Step 1: Navigate to Project
```bash
cd "c:\Users\fredn\Desktop\construction Management System"
```

### Step 2: Start Development Server
```bash
composer run dev
```

This single command starts:
- PHP Laravel server on `http://localhost:8000`
- Laravel queue listener
- Application logs viewer
- Vite dev server for frontend

### Step 3: Access the Application
Open your browser and go to: **http://localhost:8000**

## 📊 Dashboard Features

Once logged in, you'll see:
- **4 Key Metrics**: Total Projects, Active Projects, Total Budget, Team Members
- **Recent Projects**: Latest 5 projects with progress bars
- **Status Overview**: Breakdown of projects by status

## 🔐 Login Credentials

### Manager Account (Recommended for Testing)
- **Email**: `manager@construction.com`
- **Password**: `password123`

### Other Accounts
- **Admin**: `fredngoga09@gmail.com` / `__ngoga__45`
- **Supervisor**: `supervisor@construction.com` / `password123`
- **Worker**: `worker1@construction.com` / `password123`

## 📱 Navigation

After login, use the sidebar menu to navigate:
- 📊 Dashboard - Overview
- 📋 Projects - Manage all projects
- ✅ Tasks - View and manage tasks
- 👥 Teams - Team management
- 💰 Budgets - Budget tracking
- 📄 Documents - File management

## 🛠️ Main Features

### Projects
1. **Create New Project**
   - Click "Create Project" button
   - Fill in project details
   - Set budget and timeline
   - Click "Create Project"

2. **View Project Details**
   - Click on any project
   - See all tasks, teams, and documents
   - View progress percentage
   - Edit or delete project

3. **Edit Project**
   - Click "Edit Project" button
   - Update status, progress, budget
   - Save changes

### API Access

**Get All Projects**
```bash
curl http://localhost:8000/api/projects
```

**Create New Project**
```bash
curl -X POST http://localhost:8000/api/projects \
  -H "Content-Type: application/json" \
  -d '{
    "name": "My Project",
    "manager_id": 2,
    "start_date": "2026-06-01",
    "end_date": "2027-06-01",
    "budget": 1000000,
    "location": "123 Main St"
  }'
```

**Create Task**
```bash
curl -X POST http://localhost:8000/api/projects/1/tasks \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Foundation",
    "start_date": "2026-06-15",
    "due_date": "2026-07-15",
    "priority": "high",
    "estimated_hours": 320
  }'
```

## 💾 Database

The system uses **SQLite** database stored at:
```
database/database.sqlite
```

**Pre-populated with:**
- 4 Roles
- 8 Users
- 3 Sample Projects

## 📦 Project Structure

```
├── app/Models/              # Database models
├── app/Http/Controllers/    # Web controllers
├── app/Http/Controllers/API/ # API controllers
├── database/migrations/     # Database schema
├── database/seeders/        # Sample data
├── resources/views/         # HTML templates
├── routes/                  # URL routes
├── public/build/            # Compiled assets
└── storage/                 # File storage
```

## 🧪 Testing API with Postman

### Setup Postman

1. Download and open Postman
2. Create new Request
3. Set method to **POST**
4. Set URL to `http://localhost:8000/api/projects`
5. Click **Body** tab
6. Select **raw** and **JSON**
7. Paste:
```json
{
  "name": "Test Project",
  "manager_id": 2,
  "start_date": "2026-06-01",
  "end_date": "2027-06-01",
  "budget": 5000000,
  "location": "123 Main Street"
}
```
8. Click **Send**

## 🔄 Common Tasks

### Change Database (from SQLite to MySQL)

Edit `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=localhost
DB_DATABASE=construction_db
DB_USERNAME=root
DB_PASSWORD=password
```

Then run:
```bash
php artisan migrate
php artisan db:seed
```

### Reset Database

```bash
php artisan migrate:refresh --seed
```

### View Application Logs

```bash
php artisan pail
```

### Clear Cache

```bash
php artisan cache:clear
```

## 🐛 Troubleshooting

### Issue: Port 8000 already in use
**Solution:**
```bash
php artisan serve --port=8001
```

### Issue: Database locked
**Solution:**
```bash
php artisan migrate:refresh --seed
```

### Issue: CSS/JS not loading
**Solution:**
```bash
npm run build
```

### Issue: Composer conflicts
**Solution:**
```bash
composer update
composer dump-autoload
```

## 📚 Documentation

For detailed documentation, see:
- `SYSTEM_DOCUMENTATION.md` - Complete system guide
- `README.md` - Laravel default documentation

## 🎯 Next Steps

1. Explore the dashboard
2. Create a new project
3. Add tasks to the project
4. Try the API endpoints
5. Customize for your needs

## 📞 Support

- Check application logs: `php artisan pail`
- Review error messages carefully
- Check browser console for frontend errors (F12)
- Verify database: `php artisan tinker`

## 🔑 Key Endpoints

| Method | Endpoint | Purpose |
|--------|----------|---------|
| GET | `/api/projects` | List all projects |
| POST | `/api/projects` | Create project |
| GET | `/api/projects/{id}` | Get project details |
| PUT | `/api/projects/{id}` | Update project |
| DELETE | `/api/projects/{id}` | Delete project |
| GET | `/api/projects/{id}/tasks` | List project tasks |
| POST | `/api/projects/{id}/tasks` | Create task |
| GET | `/api/projects/{id}/teams` | List project teams |
| POST | `/api/projects/{id}/budgets` | Create budget |
| GET | `/api/projects/{id}/expenses` | List expenses |

---

**Enjoy using the Construction Management System!** 🏗️
