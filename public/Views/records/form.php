<?php
$isEdit = $record !== null;
?>
<section class="form-page">
    <a class="back-link" href="index.php?route=<?= e($entity) ?>">← Back to <?= e(strtolower($definition['label'])) ?></a>
    <div class="form-heading"><p class="eyebrow">STUDIO DETAILS</p><h1><?= $isEdit ? 'Edit ' : 'Add ' ?><?= e($definition['singular']) ?></h1><p class="muted">Fields marked with <span class="required-mark">*</span> are required.</p></div>
    <form method="post" action="index.php?route=<?= e($entity) ?>&amp;action=save" class="panel record-form" data-validate>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= e($record[$definition['id']]) ?>"><?php endif; ?>
        <?php if (!empty($errors['form'])): ?><div class="form-alert full-field" role="alert"><?= e($errors['form']) ?></div><?php endif; ?>
        <div class="field-grid">
        <?php foreach ($definition['fields'] as $name => $field): ?>
            <?php
            $value = isset($input[$name]) ? $input[$name] : '';
            $inputId = 'field-' . $name;
            $fieldError = isset($errors[$name]) ? $errors[$name] : '';
            $required = !empty($field['required']) && !($name === 'password' && $isEdit);
            ?>
            <div class="field <?= $field['type'] === 'textarea' ? 'field-wide' : '' ?> <?= isset($fieldError) && $fieldError !== '' ? 'field-invalid' : '' ?>">
                <label for="<?= e($inputId) ?>"><?= e($field['label']) ?><?php if ($required): ?> <span class="required-mark">*</span><?php endif; ?></label>
                <?php if ($field['type'] === 'textarea'): ?>
                    <textarea id="<?= e($inputId) ?>" name="<?= e($name) ?>" rows="4" maxlength="<?= e(isset($field['max']) ? $field['max'] : '') ?>" <?= $required ? 'required' : '' ?> aria-invalid="<?= $fieldError ? 'true' : 'false' ?>"><?= e($value) ?></textarea>
                <?php elseif ($field['type'] === 'select' || $field['type'] === 'relation'): ?>
                    <select id="<?= e($inputId) ?>" name="<?= e($name) ?>" <?= $required ? 'required' : '' ?> aria-invalid="<?= $fieldError ? 'true' : 'false' ?>">
                        <option value="">Choose <?= e(strtolower($field['label'])) ?></option>
                        <?php if ($field['type'] === 'select'): ?>
                            <?php foreach ($field['options'] as $optionValue => $optionLabel): ?>
                                <option value="<?= e($optionValue) ?>" <?= (string) $value === (string) $optionValue ? 'selected' : '' ?>><?= e($optionLabel) ?></option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <?php foreach ($options[$field['entity']] as $option): ?>
                                <option value="<?= e($option['id']) ?>" <?= (string) $value === (string) $option['id'] ? 'selected' : '' ?>><?= e($option['label']) ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                <?php else: ?>
                    <input id="<?= e($inputId) ?>" name="<?= e($name) ?>" type="<?= e($field['type']) ?>" value="<?= $field['type'] === 'password' ? '' : e($value) ?>" <?= isset($field['max']) && $field['type'] !== 'number' ? 'maxlength="' . e($field['max']) . '"' : '' ?> <?= isset($field['max_digits']) ? 'data-max-digits="' . e($field['max_digits']) . '"' : '' ?> <?= $field['type'] === 'password' ? 'minlength="10" title="Use at least 10 characters."' : '' ?> <?= isset($field['min']) ? 'min="' . e($field['min']) . '"' : '' ?> <?= isset($field['max']) && $field['type'] === 'number' ? 'max="' . e($field['max']) . '"' : '' ?> <?= isset($field['step']) ? 'step="' . e($field['step']) . '"' : '' ?> <?= $required ? 'required' : '' ?> aria-invalid="<?= $fieldError ? 'true' : 'false' ?>" <?= $field['type'] === 'password' ? 'autocomplete="new-password"' : '' ?>>
                <?php endif; ?>
                <?php if ($field['type'] === 'tel'): ?><small class="field-help">Enter 7 to 13 digits. Numbers, spaces, +, parentheses, periods, and hyphens are accepted.</small><?php endif; ?>
                <?php if ($name === 'password' && $isEdit): ?><small class="field-help">Leave blank to keep the current password.</small><?php endif; ?>
                <?php if ($fieldError): ?><small class="field-error"><?= e($fieldError) ?></small><?php endif; ?>
            </div>
        <?php endforeach; ?>
        </div>
        <div class="form-actions"><a class="button button-quiet" href="index.php?route=<?= e($entity) ?>">Cancel</a><button class="button button-primary" type="submit"><?= $isEdit ? 'Save changes' : 'Create ' . e($definition['singular']) ?></button></div>
    </form>
</section>
