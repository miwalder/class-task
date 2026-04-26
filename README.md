# HumHub Class Tasks 🎯

*A task and assignment module for HumHub. Teachers can create assignments with deadlines, students submit solutions with text and images, and teachers review submissions in a dedicated dashboard — all natively integrated into the HumHub stream and calendar.*

The **Class Tasks** module turns HumHub into a lightweight assignment platform for schools. Teachers post tasks directly into the class space stream, set optional deadlines, and receive student submissions with attached images. A teacher-only dashboard provides a clear overview of all tasks and per-student submission status, including the ability to reset submissions and leave feedback comments.

---

## ✨ Key Features

* **Stream-Based Assignments:** Tasks appear as rich content entries in the space stream, visible to all space members. Teachers can create, edit, and delete tasks directly from the stream or the dashboard.
* **Student Submissions:** Students submit their solutions (text and images via the HumHub RichText editor) directly beneath the task in the stream. Once submitted, the task is locked for the student to prevent accidental changes.
* **Teacher Dashboard:** A dedicated, teacher-only overview page lists all tasks in the space, sorted by creation date. Each task links to a detail view showing per-student submission status.
* **Submission Detail View:** Teachers see a complete list of all students (from the configured student group), their submission status (submitted / pending / reopened), attached images, and text. Teachers can leave individual feedback comments and reset (reopen) submissions for revision.
* **Calendar Integration:** Tasks with a deadline are automatically displayed in the HumHub calendar as orange time-block events (🎯), linking back to the task in the stream.
* **Role-Based Access Control:** The module uses a configurable teacher and student group per space. Only teachers (and space admins) can access the dashboard, create/edit/delete tasks, view submissions, and leave feedback. Students can only see their own submissions.
* **Cascade Deletion:** Deleting a task automatically removes all associated student submissions from the database.

---

## ⚙️ Installation

1. Download the module or clone the repository.
2. Move the `class-task` folder into your HumHub modules directory:  
   `protected/modules/class-task`
3. Log in to HumHub as an administrator.
4. Navigate to **Administration → Modules**.
5. Click **Install** and then **Enable** for the "Class Tasks" module.

---

## 🚀 Getting Started (Quick Start)

### 1. Enable the Module in a Space (Teacher / Space Admin)
* Open the desired space (e.g. "Class 8b").
* Enable the module under **Space → Modules**.

### 2. Configure Roles (Space Settings)
* Go to **Space → Modules → Class Tasks → Configure** (or click the gear icon).
* Select the **Teacher Group** — members of this group get access to the dashboard and can manage tasks.
* Select the **Student Group** — members of this group appear in the submission overview. Teachers within this group are automatically excluded from the student list.

### 3. Create a Task
* Navigate to the **Tasks** menu item in the space sidebar (visible only to teachers).
* Click **Create Task** and fill in:
  * **Title** (required) — the name of the assignment.
  * **Description** — detailed instructions using the RichText editor (supports images, formatting, etc.).
  * **Deadline** (optional) — a date and time by which students should submit. This deadline will appear in the calendar.
* Save the task. It will appear in the space stream and on the teacher dashboard.

### 4. Student Workflow
* Students see the task in the space stream.
* They click the submission form, enter their solution text, attach images if needed, and submit.
* Once submitted, the task is **locked** for that student (status = submitted).

### 5. Review Submissions
* Teachers open the **Tasks** page from the space sidebar.
* Click on a task to see the **detail view** with all students listed.
* For each student, the view shows:
  * ✅ Submission status (submitted, pending, or reopened)
  * 📝 The submitted text and images
  * 💬 A teacher comment field for individual feedback
* Teachers can **reset** a submission to allow the student to revise and resubmit.

---

## 📅 Calendar Integration

When a task has a deadline, it automatically appears in the HumHub calendar as an orange time-block event with a 🎯 emoji prefix. Clicking the calendar entry navigates to the task in the stream. The calendar integration requires the official HumHub `calendar` module to be active — the module automatically enables it when activated in a space.

---

## 🗄️ Database Schema

The module creates two database tables:

| Table | Description |
|---|---|
| `ct_post` | Stores tasks with `id`, `title`, `message` (description), and `deadline`. Linked to HumHub's content system via `ContentActiveRecord`. |
| `ct_submission` | Stores student submissions with `post_id` (FK → ct_post), `user_id` (FK → user), `message`, `status` (1 = submitted, 0 = reopened), `teacher_comment`, `created_at`, and `updated_at`. |

---

## 🔒 Permissions & Security

* **Teacher detection** is based on a configurable HumHub user group per space. Space administrators always have teacher privileges.
* **Submission privacy:** Students can only view their own submissions and attached files. Teachers can view all submissions within their space. Classmates cannot access each other's submissions.
* **Task deletion** is restricted to the original creator of the task.
* **Dashboard access** is restricted to teachers and space admins (HTTP 403 for unauthorized users).

---

## 🛠️ System Requirements

* HumHub Version 1.14 or higher
* Official HumHub `calendar` module enabled
* PHP 8.0 or higher

---

## 📝 License

This module is open-source and licensed under the [General Public License](https://www.gnu.org/licenses/gpl-2.0.html).
