// APP.JS VERSION 2.0 - FIXED GRADES DISPLAY
console.log('🚀 app.js loaded - Version 2.0');

// Sidebar toggle functionality - Icon only mode
let sidebarExpanded = true; // Sidebar starts expanded

function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');
    const sidebarTexts = document.querySelectorAll('.sidebar-text');

    if (sidebarExpanded) {
        // Collapse to icon-only mode
        sidebar.classList.remove('w-64');
        sidebar.classList.add('w-20');
        mainContent.classList.remove('ml-64');
        mainContent.classList.add('ml-20');

        // Hide all text labels
        sidebarTexts.forEach(text => {
            text.classList.add('hidden');
        });

        // Center icons
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.classList.add('justify-center');
        });

        // Center header icon
        const sidebarHeader = document.querySelector('.sidebar-header');
        sidebarHeader.classList.add('justify-center');

        sidebarExpanded = false;
    } else {
        // Expand to full mode
        sidebar.classList.remove('w-20');
        sidebar.classList.add('w-64');
        mainContent.classList.remove('ml-20');
        mainContent.classList.add('ml-64');

        // Show all text labels
        sidebarTexts.forEach(text => {
            text.classList.remove('hidden');
        });

        // Remove center alignment
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.classList.remove('justify-center');
        });

        // Remove center from header
        const sidebarHeader = document.querySelector('.sidebar-header');
        sidebarHeader.classList.remove('justify-center');

        sidebarExpanded = true;
    }
}

// Sidebar toggle button
document.getElementById('sidebarToggle').addEventListener('click', toggleSidebar);

// Show/Hide sections
function showSection(sectionId, event) {
    console.log('showSection called with:', sectionId);

    try {
        const sections = document.querySelectorAll('.content-section');
        sections.forEach(section => {
            section.classList.add('hidden');
        });

        const targetSection = document.getElementById(sectionId);
        if (targetSection) {
            targetSection.classList.remove('hidden');
            console.log('✓ Section shown:', sectionId);
        } else {
            console.error('Section not found:', sectionId);
        }

        // Update URL hash to remember current section
        window.location.hash = sectionId;

        // Update active nav link
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.classList.remove('bg-blue-700');
        });
        if (event && event.target) {
            event.target.closest('.nav-link').classList.add('bg-blue-700');
        } else {
            // If no event (e.g., called from hash change), find and highlight the correct nav link
            const correctLink = document.querySelector(`a[onclick*="${sectionId}"]`);
            if (correctLink) {
                correctLink.classList.add('bg-blue-700');
            }
        }

        // Reload data when switching to specific sections
        if (sectionId === 'add-grades') {
            console.log('>>> Switching to grades section, reloading grades...');
            loadAllGrades();
        } else if (sectionId === 'add-student') {
            loadAllStudents();
        } else if (sectionId === 'add-class') {
            loadAllClasses();
        } else if (sectionId === 'dashboard') {
            loadDashboardStats();
        }
    } catch (error) {
        console.error('Error in showSection:', error);
    }
}

// Restore section from URL hash on page load or hash change
function restoreSectionFromHash() {
    const hash = window.location.hash.substring(1); // Remove the '#' character
    if (hash && document.getElementById(hash)) {
        showSection(hash);
    } else {
        // Default to dashboard if no hash or invalid hash
        showSection('dashboard');
    }
}

// Listen for hash changes (browser back/forward buttons)
window.addEventListener('hashchange', restoreSectionFromHash);

// Load dashboard statistics
function loadDashboardStats() {
    fetch('api/get_stats.php')
        .then(response => response.json())
        .then(data => {
            document.getElementById('totalStudents').textContent = data.students || 0;
            document.getElementById('totalClasses').textContent = data.classes || 0;
            document.getElementById('totalGrades').textContent = data.grades || 0;
        })
        .catch(error => console.error('Error loading stats:', error));
}

