<?php

class RecordController
{
    private $records;
    private $entity;
    private $definition;

    public function __construct($records, $entity)
    {
        $this->records = $records;
        $this->entity = $entity;
        $this->definition = entity_definition($entity);
    }

    public function index()
    {
        $search = isset($_GET['search']) && is_string($_GET['search']) ? trim($_GET['search']) : '';
        render_page('records/index', array(
            'pageTitle' => $this->definition['label'],
            'entity' => $this->entity,
            'definition' => $this->definition,
            'records' => $this->records->listRecords($this->entity, $search),
            'search' => $search,
        ));
    }

    public function form()
    {
        $id = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : null;
        $record = null;

        if (isset($_GET['action']) && $_GET['action'] === 'edit') {
            if (!$id || $id < 1 || !$record = $this->records->find($this->entity, $id)) {
                http_response_code(404);
                set_flash('error', 'That record could not be found.');
                redirect_to('index.php?route=' . $this->entity);
            }
        }

        $this->renderForm($record, array(), $record ?: array());
    }

    public function save()
    {
        require_post();
        verify_csrf();

        $action = isset($_POST['id']) && $_POST['id'] !== '' ? 'edit' : 'new';
        $id = $action === 'edit' ? filter_var($_POST['id'], FILTER_VALIDATE_INT) : null;
        $existing = null;
        if ($action === 'edit') {
            if (!$id || $id < 1 || !$existing = $this->records->find($this->entity, $id)) {
                http_response_code(404);
                set_flash('error', 'That record could not be found.');
                redirect_to('index.php?route=' . $this->entity);
            }
        }

        $input = array();
        foreach ($this->definition['fields'] as $name => $field) {
            $input[$name] = isset($_POST[$name]) && is_string($_POST[$name])
                ? trim($_POST[$name])
                : '';
        }
        $errors = $this->validate($input, $action === 'edit' ? $id : null);

        if ($errors) {
            http_response_code(422);
            $this->renderForm($existing, $errors, $input);
            return;
        }

        $values = array();
        foreach ($this->definition['fields'] as $name => $field) {
            if ($name === 'password') {
                if ($input[$name] !== '') {
                    $values['password_hash'] = password_hash($input[$name], PASSWORD_DEFAULT);
                }
            } else {
                $values[$name] = $field['type'] === 'number' && $input[$name] === ''
                    ? null
                    : $input[$name];
            }
        }

        try {
            if ($action === 'new') {
                $this->records->create($this->entity, $values);
                set_flash('success', ucfirst($this->definition['singular']) . ' created successfully.');
            } else {
                $updated = $this->records->update($this->entity, $id, $values);
                set_flash('success', $updated
                    ? ucfirst($this->definition['singular']) . ' saved successfully.'
                    : 'No changes were needed; this record is already up to date.');
            }
            redirect_to('index.php?route=' . $this->entity);
        } catch (PDOException $exception) {
            error_log('Tailoring system save failed: ' . $exception->getMessage());
            http_response_code(422);
            $errors['form'] = 'The record could not be saved. Check that unique values are not already in use.';
            $this->renderForm($existing, $errors, $input);
        }
    }

    public function delete()
    {
        require_post();
        verify_csrf();

        $id = isset($_POST['id']) ? filter_var($_POST['id'], FILTER_VALIDATE_INT) : false;
        if (!$id || $id < 1) {
            set_flash('error', 'Choose a valid record to delete.');
            redirect_to('index.php?route=' . $this->entity);
        }
        if ($this->entity === 'users' && (int) $id === (int) current_user()['user_id']) {
            set_flash('error', 'You cannot delete the account you are currently using.');
            redirect_to('index.php?route=users');
        }

        try {
            $deleted = $this->records->delete($this->entity, $id);
            set_flash($deleted ? 'success' : 'error', $deleted
                ? ucfirst($this->definition['singular']) . ' deleted.'
                : 'That record no longer exists.');
        } catch (PDOException $exception) {
            error_log('Tailoring system delete failed: ' . $exception->getMessage());
            set_flash('error', 'This record is still in use and cannot be deleted. Remove or reassign its related orders first.');
        }

        redirect_to('index.php?route=' . $this->entity);
    }

