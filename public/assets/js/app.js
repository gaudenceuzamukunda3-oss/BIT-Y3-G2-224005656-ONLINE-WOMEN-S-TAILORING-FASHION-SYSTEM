document.addEventListener('DOMContentLoaded', function () {
    var menuButton = document.querySelector('.nav-toggle');
    var navigation = document.querySelector('.primary-nav');

    if (menuButton && navigation) {
        menuButton.addEventListener('click', function () {
            var expanded = menuButton.getAttribute('aria-expanded') === 'true';
            menuButton.setAttribute('aria-expanded', String(!expanded));
            navigation.classList.toggle('nav-open', !expanded);
        });
    }

    document.querySelectorAll('[data-confirm-delete]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.confirm('Delete this record? This cannot be undone.')) {
                event.preventDefault();
            }
        });
    });

    document.querySelectorAll('[data-validate]').forEach(function (form) {
        var phoneInputs = form.querySelectorAll('input[type="tel"]');

        function validatePhone(input) {
            var digits = input.value.replace(/\D/g, '').length;
            var maxDigits = Number(input.getAttribute('data-max-digits'));
            var validFormat = /^\+?[0-9(). -]*[0-9][0-9(). -]*$/.test(input.value);
            var invalid = input.value !== '' && (digits < 7 || digits > maxDigits || !validFormat);
            input.setCustomValidity(invalid
                ? 'Enter a valid phone number using 7 to ' + maxDigits + ' digits.'
                : '');
        }

        phoneInputs.forEach(function (input) {
            input.addEventListener('input', function () {
                validatePhone(input);
            });
        });

        form.addEventListener('submit', function (event) {
            phoneInputs.forEach(validatePhone);
            if (!form.checkValidity()) {
                event.preventDefault();
                form.reportValidity();
            }
        });
    });

    var searchForm = document.querySelector('[data-live-search]');
    if (searchForm) {
        var searchInput = searchForm.querySelector('input[type="search"]');
        var rows = document.querySelector('[data-record-rows]');
        var count = document.querySelector('[data-result-count]');
        var emptyState = document.querySelector('[data-empty-state]');
        var status = document.querySelector('[data-search-status]');
        var csrf = document.querySelector('meta[name="csrf-token"]');
        var timer;
        var controller;
        var labels = {
            users: ['username', 'email', 'role', 'created_at'],
            tailors: ['full_name', 'phone', 'specialty'],
            customers: ['full_name', 'phone', 'bust_cm', 'waist_cm', 'hip_cm'],
            orders: ['garment_type', 'customer_name', 'tailor_name', 'amount', 'due_date', 'status']
        };
        var headers = {
            username: 'Username', email: 'Email', role: 'Role', created_at: 'Created',
            full_name: 'Name', phone: 'Phone', specialty: 'Specialty',
            bust_cm: 'Bust (cm)', waist_cm: 'Waist (cm)', hip_cm: 'Hip (cm)', garment_type: 'Garment',
            customer_name: 'Customer', tailor_name: 'Tailor', amount: 'Amount',
            due_date: 'Due date', status: 'Status'
        };
        var entity = searchForm.getAttribute('data-entity');

        function addCell(row, key, value) {
            var cell = document.createElement('td');
            if (key === 'status') {
                var badge = document.createElement('span');
                badge.className = 'status status-' + value;
                badge.textContent = String(value).replace(/_/g, ' ');
                cell.appendChild(badge);
            } else if (key === 'role') {
                var role = document.createElement('span');
                role.className = 'role-pill';
                role.textContent = String(value).charAt(0).toUpperCase() + String(value).slice(1);
                cell.appendChild(role);
            } else if (key === 'amount' || key === 'bust_cm' || key === 'waist_cm' || key === 'hip_cm') {
                if (value === null || value === '') {
                    cell.textContent = '—';
                    row.appendChild(cell);
                    return;
                }
                cell.textContent = Number(value).toFixed(key === 'amount' ? 2 : 1);
            } else if (key === 'created_at') {
                cell.textContent = new Date(String(value).replace(' ', 'T')).toLocaleDateString();
            } else {
                cell.textContent = value === null ? '' : String(value);
            }
            if (key === 'username' || key === 'garment_type' || key === 'full_name') {
                cell.className = 'cell-strong';
            }
            row.appendChild(cell);
        }

        function render(data) {
            var fragment = document.createDocumentFragment();
            data.forEach(function (record) {
                var row = document.createElement('tr');
                labels[entity].forEach(function (key) {
                    addCell(row, key, record[key]);
                });
                var actions = document.createElement('td');
                actions.className = 'row-actions';
                var edit = document.createElement('a');
                edit.className = 'action-link';
                edit.href = 'index.php?route=' + encodeURIComponent(entity) + '&action=edit&id=' + encodeURIComponent(record.id);
                edit.textContent = 'Edit';
                actions.appendChild(edit);
                var separator = document.createTextNode(' ');
                actions.appendChild(separator);
                var deleteForm = document.createElement('form');
                deleteForm.method = 'post';
                deleteForm.action = 'index.php?route=' + encodeURIComponent(entity) + '&action=delete';
                deleteForm.className = 'inline-form';
                deleteForm.setAttribute('data-confirm-delete', '');
                var token = document.createElement('input');
                token.type = 'hidden';
                token.name = 'csrf_token';
                token.value = csrf ? csrf.content : '';
                var id = document.createElement('input');
                id.type = 'hidden';
                id.name = 'id';
                id.value = record.id;
                var button = document.createElement('button');
                button.type = 'submit';
                button.className = 'action-link action-danger';
                button.textContent = 'Delete';
                deleteForm.append(token, id, button);
                deleteForm.addEventListener('submit', function (event) {
                    if (!window.confirm('Delete this record? This cannot be undone.')) {
                        event.preventDefault();
                    }
                });
                actions.appendChild(deleteForm);
                row.appendChild(actions);
                fragment.appendChild(row);
            });
            rows.replaceChildren(fragment);
            count.textContent = data.length + (data.length === 1 ? ' record' : ' records');
            emptyState.hidden = data.length > 0;
        }

        searchInput.addEventListener('input', function () {
            window.clearTimeout(timer);
            timer = window.setTimeout(async function () {
                if (controller) {
                    controller.abort();
                }
                controller = new AbortController();
                status.textContent = 'Searching…';
                try {
                    var url = 'index.php?route=api-search&entity=' + encodeURIComponent(entity) +
                        '&search=' + encodeURIComponent(searchInput.value);
                    var response = await fetch(url, {
                        headers: { Accept: 'application/json' },
                        signal: controller.signal
                    });
                    var result = await response.json();
                    if (!response.ok) {
                        throw new Error(result.message || 'Search could not be completed.');
                    }
                    render(result.data);
                    status.textContent = result.meta.count + ' matching records.';
                } catch (error) {
                    if (error.name !== 'AbortError') {
                        status.textContent = error.message || 'Search could not be completed.';
                    }
                }
            }, 250);
        });

        searchInput.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                searchInput.value = '';
                searchInput.dispatchEvent(new Event('input'));
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === '/' && !/INPUT|TEXTAREA|SELECT/.test(document.activeElement.tagName)) {
                event.preventDefault();
                searchInput.focus();
            }
        });
    }
});
