jQuery(document).ready(function($) {
    const fields = [
        '#grk_button_style', '#grk_input_style', '#grk_button_shape',
        '#grk_button_icon', '#grk_font_color', '#grk_text_style'
    ];

    const $previewButton = $('#grk-preview-area .grk-btn');
    const $previewInput = $('#grk-preview-area .grk-input');

    function updatePreview() {
        const buttonStyle = $('#grk_button_style').val();
        const inputStyle = $('#grk_input_style').val();
        const buttonShape = $('#grk_button_shape').val();
        const icon = $('#grk_button_icon').val();
        const fontColor = $('#grk_font_color').val();
        const textStyle = $('#grk_text_style').val();

        $previewButton.attr('class', `grk-btn ${buttonStyle} ${buttonShape}`)
            .css('color', fontColor);

        $previewButton.removeClass('grk-text-bold grk-text-uppercase');
        if (textStyle === 'bold') $previewButton.addClass('grk-text-bold');
        if (textStyle === 'uppercase') $previewButton.addClass('grk-text-uppercase');

        $previewButton.text(icon ? icon + ' Subscribe' : 'Subscribe');
        $previewInput.attr('class', 'grk-input ' + inputStyle);
    }

    fields.forEach(id => $(id).on('change input', updatePreview));
});