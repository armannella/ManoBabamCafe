document.addEventListener('DOMContentLoaded', function () {

    const buttons = document.querySelectorAll('.category-btn');
    const items = document.querySelectorAll('.menu-item-wrapper');

    buttons.forEach(button => {

        button.addEventListener('click', function () {

            const category = this.dataset.category;

            buttons.forEach(btn => {
                btn.classList.remove('active');
            });

            this.classList.add('active');


            items.forEach(item => {

                const itemCategory = item.dataset.category;

                if (
                    category === 'all' ||
                    itemCategory === category
                ) {
                    item.classList.remove('d-none');
                } else {
                    item.classList.add('d-none');
                }

            });

        });

    });

});