    private function renderForm($record, $errors, $input)
    {
        $options = array();
        foreach ($this->definition['fields'] as $field) {
            if ($field['type'] === 'relation') {
                $options[$field['entity']] = $this->records->options($field['entity']);
            }
        }

        render_page('records/form', array(
            'pageTitle' => ($record ? 'Edit ' : 'Add ') . $this->definition['singular'],
            'entity' => $this->entity,
            'definition' => $this->definition,
            'record' => $record,
            'input' => $input,
            'errors' => $errors,
            'options' => $options,
        ));
    }

    private function validate($input, $excludeId)
    {
        $errors = array();

        foreach ($this->definition['fields'] as $name => $field) {
            $value = $input[$name];
            $required = !empty($field['required']) && !($name === 'password' && $excludeId !== null);
            if ($required && $value === '') {
                $errors[$name] = $field['label'] . ' is required.';
                continue;
            }
            if ($value === '') {
                continue;
            }
            if ($field['type'] !== 'number' && isset($field['max']) && strlen($value) > $field['max']) {
                $errors[$name] = $field['label'] . ' must be ' . $field['max'] . ' characters or fewer.';
                continue;
            }
            if ($field['type'] === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $errors[$name] = 'Enter a valid email address.';
                continue;
            }
            if ($field['type'] === 'tel') {
                $digitCount = preg_match_all('/[0-9]/', $value);
                if (!preg_match('/\A\+?[0-9(). -]*[0-9][0-9(). -]*\z/', $value) ||
                    $digitCount < 7 || $digitCount > $field['max_digits']) {
                    $errors[$name] = 'Enter a valid phone number using 7 to ' . $field['max_digits'] . ' digits.';
                    continue;
                }
            }
            if ($field['type'] === 'password' && strlen($value) < 10) {
                $errors[$name] = 'Use a password with at least 10 characters.';
                continue;
            }
            if ($field['type'] === 'number' && (!is_numeric($value) ||
                (float) $value < $field['min'] || (float) $value > $field['max'])) {
                $errors[$name] = 'Enter an amount between ' . $field['min'] . ' and ' . $field['max'] . '.';
                continue;
            }
            if ($field['type'] === 'date') {
                $date = DateTime::createFromFormat('Y-m-d', $value);
                if (!$date || $date->format('Y-m-d') !== $value) {
                    $errors[$name] = 'Enter a valid due date.';
                    continue;
                }
            }
            if ($field['type'] === 'select' && !array_key_exists($value, $field['options'])) {
                $errors[$name] = 'Choose a valid ' . strtolower($field['label']) . '.';
                continue;
            }
            if ($field['type'] === 'relation') {
                $validId = filter_var($value, FILTER_VALIDATE_INT);
                if (!$validId || $validId < 1) {
                    $errors[$name] = 'Choose a valid ' . strtolower($field['label']) . '.';
                    continue;
                }
                $validOptions = $this->records->options($field['entity']);
                $validIds = array_map('intval', array_column($validOptions, 'id'));
                if (!in_array((int) $validId, $validIds, true)) {
                    $errors[$name] = 'Choose an existing ' . strtolower($field['label']) . '.';
                }
            }
        }

        foreach (array('username', 'email') as $uniqueField) {
            if (isset($input[$uniqueField]) && $input[$uniqueField] !== '' &&
                $this->records->valueExists($this->entity, $uniqueField, $input[$uniqueField], $excludeId)) {
                $errors[$uniqueField] = 'That ' . ($uniqueField === 'email' ? 'email address' : $uniqueField) . ' is already in use.';
            }
        }

        if ($this->entity === 'users' && $excludeId !== null && isset($input['role']) &&
            $input['role'] === 'staff' && $this->records->adminCount() <= 1) {
            $existing = $this->records->find('users', $excludeId);
            if ($existing && $existing['role'] === 'admin') {
                $errors['role'] = 'At least one administrator account must remain active.';
            }
        }

        return $errors;
    }
}
