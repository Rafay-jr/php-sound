/**
 * Custom Select Component for Premium SOUND Group UI
 * Converts standard <select> elements into searchable, styled dropdowns
 */

document.addEventListener('DOMContentLoaded', () => {
    const selects = document.querySelectorAll('select:not(.no-custom)');

    selects.forEach(select => {
        setupCustomSelect(select);
    });
});

function setupCustomSelect(select) {
    // Hide original select
    select.style.display = 'none';

    // Create wrapper
    const wrapper = document.createElement('div');
    wrapper.className = 'custom-select-wrapper';

    // Create trigger
    const trigger = document.createElement('div');
    trigger.className = 'custom-select-trigger';

    // Get the initially selected option
    const initiallySelected = select.options[select.selectedIndex];
    const selectedText = initiallySelected?.text || 'Select...';
    trigger.innerHTML = `<span class="current-value">${selectedText}</span><i class="select-arrow"></i>`;

    // Create options container
    const optionsContainer = document.createElement('div');
    optionsContainer.className = 'custom-options';

    // Add search if there are many options
    if (select.options.length > 5) {
        const searchInput = document.createElement('input');
        searchInput.type = 'text';
        searchInput.className = 'custom-select-search';
        searchInput.placeholder = 'Search...';
        searchInput.onclick = (e) => e.stopPropagation();
        searchInput.oninput = (e) => {
            const term = e.target.value.toLowerCase();
            const optionElements = optionsContainer.querySelectorAll('.custom-option');
            optionElements.forEach(opt => {
                const text = opt.textContent.toLowerCase();
                opt.style.display = text.includes(term) ? 'flex' : 'none';
            });
        };
        optionsContainer.appendChild(searchInput);
    }

    // Populate options
    Array.from(select.options).forEach(option => {
        const optElement = document.createElement('div');
        optElement.className = 'custom-option';
        if (option.selected) optElement.classList.add('selected');
        if (option.value === "" && option.textContent.includes('Select')) optElement.classList.add('placeholder');

        optElement.textContent = option.textContent;
        optElement.dataset.value = option.value;

        optElement.onclick = () => {
            select.value = option.value;
            trigger.querySelector('.current-value').textContent = option.textContent;

            optionsContainer.querySelectorAll('.custom-option').forEach(o => o.classList.remove('selected'));
            optElement.classList.add('selected');

            wrapper.classList.remove('open');

            // Trigger change event on original select
            select.dispatchEvent(new Event('change'));

            // If it's in a form and has a submit button that should be clicked immediately (like filters)
            if (select.form && select.classList.contains('auto-submit')) {
                select.form.submit();
            }
        };

        optionsContainer.appendChild(optElement);
    });

    wrapper.appendChild(trigger);
    wrapper.appendChild(optionsContainer);

    // Insert wrapper after select
    select.parentNode.insertBefore(wrapper, select.nextSibling);

    // Toggle dropdown
    trigger.onclick = (e) => {
        e.stopPropagation();

        // Close other open dropdowns
        document.querySelectorAll('.custom-select-wrapper.open').forEach(openWrapper => {
            if (openWrapper !== wrapper) openWrapper.classList.remove('open');
        });

        wrapper.classList.toggle('open');

        if (wrapper.classList.contains('open')) {
            const search = optionsContainer.querySelector('.custom-select-search');
            if (search) {
                search.value = '';
                search.focus();
                // Reset visibility
                optionsContainer.querySelectorAll('.custom-option').forEach(opt => opt.style.display = 'flex');
            }
        }
    };

    // Close on click outside
    document.addEventListener('click', () => {
        wrapper.classList.remove('open');
    });
}
