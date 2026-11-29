{{-- دکمه شناور + مودال لیست سفارش + توست (سراسری) --}}
<button id="cartFab" class="mb-fab" type="button" data-bs-toggle="modal" data-bs-target="#cartModal" aria-label="لیست سفارش" hidden>
    <i class="bi bi-basket3-fill"></i>
    <span id="cartCount" class="mb-fab-badge">0</span>
    <span id="cartFabTotal" class="mb-fab-total"></span>
</button>

<div class="modal fade mb-sheet" id="cartModal" tabindex="-1" aria-labelledby="cartTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content mb-plank">
            <div class="mb-sheet-head">
                <h5 id="cartTitle" class="mb-0"><i class="bi bi-receipt"></i> لیست سفارش شما</h5>
                <button type="button" class="mb-close" data-bs-dismiss="modal" aria-label="بستن"><i class="bi bi-x-lg"></i></button>
            </div>

            <div class="modal-body">
                <label class="mb-table-row">
                    <span><i class="bi bi-hash"></i> شماره میز</span>
                    <input id="cartTable" type="text" inputmode="numeric" maxlength="3" placeholder="اختیاری">
                </label>

                <div id="cartEmpty" class="mb-empty">
                    <i class="bi bi-cup-hot"></i>
                    <p class="mb-0">هنوز چیزی انتخاب نکرده‌اید</p>
                </div>
                <ul id="cartList" class="mb-lines list-unstyled mb-0"></ul>
            </div>

            <div class="mb-sheet-foot">
                <div class="mb-total">
                    <span>جمع کل</span>
                    <strong><span id="cartTotal">۰</span> تومان</strong>
                </div>
                <p class="mb-note"><i class="bi bi-info-circle"></i> این لیست فقط روی گوشی شما ذخیره می‌شود؛ آن را به گارسون نشان دهید.</p>
                <div class="d-flex gap-2">
                    <button type="button" id="cartClear" class="mb-btn-ghost"><i class="bi bi-trash3"></i> خالی کردن</button>
                    <button type="button" class="mb-add-btn flex-grow-1 justify-content-center" data-bs-dismiss="modal">ادامه انتخاب</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="mbToast" class="mb-toast" role="status" aria-live="polite"></div>
