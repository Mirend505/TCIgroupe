(() => {
    const menuButton = document.querySelector('.menu-toggle');
    const navigation = document.querySelector('#primary-navigation');

    if (menuButton && navigation) {
        menuButton.addEventListener('click', () => {
            const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
            menuButton.setAttribute('aria-expanded', String(!isOpen));
            navigation.classList.toggle('is-open', !isOpen);
        });

        navigation.querySelectorAll('.primary-menu details').forEach((current) => {
            current.addEventListener('toggle', () => {
                if (!current.open) return;
                navigation.querySelectorAll('.primary-menu details').forEach((other) => {
                    if (other !== current) other.open = false;
                });
            });
        });

        navigation.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                if (!window.matchMedia('(max-width: 1080px)').matches) return;
                navigation.classList.remove('is-open');
                menuButton.setAttribute('aria-expanded', 'false');
            });
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && navigation.classList.contains('is-open')) {
                navigation.classList.remove('is-open');
                menuButton.setAttribute('aria-expanded', 'false');
                menuButton.focus();
            }
        });
    }

    const jobModal = document.querySelector('#job-offer-modal');
    if (jobModal instanceof HTMLDialogElement) {
        const modalTitle = jobModal.querySelector('[data-job-modal-title]');
        const modalSector = jobModal.querySelector('[data-job-modal-sector]');
        const modalDescription = jobModal.querySelector('[data-job-modal-description]');
        const applyLink = jobModal.querySelector('[data-job-apply]');

        document.querySelectorAll('[data-job-open]').forEach((link) => {
            link.addEventListener('click', (event) => {
                if (!modalTitle || !modalSector || !modalDescription || !applyLink) return;
                event.preventDefault();
                modalTitle.textContent = link.querySelector('.job-profile-card-title').textContent.trim();
                modalSector.textContent = link.dataset.jobSectorTitle;
                modalDescription.textContent = link.dataset.jobSectorDescription;
                applyLink.dataset.jobPosition = link.dataset.jobPosition;
                jobModal.showModal();
            });
        });

        jobModal.querySelector('[data-job-modal-close]')?.addEventListener('click', () => jobModal.close());
        applyLink?.addEventListener('click', () => jobModal.close());
        jobModal.addEventListener('click', (event) => {
            if (event.target === jobModal) jobModal.close();
        });
    }

    document.querySelectorAll('[data-job-position]').forEach((link) => {
        link.addEventListener('click', () => {
            const positionInput = document.querySelector('#application-position');
            if (!positionInput) return;
            const position = [...positionInput.options].find((option) => (
                option.value === link.dataset.jobPosition
                || option.textContent.trim() === link.dataset.jobPosition
            ));
            if (!position) return;
            positionInput.value = position.value;
        });
    });

    const whatsappButton = document.querySelector('.whatsapp-float');
    if (whatsappButton) {
        document.querySelectorAll('form').forEach((form) => {
            form.addEventListener('focusin', () => whatsappButton.classList.add('is-obscured'));
            form.addEventListener('focusout', (event) => {
                if (!form.contains(event.relatedTarget)) {
                    whatsappButton.classList.remove('is-obscured');
                }
            });
        });
    }

    const requestedSector = new URLSearchParams(window.location.search).get('sector');
    if (requestedSector) {
        document.querySelectorAll('select[name="sector"]').forEach((select) => {
            if ([...select.options].some((option) => option.value === requestedSector)) {
                select.value = requestedSector;
            }
        });
    }
})();
