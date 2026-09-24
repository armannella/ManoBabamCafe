document.addEventListener('DOMContentLoaded', function () {
    const button = document.getElementById('mobileMenuButton');
    const sidebar = document.querySelector('.admin-sidebar');
    // اضافه کردن متغیر لایه تاریک
    const overlay = document.getElementById('sidebarOverlay');

    if (button && sidebar) {
        // باز و بسته کردن سایدبار با دکمه همبرگری
        button.addEventListener('click', function () {
            sidebar.classList.toggle('open');
            if (overlay) overlay.classList.toggle('show');
        });
    }

    // بستن سایدبار با کلیک روی فضای تاریک بیرون (مخصوص موبایل)
    if (overlay) {
        overlay.addEventListener('click', function () {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
        });
    }

    // تایید حذف (کد اصلی خودت)
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function (event) {
            const confirmed = confirm(
                'آیا مطمئن هستید که می‌خواهید این مورد را حذف کنید؟'
            );
            if (!confirmed) {
                event.preventDefault();
            }
        });
    });
});