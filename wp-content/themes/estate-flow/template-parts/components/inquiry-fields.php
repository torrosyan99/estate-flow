<?php
$messages = [
        'sent' => 'Thank you. Your message has been sent.',
        'invalid' => 'Please check all fields and try again.',
        'error' => 'We couldn’t send your message. Please try again.',
];
$status = estateflow_query_value('inquiry');
?>

<input type="hidden" name="action" value="estateflow_inquiry">
<input type="hidden" name="page_id" value="<?= esc_attr(get_the_ID()); ?>">
<?php wp_nonce_field('estateflow_inquiry_' . get_the_ID(), 'inquiry_nonce', false); ?>

<label class="grid gap-2">
    Message
    <textarea class="form-control min-h-22 resize-y" name="message" rows="3" maxlength="3000" required
              placeholder="<?= esc_attr($args['placeholder']); ?>"></textarea>
</label>

<?php if (isset($messages[$status])): ?>
    <p class="rounded-button bg-page p-3 text-sm font-semibold" role="status">
        <?= esc_html($messages[$status]); ?>
    </p>
<?php endif; ?>

<button type="submit" class="btn h-12 px-5 text-sm font-bold max-md:h-11 <?= esc_attr($args['class'] ?? ''); ?>">
    <?= esc_html($args['button']); ?>
    <?= estateflow_icon('arrow-right', 'size-4'); ?>
</button>
