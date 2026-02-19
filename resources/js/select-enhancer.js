/**
 * AgriNova Custom Select Enhancer
 * Automatically replaces ALL native <select> elements with fully styled
 * custom dropdowns that respect brand colors, dark mode, and Alpine.js.
 *
 * Works on: public site + admin dashboard
 * No markup changes needed — just include this file.
 */

class AgriNovaSelect {
    constructor(nativeSelect) {
        this.native   = nativeSelect;
        this.wrapper  = null;
        this.trigger  = null;
        this.dropdown = null;
        this.isOpen   = false;

        this.init();
    }

    init() {
        // Skip if already enhanced or it's a hidden input
        if (this.native.dataset.enhanced || this.native.type === 'hidden') return;
        this.native.dataset.enhanced = 'true';

        // Hide the original select but keep it in the DOM for form submission
        this.native.style.display = 'none';

        this.buildWrapper();
        this.buildTrigger();
        this.buildDropdown();
        this.bindEvents();

        // Insert custom select right before the native select
        this.native.parentNode.insertBefore(this.wrapper, this.native);
    }

    get selectedOption() {
        return this.native.options[this.native.selectedIndex];
    }

    get isDark() {
        return document.documentElement.classList.contains('dark');
    }

    buildWrapper() {
        this.wrapper = document.createElement('div');
        this.wrapper.className = 'agrinova-select-wrapper';
        this.wrapper.style.cssText = 'position:relative; width:100%;';
    }

    buildTrigger() {
        this.trigger = document.createElement('button');
        this.trigger.type = 'button';
        this.trigger.setAttribute('aria-haspopup', 'listbox');
        this.trigger.setAttribute('aria-expanded', 'false');

        // Copy classes from native select if any (e.g. form-input, w-full)
        const nativeClasses = Array.from(this.native.classList)
            .filter(c => !['form-select', 'sr-only'].includes(c));

        this.trigger.className = [
            'agrinova-select-trigger',
            'w-full flex items-center justify-between',
            'px-3 py-2 text-sm rounded-xl border transition-colors outline-none text-left',
            'border-gray-200 dark:border-gray-600',
            'bg-gray-50 dark:bg-gray-700',
            'text-gray-800 dark:text-white',
            'hover:border-primary-400 dark:hover:border-primary-500',
            'focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
            ...nativeClasses,
        ].join(' ');

        // Label
        const label = document.createElement('span');
        label.className = 'agrinova-select-label truncate';
        label.textContent = this.selectedOption?.text || 'Select...';

        // Check if it's a placeholder option
        if (!this.selectedOption?.value) {
            label.style.color = 'rgb(156 163 175)'; // text-gray-400
        }

        // Chevron icon
        const chevron = document.createElement('span');
        chevron.className = 'agrinova-select-chevron ml-2 flex-shrink-0 transition-transform duration-200';
        chevron.innerHTML = `<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>`;

        this.trigger.appendChild(label);
        this.trigger.appendChild(chevron);
        this.wrapper.appendChild(this.trigger);

        // Store reference to label for updates
        this.triggerLabel   = label;
        this.triggerChevron = chevron;
    }

    buildDropdown() {
        this.dropdown = document.createElement('div');
        this.dropdown.className = [
            'agrinova-select-dropdown',
            'absolute z-[9999] w-full mt-1',
            'bg-white dark:bg-gray-800',
            'border border-gray-200 dark:border-gray-600',
            'rounded-xl shadow-xl overflow-hidden',
        ].join(' ');
        this.dropdown.setAttribute('role', 'listbox');
        this.dropdown.style.display = 'none';
        this.dropdown.style.maxHeight = '240px';
        this.dropdown.style.overflowY = 'auto';

        this.buildOptions();
        this.wrapper.appendChild(this.dropdown);
    }

    buildOptions() {
        this.dropdown.innerHTML = '';

        Array.from(this.native.options).forEach((opt, i) => {
            const item = document.createElement('button');
            item.type  = 'button';
            item.setAttribute('role', 'option');
            item.setAttribute('data-value', opt.value);
            item.setAttribute('data-index', i);

            const isSelected = i === this.native.selectedIndex;
            const isPlaceholder = !opt.value && i === 0;

            item.className = [
                'agrinova-select-option',
                'w-full flex items-center justify-between',
                'px-4 py-2.5 text-sm text-left transition-colors',
                isPlaceholder
                    ? 'text-gray-400 dark:text-gray-500 cursor-default'
                    : isSelected
                        ? 'bg-primary-600 text-white font-medium'
                        : 'text-gray-700 dark:text-gray-200 hover:bg-primary-50 dark:hover:bg-primary-900/30 hover:text-primary-700 dark:hover:text-primary-300',
            ].join(' ');

            const text = document.createElement('span');
            text.textContent = opt.text;

            const check = document.createElement('span');
            check.className = 'agrinova-select-check flex-shrink-0 ml-2';
            check.style.display = isSelected && opt.value ? 'flex' : 'none';
            check.innerHTML = `<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>`;

            item.appendChild(text);
            item.appendChild(check);

            if (!isPlaceholder) {
                item.addEventListener('click', () => this.selectOption(i));
                item.addEventListener('mouseenter', () => {
                    if (i !== this.native.selectedIndex) {
                        item.classList.add('bg-primary-50', 'dark:bg-primary-900/30', 'text-primary-700');
                    }
                });
                item.addEventListener('mouseleave', () => {
                    if (i !== this.native.selectedIndex) {
                        item.classList.remove('bg-primary-50', 'dark:bg-primary-900/30', 'text-primary-700');
                    }
                });
            }

            this.dropdown.appendChild(item);
        });
    }

