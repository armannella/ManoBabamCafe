<div class="modal fade" id="phoneModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content wood-modal-content border-0">
            <button type="button" class="wood-modal-close" data-bs-dismiss="modal" aria-label="بستن"><i class="bi bi-x-lg"></i></button>
            <div class="wood-modal-body">
                <h3 class="wood-item-title mb-3 fs-4">باشگاه مشتریان</h3>
                <p class="wood-item-price mb-0 fs-5">شماره تلفن خود را وارد کنید تا در جریان تخفیف‌ها و ایونت‌های کافه قرار بگیرید</p>

                <form action="{{ route('user.phone') }}" method="post" class="my-3">
                    @csrf
                    <input type="tel" class="form-control input-phone fs-3 text-center" dir="ltr" name="phone" id="phone"
                           placeholder="09123456789" inputmode="numeric" autocomplete="tel" maxlength="11" required>
                    <button type="submit" class="btn-wood btn-wood-secondary w-100 my-3">ثبت شماره تلفن</button>
                </form>

                <button type="button" class="btn-wood btn-wood-secondary w-100" data-bs-dismiss="modal">بازگشت</button>
            </div>
        </div>
    </div>
</div>
