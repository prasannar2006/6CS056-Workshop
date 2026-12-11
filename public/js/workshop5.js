(() => {
    const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;',
    })[character]);

    function initializeCourseSearch() {
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        if (!searchInput || !courseResults || searchInput.dataset.initialized === 'true') return;
        searchInput.dataset.initialized = 'true';

        const status = document.querySelector('#course-search-status');
        const count = document.querySelector('#course-count');
        const pagination = document.querySelector('#course-pagination');
        const filters = document.querySelector('#course-filters');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
        let searchTimeout = null;
        let courseController = null;

        const buildTableRow = (course) => `
            <tr>
                <td><div class="person"><div class="avatar">${escapeHtml(String(course.name).slice(0, 1).toUpperCase())}</div><div><div class="person-name">${escapeHtml(course.name)}</div></div></div></td>
                <td>${escapeHtml(course.duration)} ${Number(course.duration) === 1 ? 'week' : 'weeks'}</td>
                <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                <td><span class="tag">${escapeHtml(course.difficulty)}</span></td>
                <td><span class="tag">${Number(course.students_count) || 0}</span></td>
                <td><span class="tag ${course.is_active ? 'active' : 'inactive'}">${course.is_active ? '● Active' : '○ Inactive'}</span></td>
                <td><div class="actions">
                    <a class="icon-link" href="/courses/${Number(course.id)}">View</a>
                    <a class="icon-link" href="/courses/${Number(course.id)}/edit">Edit</a>
                    <form action="/courses/${Number(course.id)}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this course?')">
                        <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="icon-link">Delete</button>
                    </form>
                </div></td>
            </tr>`;

        async function searchCourses(search) {
            courseController?.abort();
            courseController = new AbortController();
            const parameters = new URLSearchParams({ search });
            const difficulty = filters?.querySelector('[name="difficulty"]')?.value;
            const courseStatus = filters?.querySelector('[name="status"]')?.value;
            if (difficulty) parameters.set('difficulty', difficulty);
            if (courseStatus) parameters.set('status', courseStatus);

            status.textContent = 'Searching courses…';
            try {
                const response = await fetch(`${courseResults.dataset.searchUrl}?${parameters}`, {
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                    signal: courseController.signal,
                });
                if (!response.ok) throw new Error(`Search failed (${response.status}). Please try again.`);
                const data = await response.json();
                if (!Array.isArray(data.courses)) throw new Error('The server returned an unexpected response.');

                courseResults.innerHTML = data.courses.length
                    ? data.courses.map(buildTableRow).join('')
                    : '<tr><td colspan="7">No courses found.</td></tr>';
                count.textContent = `${data.courses.length} ${data.courses.length === 1 ? 'course' : 'courses'}`;
                status.textContent = '';
                if (pagination) {
                    pagination.hidden = true;
                    pagination.style.display = 'none';
                }
            } catch (error) {
                if (error.name === 'AbortError') return;
                courseResults.innerHTML = '<tr><td colspan="7">Courses could not be loaded. Check your connection and try again.</td></tr>';
                status.textContent = error.message || 'Unable to search courses.';
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            courseController?.abort();
            const search = this.value.trim();
            status.textContent = search ? 'Waiting to search…' : '';
            searchTimeout = setTimeout(() => searchCourses(search), 300);
        });
    }

    function initializeStudentSearch() {
        const searchInput = document.querySelector('#student-search');
        const tableBody = document.querySelector('#student-table-body');
        if (!searchInput || !tableBody || searchInput.dataset.initialized === 'true') return;
        searchInput.dataset.initialized = 'true';

        const previousButton = document.querySelector('#student-previous');
        const nextButton = document.querySelector('#student-next');
        const pageLabel = document.querySelector('#student-page');
        const status = document.querySelector('#student-search-status');
        const count = document.querySelector('#student-count');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let searchTimeout = null;

        function renderStudents(data) {
            if (!data.students.length) {
                return '<tr><td colspan="6">No students found.</td></tr>';
            }

            return data.students.map((student) => `
                <tr>
                    <td><div class="person"><div class="avatar">${escapeHtml(String(student.name).slice(0, 1).toUpperCase())}</div><div><div class="person-name">${escapeHtml(student.name)}</div><div class="person-sub">${escapeHtml(student.email)}</div></div></div></td>
                    <td>${escapeHtml(student.phone)}</td>
                    <td><span class="tag">${Number(student.courses_count) || 0}</span></td>
                    <td>${escapeHtml(student.date_of_birth)}</td>
                    <td>${escapeHtml(student.created_at)}</td>
                    <td><div class="actions">
                        <a class="icon-link" href="/students/${Number(student.id)}">View</a>
                        <a class="icon-link" href="/students/${Number(student.id)}/edit">Edit</a>
                        <form action="/students/${Number(student.id)}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this student?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="icon-link">Delete</button>
                        </form>
                    </div></td>
                </tr>`).join('');
        }

        function updateStudentPagination(currentPage, lastPage) {
            previousButton.disabled = currentPage === 1;
            nextButton.disabled = currentPage >= lastPage;
            pageLabel.textContent = `Page ${currentPage} of ${lastPage}`;
        }

        async function loadStudents(page = 1) {
            studentController?.abort();
            studentController = new AbortController();
            const parameters = new URLSearchParams({ page: String(page) });
            const search = searchInput.value.trim();
            if (search) parameters.set('search', search);
            status.textContent = 'Loading students…';

            try {
                const response = await fetch(`${tableBody.dataset.dataUrl}?${parameters}`, {
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                    signal: studentController.signal,
                });
                if (!response.ok) throw new Error(`Student request failed (${response.status}). Please try again.`);
                const data = await response.json();
                if (!Array.isArray(data.students) || !Number.isInteger(data.current_page) || !Number.isInteger(data.last_page)) {
                    throw new Error('The server returned an unexpected response.');
                }

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                tableBody.innerHTML = renderStudents(data);
                count.textContent = `${Number(data.total) || 0} ${(Number(data.total) || 0) === 1 ? 'student' : 'students'}`;
                status.textContent = '';
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') return;
                tableBody.innerHTML = '<tr><td colspan="6">Students could not be loaded. Check your connection and try again.</td></tr>';
                count.textContent = 'Unable to load students';
                status.textContent = error.message || 'Unable to load students.';
            }
        }

        previousButton.addEventListener('click', () => {
            if (currentStudentPage > 1) loadStudents(currentStudentPage - 1);
        });
        nextButton.addEventListener('click', () => {
            if (currentStudentPage < lastStudentPage) loadStudents(currentStudentPage + 1);
        });
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            studentController?.abort();
            status.textContent = this.value.trim() ? 'Waiting to search…' : '';
            searchTimeout = setTimeout(() => loadStudents(1), 300);
        });

        loadStudents(1);
    }

    function initializeWorkshop5Pages() {
        initializeCourseSearch();
        initializeStudentSearch();
    }

    document.addEventListener('DOMContentLoaded', initializeWorkshop5Pages);
    window.addEventListener('workshop:page-rendered', initializeWorkshop5Pages);
})();
