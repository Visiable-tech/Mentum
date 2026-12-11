document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('#course-form');
    if (!form) return;
    const editors = new Set();
    const initialize = (root) => {
        if (!window.jQuery || !jQuery.fn.summernote) return;
        root.querySelectorAll('textarea.course-rich').forEach(element => {
            if (editors.has(element)) return;
            try {
                jQuery(element).summernote({
                    height: 180,
                    styleTags: ['p', 'blockquote', 'h2', 'h3', 'h4', 'h5', 'pre'],
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
                        ['para', ['ul', 'ol']],
                        ['insert', ['link', 'imageUrl', 'table', 'hr']],
                        ['history', ['undo', 'redo']],
                        ['view', ['fullscreen', 'codeview']]
                    ],
                    buttons: {
                        imageUrl: function (context) {
                            return jQuery.summernote.ui.button({
                                contents: 'Image URL',
                                tooltip: 'Insert image URL',
                                click: function () {
                                    const url = window.prompt('Enter an HTTPS image URL');
                                    if (url && /^https?:\/\//i.test(url)) context.invoke('editor.insertImage', url);
                                }
                            }).render();
                        }
                    },
                    callbacks: { onImageUpload: () => alert('Use Image URL to insert an image.') }
                });
                editors.add(element);
            } catch (error) { console.error('Course editor:', error); }
        });
    };
    const show = (id) => {
        form.querySelectorAll('[data-pane]').forEach(p => p.hidden = p.dataset.pane !== id);
        form.querySelectorAll('[data-tab]').forEach(t => t.classList.toggle('selected', t.dataset.tab === id));
        const pane = form.querySelector(`[data-pane="${id}"]`);
        if (pane) initialize(pane);
    };
    form.addEventListener('click', event => {
        const tab = event.target.closest('[data-tab]');
        if (tab) show(tab.dataset.tab);
        const add = event.target.closest('[data-add]');
        if (add) {
            const root = add.closest('[data-repeater]');
            const index = Number(root.dataset.next++);
            const item = root.querySelector('template').content.cloneNode(true);
            item.querySelectorAll('[data-field]').forEach(field => field.name = `${root.dataset.key}[${index}][${field.dataset.field}]`);
            root.querySelector('[data-items]').append(item);
            initialize(root);
        }
        const remove = event.target.closest('[data-remove]');
        if (remove) {
            const row = remove.closest('[data-item]');
            row.querySelectorAll('textarea.course-rich').forEach(element => {
                if (editors.has(element)) {
                    jQuery(element).summernote('destroy');
                    editors.delete(element);
                }
            });
            row.remove();
        }
    });
    form.addEventListener('invalid', event => {
        const pane = event.target.closest('[data-pane]');
        if (pane) show(pane.dataset.pane);
    }, true);
    form.addEventListener('submit', () => {
        editors.forEach(element => { element.value = jQuery(element).summernote('code'); });
    });
    show('0');
    if (!window.jQuery || !jQuery.fn.summernote) console.error('Summernote failed to load. Check CDN requests.');
    const title = form.elements.title, slug = form.elements.slug;
    let automatic = !slug.value;
    slug.addEventListener('input', () => automatic = !slug.value);
    title.addEventListener('input', () => {
        if (automatic) slug.value = title.value.toLowerCase().replace(/[^a-z0-9]+/g,'-').replace(/^-+|-+$/g,'');
    });
});
