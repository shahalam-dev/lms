To build a complete Admin Panel for the "Hikmah/KidLearn" platform, you will need a separate set of pages secured by a login. Admin interfaces usually use a **Sidebar Layout** rather than the top navigation used on the public site.

Here is the list of essential pages you need to create:

### 1\. Authentication

  * **`admin-login.php`**: A simple, secure login form. (Admins should not log in via the public user modal).
  * **`admin-logout.php`**: Script to destroy the admin session and redirect to login.

### 2\. Dashboard

  * **`admin-dashboard.php`**: The landing page after login. It should show:
      * Total Sales (Revenue).
      * Total Students Enrolled.
      * Active Courses.
      * Recent Orders table.

### 3\. Course Management (CRUD)

  * **`admin-courses.php`**: A table listing all courses with options to *Edit* or *Delete*.
  * **`admin-course-add.php`**: A form to create a new course.
      * Inputs: Title, Description, Price, Image Upload, Category, Instructor Name.
  * **`admin-course-edit.php`**: Same as "Add", but pre-filled with existing data to update it.
  * **`admin-course-syllabus.php`**: A specific page (or section) to manage the chapters and video links for a specific course.

### 4\. Student & User Management

  * **`admin-students.php`**: A list of all registered users.
  * **`admin-student-detail.php`**: View a specific student’s profile, their enrolled courses, and purchase history.

### 5\. Financials

  * **`admin-orders.php`**: A list of all transactions/purchases.
  * **`admin-order-detail.php`**: A printable invoice view for a specific order.

-----

### **Bonus: Admin Dashboard Design**

Here is the code for the **`admin-dashboard.php`**. I have designed this with a **Sidebar Layout** which is standard for admin panels, while keeping your Green/Navy color scheme.
