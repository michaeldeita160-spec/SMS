<?php
require_once 'config/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside id="sidebar" class="bg-gradient-to-b from-blue-600 to-blue-800 text-white w-64 flex-shrink-0 transition-all duration-300 fixed h-full z-40">
            <div class="p-6 sidebar-content">
                <div class="flex items-center mb-8 sidebar-header">
                    <i class="fas fa-graduation-cap text-3xl sidebar-icon"></i>
                    <span class="ml-3 text-2xl font-bold sidebar-text">SMS</span>
                </div>
                <nav>
                    <ul class="space-y-2">
                        <li>
                            <a href="#dashboard" onclick="showSection('dashboard', event)" class="nav-link flex items-center p-3 rounded-lg hover:bg-blue-700 transition-colors" title="Dashboard">
                                <i class="fas fa-home text-xl sidebar-icon"></i>
                                <span class="ml-3 sidebar-text">Dashboard</span>
                            </a>
                        </li>
                        <li>
                            <a href="#add-student" onclick="showSection('add-student', event)" class="nav-link flex items-center p-3 rounded-lg hover:bg-blue-700 transition-colors" title="Add Student">
                                <i class="fas fa-user-plus text-xl sidebar-icon"></i>
                                <span class="ml-3 sidebar-text">Add Student</span>
                            </a>
                        </li>
                        <li>
                            <a href="#add-class" onclick="showSection('add-class', event)" class="nav-link flex items-center p-3 rounded-lg hover:bg-blue-700 transition-colors" title="Add Class/Section">
                                <i class="fas fa-chalkboard text-xl sidebar-icon"></i>
                                <span class="ml-3 sidebar-text">Add Class/Section</span>
                            </a>
                        </li>
                        <li>
                            <a href="#add-grades" onclick="showSection('add-grades', event)" class="nav-link flex items-center p-3 rounded-lg hover:bg-blue-700 transition-colors" title="Add Grades">
                                <i class="fas fa-chart-line text-xl sidebar-icon"></i>
                                <span class="ml-3 sidebar-text">Add Grades</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden w-full ml-64 transition-all duration-300" id="mainContent">
            <!-- Header -->
            <header class="bg-white shadow-md p-4">
                <div class="flex items-center justify-between">
                    <button id="sidebarToggle" class="text-gray-600 hover:text-gray-800 focus:outline-none lg:mr-4">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                    <h2 class="text-lg md:text-xl font-semibold text-gray-800 flex-1 text-center md:text-left">Student Management System</h2>
                    <div class="hidden md:flex items-center space-x-4">
                        <span class="text-gray-700">
                            <i class="fas fa-user mr-2"></i>
                            <?php echo htmlspecialchars($_SESSION['full_name']); ?>
                        </span>
                        <a href="api/logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition-colors">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </a>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <main class="flex-1 overflow-y-auto p-6">
                <!-- Dashboard Section -->
                <div id="dashboard" class="content-section">
                    <h2 class="text-3xl font-bold text-gray-800 mb-6 flex items-center">
                        <i class="fas fa-home mr-3 text-blue-600"></i>
                        Dashboard Overview
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-blue-100 text-sm font-medium mb-1">Total Students</p>
                                    <p id="totalStudents" class="text-4xl font-bold">0</p>
                                </div>
                                <div class="bg-white bg-opacity-20 rounded-full p-4">
                                    <i class="fas fa-users text-4xl"></i>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-green-100 text-sm font-medium mb-1">Total Classes</p>
                                    <p id="totalClasses" class="text-4xl font-bold">0</p>
                                </div>
                                <div class="bg-white bg-opacity-20 rounded-full p-4">
                                    <i class="fas fa-chalkboard-teacher text-4xl"></i>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-purple-100 text-sm font-medium mb-1">Total Grades</p>
                                    <p id="totalGrades" class="text-4xl font-bold">0</p>
                                </div>
                                <div class="bg-white bg-opacity-20 rounded-full p-4">
                                    <i class="fas fa-award text-4xl"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add Student Section -->
                <div id="add-student" class="content-section hidden">
                    <div class="max-w-6xl mx-auto">
                        <h2 class="text-3xl font-bold text-gray-800 mb-6 flex items-center">
                            <i class="fas fa-user-plus mr-3 text-blue-600"></i>
                            Student Management
                        </h2>

                        <!-- Add Student Form -->
                        <div class="bg-white rounded-xl shadow-lg p-8 border-t-4 border-blue-600 mb-8">
                            <h3 class="text-xl font-bold text-gray-700 mb-4 flex items-center">
                                <i class="fas fa-plus-circle mr-2 text-blue-600"></i>
                                Add New Student
                            </h3>
                            <form id="studentForm" class="space-y-5">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div class="md:col-span-2">
                                        <label class="block text-gray-700 font-semibold mb-2">
                                            <i class="fas fa-id-card text-blue-500 mr-2"></i>Student ID
                                        </label>
                                        <input type="text" name="student_id" required
                                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                            placeholder="Enter student ID (e.g., STU001)">
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-gray-700 font-semibold mb-2">
                                            <i class="fas fa-user text-blue-500 mr-2"></i>Student Name
                                        </label>
                                        <input type="text" name="student_name" required
                                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                            placeholder="Enter full name">
                                    </div>
                                    <div>
                                        <label class="block text-gray-700 font-semibold mb-2">
                                            <i class="fas fa-envelope text-blue-500 mr-2"></i>Email Address
                                        </label>
                                        <input type="email" name="email" required
                                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                            placeholder="student@example.com">
                                    </div>
                                    <div>
                                        <label class="block text-gray-700 font-semibold mb-2">
                                            <i class="fas fa-phone text-blue-500 mr-2"></i>Phone Number
                                        </label>
                                        <input type="tel" name="phone"
                                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                            placeholder="(123) 456-7890">
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-gray-700 font-semibold mb-2">
                                            <i class="fas fa-chalkboard text-blue-500 mr-2"></i>Class/Section
                                        </label>
                                        <select name="class_id" required
                                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                            <option value="">Select Class</option>
                                        </select>
                                    </div>
                                </div>
                                <button type="submit"
                                    class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white py-4 rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all font-semibold text-lg shadow-lg transform hover:scale-105">
                                    <i class="fas fa-plus-circle mr-2"></i>Add Student
                                </button>
                            </form>
                            <div id="studentMessage" class="mt-4"></div>
                        </div>

                        <!-- Students List -->
                        <div class="bg-white rounded-xl shadow-lg p-8 border-t-4 border-blue-600">
                            <h3 class="text-xl font-bold text-gray-700 mb-4 flex items-center">
                                <i class="fas fa-list mr-2 text-blue-600"></i>
                                All Students
                            </h3>
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead>
                                        <tr class="bg-gradient-to-r from-blue-500 to-blue-600 text-white">
                                            <th class="px-6 py-3 text-left text-sm font-semibold">#</th>
                                            <th class="px-6 py-3 text-left text-sm font-semibold">Student ID</th>
                                            <th class="px-6 py-3 text-left text-sm font-semibold">Student Name</th>
                                            <th class="px-6 py-3 text-left text-sm font-semibold">Email</th>
                                            <th class="px-6 py-3 text-left text-sm font-semibold">Phone</th>
                                            <th class="px-6 py-3 text-left text-sm font-semibold">Class/Section</th>
                                            <th class="px-6 py-3 text-left text-sm font-semibold">Date Added</th>
                                            <th class="px-6 py-3 text-center text-sm font-semibold">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="studentsTableBody">
                                        <tr>
                                            <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                                                <i class="fas fa-inbox text-4xl mb-2"></i>
                                                <p>No students found. Add your first student above.</p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add Class/Section Section -->
                <div id="add-class" class="content-section hidden">
                    <div class="max-w-6xl mx-auto">
                        <h2 class="text-3xl font-bold text-gray-800 mb-6 flex items-center">
                            <i class="fas fa-chalkboard-teacher mr-3 text-green-600"></i>
                            Class/Section Management
                        </h2>

                        <!-- Add Class Form -->
                        <div class="bg-white rounded-xl shadow-lg p-8 border-t-4 border-green-600 mb-8">
                            <h3 class="text-xl font-bold text-gray-700 mb-4 flex items-center">
                                <i class="fas fa-plus-circle mr-2 text-green-600"></i>
                                Add New Class/Section
                            </h3>
                            <form id="classForm" class="space-y-5">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div>
                                        <label class="block text-gray-700 font-semibold mb-2">
                                            <i class="fas fa-book text-green-500 mr-2"></i>Class Name
                                        </label>
                                        <input type="text" name="class_name" required
                                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all"
                                            placeholder="e.g., Grade 10, Year 1">
                                    </div>
                                    <div>
                                        <label class="block text-gray-700 font-semibold mb-2">
                                            <i class="fas fa-layer-group text-green-500 mr-2"></i>Section
                                        </label>
                                        <input type="text" name="section" required
                                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all"
                                            placeholder="e.g., A, B, C">
                                    </div>
                                </div>
                                <button type="submit"
                                    class="w-full bg-gradient-to-r from-green-600 to-green-700 text-white py-4 rounded-lg hover:from-green-700 hover:to-green-800 transition-all font-semibold text-lg shadow-lg transform hover:scale-105">
                                    <i class="fas fa-plus-circle mr-2"></i>Add Class/Section
                                </button>
                            </form>
                            <div id="classMessage" class="mt-4"></div>
                        </div>

                        <!-- Classes List -->
                        <div class="bg-white rounded-xl shadow-lg p-8 border-t-4 border-green-600">
                            <h3 class="text-xl font-bold text-gray-700 mb-4 flex items-center">
                                <i class="fas fa-list mr-2 text-green-600"></i>
                                All Classes/Sections
                            </h3>
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead>
                                        <tr class="bg-gradient-to-r from-green-500 to-green-600 text-white">
                                            <th class="px-6 py-3 text-left text-sm font-semibold">#</th>
                                            <th class="px-6 py-3 text-left text-sm font-semibold">Class Name</th>
                                            <th class="px-6 py-3 text-left text-sm font-semibold">Section</th>
                                            <th class="px-6 py-3 text-left text-sm font-semibold">Date Created</th>
                                            <th class="px-6 py-3 text-center text-sm font-semibold">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="classesTableBody">
                                        <tr>
                                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                                <i class="fas fa-inbox text-4xl mb-2"></i>
                                                <p>No classes found. Add your first class above.</p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add Grades Section -->
                <div id="add-grades" class="content-section hidden">
                    <div class="max-w-6xl mx-auto">
                        <h2 class="text-3xl font-bold text-gray-800 mb-6 flex items-center">
                            <i class="fas fa-chart-line mr-3 text-purple-600"></i>
                            Grades Management
                        </h2>

                        <!-- Add Grade Form -->
                        <div class="bg-white rounded-xl shadow-lg p-8 border-t-4 border-purple-600 mb-8">
                            <h3 class="text-xl font-bold text-gray-700 mb-4 flex items-center">
                                <i class="fas fa-plus-circle mr-2 text-purple-600"></i>
                                Add Student Grade
                            </h3>
                            <form id="gradesForm" class="space-y-6">
                                <!-- Student Selection -->
                                <div class="md:col-span-2">
                                    <label class="block text-gray-700 font-semibold mb-2">
                                        <i class="fas fa-user-graduate text-purple-500 mr-2"></i>Student
                                    </label>
                                    <select name="student_id" required
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all">
                                        <option value="">Select Student</option>
                                    </select>
                                </div>
                                <!-- Hidden subject field with default value -->
                                <input type="hidden" name="subject" value="General">

                                <!-- Prelim Period -->
                                <div class="border-2 border-blue-200 rounded-lg p-5 bg-blue-50">
                                    <h4 class="text-lg font-bold text-blue-700 mb-4 flex items-center">
                                        <i class="fas fa-calendar-check mr-2"></i>Prelim Period
                                    </h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-gray-700 font-semibold mb-2">
                                                <i class="fas fa-tasks text-blue-500 mr-2"></i>Course-Based Output (0-100)
                                            </label>
                                            <input type="number" name="prelim_course_output" step="0.01" min="0" max="100" value="0" required
                                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                        </div>
                                        <div>
                                            <label class="block text-gray-700 font-semibold mb-2">
                                                <i class="fas fa-file-alt text-blue-500 mr-2"></i>Examination (0-100)
                                            </label>
                                            <input type="number" name="prelim_examination" step="0.01" min="0" max="100" value="0" required
                                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                        </div>
                                    </div>
                                </div>

                                <!-- Midterm Period -->
                                <div class="border-2 border-green-200 rounded-lg p-5 bg-green-50">
                                    <h4 class="text-lg font-bold text-green-700 mb-4 flex items-center">
                                        <i class="fas fa-calendar-check mr-2"></i>Midterm Period
                                    </h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-gray-700 font-semibold mb-2">
                                                <i class="fas fa-tasks text-green-500 mr-2"></i>Course-Based Output (0-100)
                                            </label>
                                            <input type="number" name="midterm_course_output" step="0.01" min="0" max="100" value="0" required
                                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all">
                                        </div>
                                        <div>
                                            <label class="block text-gray-700 font-semibold mb-2">
                                                <i class="fas fa-file-alt text-green-500 mr-2"></i>Examination (0-100)
                                            </label>
                                            <input type="number" name="midterm_examination" step="0.01" min="0" max="100" value="0" required
                                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all">
                                        </div>
                                    </div>
                                </div>

                                <!-- Finals Period -->
                                <div class="border-2 border-orange-200 rounded-lg p-5 bg-orange-50">
                                    <h4 class="text-lg font-bold text-orange-700 mb-4 flex items-center">
                                        <i class="fas fa-calendar-check mr-2"></i>Finals Period
                                    </h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-gray-700 font-semibold mb-2">
                                                <i class="fas fa-tasks text-orange-500 mr-2"></i>Course-Based Output (0-100)
                                            </label>
                                            <input type="number" name="finals_course_output" step="0.01" min="0" max="100" value="0" required
                                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all">
                                        </div>
                                        <div>
                                            <label class="block text-gray-700 font-semibold mb-2">
                                                <i class="fas fa-file-alt text-orange-500 mr-2"></i>Examination (0-100)
                                            </label>
                                            <input type="number" name="finals_examination" step="0.01" min="0" max="100" value="0" required
                                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all">
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-purple-50 border-2 border-purple-200 rounded-lg p-4">
                                    <p class="text-sm text-gray-600">
                                        <i class="fas fa-info-circle text-purple-500 mr-2"></i>
                                        <strong>Note:</strong> Total for each period = (Course Output × 60%) + (Examination × 40%)<br>
                                        <strong>Total Grades</strong> = (Prelim × 30%) + (Midterm × 30%) + (Finals × 40%)<br>
                                        <strong>Passing Grade:</strong> 75 and above
                                    </p>
                                </div>

                                <button type="submit"
                                    class="w-full bg-gradient-to-r from-purple-600 to-purple-700 text-white py-4 rounded-lg hover:from-purple-700 hover:to-purple-800 transition-all font-semibold text-lg shadow-lg transform hover:scale-105">
                                    <i class="fas fa-calculator mr-2"></i>Calculate & Add Grade
                                </button>
                            </form>
                            <div id="gradesMessage" class="mt-4"></div>
                        </div>

                        <!-- Grades List -->
                        <div class="bg-white rounded-xl shadow-lg p-8 border-t-4 border-purple-600">
                            <h3 class="text-xl font-bold text-gray-700 mb-4 flex items-center">
                                <i class="fas fa-list mr-2 text-purple-600"></i>
                                All Grades
                            </h3>
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm">
                                    <thead>
                                        <tr class="bg-gradient-to-r from-purple-500 to-purple-600 text-white">
                                            <th class="px-3 py-3 text-left text-xs font-semibold">#</th>
                                            <th class="px-3 py-3 text-left text-xs font-semibold">Student ID</th>
                                            <th class="px-3 py-3 text-left text-xs font-semibold">Student Name</th>
                                            <th class="px-3 py-3 text-center text-xs font-semibold bg-blue-600">Prelim</th>
                                            <th class="px-3 py-3 text-center text-xs font-semibold bg-green-600">Midterm</th>
                                            <th class="px-3 py-3 text-center text-xs font-semibold bg-orange-600">Finals</th>
                                            <th class="px-3 py-3 text-center text-xs font-semibold bg-purple-700">Total Grades</th>
                                            <th class="px-3 py-3 text-center text-xs font-semibold bg-purple-700">Remarks</th>
                                            <th class="px-3 py-3 text-center text-xs font-semibold">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="gradesTableBody">
                                        <tr>
                                            <td colspan="9" class="px-6 py-8 text-center text-gray-500">
                                                <i class="fas fa-inbox text-4xl mb-2"></i>
                                                <p>No grades found. Add your first grade above.</p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Edit Student Modal -->
    <div id="editStudentModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-2xl p-8 max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800 flex items-center">
                    <i class="fas fa-edit mr-3 text-blue-600"></i>
                    Edit Student
                </h3>
                <button onclick="closeEditStudentModal()" class="text-gray-500 hover:text-gray-700 text-2xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="editStudentForm" class="space-y-5">
                <input type="hidden" name="id" id="edit_student_db_id">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="md:col-span-2">
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-id-card text-blue-500 mr-2"></i>Student ID
                        </label>
                        <input type="text" name="student_id" id="edit_student_id" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-user text-blue-500 mr-2"></i>Student Name
                        </label>
                        <input type="text" name="student_name" id="edit_student_name" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-envelope text-blue-500 mr-2"></i>Email
                        </label>
                        <input type="email" name="email" id="edit_student_email" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-phone text-blue-500 mr-2"></i>Phone
                        </label>
                        <input type="tel" name="phone" id="edit_student_phone"
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-chalkboard text-blue-500 mr-2"></i>Class/Section
                        </label>
                        <select name="class_id" id="edit_student_class"
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            <option value="">Select Class</option>
                        </select>
                    </div>
                </div>
                <div class="flex gap-3 mt-6">
                    <button type="submit"
                        class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 text-white py-3 rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all font-semibold shadow-lg">
                        <i class="fas fa-save mr-2"></i>Update Student
                    </button>
                    <button type="button" onclick="closeEditStudentModal()"
                        class="flex-1 bg-gray-500 text-white py-3 rounded-lg hover:bg-gray-600 transition-all font-semibold">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </button>
                </div>
            </form>
            <div id="editStudentMessage" class="mt-4"></div>
        </div>
    </div>

    <!-- Edit Class Modal -->
    <div id="editClassModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-2xl p-8 max-w-2xl w-full mx-4">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800 flex items-center">
                    <i class="fas fa-edit mr-3 text-green-600"></i>
                    Edit Class/Section
                </h3>
                <button onclick="closeEditClassModal()" class="text-gray-500 hover:text-gray-700 text-2xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="editClassForm" class="space-y-5">
                <input type="hidden" name="id" id="edit_class_id">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-book text-green-500 mr-2"></i>Class Name
                        </label>
                        <input type="text" name="class_name" id="edit_class_name" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-layer-group text-green-500 mr-2"></i>Section
                        </label>
                        <input type="text" name="section" id="edit_class_section" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all">
                    </div>
                </div>
                <div class="flex gap-3 mt-6">
                    <button type="submit"
                        class="flex-1 bg-gradient-to-r from-green-600 to-green-700 text-white py-3 rounded-lg hover:from-green-700 hover:to-green-800 transition-all font-semibold shadow-lg">
                        <i class="fas fa-save mr-2"></i>Update Class
                    </button>
                    <button type="button" onclick="closeEditClassModal()"
                        class="flex-1 bg-gray-500 text-white py-3 rounded-lg hover:bg-gray-600 transition-all font-semibold">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </button>
                </div>
            </form>
            <div id="editClassMessage" class="mt-4"></div>
        </div>
    </div>

    <!-- Edit Grade Modal -->
    <div id="editGradeModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-2xl p-8 max-w-4xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800 flex items-center">
                    <i class="fas fa-edit mr-3 text-purple-600"></i>
                    Edit Grade
                </h3>
                <button onclick="closeEditGradeModal()" class="text-gray-500 hover:text-gray-700 text-2xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="editGradeForm" class="space-y-6">
                <input type="hidden" name="id" id="edit_grade_id">
                <input type="hidden" name="subject" id="edit_grade_subject" value="General">

                <!-- Student Selection -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-user-graduate text-purple-500 mr-2"></i>Student
                    </label>
                    <select name="student_id" id="edit_grade_student" required
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all">
                        <option value="">Select Student</option>
                    </select>
                </div>

                <!-- Prelim Period -->
                <div class="border-2 border-blue-200 rounded-lg p-5 bg-blue-50">
                    <h4 class="text-lg font-bold text-blue-700 mb-4 flex items-center">
                        <i class="fas fa-calendar-check mr-2"></i>Prelim Period
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Course-Based Output</label>
                            <input type="number" name="prelim_course_output" id="edit_prelim_course_output" step="0.01" min="0" max="100" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Examination</label>
                            <input type="number" name="prelim_examination" id="edit_prelim_examination" step="0.01" min="0" max="100" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                        </div>
                    </div>
                </div>

                <!-- Midterm Period -->
                <div class="border-2 border-green-200 rounded-lg p-5 bg-green-50">
                    <h4 class="text-lg font-bold text-green-700 mb-4 flex items-center">
                        <i class="fas fa-calendar-check mr-2"></i>Midterm Period
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Course-Based Output</label>
                            <input type="number" name="midterm_course_output" id="edit_midterm_course_output" step="0.01" min="0" max="100" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Examination</label>
                            <input type="number" name="midterm_examination" id="edit_midterm_examination" step="0.01" min="0" max="100" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all">
                        </div>
                    </div>
                </div>

                <!-- Finals Period -->
                <div class="border-2 border-orange-200 rounded-lg p-5 bg-orange-50">
                    <h4 class="text-lg font-bold text-orange-700 mb-4 flex items-center">
                        <i class="fas fa-calendar-check mr-2"></i>Finals Period
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Course-Based Output</label>
                            <input type="number" name="finals_course_output" id="edit_finals_course_output" step="0.01" min="0" max="100" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Examination</label>
                            <input type="number" name="finals_examination" id="edit_finals_examination" step="0.01" min="0" max="100" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all">
                        </div>
                    </div>
                </div>

                <div class="flex gap-3 mt-6">
                    <button type="submit"
                        class="flex-1 bg-gradient-to-r from-purple-600 to-purple-700 text-white py-3 rounded-lg hover:from-purple-700 hover:to-purple-800 transition-all font-semibold shadow-lg">
                        <i class="fas fa-calculator mr-2"></i>Recalculate & Update Grade
                    </button>
                    <button type="button" onclick="closeEditGradeModal()"
                        class="flex-1 bg-gray-500 text-white py-3 rounded-lg hover:bg-gray-600 transition-all font-semibold">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </button>
                </div>
            </form>
            <div id="editGradeMessage" class="mt-4"></div>
        </div>
    </div>

    <script src="js/app.js?v=<?php echo time(); ?>"></script>
</body>
</html>

