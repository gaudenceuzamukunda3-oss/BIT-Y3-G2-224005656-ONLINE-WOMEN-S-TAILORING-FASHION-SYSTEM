<?php

class RecordModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function authenticate($identity, $password)
    {
        $statement = $this->db->prepare(
            'SELECT user_id, username, email, password_hash, role
             FROM users
             WHERE username = :username OR email = :email
             LIMIT 1'
        );
        $statement->execute(array(':username' => $identity, ':email' => $identity));
        $user = $statement->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return null;
        }

        unset($user['password_hash']);
        return $user;
    }

    public function findActiveUser($id)
    {
        $statement = $this->db->prepare(
            'SELECT user_id, username, email, role FROM users WHERE user_id = :id'
        );
        $statement->execute(array(':id' => $id));
        return $statement->fetch() ?: null;
    }

    public function listRecords($entity, $search = '')
    {
        $search = trim($search);
        $pattern = '%' . $search . '%';

        switch ($entity) {
            case 'users':
                $statement = $this->db->prepare(
                    'SELECT user_id AS id, username, email, role, created_at
                     FROM users
                     WHERE :search = \'\'
                        OR username LIKE :username
                        OR email LIKE :email
                        OR role LIKE :role
                     ORDER BY user_id DESC LIMIT 200'
                );
                $statement->execute(array(
                    ':search' => $search,
                    ':username' => $pattern,
                    ':email' => $pattern,
                    ':role' => $pattern,
                ));
                break;
            case 'tailors':
                $statement = $this->db->prepare(
                    'SELECT tailor_id AS id, full_name, phone, specialty
                     FROM tailors
                     WHERE :search = \'\'
                        OR full_name LIKE :name
                        OR phone LIKE :phone
                        OR specialty LIKE :specialty
                     ORDER BY tailor_id DESC LIMIT 200'
                );
                $statement->execute(array(
                    ':search' => $search,
                    ':name' => $pattern,
                    ':phone' => $pattern,
                    ':specialty' => $pattern,
                ));
                break;
            case 'customers':
                $statement = $this->db->prepare(
                    'SELECT customer_id AS id, full_name, phone, bust_cm, waist_cm, hip_cm
                     FROM customers
                     WHERE :search = \'\'
                        OR full_name LIKE :name
                        OR phone LIKE :phone
                        OR fitting_notes LIKE :notes
                     ORDER BY customer_id DESC LIMIT 200'
                );
                $statement->execute(array(
                    ':search' => $search,
                    ':name' => $pattern,
                    ':phone' => $pattern,
                    ':notes' => $pattern,
                ));
                break;
            case 'orders':
                $statement = $this->db->prepare(
                    'SELECT o.order_id AS id, o.garment_type, c.full_name AS customer_name,
                            t.full_name AS tailor_name, o.amount, o.due_date, o.status
                     FROM orders o
                     INNER JOIN customers c ON c.customer_id = o.customer_id
                     INNER JOIN tailors t ON t.tailor_id = o.tailor_id
                     WHERE :search = \'\'
                        OR o.garment_type LIKE :garment
                        OR c.full_name LIKE :customer
                        OR t.full_name LIKE :tailor
                        OR o.status LIKE :status
                     ORDER BY o.order_id DESC LIMIT 200'
                );
                $statement->execute(array(
                    ':search' => $search,
                    ':garment' => $pattern,
                    ':customer' => $pattern,
                    ':tailor' => $pattern,
                    ':status' => $pattern,
                ));
                break;
            default:
                throw new InvalidArgumentException('Unknown record type.');
        }

        return $statement->fetchAll();
    }

    public function find($entity, $id)
    {
        $definition = entity_definition($entity);
        if ($definition === null) {
            return null;
        }

        $statement = $this->db->prepare(
            'SELECT * FROM ' . $definition['table'] . ' WHERE ' . $definition['id'] . ' = :id'
        );
        $statement->execute(array(':id' => $id));
        $record = $statement->fetch();

        if ($record && $entity === 'users') {
            unset($record['password_hash']);
        }

        return $record ?: null;
    }

    public function create($entity, $values)
    {
        $definition = entity_definition($entity);
        $columns = array_keys($values);
        $placeholders = array();
        $parameters = array();

        foreach ($columns as $column) {
            $placeholders[] = ':' . $column;
            $parameters[':' . $column] = $values[$column];
        }

        $sql = 'INSERT INTO ' . $definition['table'] .
            ' (' . implode(', ', $columns) . ') VALUES (' . implode(', ', $placeholders) . ')';
        $statement = $this->db->prepare($sql);
        $statement->execute($parameters);
        return $this->db->lastInsertId();
    }

    public function update($entity, $id, $values)
    {
        $definition = entity_definition($entity);
        $assignments = array();
        $parameters = array(':id' => $id);

        foreach ($values as $column => $value) {
            $assignments[] = $column . ' = :' . $column;
            $parameters[':' . $column] = $value;
        }

        if (!$assignments) {
            return false;
        }

        $statement = $this->db->prepare(
            'UPDATE ' . $definition['table'] . ' SET ' . implode(', ', $assignments) .
            ' WHERE ' . $definition['id'] . ' = :id'
        );
        $statement->execute($parameters);
        return $statement->rowCount() > 0;
    }

    public function delete($entity, $id)
    {
        $definition = entity_definition($entity);
        $statement = $this->db->prepare(
            'DELETE FROM ' . $definition['table'] . ' WHERE ' . $definition['id'] . ' = :id'
        );
        $statement->execute(array(':id' => $id));
        return $statement->rowCount() > 0;
    }

    public function valueExists($entity, $column, $value, $excludeId = null)
    {
        $definition = entity_definition($entity);
        if ($definition === null || !in_array($column, array('username', 'email'), true)) {
            return false;
        }

        $sql = 'SELECT COUNT(*) FROM ' . $definition['table'] . ' WHERE ' . $column . ' = :value';
        $parameters = array(':value' => $value);
        if ($excludeId !== null) {
            $sql .= ' AND ' . $definition['id'] . ' <> :exclude_id';
            $parameters[':exclude_id'] = $excludeId;
        }

        $statement = $this->db->prepare($sql);
        $statement->execute($parameters);
        return (int) $statement->fetchColumn() > 0;
    }

    public function adminCount()
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
    }

    public function options($entity)
    {
        if ($entity === 'customers') {
            return $this->db->query(
                'SELECT customer_id AS id, full_name AS label FROM customers ORDER BY full_name'
            )->fetchAll();
        }
        if ($entity === 'tailors') {
            return $this->db->query(
                'SELECT tailor_id AS id, full_name AS label FROM tailors ORDER BY full_name'
            )->fetchAll();
        }

        throw new InvalidArgumentException('Unknown option list.');
    }

    public function dashboardCounts()
    {
        return array(
            'orders' => (int) $this->db->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
            'customers' => (int) $this->db->query('SELECT COUNT(*) FROM customers')->fetchColumn(),
            'tailors' => (int) $this->db->query('SELECT COUNT(*) FROM tailors')->fetchColumn(),
            'active_orders' => (int) $this->db->query(
                "SELECT COUNT(*) FROM orders WHERE status IN ('received', 'in_progress', 'ready')"
            )->fetchColumn(),
        );
    }
}
