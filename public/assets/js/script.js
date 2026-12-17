
/* =========================================
   EDUFUN - JAVASCRIPT
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // 1. NAVIGASI HALAMAN UTAMA
    // =====================================

    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.querySelector('.home-nav-links');

    if (menuToggle && navLinks) {

        menuToggle.addEventListener('click', function () {
            navLinks.classList.toggle('show');
        });

        navLinks.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                navLinks.classList.remove('show');
            });
        });

    }


    // =====================================
    // 2. SCROLL KATEGORI
    // =====================================

    document.querySelectorAll('a[href="#kategori"]').forEach(function (link) {

        link.addEventListener('click', function () {

            const section = document.getElementById('kategori');

            if (section) {
                section.scrollIntoView({ behavior: 'smooth' });
            }

        });

    });


    // =====================================
    // 3. SCROLL TENTANG KAMI
    // =====================================

    document.querySelectorAll('a[href="#tentang"]').forEach(function (link) {

        link.addEventListener('click', function () {

            const section = document.getElementById('tentang');

            if (section) {
                section.scrollIntoView({ behavior: 'smooth' });
            }

        });

    });


    // =====================================
    // 4. SIDEBAR DASHBOARD RESPONSIVE
    // =====================================

    const dashboardMenuToggle =
        document.getElementById('dashboardMenuToggle');

    const studentSidebar =
        document.getElementById('studentSidebar') ||
        document.querySelector('.student-sidebar');

    const sidebarOverlay =
        document.getElementById('dashboardSidebarOverlay');

    function closeDashboardSidebar() {

        if (studentSidebar) {
            studentSidebar.classList.remove('show');
        }

        if (sidebarOverlay) {
            sidebarOverlay.classList.remove('active');
        }

        document.body.classList.remove('sidebar-open');

        if (dashboardMenuToggle) {
            dashboardMenuToggle.setAttribute('aria-expanded', 'false');
            dashboardMenuToggle.setAttribute('aria-label', 'Buka menu');
        }

    }

    function openDashboardSidebar() {

        if (!studentSidebar) return;

        studentSidebar.classList.add('show');

        if (sidebarOverlay) {
            sidebarOverlay.classList.add('active');
        }

        document.body.classList.add('sidebar-open');

        if (dashboardMenuToggle) {
            dashboardMenuToggle.setAttribute('aria-expanded', 'true');
            dashboardMenuToggle.setAttribute('aria-label', 'Tutup menu');
        }

    }

    if (dashboardMenuToggle && studentSidebar) {

        // Tombol hamburger
        dashboardMenuToggle.addEventListener('click', function (event) {

            event.stopPropagation();

            if (studentSidebar.classList.contains('show')) {
                closeDashboardSidebar();
            } else {
                openDashboardSidebar();
            }

        });

        // Tutup ketika menu navigasi dipilih
        studentSidebar.querySelectorAll('.sidebar-link').forEach(function (link) {

            link.addEventListener('click', function () {
                closeDashboardSidebar();
            });

        });

        // Tutup ketika overlay diklik
        if (sidebarOverlay) {

            sidebarOverlay.addEventListener('click', function () {
                closeDashboardSidebar();
            });

        }

        // Tutup dengan tombol Escape
        document.addEventListener('keydown', function (event) {

            if (event.key === 'Escape') {
                closeDashboardSidebar();
            }

        });

        // Tutup saat kembali ke layar desktop
        window.addEventListener('resize', function () {

            if (window.innerWidth > 768) {
                closeDashboardSidebar();
            }

        });

    }


    // =====================================
    // 5. PROGRESS BAR KURSUS
    // =====================================

    const progressBars = document.querySelectorAll('[data-progress]');

    progressBars.forEach(function (bar) {

        const progress = Math.min(
            100,
            Math.max(0, Number(bar.dataset.progress) || 0)
        );

        bar.style.width = progress + '%';

    });


    // =====================================
    // 6. PENCARIAN DAN FILTER KATALOG
    // =====================================

    const courseSearch = document.getElementById('courseSearch');

    const searchCourseButton =
        document.getElementById('searchCourseButton');

    const courseCards = document.querySelectorAll('.catalog-card');

    const categoryFilters =
        document.querySelectorAll('.catalog-filter');

    const noCourseResult =
        document.getElementById('noCourseResult');

    let selectedCategory = 'all';

    function filterCourses() {

        if (!courseSearch) return;

        const keyword = courseSearch.value.toLowerCase().trim();

        let visibleCount = 0;

        courseCards.forEach(function (card) {

            const title = (card.dataset.title || '').toLowerCase();

            const category =
                (card.dataset.category || '').toLowerCase();

            const matchesKeyword = title.includes(keyword);

            const matchesCategory =
                selectedCategory === 'all' ||
                category === selectedCategory;

            const isVisible = matchesKeyword && matchesCategory;

            card.hidden = !isVisible;

            if (isVisible) {
                visibleCount++;
            }

        });

        if (noCourseResult) {
            noCourseResult.hidden = visibleCount !== 0;
        }

    }

    if (courseSearch) {
        courseSearch.addEventListener('input', filterCourses);
    }

    if (searchCourseButton) {
        searchCourseButton.addEventListener('click', filterCourses);
    }

    categoryFilters.forEach(function (button) {

        button.addEventListener('click', function () {

            categoryFilters.forEach(function (item) {
                item.classList.remove('active');
            });

            button.classList.add('active');

            selectedCategory = button.dataset.category || 'all';

            filterCourses();

        });

    });


    // =====================================
    // 7. TIMER KUIS
    // =====================================

    const quizForm = document.getElementById('quizForm');

    const timerDisplay = document.getElementById('quizTimer');

    if (quizForm && timerDisplay) {

        let duration = parseInt(quizForm.dataset.duration) || 20;

        let remainingTime = duration * 60;

        let quizSubmitted = false;

        function updateTimer() {

            const minutes = Math.floor(remainingTime / 60);

            const seconds = remainingTime % 60;

            timerDisplay.textContent =
                String(minutes).padStart(2, '0') +
                ':' +
                String(seconds).padStart(2, '0');

            if (remainingTime <= 60) {
                timerDisplay.style.color = '#e74c3c';
            }

            if (remainingTime <= 0) {

                quizSubmitted = true;

                alert('Waktu kuis telah habis. Jawaban akan dikumpulkan.');

                quizForm.submit();

                return;

            }

            remainingTime--;

        }

        updateTimer();

        const timerInterval = setInterval(function () {

            if (quizSubmitted) {
                clearInterval(timerInterval);
                return;
            }

            updateTimer();

        }, 1000);

        quizForm.addEventListener('submit', function (event) {

            if (quizSubmitted) return;

            const confirmed = confirm(
                'Apakah kamu yakin ingin mengumpulkan jawaban?'
            );

            if (!confirmed) {

                event.preventDefault();

            } else {

                quizSubmitted = true;

                clearInterval(timerInterval);

            }

        });

    }

});


/* =========================================
   8. PEMILIHAN JENIS AKUN
========================================= */

function updateRoleForm() {

    const selectedRole = document.querySelector(
        'input[name="role"]:checked'
    );

    const teacherCodeGroup =
        document.querySelector('.teacher-code-group') ||
        document.getElementById('teacherCodeGroup');

    const teacherCodeInput =
        document.querySelector('input[name="teacher_code"]') ||
        document.getElementById('teacherCode');

    const roleCards = document.querySelectorAll(
        '.register-role-card, .login-role-card, .role-card'
    );

    const isTeacher =
        selectedRole && selectedRole.value === 'pengajar';

    if (teacherCodeGroup) {
        teacherCodeGroup.classList.toggle('is-visible', !!isTeacher);
    }

    if (teacherCodeInput) {

        teacherCodeInput.required = !!isTeacher;

        if (!isTeacher) {
            teacherCodeInput.value = '';
        }

    }

    roleCards.forEach(function (card) {

        const radio = card.querySelector('input[name="role"]');

        if (radio) {
            card.classList.toggle('selected', radio.checked);
        }

    });

}
