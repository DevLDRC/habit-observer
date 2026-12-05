const tabButtons = document.querySelectorAll('[data-habit-tab]');

if (tabButtons.length > 0) {
    const activeClasses = ['bg-app-orange-light', 'border-app-orange-dark', 'text-slate-950'];
    const inactiveClasses = ['bg-white', 'border-transparent', 'text-slate-600', 'hover:bg-slate-100'];

    const activateTab = (targetTab) => {
        tabButtons.forEach((button) => {
            const isSelected = button.dataset.habitTab === targetTab;
            button.setAttribute('aria-selected', isSelected ? 'true' : 'false');

            activeClasses.forEach((cls) => button.classList.toggle(cls, isSelected));
            inactiveClasses.forEach((cls) => button.classList.toggle(cls, !isSelected));

            const panel = document.getElementById(`tab-panel-${button.dataset.habitTab}`);
            if (panel) {
                panel.classList.toggle('hidden', !isSelected);
            }
        });

        const url = new URL(window.location.href);
        url.searchParams.set('tab', targetTab);
        window.history.replaceState({}, '', url);
    };

    tabButtons.forEach((button) => {
        button.addEventListener('click', () => {
            activateTab(button.dataset.habitTab);
        });
    });
}
