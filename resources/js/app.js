/**
 * VictorShop Frontend & Admin Interaction Script (Vanilla JS)
 * - Handles duration switcher (1 / 3 / 12 months) on service detail page
 * - Handles "Mua qua Zalo" and general Zalo buttons via POST /go-zalo
 * - Copies sample message to clipboard and opens Zalo in a new tab
 * - Handles "+ Thêm gói dịch vụ mới" dynamic card builder in Admin service edit page
 */

document.addEventListener('DOMContentLoaded', () => {
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

    // 1. Toast helper for clipboard feedback
    const showToast = (text) => {
        let toast = document.getElementById('vs-toast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'vs-toast';
            toast.setAttribute('role', 'status');
            toast.setAttribute('aria-live', 'polite');
            toast.className = 'fixed bottom-20 left-1/2 -translate-x-1/2 z-50 max-w-md w-[92%] bg-[#16202E] text-white text-sm px-4 py-3 rounded-[10px] border border-[#E3E8EF]/20 shadow-sm transition-opacity duration-150 opacity-0 pointer-events-none';
            document.body.appendChild(toast);
        }
        toast.textContent = text;
        toast.classList.remove('opacity-0');
        toast.classList.add('opacity-100');

        clearTimeout(window.__vsToastTimer);
        window.__vsToastTimer = setTimeout(() => {
            toast.classList.remove('opacity-100');
            toast.classList.add('opacity-0');
        }, 3800);
    };

    // 2. Copy text to clipboard safely
    const copyToClipboard = async (text) => {
        if (!text) return false;
        try {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                await navigator.clipboard.writeText(text);
                return true;
            }
        } catch (_) {
            // Fallback to textarea
        }

        try {
            const textarea = document.createElement('textarea');
            textarea.value = text;
            textarea.style.position = 'fixed';
            textarea.style.opacity = '0';
            document.body.appendChild(textarea);
            textarea.select();
            const ok = document.execCommand('copy');
            document.body.removeChild(textarea);
            return ok;
        } catch (_) {
            return false;
        }
    };

    // 3. Duration selector (1 / 3 / 12 months) on service detail page
    const durationButtons = document.querySelectorAll('[data-duration-select]');
    if (durationButtons.length > 0) {
        const updateDurationUI = (selectedMonths) => {
            durationButtons.forEach((btn) => {
                const months = btn.getAttribute('data-duration-select');
                const isSelected = months === String(selectedMonths);

                if (isSelected) {
                    btn.classList.add('bg-[#0068FF]', 'text-white', 'border-[#0068FF]');
                    btn.classList.remove('bg-white', 'text-[#16202E]', 'border-[#E3E8EF]');
                    btn.setAttribute('aria-pressed', 'true');
                } else {
                    btn.classList.remove('bg-[#0068FF]', 'text-white', 'border-[#0068FF]');
                    btn.classList.add('bg-white', 'text-[#16202E]', 'border-[#E3E8EF]');
                    btn.setAttribute('aria-pressed', 'false');
                }
            });

            document.querySelectorAll('[data-plan-card]').forEach((card) => {
                const isOutOfStock = card.getAttribute('data-out-of-stock') === '1';
                const priceKey = `data-price-${selectedMonths}m`;
                const formattedPrice = card.getAttribute(priceKey) || 'Liên hệ';
                const rawPrice = card.getAttribute(`data-raw-price-${selectedMonths}m`) || '';

                const priceDisplay = card.querySelector('[data-plan-price-display]');
                const durationLabel = card.querySelector('[data-plan-duration-label]');
                const durationInput = card.querySelector('input[name="duration"]');
                const actionButtonText = card.querySelector('[data-plan-btn-text]');

                if (priceDisplay) {
                    priceDisplay.textContent = formattedPrice;
                }

                if (durationLabel) {
                    durationLabel.textContent = rawPrice ? `/ ${selectedMonths} tháng` : 'Báo giá trực tiếp qua Zalo';
                }

                if (durationInput) {
                    durationInput.value = String(selectedMonths);
                }

                if (actionButtonText) {
                    if (isOutOfStock) {
                        actionButtonText.textContent = 'Đặt trước qua Zalo';
                    } else {
                        actionButtonText.textContent = rawPrice ? 'Mua qua Zalo' : 'Hỏi giá qua Zalo';
                    }
                }
            });
        };

        durationButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const months = btn.getAttribute('data-duration-select') || '1';
                updateDurationUI(months);
            });
        });
    }

    // 4. Zalo Checkout Confirmation Modal + Intercept all POST /go-zalo forms
    const zaloModal = document.getElementById('vs-zalo-modal');
    const zaloModalMessage = document.getElementById('vs-zalo-modal-message');
    const zaloModalPhone = document.getElementById('vs-zalo-modal-phone');
    const zaloOpenLink = document.getElementById('vs-zalo-open-link');
    const zaloQrImg = document.getElementById('vs-zalo-qr-img');
    const zaloCopyBtn = document.getElementById('vs-zalo-copy-btn');
    const zaloCopyStatus = document.getElementById('vs-zalo-copy-status');

    const openZaloModal = ({ message, zaloUrl, zaloPhone, copied }) => {
        if (!zaloModal) {
            window.open(zaloUrl, '_blank');
            return;
        }

        if (zaloModalMessage) {
            zaloModalMessage.value = message || 'Chào VictorShop, mình cần tư vấn mua gói dịch vụ tài khoản số.';
        }
        if (zaloModalPhone && zaloPhone) {
            zaloModalPhone.textContent = zaloPhone;
        }
        if (zaloOpenLink && zaloUrl) {
            zaloOpenLink.href = zaloUrl;
        }
        if (zaloQrImg && zaloUrl) {
            zaloQrImg.src = `https://api.qrserver.com/v1/create-qr-code/?size=180x180&margin=8&data=${encodeURIComponent(zaloUrl)}`;
        }
        if (zaloCopyStatus) {
            zaloCopyStatus.textContent = copied ? '✓ Đã tự động sao chép tin nhắn' : 'Hãy bấm "Sao chép lại" bên dưới';
        }

        zaloModal.classList.remove('hidden');
        zaloModal.classList.add('flex');
    };

    const closeZaloModal = () => {
        if (!zaloModal) return;
        zaloModal.classList.add('hidden');
        zaloModal.classList.remove('flex');
    };

    document.querySelectorAll('[data-close-zalo-modal]').forEach((btn) => {
        btn.addEventListener('click', closeZaloModal);
    });

    if (zaloModal) {
        zaloModal.addEventListener('click', (event) => {
            if (event.target === zaloModal) {
                closeZaloModal();
            }
        });
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeZaloModal();
        }
    });

    if (zaloCopyBtn && zaloModalMessage) {
        zaloCopyBtn.addEventListener('click', async () => {
            const ok = await copyToClipboard(zaloModalMessage.value);
            if (zaloCopyStatus) {
                zaloCopyStatus.textContent = ok ? '✓ Đã sao chép thành công!' : 'Không thể sao chép tự động';
            }
            showToast('Đã sao chép nội dung tin nhắn vào bộ nhớ tạm.');
        });
    }

    const urlParams = new URLSearchParams(window.location.search);
    const utmSource = urlParams.get('utm_source') || '';
    const utmCampaign = urlParams.get('utm_campaign') || '';

    document.querySelectorAll('form[data-go-zalo-form]').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn && submitBtn.disabled) {
                return;
            }

            if (submitBtn) {
                submitBtn.disabled = true;
            }

            const formData = new FormData(form);
            if (utmSource && !formData.get('utm_source')) {
                formData.set('utm_source', utmSource);
            }
            if (utmCampaign && !formData.get('utm_campaign')) {
                formData.set('utm_campaign', utmCampaign);
            }
            if (!formData.get('referrer')) {
                formData.set('referrer', document.referrer || window.location.href);
            }

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: formData,
                });

                if (response.status === 429) {
                    showToast('Bạn thao tác quá nhanh. Vui lòng đợi ít giây rồi thử lại.');
                    return;
                }

                if (!response.ok) {
                    throw new Error('Request failed');
                }

                const data = await response.json();
                const message = data.message || 'Chào VictorShop, mình cần tư vấn mua gói dịch vụ tài khoản số.';
                const targetUrl = data.zalo_url || 'https://zalo.me/0901809114';
                const targetPhone = data.zalo_phone || '0901809114';
                const copied = await copyToClipboard(message);

                openZaloModal({
                    message,
                    zaloUrl: targetUrl,
                    zaloPhone: targetPhone,
                    copied,
                });
            } catch (_) {
                const fallbackPhone = form.getAttribute('data-fallback-zalo') || '0901809114';
                const fallbackUrl = `https://zalo.me/${fallbackPhone}`;
                openZaloModal({
                    message: 'Chào VictorShop, mình cần tư vấn mua gói dịch vụ tài khoản số.',
                    zaloUrl: fallbackUrl,
                    zaloPhone: fallbackPhone,
                    copied: false,
                });
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                }
            }
        });
    });

    // 5. Admin: Instant image preview on file input change + Dynamic "+ Thêm gói dịch vụ mới" builder
    document.addEventListener('change', (event) => {
        const input = event.target;
        if (!input || input.tagName !== 'INPUT' || input.type !== 'file') {
            return;
        }
        const previewSelector = input.getAttribute('data-image-preview-target');
        if (!previewSelector || !input.files || !input.files[0]) {
            return;
        }
        const img = document.querySelector(previewSelector);
        if (img) {
            img.src = URL.createObjectURL(input.files[0]);
            img.classList.remove('hidden');
        }
    });

    const addPlanBtn = document.getElementById('add-new-plan-btn');
    const plansContainer = document.getElementById('plans-grid-container');
    if (addPlanBtn && plansContainer) {
        addPlanBtn.addEventListener('click', () => {
            const nextIndex = parseInt(plansContainer.getAttribute('data-next-index') || '100', 10);
            plansContainer.setAttribute('data-next-index', String(nextIndex + 1));

            const card = document.createElement('div');
            card.className = 'bg-[#F5F7FA] border border-[#0068FF] rounded-[10px] p-4 space-y-3';
            card.setAttribute('data-plan-editor-card', '1');
            card.innerHTML = `
                <input type="hidden" name="plans[${nextIndex}][tier]" value="pro">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold text-[#0068FF]">Loại gói mới</span>
                    <div class="flex items-center gap-3">
                        <label class="inline-flex items-center gap-1 text-xs font-medium text-[#16202E] cursor-pointer">
                            <input type="checkbox" name="plans[${nextIndex}][is_active]" value="1" checked>
                            <span>Hiện</span>
                        </label>
                        <button type="button" data-remove-new-plan class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">
                            Hủy gói mới
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-[#16202E] mb-1">Tên loại gói dịch vụ mới *</label>
                    <input type="text" name="plans[${nextIndex}][name]" required placeholder="VD: Gói 1 tháng BHF, Gói 1 năm..." class="w-full h-9 px-3 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none font-semibold">
                </div>

                <div class="bg-white border border-[#E3E8EF] rounded-[8px] p-2.5">
                    <label class="block text-xs font-medium text-[#16202E] mb-1.5">Ảnh riêng của gói (tùy chọn)</label>
                    <input type="file" name="plans[${nextIndex}][image]" accept=".jpg,.jpeg,.png,.webp" class="w-full text-xs text-[#16202E] file:mr-2 file:py-1 file:px-2 file:rounded-[6px] file:border file:border-[#E3E8EF] file:text-xs file:font-medium file:bg-[#F5F7FA] file:text-[#16202E]">
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-medium text-[#16202E] mb-1">Giá bán (VNĐ)</label>
                        <input type="number" min="0" step="1000" name="plans[${nextIndex}][price_1m]" placeholder="Để trống = Liên hệ" class="w-full h-9 px-2.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none font-semibold text-[#0068FF]">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#16202E] mb-1">Số lượng (Kho)</label>
                        <input type="number" min="0" step="1" name="plans[${nextIndex}][stock]" placeholder="∞ (Trống)" class="w-full h-9 px-2.5 text-xs bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none font-semibold">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-medium text-[#16202E] mb-1">Nhãn thời hạn (tùy chọn)</label>
                        <input type="text" name="plans[${nextIndex}][duration_label]" placeholder="VD: 7 ngày, 1 tháng..." class="w-full h-9 px-2.5 text-xs bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#16202E] mb-1">Nhãn bảo hành (tùy chọn)</label>
                        <input type="text" name="plans[${nextIndex}][warranty_label]" placeholder="VD: BHF, BH 3 ngày..." class="w-full h-9 px-2.5 text-xs bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-[#16202E] mb-1">Ghi chú / Mô tả riêng của loại gói này</label>
                    <input type="text" name="plans[${nextIndex}][description]" placeholder="Ghi chú thêm cho gói này..." class="w-full h-9 px-3 text-xs bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-[#16202E] mb-1">Chi tiết / Quyền lợi riêng (mỗi dòng 1 ý)</label>
                    <textarea name="plans[${nextIndex}][features_text]" rows="3" placeholder="Mỗi dòng 1 quyền lợi hoặc lưu ý riêng..." class="w-full p-2.5 text-xs bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"></textarea>
                </div>
            `;

            const removeBtn = card.querySelector('[data-remove-new-plan]');
            if (removeBtn) {
                removeBtn.addEventListener('click', () => {
                    card.remove();
                });
            }

            plansContainer.appendChild(card);
            const nameInput = card.querySelector('input[type="text"]');
            if (nameInput) {
                nameInput.focus();
            }
        });
    }
});
