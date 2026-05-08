/* ============================================================
   TaskFlow - Main JS
   ============================================================ */

const TASKFLOW_TASKS = Array.isArray(window.TASKFLOW_TASKS) ? window.TASKFLOW_TASKS : [];

const STATUS_LABELS = {
    pending: 'Pending',
    inprogress: 'In Progress',
    completed: 'Completed',
    overdue: 'Overdue'
};

document.addEventListener('DOMContentLoaded', () => {
    setupDarkMode();
    setupMobileSidebar();
    setupNotifications();
    setupActiveNav();
    setupModals();
    setupTaskDetailsModal();
    animateCounters();
    buildMiniCalendar();
    buildFullCalendar();
    buildCharts();
    filterHistory();
});

function setupDarkMode() {
    const darkBtn = document.getElementById('darkModeToggle');
    if (!darkBtn) return;

    if (localStorage.getItem('darkMode') === '1') {
        document.body.classList.add('dark-mode');
        darkBtn.innerHTML = '<i class="bi bi-sun-fill"></i>';
    }

    darkBtn.addEventListener('click', () => {
        document.body.classList.toggle('dark-mode');
        const isDark = document.body.classList.contains('dark-mode');
        localStorage.setItem('darkMode', isDark ? '1' : '0');
        darkBtn.innerHTML = isDark
            ? '<i class="bi bi-sun-fill"></i>'
            : '<i class="bi bi-moon-fill"></i>';
    });
}

function setupMobileSidebar() {
    const menuBtn = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    if (!menuBtn || !sidebar) return;

    menuBtn.addEventListener('click', e => {
        e.stopPropagation();
        sidebar.classList.toggle('open');
    });

    sidebar.addEventListener('click', e => e.stopPropagation());

    document.addEventListener('click', e => {
        if (!sidebar.contains(e.target) && !menuBtn.contains(e.target)) {
            sidebar.classList.remove('open');
        }
    });
}

function setupNotifications() {
    const toggle = document.getElementById('notificationToggle');
    const menu = document.getElementById('notificationMenu');
    if (!toggle || !menu) return;

    toggle.addEventListener('click', e => {
        e.stopPropagation();
        const isOpen = menu.classList.toggle('open');
        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        menu.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
    });

    menu.addEventListener('click', e => e.stopPropagation());

    document.addEventListener('click', () => {
        menu.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
        menu.setAttribute('aria-hidden', 'true');
    });
}

function setupActiveNav() {
    const currentPage = window.location.pathname.split('/').pop() || 'index.php';
    document.querySelectorAll('#sidebar nav ul li a').forEach(link => {
        if (link.getAttribute('href') === currentPage) link.classList.add('active');
    });
}

function setupModals() {
    document.querySelectorAll('[data-modal-open]').forEach(btn => {
        btn.addEventListener('click', () => {
            const modal = document.getElementById(btn.dataset.modalOpen);
            if (modal) modal.classList.add('open');
        });
    });

    document.querySelectorAll('.modal-close, [data-modal-close]').forEach(btn => {
        btn.addEventListener('click', () => {
            const modal = btn.closest('.modal-overlay');
            if (modal) modal.classList.remove('open');
        });
    });

    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', e => {
            if (e.target === overlay) overlay.classList.remove('open');
        });
    });
}

function setupTaskDetailsModal() {
    const modal = document.getElementById('viewTaskModal');
    if (!modal) return;

    document.querySelectorAll('.task-view-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const setText = (id, value) => {
                const el = document.getElementById(id);
                if (el) el.textContent = value || 'None';
            };
            setText('modalTaskTitle', btn.dataset.title);
            setText('modalTaskStatus', btn.dataset.status);
            setText('modalTaskPriority', btn.dataset.priority);
            setText('modalTaskDate', btn.dataset.date);
            setText('modalTaskDescription', btn.dataset.description || 'No description added.');
            modal.classList.add('open');
        });
    });
}

function animateCounters() {
    document.querySelectorAll('.stat-value[data-count]').forEach(el => {
        const target = parseInt(el.dataset.count, 10) || 0;
        if (target === 0) {
            el.textContent = '0';
            return;
        }
        let current = 0;
        const step = Math.max(1, Math.ceil(target / 40));
        const timer = setInterval(() => {
            current = Math.min(current + step, target);
            el.textContent = current;
            if (current >= target) clearInterval(timer);
        }, 25);
    });
}

function getTaskDateParts(dateStr) {
    if (!dateStr) return null;
    const parts = dateStr.split('-').map(Number);
    if (parts.length !== 3 || parts.some(Number.isNaN)) return null;
    return { year: parts[0], month: parts[1] - 1, day: parts[2] };
}

function tasksForDate(year, month, day) {
    return TASKFLOW_TASKS.filter(task => {
        const parts = getTaskDateParts(task.date);
        return parts && parts.year === year && parts.month === month && parts.day === day;
    });
}

