/**
 * VictorShop Frontend Interaction Script (Vanilla JS)
 * - Handles duration switcher (1 / 3 / 12 months) on service detail page
 * - Handles "Mua qua Zalo" and general Zalo buttons via POST /go-zalo
 * - Copies sample message to clipboard and opens Zalo in a new tab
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
                    actionButtonText.textContent = rawPrice ? 'Mua qua Zalo' : 'Hỏi giá qua Zalo';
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

    // 4. Intercept all POST /go-zalo forms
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

            // Open blank window synchronously on user gesture to avoid popup blockers
            const zaloTab = window.open('about:blank', '_blank');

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
                    if (zaloTab) zaloTab.close();
                    showToast('Bạn thao tác quá nhanh. Vui lòng đợi ít giây rồi thử lại.');
                    return;
                }

                if (!response.ok) {
                    throw new Error('Request failed');
                }

                const data = await response.json();
                const copied = await copyToClipboard(data.message || '');

                if (copied && data.message) {
                    showToast(`Đã sao chép tin nhắn: "${data.message}". Hãy dán vào khung chat Zalo.`);
                }

                const targetUrl = data.zalo_url || 'https://zalo.me/0901809114';
                if (zaloTab) {
                    zaloTab.location.href = targetUrl;
                } else {
                    window.location.href = targetUrl;
                }
            } catch (_) {
                const fallbackPhone = form.getAttribute('data-fallback-zalo') || '0901809114';
                const fallbackUrl = `https://zalo.me/${fallbackPhone}`;
                if (zaloTab) {
                    zaloTab.location.href = fallbackUrl;
                } else {
                    window.location.href = fallbackUrl;
                }
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                }
            }
        });
    });
});
