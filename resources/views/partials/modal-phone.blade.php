<div class="modal fade" id="phoneModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content wood-modal-content border-0">
            
            
            <div>
                
                <button type="button" class="wood-modal-close" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            
            <div class="wood-modal-body">
                
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="wood-item-title mb-0 fs-4">باشگاه مشتریان</h3>
                </div>

                <p class="wood-item-price mb-0 fs-4">شماره تلفن خود را وارد کنید تا در جریان تخفیف ها و ایونت های کافه قرار بگیرید</p>
                
                <div class="align-items-center my-3">
                    <form action="{{ route('user.phone') }}" method="post">
                        @csrf
                        <input type="tel" class="form-control input-phone fs-2" name="phone" id="phone" placeholder="09123456789" minlength="11" maxlength="11">
                        <button type="submit" class="btn-wood btn-wood-secondary w-100 my-4">ثبت شماره تلفن</button>
                    </form>
                </div>
                
                

                <div class="mt-4">

                    <button type="button" class="btn-wood btn-wood-secondary w-100" data-bs-dismiss="modal">
                        بازگشت
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>