function renderCalendar(grid, monthLabel, year, month, options = {}) {
    grid.innerHTML = '';

    const compact = options.compact === true;
    const dayNames = compact
        ? ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']
        : ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

    dayNames.forEach(day => {
        const header = document.createElement('div');
        header.className = 'cal-day-header';
        header.textContent = day;
        grid.appendChild(header);
    });

    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    const prevDays = new Date(year, month, 0).getDate();
    const today = new Date();

    for (let i = firstDay - 1; i >= 0; i--) {
        const cell = document.createElement('div');
        cell.className = 'cal-day other-month';
        cell.innerHTML = `<div class="day-num">${prevDays - i}</div>`;
        grid.appendChild(cell);
    }

    for (let day = 1; day <= daysInMonth; day++) {
        const cell = document.createElement('div');
        const isToday = day === today.getDate() && month === today.getMonth() && year === today.getFullYear();
        const dayTasks = tasksForDate(year, month, day);
        cell.className = `cal-day${isToday ? ' today' : ''}${dayTasks.length ? ' has-events' : ''}`;
        cell.innerHTML = `<div class="day-num">${day}</div>`;

        const limit = compact ? 2 : 4;
        dayTasks.slice(0, limit).forEach(task => {
            const event = document.createElement('div');
            event.className = `cal-event ev-${task.status || 'pending'}`;
            event.title = task.title;
            event.textContent = task.title;
            cell.appendChild(event);
        });

        if (dayTasks.length > limit) {
            const more = document.createElement('div');
            more.className = 'cal-event ev-pending';
            more.textContent = `+${dayTasks.length - limit} more`;
            cell.appendChild(more);
        }

        grid.appendChild(cell);
    }

    const totalCells = firstDay + daysInMonth;
    const trailingCells = (7 - (totalCells % 7)) % 7;
    for (let day = 1; day <= trailingCells; day++) {
        const cell = document.createElement('div');
        cell.className = 'cal-day other-month';
        cell.innerHTML = `<div class="day-num">${day}</div>`;
        grid.appendChild(cell);
    }

    if (monthLabel) {
        monthLabel.textContent = new Date(year, month, 1).toLocaleDateString('en-US', {
            month: 'long',
            year: 'numeric'
        });
    }
}

function buildMiniCalendar() {
    const grid = document.getElementById('miniCalendarGrid');
    if (!grid) return;

    const monthLabel = document.getElementById('miniCalMonthLabel');
    const now = new Date();
    let year = now.getFullYear();
    let month = now.getMonth();

    const render = () => renderCalendar(grid, monthLabel, year, month, { compact: true });

    render();
    document.getElementById('miniCalPrev')?.addEventListener('click', () => {
        month--;
        if (month < 0) { month = 11; year--; }
        render();
    });
    document.getElementById('miniCalNext')?.addEventListener('click', () => {
        month++;
        if (month > 11) { month = 0; year++; }
        render();
    });
}

function buildFullCalendar() {
    const grid = document.getElementById('fullCalendarGrid');
    if (!grid) return;

    const monthLabel = document.getElementById('fullCalMonthLabel');
    const now = new Date();
    let year = now.getFullYear();
    let month = now.getMonth();

    const render = () => renderCalendar(grid, monthLabel, year, month, { compact: false });

    render();
    document.getElementById('fullCalPrev')?.addEventListener('click', () => {
        month--;
        if (month < 0) { month = 11; year--; }
        render();
    });
    document.getElementById('fullCalNext')?.addEventListener('click', () => {
        month++;
        if (month > 11) { month = 0; year++; }
        render();
    });
}

function buildCharts() {
    if (typeof Chart === 'undefined' || TASKFLOW_TASKS.length === 0) return;

    const statusCtx = document.getElementById('taskStatusChart');
    if (statusCtx) {
        const statusOrder = ['completed', 'inprogress', 'pending', 'overdue'];
        const statusCounts = statusOrder.map(status => TASKFLOW_TASKS.filter(task => task.status === status).length);
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: statusOrder.map(status => STATUS_LABELS[status]),
                datasets: [{
                    data: statusCounts,
                    backgroundColor: ['#28a745', '#17a2b8', '#ffc107', '#dc3545'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { padding: 16, font: { family: 'Poppins', size: 12 } }
                    }
                }
            }
        });
    }

    const dueDateCtx = document.getElementById('weeklyTaskChart');
    if (dueDateCtx) {
        const nextDays = [];
        const today = new Date();
        for (let i = 0; i < 7; i++) {
            const date = new Date(today);
            date.setDate(today.getDate() + i);
            const key = date.toISOString().slice(0, 10);
            nextDays.push({
                label: date.toLocaleDateString('en-US', { weekday: 'short' }),
                key
            });
        }

        new Chart(dueDateCtx, {
            type: 'bar',
            data: {
                labels: nextDays.map(day => day.label),
                datasets: [{
                    label: 'Due tasks',
                    data: nextDays.map(day => TASKFLOW_TASKS.filter(task => task.date === day.key).length),
                    backgroundColor: '#3b8dd5',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { family: 'Poppins' } } },
                    y: { beginAtZero: true, precision: 0, ticks: { font: { family: 'Poppins' }, stepSize: 1 } }
                }
            }
        });
    }
}

function filterHistory() {
    const table = document.getElementById('historyTable');
    if (!table) return;

    const search = document.getElementById('histSearch')?.value.toLowerCase() || '';
    let visible = 0;

    table.querySelectorAll('tbody tr').forEach(row => {
        const matches = row.textContent.toLowerCase().includes(search);
        row.style.display = matches ? '' : 'none';
        if (matches) visible++;
    });

    const countLabel = document.getElementById('visibleTaskCount');
    if (countLabel) {
        countLabel.textContent = `${visible} task${visible === 1 ? '' : 's'}`;
    }
}
