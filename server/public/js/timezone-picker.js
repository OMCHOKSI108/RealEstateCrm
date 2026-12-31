(() => {
    const normalize = (text) => text.toLowerCase()
        .replace(/utc|gmt/g, '')
        .replace(/[\s_.:]/g, '')
        .replace(/([+-])0(?=\d)/g, '$1');

    document.querySelectorAll('[data-timezone-picker]').forEach((picker) => {
        const search = picker.querySelector('input[type="search"]');
        const select = picker.querySelector('select');
        const empty = picker.querySelector('[role="status"]');
        const options = Array.from(select.options);

        search.addEventListener('input', () => {
            const query = normalize(search.value);
            const selected = select.value;
            const matches = options.filter((option) => normalize(option.textContent).includes(query));
            // Preserve the saved selection while searching, including with no matches.
            const visible = options.filter((option) => option.value === selected || matches.includes(option));
            select.replaceChildren(...visible);
            select.value = selected;
            empty.hidden = matches.length > 0;
        });
    });
})();
