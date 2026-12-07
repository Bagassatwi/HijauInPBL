# 🌱 HijauIn

<p align="center">
  <img src="https://hijauin.vercel.app/icon.png" width="120" alt="HijauIn Logo"/>
</p>

<p align="center">
  <strong>One Green Step Every Day.</strong><br/>
  A digital platform that helps people build eco-friendly habits through daily activity tracking, AI Green Coach, waste scanning, and gamification.
</p>
---

## 🌐 Live Demo

- 🌍 Website: [https://hijauinpbl.vercel.app/landpage/](https://hijauinpbl.vercel.app/landpage/)
- 💻 Repository: [https://github.com/Bagassatwi/HijauInPBL](https://github.com/Bagassatwi/HijauInPBL)

---

## 📖 About HijauIn

**HijauIn** is a web-based platform designed to raise environmental awareness and encourage people to adopt sustainable habits in their daily lives.

HijauIn helps users practice an eco-friendly lifestyle through simple activities, such as saving water and electricity, reducing plastic usage, sorting waste, and taking other positive environmental actions.

The platform features an **AI Green Coach** that provides environmental recommendations, useful information, and educational content. It also includes a waste scanning feature to help users identify different types of waste.

In addition, HijauIn introduces gamification and an Eco Score system to motivate users to maintain their environmentally friendly habits.

---

## ✨ Main Features

### 🌍 Landing Page

- Introduction to the HijauIn platform.
- Information about platform features and benefits.
- Environmental awareness and educational content.
- Encouragement to adopt eco-friendly habits.

### 👤 Authentication

- User registration.
- Login and logout.
- User session management.
- Google authentication.

### 📊 Dashboard

- Displays user activity information.
- Provides a summary of eco-friendly activities.
- Shows user progress.
- Provides access to the main HijauIn features.

### 🤖 AI Green Coach

- Provides eco-friendly activity recommendations.
- Offers environmental information and education.
- Shares water and energy-saving tips.
- Helps users understand proper waste management.

### ♻️ Waste Scanner

- Helps identify different types of waste through scanning.
- Supports waste sorting education.
- Provides information about waste management.

### 🏆 Gamification & Eco Score

- Provides a scoring system for eco-friendly activities.
- Supports points and user experience progression.
- Motivates users to develop sustainable habits.

### 🌱 Eco-Friendly Activities

- Encourages users to perform daily green actions.
- Helps build sustainable lifestyle habits.
- Supports the tracking of user activities.

---

## 🛠️ Tech Stack

### Frontend

- HTML5
- CSS3
- JavaScript
- Tailwind CSS

### Backend

- Native PHP
- PHP Data Objects (PDO)

### Database

- PostgreSQL

### Development Tools

- Visual Studio Code
- Git & GitHub
- pgAdmin

---

## 📋 System Requirements

Before running the project, make sure you have installed:

1. PHP 8.x or a compatible version.
2. PostgreSQL.
3. PHP `pdo_pgsql` extension.
4. A web browser such as Google Chrome, Firefox, or Microsoft Edge.
5. Visual Studio Code (optional).
6. Git (optional).

---

## 🚀 Installation & Setup

Follow these steps to run HijauIn on your local computer.

### 1. Clone the Repository

Open CMD or your terminal and run:

```bash
git clone https://github.com/Bagassatwi/HijauInPBL.git
```

### 2. Navigate to the Project Folder

```bash
cd HijauInPBL
```

### 3. Configure PostgreSQL Database

- Make sure PostgreSQL is installed and running.
- Open pgAdmin.
- Create a new database according to the project configuration.
- Import the SQL file available in the `database` folder.
- Adjust the database connection settings according to your local PostgreSQL configuration.

### 4. Configure Environment Variables

Create a `.env` file in the project root directory.

Add the following database configuration:

```env
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=your_database_name
DB_USERNAME=postgres
DB_PASSWORD=your_postgresql_password
```

Replace the values with your actual PostgreSQL database credentials.

### 5. Run the Project

Make sure your terminal is inside the main project folder.

Run the following command:

```bash
php -S localhost:9999
```

### 6. Open the Website

Once the local server is running, open your browser and visit:

```text
http://localhost:9999
```

HijauIn should now be accessible on your local computer.

---

## 🗄️ Database

HijauIn uses **PostgreSQL** as its database management system.

The application connects to PostgreSQL using PHP Data Objects (PDO) with the PostgreSQL driver.

Database configuration includes:

- DB_HOST: Database server address.
- DB_PORT: PostgreSQL port (5432).
- DB_DATABASE: Database name.
- DB_USERNAME: PostgreSQL username.
- DB_PASSWORD: PostgreSQL password.

---

## 🔐 Authentication

HijauIn uses an authentication system to manage user access to the platform.

Authentication features include:

- User registration.
- User login.
- User logout.
- Session management.
- Google authentication.

---

## 🌿 Project Goals

HijauIn aims to:

- Increase public awareness of environmental issues.
- Encourage eco-friendly habits in everyday life.
- Provide environmental education through AI technology.
- Help people identify and sort different types of waste.
- Motivate users through gamification.
- Support a more sustainable lifestyle.

---

## 🚧 Future Development

Future improvements for HijauIn include:

- Enhancing the AI Green Coach feature.
- Improving the gamification system.
- Further developing the Eco Score system.
- Expanding community features.
- Adding more environmental educational content.
- Improving user activity statistics and analytics.

---

## 👨‍💻 Developer

Developed with ❤️ by **HijauIn Team**

Information Technology Study Program
State Polytechnic of Malang (POLINEMA)

**One Green Step Every Day. 🌱**
