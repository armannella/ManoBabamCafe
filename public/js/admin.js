document.addEventListener('DOMContentLoaded', function () {

    const button = document.getElementById('mobileMenuButton');

    const sidebar = document.querySelector('.admin-sidebar');


    if (button && sidebar) {

        button.addEventListener('click', function () {

            sidebar.classList.toggle('open');

        });

    }


    // تایید حذف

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