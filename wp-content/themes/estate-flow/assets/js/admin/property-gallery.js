    jQuery(function ($) {
        const preview = $('#property-gallery-preview');
        const input = $('#property-gallery-ids');

        function updateIds() {
            const ids = preview.children('[data-id]')
                .map(function () {
                    return $(this).data('id');
                })
                .get();

            input.val(ids.join(','));
        }

        $('#property-gallery-add').on('click', function () {
            const frame = wp.media({
                title: 'Выбрать фото для галереи',
                button: {
                    text: 'Использовать фото'
                },
                library: {
                    type: 'image'
                },
                multiple: true
            });

            frame.on('open', function () {
                const selection = frame.state().get('selection');

                input.val().split(',').filter(Boolean).forEach(id => {
                    const attachment = wp.media.attachment(id);

                    attachment.fetch();
                    selection.add(attachment);
                });
            });

            frame.on('select', function () {
                const images = frame.state()
                    .get('selection')
                    .toJSON();

                preview.empty();

                images.forEach(image => {
                    const url = image.sizes?.thumbnail?.url || image.url;

                    const item = $('<div>').attr('data-id', image.id);

                    $('<img>').attr({
                        src: url,
                        width: 150,
                        height: 150,
                        alt: image.alt || ''
                    }).appendTo(item);

                    $('<button>').attr('type', 'button')
                        .addClass('button gallery-remove')
                        .text('Удалить')
                        .appendTo(item);

                    preview.append(item);
                });

                updateIds();
            });

            frame.open();
        });

        preview.on('click', '.gallery-remove', function () {
            $(this).closest('[data-id]').remove();
            updateIds();
        });

        preview.sortable({
            update: updateIds
        });
    });