// Load classes for dropdowns
function loadClasses() {
    fetch('api/get_classes.php')
        .then(response => response.json())
        .then(data => {
            const classSelect = document.querySelector('select[name="class_id"]');
            classSelect.innerHTML = '<option value="">Select Class</option>';
            data.forEach(cls => {
                const option = document.createElement('option');
                option.value = cls.id;
                option.textContent = `${cls.class_name} - ${cls.section}`;
                classSelect.appendChild(option);
            });
        })
        .catch(error => console.error('Error loading classes:', error));
}

// Load students for dropdowns
function loadStudents() {
    fetch('api/get_students.php')
        .then(response => response.json())
        .then(data => {
            const studentSelect = document.querySelector('select[name="student_id"]');
            studentSelect.innerHTML = '<option value="">Select Student</option>';
            data.forEach(student => {
                const option = document.createElement('option');
                option.value = student.id;
                option.textContent = student.student_name;
                studentSelect.appendChild(option);
            });
        })
        .catch(error => console.error('Error loading students:', error));
}

// Show message
function showMessage(elementId, message, type) {
    const messageDiv = document.getElementById(elementId);
    messageDiv.innerHTML = `
        <div class="p-4 rounded-lg ${type === 'success' ? 'bg-green-100 text-green-700 border-l-4 border-green-500' : 'bg-red-100 text-red-700 border-l-4 border-red-500'}">
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i>
            ${message}
        </div>
    `;
    setTimeout(() => {
        messageDiv.innerHTML = '';
    }, 3000);
}

// Load all students table
function loadAllStudents() {
    fetch('api/get_all_students.php')
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('studentsTableBody');
            if (data.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-2 block"></i>
                            <p>No students found. Add your first student above.</p>
                        </td>
                    </tr>
                `;
            } else {
                tbody.innerHTML = data.map((student, index) => `
                    <tr class="border-b hover:bg-blue-50 transition-colors">
                        <td class="px-6 py-4 text-sm text-gray-700">${index + 1}</td>
                        <td class="px-6 py-4 text-sm font-semibold text-blue-600">${student.student_id}</td>
                        <td class="px-6 py-4 text-sm font-semibold text-gray-800">${student.student_name}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">${student.email}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">${student.phone || 'N/A'}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">${student.class_section || 'Not Assigned'}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">${new Date(student.created_at).toLocaleDateString()}</td>
                        <td class="px-6 py-4 text-center">
                            <button onclick='editStudent(${JSON.stringify(student)})'
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-lg mr-2 transition-all">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="deleteStudent(${student.id})"
                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg transition-all">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `).join('');
            }
        })
        .catch(error => console.error('Error loading students:', error));
}

// Load all classes table
function loadAllClasses() {
    fetch('api/get_all_classes.php')
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('classesTableBody');
            if (data.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-2 block"></i>
                            <p>No classes found. Add your first class above.</p>
                        </td>
                    </tr>
                `;
            } else {
                tbody.innerHTML = data.map((cls, index) => `
                    <tr class="border-b hover:bg-green-50 transition-colors">
                        <td class="px-6 py-4 text-sm text-gray-700">${index + 1}</td>
                        <td class="px-6 py-4 text-sm font-semibold text-gray-800">${cls.class_name}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">${cls.section}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">${new Date(cls.created_at).toLocaleDateString()}</td>
                        <td class="px-6 py-4 text-center">
                            <button onclick='editClass(${JSON.stringify(cls)})'
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-lg mr-2 transition-all">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="deleteClass(${cls.id})"
                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg transition-all">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `).join('');
            }
        })
        .catch(error => console.error('Error loading classes:', error));
}

