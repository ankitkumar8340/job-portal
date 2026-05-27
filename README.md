# CareerVibe — AI-Powered Trust-Based Hiring Platform
Welcome to the installation and setup guide for **CareerVibe**, a next-generation Trust-Based Hiring Ecosystem built with the Laravel Framework. This platform facilitates standard job board functionalities and incorporates advanced candidate verification mechanisms, webcam proctoring, AI-driven mock interviews, and verifiable digital credentials.

---

## 🛠️ Requirements
Ensure your local development machine has the following pre-installed:
- **PHP 8.1 or higher**
- **Composer** (PHP dependency manager)
- **Node.js & npm**
- **SQLite** or **MySQL** (SQLite is configured out-of-the-box as a sandbox database)

---

## 🚀 Setup Instructions (Step-by-Step)

If someone clones this repository in VS Code, they should open their terminal and run the following commands sequentially:

### 1. Clone & Enter Directory
```bash
git clone https://github.com/arshdeep71/job-portal.git
cd job-portal
```

### 2. Install PHP Dependencies
```bash
composer install
```

### 3. Install Frontend Assets
```bash
npm install
```

### 4. Create Environment Configuration
Copy the default environment template to create your own configuration file:
- **On Windows (PowerShell)**:
  ```powershell
  copy .env.example .env
  ```
- **On macOS/Linux (Bash)**:
  ```bash
  cp .env.example .env
  ```

### 5. Generate Application Key
Generate the platform key to encrypt sessions, cookies, and power our cryptographic signature engines:
```bash
php artisan key:generate
```

### 6. Configure Sandbox Database (SQLite out-of-the-box)
To make local startup simple without configuring MySQL:
1. Open your `.env` file in VS Code.
2. Search for the `DB_` configurations and set them as follows:
   ```env
   DB_CONNECTION=sqlite
   ```
   *(Ensure to remove or comment out `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` variables to default to SQLite).*
3. Create a blank local SQLite database file:
   - **On Windows (PowerShell)**:
     ```powershell
     New-Item database/database.sqlite -ItemType File
     ```
   - **On macOS/Linux (Bash)**:
     ```bash
     touch database/database.sqlite
     ```

### 7. Run Migrations & Seed Mock Data
Create all 12 platform tables and seed initial mock jobs, technical MCQ questions, and unlockable achievement badges:
```bash
php artisan migrate --seed
```

### 8. Set Up Storage Symlink
Link the public storage folder to allow document, GST, and avatar image uploads to render correctly:
```bash
php artisan storage:link
```

### 9. Compile Assets & Start Local Server
Run both the asset bundler and local Artisan development server:
1. Start the PHP backend server:
   ```bash
   php artisan serve
   ```
2. In a separate terminal tab, compile the client assets:
   ```bash
   npm run dev
   ```

Open your browser and navigate to **`http://127.0.0.1:8000`**!

---

## 🛡️ Core Trust Platforms Seeded Credentials
To log in immediately and test the distinct user workflows:

### 1. Candidate / Applicant Access
- **Email**: `jane@example.com`
- **Password**: `password`
- **What to try**: Go to **Skills Verification**, take a proctored MCQ, trigger screen-switching tab violations, enter a **Cognitive AI explanation**, and view your updated public verified portfolio.

### 2. Recruiter / Company Onboarding Access
- **Email**: `recruiter@example.com`
- **Password**: `password`
- **What to try**: Go to **Verify Company** to upload GST credentials for administrator approval.

### 3. Administrator Access
- **Email**: `admin@example.com`
- **Password**: `password`
