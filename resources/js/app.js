import lottie from 'lottie-web';

// Shared RedMate accessible UI behaviors & Lottie animations
document.addEventListener('DOMContentLoaded', () => {
    // Password visibility toggle
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-toggle-password');
            const input = document.getElementById(targetId);
            if (!input) return;

            const isShown = input.type === 'text';
            input.type = isShown ? 'password' : 'text';
            btn.setAttribute('aria-pressed', String(!isShown));
            btn.setAttribute('aria-label', isShown ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');

            const eyeOpen = btn.querySelector('[data-eye-open]');
            const eyeClosed = btn.querySelector('[data-eye-closed]');
            if (eyeOpen && eyeClosed) {
                eyeOpen.classList.toggle('hidden', !isShown);
                eyeClosed.classList.toggle('hidden', isShown);
            }
        });
    });

    // Native <dialog> delete confirmation trigger
    const deleteDialog = document.getElementById('confirm-delete-dialog');
    const deleteForm = document.getElementById('confirm-delete-form');
    const deleteItemLabel = document.getElementById('confirm-delete-label');

    if (deleteDialog && deleteForm) {
        document.querySelectorAll('[data-confirm-delete]').forEach((trigger) => {
            trigger.addEventListener('click', () => {
                const action = trigger.getAttribute('data-action');
                const label = trigger.getAttribute('data-label') || 'item ini';
                deleteForm.setAttribute('action', action);
                if (deleteItemLabel) {
                    deleteItemLabel.textContent = label;
                }
                deleteDialog.showModal();
            });
        });

        deleteDialog.querySelectorAll('[data-close-dialog]').forEach((btn) => {
            btn.addEventListener('click', () => deleteDialog.close());
        });
    }

    // Lottie animations (non-looping, mouseenter replay with cooldown guard)
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    document.querySelectorAll('[data-lottie-src]').forEach((container) => {
        const path = container.getAttribute('data-lottie-src');
        const shouldAutoplay = container.getAttribute('data-lottie-autoplay') === 'true';
        const trigger = container.closest('[data-lottie-trigger]') || container;

        const anim = lottie.loadAnimation({
            container,
            renderer: 'svg',
            loop: false,
            autoplay: shouldAutoplay && !prefersReducedMotion,
            path,
        });

        if (prefersReducedMotion) {
            anim.addEventListener('DOMLoaded', () => {
                anim.goToAndStop(anim.totalFrames - 1, true);
            });
            return;
        }

        let isPlaying = shouldAutoplay;
        anim.addEventListener('complete', () => {
            isPlaying = false;
        });

        trigger.addEventListener('mouseenter', () => {
            if (isPlaying) return;
            isPlaying = true;
            anim.goToAndPlay(0, true);
        });
    });

    // Dynamic visibility for duty schedule start/end time when duty_type is ceremony (Upacara)
    document.querySelectorAll('[data-duty-type-toggle]').forEach((select) => {
        const form = select.closest('form');
        const timeGroup = form?.querySelector('[data-duty-time-fields]');
        if (!timeGroup) return;

        const timeInputs = timeGroup.querySelectorAll('input[type="time"]');
        const syncTimeVisibility = () => {
            const isCeremony = select.value === 'ceremony';
            timeGroup.classList.toggle('hidden', isCeremony);
            timeGroup.setAttribute('aria-hidden', String(isCeremony));
            timeInputs.forEach((input) => {
                input.disabled = isCeremony;
            });
        };

        syncTimeVisibility();
        select.addEventListener('change', syncTimeVisibility);
    });

    // Dynamic question options (A & B default, + Tambah Pilihan up to E, synced answer key select)
    document.querySelectorAll('[data-question-options-form]').forEach((form) => {
        const optionalLetters = ['C', 'D', 'E'];
        const addBtn = form.querySelector('[data-add-option-btn]');
        const answerSelect = form.querySelector('[data-correct-answer-select]');
        const groups = Object.fromEntries(
            optionalLetters.map((letter) => [letter, form.querySelector(`[data-optional-option="${letter}"]`)])
        );

        const getActiveOptionalCount = () =>
            optionalLetters.filter((letter) => groups[letter] && !groups[letter].classList.contains('hidden')).length;

        const syncAnswerSelect = (activeCount) => {
            if (!answerSelect) return;
            const prevValue = answerSelect.value || 'A';
            const allowed = ['A', 'B', ...optionalLetters.slice(0, activeCount)];
            answerSelect.innerHTML = '';
            allowed.forEach((letter) => {
                const opt = document.createElement('option');
                opt.value = letter;
                opt.textContent = `Opsi ${letter}`;
                answerSelect.appendChild(opt);
            });
            answerSelect.value = allowed.includes(prevValue) ? prevValue : allowed[allowed.length - 1];
        };

        const setActiveCount = (count) => {
            optionalLetters.forEach((letter, idx) => {
                const grp = groups[letter];
                const input = grp?.querySelector('input');
                if (!grp || !input) return;

                const visible = idx < count;
                grp.classList.toggle('hidden', !visible);
                input.disabled = !visible;
                input.required = visible;
                if (!visible) {
                    input.value = '';
                }
            });

            if (addBtn) {
                addBtn.classList.toggle('hidden', count >= optionalLetters.length);
            }
            syncAnswerSelect(count);
        };

        if (addBtn) {
            addBtn.addEventListener('click', () => {
                const current = getActiveOptionalCount();
                if (current < optionalLetters.length) {
                    const nextLetter = optionalLetters[current];
                    setActiveCount(current + 1);
                    groups[nextLetter]?.querySelector('input')?.focus();
                }
            });
        }

        form.querySelectorAll('[data-remove-option]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const removedLetter = btn.getAttribute('data-remove-option');
                const current = getActiveOptionalCount();
                const remainingValues = optionalLetters
                    .slice(0, current)
                    .filter((letter) => letter !== removedLetter)
                    .map((letter) => groups[letter]?.querySelector('input')?.value ?? '');

                setActiveCount(remainingValues.length);
                remainingValues.forEach((val, idx) => {
                    const input = groups[optionalLetters[idx]]?.querySelector('input');
                    if (input) input.value = val;
                });
            });
        });

        setActiveCount(getActiveOptionalCount());
    });
});