// Load all grades table
function loadAllGrades() {
    console.log('=== Loading grades ===');

    const tbody = document.getElementById('gradesTableBody');
    if (!tbody) {
        console.error('ERROR: gradesTableBody element not found!');
        return;
    }
    console.log('✓ gradesTableBody element found');

    fetch('api/get_all_grades.php')
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error('HTTP error! status: ' + response.status);
            }
            return response.json();
        })
        .then(data => {
            console.log('✓ Data received:', data);
            console.log('✓ Data is array:', Array.isArray(data));
            console.log('✓ Data length:', data.length);

            if (!Array.isArray(data) || data.length === 0) {
                console.log('⚠ No grades to display');
                tbody.innerHTML = `
                    <tr>
                        <td colspan="9" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-2 block"></i>
                            <p>No grades found. Add your first grade above.</p>
                        </td>
                    </tr>
                `;
                return;
            }

            console.log('✓ Rendering', data.length, 'grade(s)');

            const rows = data.map((grade, index) => {
                console.log('Processing grade:', grade);

                // Calculate Total Grades (GWA) and determine color based on value
                const totalGrades = parseFloat(grade.gwa || 0);
                const gradeColor = totalGrades >= 90 ? 'text-green-600' :
                                  totalGrades >= 80 ? 'text-blue-600' :
                                  totalGrades >= 75 ? 'text-yellow-600' : 'text-red-600';
                const remarksColor = grade.remarks === 'PASSED' ? 'text-green-700 bg-green-100' : 'text-red-700 bg-red-100';

                return `
                    <tr class="border-b hover:bg-purple-50 transition-colors">
                        <td class="px-3 py-3 text-xs text-gray-700">${index + 1}</td>
                        <td class="px-3 py-3 text-xs font-semibold text-blue-600">${grade.student_number || 'N/A'}</td>
                        <td class="px-3 py-3 text-xs font-semibold text-gray-800">${grade.student_name || 'N/A'}</td>
                        <td class="px-3 py-3 text-xs text-center font-semibold text-blue-700">${parseFloat(grade.prelim_total || 0).toFixed(2)}</td>
                        <td class="px-3 py-3 text-xs text-center font-semibold text-green-700">${parseFloat(grade.midterm_total || 0).toFixed(2)}</td>
                        <td class="px-3 py-3 text-xs text-center font-semibold text-orange-700">${parseFloat(grade.finals_total || 0).toFixed(2)}</td>
                        <td class="px-3 py-3 text-xs text-center font-bold ${gradeColor}">${totalGrades.toFixed(2)}</td>
                        <td class="px-3 py-3 text-xs text-center">
                            <span class="px-2 py-1 rounded-full font-semibold ${remarksColor}">${grade.remarks || 'PENDING'}</span>
                        </td>
                        <td class="px-3 py-3 text-center">
                            <button onclick='editGrade(${JSON.stringify(grade).replace(/'/g, "&#39;")})'
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1 rounded-lg mr-1 transition-all text-xs">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="deleteGrade(${grade.id})"
                                class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded-lg transition-all text-xs">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });

            tbody.innerHTML = rows.join('');
            console.log('✓ Grades rendered successfully!');
        })
        .catch(error => {
            console.error('❌ Error loading grades:', error);
            tbody.innerHTML = `
                <tr>
                    <td colspan="9" class="px-6 py-8 text-center text-red-500">
                        <i class="fas fa-exclamation-triangle text-4xl mb-2 block"></i>
                        <p>Error loading grades: ${error.message}</p>
                    </td>
                </tr>
            `;
        });
}

// Handle Student Form Submission
document.getElementById('studentForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);

    fetch('api/add_student.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('studentMessage', data.message, 'success');
            this.reset();
            loadDashboardStats();
            loadStudents();
            loadAllStudents();
        } else {
            showMessage('studentMessage', data.message, 'error');
        }
    })
    .catch(error => {
        showMessage('studentMessage', 'Error adding student', 'error');
        console.error('Error:', error);
    });
});

// Handle Class Form Submission
document.getElementById('classForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);

    fetch('api/add_class.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('classMessage', data.message, 'success');
            this.reset();
            loadDashboardStats();
            loadClasses();
            loadAllClasses();
        } else {
            showMessage('classMessage', data.message, 'error');
        }
    })
    .catch(error => {
        showMessage('classMessage', 'Error adding class', 'error');
        console.error('Error:', error);
    });
});

// Handle Grades Form Submission
document.getElementById('gradesForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);

    fetch('api/add_grade.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        console.log('Add grade response:', data); // Debug log
        if (data.success) {
            showMessage('gradesMessage', data.message, 'success');
            this.reset();
            loadDashboardStats();
            // Reload grades table after a short delay to ensure database is updated
            setTimeout(() => {
                loadAllGrades();
            }, 500);
        } else {
            showMessage('gradesMessage', data.message, 'error');
        }
    })
    .catch(error => {
        showMessage('gradesMessage', 'Error adding grade', 'error');
        console.error('Error:', error);
    });
});

// Edit Student Functions
function editStudent(student) {
    console.log('Editing student:', student);

    // Set all form values
    document.getElementById('edit_student_db_id').value = student.id;
    document.getElementById('edit_student_id').value = student.student_id;
    document.getElementById('edit_student_name').value = student.student_name;
    document.getElementById('edit_student_email').value = student.email;
    document.getElementById('edit_student_phone').value = student.phone || '';

    // Set class dropdown value
    const classSelect = document.getElementById('edit_student_class');
    classSelect.value = student.class_id || '';

    // Verify the class was selected (if student has a class)
    if (student.class_id && classSelect.value != student.class_id) {
        console.warn('Class dropdown value not set correctly. Expected:', student.class_id, 'Got:', classSelect.value);
        // Try to reload classes and set value again
        fetch('api/get_classes.php')
            .then(response => response.json())
            .then(data => {
                classSelect.innerHTML = '<option value="">Select Class</option>';
                data.forEach(cls => {
                    const option = document.createElement('option');
                    option.value = cls.id;
                    option.textContent = `${cls.class_name} - ${cls.section}`;
                    if (cls.id == student.class_id) {
                        option.selected = true;
                    }
                    classSelect.appendChild(option);
                });
            });
    }

    // Show the modal
    document.getElementById('editStudentModal').classList.remove('hidden');
}

function closeEditStudentModal() {
    document.getElementById('editStudentModal').classList.add('hidden');
    document.getElementById('editStudentMessage').innerHTML = '';
}

// Delete Student
function deleteStudent(id) {
    if (confirm('Are you sure you want to delete this student? This action cannot be undone.')) {
        const formData = new FormData();
        formData.append('id', id);

        fetch('api/delete_student.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadAllStudents();
                loadDashboardStats();
                loadStudents();
                alert(data.message);
            } else {
                alert(data.message);
            }
        })
        .catch(error => {
            alert('Error deleting student');
            console.error('Error:', error);
        });
    }
}

// Edit Class Functions
function editClass(cls) {
    document.getElementById('edit_class_id').value = cls.id;
    document.getElementById('edit_class_name').value = cls.class_name;
    document.getElementById('edit_class_section').value = cls.section;
    document.getElementById('editClassModal').classList.remove('hidden');
}

function closeEditClassModal() {
    document.getElementById('editClassModal').classList.add('hidden');
    document.getElementById('editClassMessage').innerHTML = '';
}

// Delete Class
function deleteClass(id) {
    if (confirm('Are you sure you want to delete this class? This action cannot be undone.')) {
        const formData = new FormData();
        formData.append('id', id);

        fetch('api/delete_class.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadAllClasses();
                loadDashboardStats();
                loadClasses();
                alert(data.message);
            } else {
                alert(data.message);
            }
        })
        .catch(error => {
            alert('Error deleting class');
            console.error('Error:', error);
        });
    }
}

// Edit Grade Functions
function editGrade(grade) {
    console.log('Editing grade:', grade);

    // Set all form values
    document.getElementById('edit_grade_id').value = grade.id;
    document.getElementById('edit_grade_subject').value = grade.subject || 'General';
    document.getElementById('edit_prelim_course_output').value = grade.prelim_course_output;
    document.getElementById('edit_prelim_examination').value = grade.prelim_examination;
    document.getElementById('edit_midterm_course_output').value = grade.midterm_course_output;
    document.getElementById('edit_midterm_examination').value = grade.midterm_examination;
    document.getElementById('edit_finals_course_output').value = grade.finals_course_output;
    document.getElementById('edit_finals_examination').value = grade.finals_examination;

    // Set student dropdown value
    const studentSelect = document.getElementById('edit_grade_student');
    studentSelect.value = grade.student_id;

    // Verify the student was selected
    if (studentSelect.value != grade.student_id) {
        console.warn('Student dropdown value not set correctly. Expected:', grade.student_id, 'Got:', studentSelect.value);
        // Try to reload students and set value again
        fetch('api/get_students.php')
            .then(response => response.json())
            .then(data => {
                studentSelect.innerHTML = '<option value="">Select Student</option>';
                data.forEach(student => {
                    const option = document.createElement('option');
                    option.value = student.id;
                    option.textContent = student.student_name;
                    if (student.id == grade.student_id) {
                        option.selected = true;
                    }
                    studentSelect.appendChild(option);
                });
            });
    }

    // Show the modal
    document.getElementById('editGradeModal').classList.remove('hidden');
}

function closeEditGradeModal() {
    document.getElementById('editGradeModal').classList.add('hidden');
    document.getElementById('editGradeMessage').innerHTML = '';
}

// Delete Grade
function deleteGrade(id) {
    if (confirm('Are you sure you want to delete this grade? This action cannot be undone.')) {
        const formData = new FormData();
        formData.append('id', id);

        fetch('api/delete_grade.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadAllGrades();
                loadDashboardStats();
                alert(data.message);
            } else {
                alert(data.message);
            }
        })
        .catch(error => {
            alert('Error deleting grade');
            console.error('Error:', error);
        });
    }
}

// Handle Edit Student Form Submission
document.getElementById('editStudentForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);

    fetch('api/update_student.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('editStudentMessage', data.message, 'success');
            setTimeout(() => {
                closeEditStudentModal();
                loadAllStudents();
                loadDashboardStats();
                loadStudents();
            }, 1500);
        } else {
            showMessage('editStudentMessage', data.message, 'error');
        }
    })
    .catch(error => {
        showMessage('editStudentMessage', 'Error updating student', 'error');
        console.error('Error:', error);
    });
});

// Handle Edit Class Form Submission
document.getElementById('editClassForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);

    fetch('api/update_class.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('editClassMessage', data.message, 'success');
            setTimeout(() => {
                closeEditClassModal();
                loadAllClasses();
                loadDashboardStats();
                loadClasses();
            }, 1500);
        } else {
            showMessage('editClassMessage', data.message, 'error');
        }
    })
    .catch(error => {
        showMessage('editClassMessage', 'Error updating class', 'error');
        console.error('Error:', error);
    });
});

// Handle Edit Grade Form Submission
document.getElementById('editGradeForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);

    fetch('api/update_grade.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('editGradeMessage', data.message, 'success');
            setTimeout(() => {
                closeEditGradeModal();
                loadAllGrades();
                loadDashboardStats();
            }, 1500);
        } else {
            showMessage('editGradeMessage', data.message, 'error');
        }
    })
    .catch(error => {
        showMessage('editGradeMessage', 'Error updating grade', 'error');
        console.error('Error:', error);
    });
});

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    loadDashboardStats();
    loadClasses();
    loadStudents();
    loadAllStudents();
    loadAllClasses();
    loadAllGrades();

    // Restore section from URL hash (or default to dashboard)
    restoreSectionFromHash();

    // Load classes and students for edit modals
    fetch('api/get_classes.php')
        .then(response => response.json())
        .then(data => {
            const editClassSelect = document.getElementById('edit_student_class');
            editClassSelect.innerHTML = '<option value="">Select Class</option>';
            data.forEach(cls => {
                const option = document.createElement('option');
                option.value = cls.id;
                option.textContent = `${cls.class_name} - ${cls.section}`;
                editClassSelect.appendChild(option);
            });
        });

    fetch('api/get_students.php')
        .then(response => response.json())
        .then(data => {
            const editStudentSelect = document.getElementById('edit_grade_student');
            editStudentSelect.innerHTML = '<option value="">Select Student</option>';
            data.forEach(student => {
                const option = document.createElement('option');
                option.value = student.id;
                option.textContent = student.student_name;
                editStudentSelect.appendChild(option);
            });
        });
});

