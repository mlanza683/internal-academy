# Internal Academy 🎓

Web application to manage company workshops and employee registrations.

This project was developed as part of a technical challenge to demonstrate real-world backend architecture, business logic design, and testing practices.

---

## 🚀 Tech Stack

* Backend: Laravel 13
* Frontend: Vue 3 + Inertia.js
* Database: MySQL
* Environment: Docker

---

## ⚙️ Installation

Clone the repository:

git clone <your-repo-url>
cd internal-academy

Start Docker:

docker compose up -d

Install dependencies:

docker compose exec app composer install
docker compose exec app npm install

Run migrations and seed demo data:

docker compose exec app php artisan migrate:fresh --seed

Start frontend:

docker compose exec app npm run dev -- --host 0.0.0.0

---

## 🌐 Access

* App: http://localhost:8081
* Vite Dev Server: http://localhost:5173

---

## 👤 Demo Accounts

**Admin**

* Email: [admin@academy.test](mailto:admin@academy.test)
* Password: password

**Employee**

* Email: [ehammes@example.com](mailto:ehammes@example.com)
* Password: password

---

## 🎯 Features

### Roles & Authentication

* Two roles: Admin and Employee
* Role-based access control via middleware
* Different dashboards per role

---

### Admin Panel

* Create, update, delete workshops
* View registrations and availability
* Statistics dashboard including:

  * Total workshops
  * Confirmed registrations
  * Waiting list registrations
  * Most popular workshop

---

### Employee Panel

* Personal dashboard with:

  * Total registrations
  * Confirmed registrations
  * Waiting list registrations
  * Next upcoming workshop
* Browse all workshops
* Register / cancel participation
* Automatic waiting list handling

---

## 🧠 Business Logic

### Capacity Handling

Workshops have limited seats. When capacity is reached, users are automatically placed in a waiting list.

### Waiting List (FIFO)

The waiting list follows a FIFO strategy. When a confirmed participant cancels, the first user in the waiting list is promoted automatically.

### Overlapping Prevention

Users cannot register for workshops that overlap in time.

### Registration Rules

* No duplicate registrations
* Real-time seat availability calculation
* Automatic promotion from waiting list

---

## ⚡ Real-Time Updates

The admin dashboard updates automatically every 5 seconds using **polling**, without requiring a page refresh.

---

## 🛠️ Artisan Command

A custom command is available:

php artisan academy:remind

This command sends (simulated) reminder notifications to participants of workshops scheduled for the next day.

---

## 🧪 Testing

The project includes both Feature Tests and Unit Tests.

Run tests:

docker compose exec app php artisan test

Covered scenarios include:

* Admin workshop CRUD
* Employee registration flow
* Waiting list behavior (FIFO)
* Overlap prevention
* Role-based access control
* Dashboard logic

---

## 🌱 Demo Data (Seeder)

Populate the database with sample data:

php artisan migrate:fresh --seed

This will create:

* 1 admin user
* 3 employees
* multiple workshops
* realistic registration scenarios:

  * full workshops
  * active waiting lists

---

## 🏗️ Architecture

The project follows a clean and maintainable structure:

* Controllers → handle HTTP logic
* Services → contain business logic
* Models → define relationships and domain logic
* Requests → handle validation
* Tests → ensure reliability

Flow example:

Controller → Service → Model

---

## 💡 Design Decisions

* Business logic extracted into a Service Layer
* Feature tests used to validate real user behavior
* Minimal dependencies for clarity and maintainability
* Docker-based environment for consistency
* Polling chosen over WebSockets for simplicity and reliability in a challenge context

---

## 📌 Notes

This project focuses on:

* Clean architecture
* Real-world business logic
* Test coverage
* Developer experience
* Maintainability

---

## 👨‍💻 Author

**Marinella Lanza**
Backend / Full Stack Developer

Developed as part of a backend technical challenge.
