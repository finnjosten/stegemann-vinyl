/**
 * Block Editor for Pages
 * Description: A dynamic block editor allowing users to add, edit, and arrange content blocks.
 * version: 1.0
 * Author: Veloxi - FR Josten
 * Author URL: https://www.veloxi.nl
 */

const blockIgnoreDefaults = ["headerHome", "headerSubpage",]


class BlockEditor {
    constructor() {
        this.blocks = [];
        this.currentDraggedBlock = null;
        this.init();
        this.loadContent();
        this.allowDragging = false;
    }

    init() {
        this.setupEventListeners();
        this.setupBlockTypesMenu();
        this.setupDragAndDrop();
    }

    setupEventListeners() {
        // Add block button
        document.querySelector('.js-add-block').addEventListener('click', () => {
            const menu = document.querySelector('.js-block-menu');
            menu.classList.toggle('--active');
        });

        // Close block types menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.js-add-block') && !e.target.closest('.js-block-menu')) {
                document.querySelector('.js-block-menu').classList.remove('--active');
            }
        });

        // Form submission
        document.getElementById('pageForm').addEventListener('submit', () => {
            this.updateContentInput();
        });

        // listen to commen save keybinds and save the form
        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                e.preventDefault();
                document.querySelector(".js-save-blocks").click();
            }
        });
    }

    setupBlockTypesMenu() {
        const menu = document.querySelector('.js-block-menu');

        Object.entries(blockTypes).forEach(([type, block]) => {
            const button = document.createElement('button');
            button.innerHTML = `${block.icon} ${block.name}`;
            button.addEventListener('click', (e) => {
                e.preventDefault();
                this.addBlock(type);
                menu.classList.remove('--active');
            });
            menu.appendChild(button);
        });
    }

    setupDragAndDrop() {
        const container = document.querySelector('.js-blocks-container');

        container.addEventListener('dragover', e => {
            e.preventDefault();
            const afterElement = this.getDragAfterElement(container, e.clientY);
            const draggable = document.querySelector('.--dragging');
            if (draggable) {
                if (afterElement) {
                    container.insertBefore(draggable, afterElement);
                } else {
                    container.appendChild(draggable);
                }
            }
        });

        container.addEventListener('dragend', () => {
            this.syncBlocksOrderWithDOM();
            this.updateContentInput();
        });
    }

    loadContent() {
        const contentInput = document.getElementById('page-content');
        try {
            let content = contentInput.value;
            // Try to parse if it's a JSON string
            try {
                content = JSON.parse(content);
            } catch (e) {
                // Value might already be decoded by PHP
                console.warn('First JSON parse failed, value might already be decoded');
            }

            // Ensure content is an array
            if (Array.isArray(content)) {
                this.blocks = content;
            } else if (typeof content === 'string') {
                // Try parsing one more time in case of double encoding
                try {
                    const parsed = JSON.parse(content);
                    this.blocks = Array.isArray(parsed) ? parsed : [];
                } catch (e) {
                    console.error('Failed to parse content as JSON', e);
                    this.blocks = [];
                }
            } else {
                this.blocks = [];
            }

            this.refreshBlocksContainer();
        } catch (error) {
            console.error('Error loading content:', error);
            this.blocks = [];
        }
    }

    updateContentInput() {
        const contentInput = document.getElementById('page-content');
        console.log(this.blocks);
        contentInput.value = JSON.stringify(this.blocks);
    }

    addBlock(type) {
        const block = {
            id: `block-${Date.now()}`,
            type,
            template: blockTypes[type].template,
            tabs: blockTypes[type].tabs || {},
            fields: { ...this.getloopFields(type) }
        };

        this.blocks.push(block);
        this.renderBlock(block, type);
        this.updateContentInput();
    }

    getloopFields(type) {
        const fields = {};
        let loopFields;
        if (blockIgnoreDefaults.includes(type)) {
            loopFields = blockTypes[type].fields;
        } else {
            loopFields = {...defaultFields, ...blockTypes[type].fields};
        }
        Object.entries(loopFields).forEach(([key, field]) => {
            fields[key] = field.default;
        });
        return fields;
    }

    renderBlock(block, type) {
        const container = document.createElement('div');
        const fields = this.getBlockFields(block);

        container.className = 'vlx-be-block';
        container.id = block.id;
        if (this.allowDragging) container.draggable = true;

        if (this.allowDragging) {
            container.addEventListener('dragstart', () => {
                container.classList.add('--dragging');
            });
        }

        container.addEventListener('dragend', () => {
            container.classList.remove('--dragging');
        });

        const header = document.createElement('div');
        header.className = 'vlx-be-block__header';

        const title = document.createElement('h5');
        title.innerHTML = `${blockTypes[block.type].icon} ${blockTypes[block.type].name}`;

        const controls = document.createElement('div');
        controls.className = 'vlx-be-block-controls';

        // Move up button
        const moveUpBtn = document.createElement('div');
        moveUpBtn.classList = 'vlx-icon--wrapper';
        moveUpBtn.innerHTML = '<i class="vlx-icon vlx-icon--arrow-up"></i>';
        moveUpBtn.addEventListener('click', (e) => this.moveBlock(e, block, -1));

        // Move down button
        const moveDownBtn = document.createElement('div');
        moveDownBtn.classList = 'vlx-icon--wrapper';
        moveDownBtn.innerHTML = '<i class="vlx-icon vlx-icon--arrow-down"></i>';
        moveDownBtn.addEventListener('click', (e) => this.moveBlock(e, block, 1));

        // Delete button
        const deleteBtn = document.createElement('div');
        deleteBtn.classList = 'vlx-icon--wrapper';
        deleteBtn.innerHTML = '<i class="vlx-icon vlx-icon--trash"></i>';
        deleteBtn.addEventListener('click', () => this.deleteBlock(block));

        controls.append(moveUpBtn, moveDownBtn, deleteBtn);
        header.append(title, controls);

        const tabs = document.createElement('div');
        tabs.className = 'vlx-be-block__tabs';

        Object.keys(block.tabs || {}).forEach((tabKey, index) => {
            if (!Object.values(fields).some(field => field.tab === tabKey)) return;

            const isFirstTab = index == 0;
            const tabButton = document.createElement('a');
            tabButton.className = 'vlx-be-block__tab' + (isFirstTab ? ' --active' : '');
            tabButton.dataset.tab = `${tabKey}__${block.id}`;
            tabButton.innerText = block.tabs[tabKey];

            tabButton.addEventListener('click', (e) => {
                let block = e.target.closest('.vlx-be-block');

                // Show the corresponding tab content
                let allTabs = block.querySelectorAll('.vlx-be-block__tabs .vlx-be-block__tab');
                allTabs.forEach(tab => {
                    tab.classList.remove('--active');
                });
                tabButton.classList.add('--active');

                let contentDivs = block.querySelectorAll('.vlx-be-block__content .vlx-be-block__tab');
                contentDivs.forEach(contentDiv => {
                    contentDiv.classList.remove('--active');
                });

                let activeTabContent = document.querySelector(`.vlx-be-block__content .vlx-be-block__tab[data-tab="${tabKey}__${block.id}"]`);
                if (activeTabContent) {
                    activeTabContent.classList.add('--active');
                }
            });

            tabs.appendChild(tabButton);
        });

        const content = document.createElement('div');
        content.className = 'vlx-be-block__content';

        // Render fields directly in the block
        content.innerHTML = this.renderBlockFields(block, type, fields);

        // Add change event listeners to inputs
        container.append(header, tabs, content);
        document.querySelector('.js-blocks-container').appendChild(container);

        // Add event listeners for all inputs after they're in the DOM
        this.setupBlockFieldListeners(block);
    }

    renderBlockFields(block, type, field) {
        let tabs;

        tabs = block.tabs || {};
        if (Object.keys(tabs).length === 0) {
            tabs = blockTypes[block.type].tabs;
        }

        let html = [];
        let pairBuffer = [];

        Object.entries(tabs).forEach(([tabKey, tab], index) => {
            if (!Object.values(field).some(field => field.tab === tabKey)) return;

            const isFirstTab = index == 0;
            html.push(`<div class="vlx-be-block__tab ${isFirstTab ? '--active' : ''}" data-tab="${tabKey}__${block.id}">`);

            // Do some fun pairing. we pair 2 normal inputs with each other so they are side by side and leave the WYSIWYG and buttons to be alone in a full width box
            Object.entries(field).forEach(([key, field]) => {
                if (!field.tab) {
                    field.tab = blockTypes[block.type].settings[key].tab || 'settings'; // Default to 'settings' tab if not specified
                }

                if (field.tab !== tabKey) return; // Only render settings for the current tab

                field.label = field.label || this.formatFieldLabel(key);

                if (field.type === 'wysiwyg' || (field.type === 'array' && key === 'buttons') || (field.type === 'array' && key === 'repeat')) {
                    // Flush any existing pair buffer
                    if (pairBuffer.length > 0) {
                        html.push(`<div class="vlx-form__box vlx-form__box--pair">${pairBuffer.join('')}</div>`);
                        pairBuffer = [];
                    }

                    // Add wysiwyg as full width
                    html.push(`
                        <div class="vlx-form__box">
                            <div class="vlx-input-box">
                                <label class="h4" for="${block.id}-${key}">${field.label}</label>
                                ${this.renderFieldInput(block.id, key, field, block.fields[key])}
                                ${field.description ? `<p class="description">${field.description}</p>` : ''}
                            </div>
                        </div>
                    `);
                } else {
                    // Add to pair buffer
                    pairBuffer.push(`
                        <div class="vlx-input-box">
                            <label class="h4" for="${block.id}-${key}">${field.label}</label>
                            ${this.renderFieldInput(block.id, key, field, block.fields[key])}
                            ${field.description ? `<p class="description">${field.description}</p>` : ''}
                        </div>
                    `);

                    // If we have a pair, add it to html and clear buffer
                    if (pairBuffer.length === 2) {
                        html.push(`<div class="vlx-form__box vlx-form__box--hor">${pairBuffer.join('')}</div>`);
                        pairBuffer = [];
                    }
                }
            });

            // Handle any remaining unpaired items
            if (pairBuffer.length > 0) {
                html.push(`<div class="vlx-form__box vlx-form__box--hor">${pairBuffer.join('')}</div>`);
            }

            html.push('</div>'); // Close the tab
        });

        return html.join('');
    }

    getBlockFields(block) {

        let fields;
        if (blockIgnoreDefaults.includes(block.type)) {
            fields = blockTypes[block.type].fields;
        } else {
            fields = {...blockTypes[block.type].fields, ...defaultFields};
        }

        return this.filterFields(fields);
    }

    filterFields(fields) {
        // filter the fields so the WYIWYG editor is always first and buttons always last rest can stay in the normal order
        const filteredFields = {};
        const wysiwygKeys = Object.keys(fields).filter(key => fields[key].type === 'wysiwyg');
        const buttonKeys = Object.keys(fields).filter(key => fields[key].type === 'array' && key === 'buttons');
        const repeatKeys = Object.keys(fields).filter(key => fields[key].type === 'array' && key === 'repeat');
        const otherKeys = Object.keys(fields).filter(key => !wysiwygKeys.includes(key) && !buttonKeys.includes(key));
        const orderedKeys = [...wysiwygKeys, ...otherKeys, ...buttonKeys, ...repeatKeys];
        orderedKeys.forEach(key => {
            filteredFields[key] = fields[key];
        });
        return filteredFields;
    }

    /**
     * Format the field label by adding spaces before capital letters and capitalizing the first letter.
     * @param {string} key - The field key to format.
     * @returns {string} - The formatted label.
     */
    formatFieldLabel(key) {
        return key
            .replace(/([A-Z])/g, ' $1') // Add space before capital letters
            .replace(/^./, str => str.toUpperCase()); // Capitalize first letter
    }

    /**
     * Render the input for a field based on its type.
     * @param {string} blockId - The ID of the block.
     * @param {string} key - The field key.
     * @param {object} field - The field object containing type and options.
     * @param {any} value - The current value of the field.
     * @returns
     */
    renderFieldInput(blockId, key, field, value) {
        if (field.type === 'wysiwyg') {
            return `<textarea
                id="${blockId}-${key}"
                class="wysiwyg-editor"
                data-wysiwyg="true"
                data-field="${key}">${value || ''}</textarea>`;
        } else if (field.type === 'textarea') {
            return `<textarea
                id="${blockId}-${key}"
                data-field="${key}">${value || ''}</textarea>`;
        } else if (field.type === 'select') {
            return `<select id="${blockId}-${key}" data-field="${key}">
                ${field.options.map(option => `
                    <option value="${option.value}" ${option.value === value ? 'selected' : (option.value === field.default ? 'selected' : '')}>
                        ${option.label}
                    </option>`).join('')}
            </select>`;
        } else if (field.type === 'array' && key === 'buttons') {
            const buttons = Array.isArray(value) ? value : [];
            return `
                <div class="vlx-btne js-btne">
                    <div class="vlx-btne__list js-btne-list" id="${blockId}-buttons">
                        ${buttons.map((btn, index) => this.renderButtonItem(blockId, index, btn)).join('')}
                    </div>
                    <button type="button" class="btn btn--small btn--primary js-btne-add" data-block-id="${blockId}">Add button</button>
                </div>
            `;
        } else if (field.type === 'array' && key === 'repeat') {
            const items = Array.isArray(value) ? value : [];
            console.log(items, field);
            return `
                <div class="vlx-repeater js-repeater">
                    <div class="vlx-repeater__list js-repeater-list" id="${blockId}-repeat">
                        ${items.map((item, index) => this.renderRepeaterItem(blockId, index, field, item)).join('')}
                    </div>
                    <button type="button" class="btn btn--small btn--primary js-repeater-add" data-block-id="${blockId}">Add item</button>
                </div>
            `;
        } else {
            return `<input
                type="text"
                id="${blockId}-${key}"
                value="${value || ''}"
                data-field="${key}">`;
        }
    }

    renderButtonItem(blockId, index, button = {}) {
        return `
            <div class="vlx-btne__item js-btne-item" data-index="${index}">
                <input type="text"
                    class="js-btne-input-title"
                    value="${button.title || ''}"
                    placeholder="Button Text"
                    data-block-id="${blockId}">
                <input type="text"
                    class="js-btne-input-url"
                    value="${button.url || ''}"
                    placeholder="URL"
                    data-block-id="${blockId}">
                <select class="js-btne-input-target" data-block-id="${blockId}">
                    <option value="_self" ${button.target === '_self' ? 'selected' : ''}>Same Window</option>
                    <option value="_blank" ${button.target === '_blank' ? 'selected' : ''}>New Window</option>
                </select>
                <select class="js-btne-input-style" data-block-id="${blockId}">
                    <option value="primary" ${button.target === 'primary' ? 'selected' : ''}>Primary</option>
                    <option value="secondary" ${button.target === 'secondary' ? 'selected' : ''}>Secondary</option>
                </select>
                <button type="button" class="btn btn--small btn--danger js-btne-remove" data-block-id="${blockId}">Remove</button>
            </div>
        `;
    }

    renderRepeaterItem(blockId, index, field, item) {
        const fields = Array.isArray(item) ? item.fields : this.getRepeaterFields(blockId, index, field);

        return `
            <div class="vlx-repeater__item js-repeater-item" data-index="${index}">
                ${fields.map((field) => this.renderFieldInput(blockId, `repeat-${index}-${field.name}`, field)).join('')}
                <button type="button" class="btn btn--small btn--danger js-repeater-remove" data-block-id="${blockId}">Remove</button>
            </div>
        `;
    }

    getRepeaterFields(blockId, index, field) {
        return field.default
    }

    setupBlockFieldListeners(block) {
        const blockElement = document.getElementById(block.id);

        // Initialize WYSIWYG editors
        blockElement.querySelectorAll('textarea[data-wysiwyg="true"]').forEach(textarea => {
            $(textarea).trumbowyg({
                btns: [
                    ['viewHTML'],
                    ['formatting'],
                    ['strong', 'em'],
                    ['link'],
                    ['justifyLeft', 'justifyCenter', 'justifyRight'],
                    ['unorderedList', 'orderedList'],
                    ['removeformat']
                ],
                removeformatPasted: false,
                autogrow: true
            });

            // Listen for Trumbowyg change event
            $(textarea).on('tbwchange', () => {
                const field = textarea.dataset.field;
                block.fields[field] = textarea.value;
                this.updateContentInput();
            });
        });

        // Listen for changes on regular inputs and textareas
        blockElement.querySelectorAll('input[data-field], textarea[data-field], select[data-field]').forEach(input => {
            input.addEventListener('input', (e) => {
                const field = e.target.dataset.field;
                block.fields[field] = e.target.value;
                this.updateContentInput();
            });
        });

        // Setup button handlers
        const buttonsContainer = blockElement.querySelector('.js-btne');
        if (buttonsContainer) {
            // Add button handler
            blockElement.querySelector('.js-btne-add').addEventListener('click', () => {
                const buttonsList = buttonsContainer.querySelector('.js-btne-list');
                const newButtonHtml = this.renderButtonItem(block.id, buttonsList.children.length);

                const temp = document.createElement('div');
                temp.innerHTML = newButtonHtml;
                buttonsList.appendChild(temp.firstElementChild);

                this.updateButtonsArray(block);
                this.updateContentInput();
            });

            // Remove button and input change handlers using event delegation
            buttonsContainer.addEventListener('click', (e) => {
                if (e.target.classList.contains('js-btne-remove')) {
                    e.target.closest('.js-btne-item').remove();
                    this.updateButtonsArray(block);
                    this.updateContentInput();
                }
            });

            buttonsContainer.addEventListener('input', (e) => {
                if (e.target.matches('.js-btne-input-title, .js-btne-input-url, .js-btne-input-target, .js-btne-input-style')) {
                    this.updateButtonsArray(block);
                    this.updateContentInput();
                }
            });

            buttonsContainer.addEventListener('change', (e) => {
                if (e.target.matches('.js-btne-input-target, .js-btne-input-style')) {
                    this.updateButtonsArray(block);
                    this.updateContentInput();
                }
            });
        }

        // Setup repeater handlers
        const repeaterContainer = blockElement.querySelector('.js-repeater');
        if (repeaterContainer) {
            // Add item handler
            blockElement.querySelector('.js-repeater-add').addEventListener('click', () => {
                const repeaterList = repeaterContainer.querySelector('.js-repeater-list');
                const newIndex = repeaterList.children.length;
                const newItemHtml = this.renderRepeaterItem(block.id, newIndex);

                const temp = document.createElement('div');
                temp.innerHTML = newItemHtml;
                repeaterList.appendChild(temp.firstElementChild);
                
                this.updateRepeaterArray(block);
                this.updateContentInput();
            });

            // Remove item and input change handlers using event delegation
            repeaterContainer.addEventListener('click', (e) => {
                if (e.target.classList.contains('js-repeater-remove')) {
                    e.target.closest('.js-repeater-item').remove();
                    this.updateRepeaterArray(block);
                    this.updateContentInput();
                }
            });

            repeaterContainer.addEventListener('input', (e) => {
                if (e.target.classList.contains('js-repeater-input')) {
                    this.updateRepeaterArray(block);
                    this.updateContentInput();
                }
            });

            repeaterContainer.addEventListener('change', (e) => {
                if (e.target.classList.contains('js-repeater-input')) {
                    this.updateRepeaterArray(block);
                    this.updateContentInput();
                }
            });
        }
    }

    updateButtonsArray(block) {
        const blockElement = document.getElementById(block.id);
        const buttons = [];

        blockElement.querySelectorAll('.js-btne-list').forEach(item => {
            buttons.push({
                title: item.querySelector('.js-btne-input-title').value,
                url: item.querySelector('.js-btne-input-url').value,
                target: item.querySelector('.js-btne-input-target').value,
                style: item.querySelector('.js-btne-input-style').value,
            });
        });

        block.settings.buttons = buttons;
    }

    updateRepeaterArray(block) {
        const blockElement = document.getElementById(block.id);
        const items = [];

        blockElement.querySelectorAll('.js-repeater-list .js-repeater-input').forEach(input => {
            items.push(input.value);
        });

        block.fields.repeat = items;
    }

    moveBlock(e, block, direction) {
        e.preventDefault();
        const currentIndex = this.blocks.indexOf(block);
        const newIndex = currentIndex + direction;

        if (newIndex >= 0 && newIndex < this.blocks.length) {
            // Update array
            this.blocks.splice(currentIndex, 1);
            this.blocks.splice(newIndex, 0, block);

            // Update DOM
            this.refreshBlocksContainer();
            this.updateContentInput();
            // scroll to the moved block
            const movedBlockElement = document.getElementById(block.id);
            if (movedBlockElement) {
                movedBlockElement.scrollIntoView({ block: 'nearest' });
            }
        }
    }

    deleteBlock(block) {
        const index = this.blocks.indexOf(block);
        if (index > -1) {
            this.blocks.splice(index, 1);
            document.getElementById(block.id).remove();
            this.updateContentInput();
        }
    }

    refreshBlocksContainer() {
        const container = document.querySelector('.js-blocks-container');
        container.innerHTML = '';
        this.blocks.forEach(block => this.renderBlock(block));
    }

    syncBlocksOrderWithDOM() {
        console.log('Syncing blocks order with DOM...');
        const container = document.querySelector('.js-blocks-container');
        const newBlocks = [];
        const blockElements = container.querySelectorAll('.block');

        console.log('Current blocks:', this.blocks);
        console.log('DOM elements:', blockElements);

        blockElements.forEach(blockElement => {
            const blockId = blockElement.id;
            const block = this.blocks.find(b => b.id === blockId);
            if (block) {
                newBlocks.push(block);
            }
        });

        console.log('New blocks order:', newBlocks);
        this.blocks = newBlocks;
        this.updateContentInput();
    }

    getDragAfterElement(container, y) {
        const draggableElements = [...container.querySelectorAll('.block:not(.--dragging)')];

        return draggableElements.reduce((closest, child) => {
            const box = child.getBoundingClientRect();
            const offset = y - box.top - box.height / 2;

            if (offset < 0 && offset > closest.offset) {
                return { offset: offset, element: child };
            } else {
                return closest;
            }
        }, { offset: Number.NEGATIVE_INFINITY }).element;
    }
}

// Initialize the block editor when the DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.blockEditor = new BlockEditor();
});