    selectOption(index) {
        this.native.selectedIndex = index;
        const opt = this.native.options[index];

        // Update trigger label
        this.triggerLabel.textContent = opt.text;
        this.triggerLabel.style.color = opt.value ? '' : 'rgb(156 163 175)';

        // Rebuild options to update selected state
        this.buildOptions();
        this.close();

        // Trigger change event on native select (important for Alpine/Vue listeners)
        this.native.dispatchEvent(new Event('change', { bubbles: true }));
    }

    bindEvents() {
        // Toggle on trigger click
        this.trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            this.isOpen ? this.close() : this.open();
        });

        // Close on outside click
        document.addEventListener('click', (e) => {
            if (!this.wrapper.contains(e.target)) this.close();
        });

        // Keyboard navigation
        this.trigger.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowDown') { e.preventDefault(); this.open(); }
            if (e.key === 'Escape')    { this.close(); }
        });

        this.dropdown.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') { this.close(); this.trigger.focus(); }
        });

        // Watch for native select changes from outside (e.g. reset)
        this.native.addEventListener('change', () => {
            this.triggerLabel.textContent = this.selectedOption?.text || 'Select...';
            this.buildOptions();
        });
    }

    open() {
        this.isOpen = true;
        this.dropdown.style.display = 'block';

        // Animate in
        this.dropdown.style.opacity = '0';
        this.dropdown.style.transform = 'translateY(-4px)';
        this.dropdown.style.transition = 'opacity 150ms ease, transform 150ms ease';
        requestAnimationFrame(() => {
            this.dropdown.style.opacity = '1';
            this.dropdown.style.transform = 'translateY(0)';
        });

        // Rotate chevron
        this.triggerChevron.style.transform = 'rotate(180deg)';
        this.trigger.setAttribute('aria-expanded', 'true');

        // Highlight trigger
        this.trigger.classList.add('border-primary-500', 'ring-2', 'ring-primary-500');

        // Smart positioning — flip up if not enough space below
        setTimeout(() => {
            const rect     = this.dropdown.getBoundingClientRect();
            const spaceBelow = window.innerHeight - rect.bottom;
            if (spaceBelow < 10) {
                this.dropdown.style.bottom = '100%';
                this.dropdown.style.top    = 'auto';
                this.dropdown.style.marginBottom = '4px';
                this.dropdown.style.marginTop    = '0';
            }
        }, 10);
    }

    close() {
        this.isOpen = false;
        this.dropdown.style.opacity = '0';
        this.dropdown.style.transform = 'translateY(-4px)';
        setTimeout(() => { this.dropdown.style.display = 'none'; }, 150);

        this.triggerChevron.style.transform = 'rotate(0deg)';
        this.trigger.setAttribute('aria-expanded', 'false');
        this.trigger.classList.remove('border-primary-500', 'ring-2', 'ring-primary-500');
    }

    // Refresh dropdown if options changed dynamically
    refresh() {
        this.buildOptions();
        this.triggerLabel.textContent = this.selectedOption?.text || 'Select...';
    }
}

/**
 * Auto-enhance all selects on the page.
 * Skips selects with data-no-enhance attribute.
 */
function enhanceAllSelects() {
    document.querySelectorAll('select:not([data-no-enhance]):not([data-enhanced])').forEach(select => {
        new AgriNovaSelect(select);
    });
}

// Run on DOM ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', enhanceAllSelects);
} else {
    enhanceAllSelects();
}

// Also run after Alpine initializes (catches dynamically rendered selects)
document.addEventListener('alpine:initialized', () => {
    setTimeout(enhanceAllSelects, 50);
});

// MutationObserver — catches selects added dynamically (e.g. modal forms)
const observer = new MutationObserver((mutations) => {
    mutations.forEach(mutation => {
        mutation.addedNodes.forEach(node => {
            if (node.nodeType === 1) {
                if (node.tagName === 'SELECT') new AgriNovaSelect(node);
                node.querySelectorAll?.('select:not([data-no-enhance]):not([data-enhanced])').forEach(s => new AgriNovaSelect(s));
            }
        });
    });
});
observer.observe(document.body, { childList: true, subtree: true });

// Export for manual use if needed
window.AgriNovaSelect     = AgriNovaSelect;
window.enhanceAllSelects  = enhanceAllSelects;