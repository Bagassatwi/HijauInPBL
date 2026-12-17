# 🌱 HijauIn

<p align="center">
  <img src="https://hijauin.vercel.app/icon.png" width="120" alt="HijauIn Logo"/>
</p>

<p align="center">
  <strong>Satu Langkah Hijau Setiap Hari.</strong><br/>
  A digital platform that helps people build eco-friendly habits through activity tracking, AI Green Coach, waste scanning, and gamification.
</p>

---

## 🌐 Live Demo

- 🌍 Website: [HijauIn Live Demo](https://hijauinpbl.vercel.app/landpage/)
- 💻 Repository: [GitHub Repository](https://github.com/Bagassatwi/HijauInPBL)

---

## 📖 About HijauIn

**HijauIn** is a web-based digital platform designed to raise environmental awareness and encourage people to adopt sustainable habits in their daily lives.

HijauIn helps users practice an eco-friendly lifestyle through simple activities, such as saving water and electricity, reducing plastic usage, sorting waste, and performing other positive environmental actions.

The platform features an **AI Green Coach** that provides environmental recommendations and educational information. It also includes a waste scanning feature to help users identify different types of waste.

Additionally, HijauIn implements gamification and an Eco Score system to motivate users to maintain environmentally friendly habits.

---

## ✨ Main Features

### 🌍 Landing Page
- Provides information about the HijauIn platform.
- Introduces the platform's features and benefits.
- Provides environmental education.
- Encourages users to adopt eco-friendly habits.

### 👤 Authentication
- User registration.
- Login and logout.
- User session management.
- Google Authentication.

### 📊 Dashboard
- Displays user activity information.
- Provides a summary of eco-friendly activities.
- Shows user progress.
- Provides access to HijauIn's main features.

### 🤖 AI Green Coach
- Provides eco-friendly activity recommendations.
- Offers environmental information and education.
- Gives tips on saving water and energy.
- Helps users understand waste management.

### ♻️ Waste Scanning
- Helps identify different types of waste through scanning.
- Supports waste sorting education.
- Provides information about waste management.

### 🏆 Gamification & Eco Score
- Provides an environmental activity scoring system.
- Implements points and user experience progression.
- Encourages users to maintain sustainable habits.

### 🌱 Eco-Friendly Activities
- Encourages users to perform daily green actions.
- Helps build sustainable lifestyle habits.
- Supports environmental activity tracking.

---

## 🛠️ Tech Stack

### Frontend
- HTML5
- CSS3
- JavaScript
- Tailwind CSS

### Backend
- PHP Native
- PHP Data Objects (PDO)
- Supabase Data API

### Database
- PostgreSQL
- Supabase

### Development Tools
- Visual Studio Code
- Git & GitHub
- Supabase

---

## 📋 System Requirements

Before running the project, make sure your device has:

1. PHP version 8.x or a version compatible with the project.
2. A Supabase account and project.
3. PHP PostgreSQL extension (`pdo_pgsql`).
4. A web browser such as Google Chrome, Firefox, or Microsoft Edge.
5. Visual Studio Code (optional, for development).
6. Git (optional, for cloning the repository).

---

## 🚀 Installation and Setup

Follow these steps to run HijauIn on your local computer.

### 1. Clone the Repository

Open your terminal or CMD and run:

```bash
git clone https://github.com/Bagassatwi/HijauInPBL.git
```

### 2. Navigate to the Project Folder

```bash
cd HijauInPBL
```

### 3. Configure the Supabase Database

- Open [Supabase](https://supabase.com/).
- Create a new project.
- Open the project dashboard.
- Configure the PostgreSQL database.
- Obtain the database connection credentials from your Supabase project.
- The `database/schema.sql` file is a context-only schema snapshot and is not intended to be executed directly.
- Apply files in `database/migrations/` in filename order after the required base tables exist in your Supabase project.
- Make sure the database configuration matches the project requirements.

### 4. Configure Environment Variables

Create a `.env` file in the root directory of the project.

Add the following database configuration:

```env
# PostgreSQL Database Configuration
DB_HOST=your_database_host
DB_PORT=5432
DB_DATABASE=your_database_name
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password
```

Add the following application environment variables:

```env
# Gemini API Key (if using Gemini)
GEMINI_API_KEY=

# Supabase Project URL
PROJECT_URL=

# Supabase Anon Key
SUPABASE_ANON_KEY=

# Supabase Service Role Key (Admin)
SUPABASE_SERVICE_ROLE_KEY=

# AI Model
MODEL=

# Gmail User for Sending Emails
GMAIL_USER=

# Gmail App Password
GMAIL_APP_PASSWORD=
```

Replace the empty values and placeholders with your actual project credentials and configuration.

**Important:** Keep your `.env` file private. Never upload API keys, database passwords, or Supabase Service Role Keys to GitHub.

### 5. Run the Project

Make sure your terminal is inside the main project directory.

Run the following command:

```bash
php -S localhost:9999 index.php
```

### 6. Open the Website

After the local development server has started, open your browser and visit:

```text
http://localhost:9999
```

HijauIn should now be accessible through your local browser.

---

## 🗄️ Database

HijauIn uses **PostgreSQL** as its database management system, with **Supabase** as its database platform.

The application uses PHP Data Objects (PDO) with the PostgreSQL driver to establish database connections.

The database configuration includes:

- `DB_HOST`: Database server address.
- `DB_PORT`: PostgreSQL port (5432).
- `DB_DATABASE`: Database name.
- `DB_USERNAME`: Database username.
- `DB_PASSWORD`: Database password.

---

## 🔐 Authentication

HijauIn provides an authentication system to manage user access to the platform.

Authentication features include:

- User registration.
- User login.
- User logout.
- Session management.
- Google Authentication.

---

## 🌿 Development Goals

HijauIn is developed with the following objectives:

- Increase public awareness of environmental issues.
- Encourage eco-friendly daily habits.
- Provide environmental education through AI technology.
- Help users identify and sort waste.
- Motivate users through gamification.
- Support the implementation of sustainable lifestyles.

---

## 🚧 Future Development

Future improvements for HijauIn include:

- Enhancing the AI Green Coach feature.
- Improving the Gamification system.
- Refining the Eco Score system.
- Developing community features.
- Adding more environmental educational content.
- Improving user activity statistics and visualizations.

---

## 👨‍💻 Developer

Developed with ❤️ by **Team HijauIn**

Information Technology Study Program  
State Polytechnic of Malang

**Satu Langkah Hijau Setiap Hari. 🌱**
