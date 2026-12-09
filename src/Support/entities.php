<?php

function entity_definitions()
{
    return array(
        'users' => array(
            'label' => 'Team accounts',
            'singular' => 'team account',
            'table' => 'users',
            'id' => 'user_id',
            'admin_only' => true,
            'list_columns' => array('username', 'email', 'role', 'created_at'),
            'fields' => array(
                'username' => array('label' => 'Username', 'type' => 'text', 'required' => true, 'max' => 60),
                'email' => array('label' => 'Email address', 'type' => 'email', 'required' => true, 'max' => 150),
                'password' => array('label' => 'Password', 'type' => 'password', 'required' => true, 'max' => 255),
                'role' => array('label' => 'Role', 'type' => 'select', 'required' => true, 'options' => array(
                    'admin' => 'Administrator',
                    'staff' => 'Staff',
                )),
            ),
        ),
        'tailors' => array(
            'label' => 'Tailors',
            'singular' => 'tailor',
            'table' => 'tailors',
            'id' => 'tailor_id',
            'list_columns' => array('full_name', 'phone', 'specialty'),
            'fields' => array(
                'full_name' => array('label' => 'Full name', 'type' => 'text', 'required' => true, 'max' => 120),
                'phone' => array('label' => 'Phone', 'type' => 'tel', 'required' => true, 'max' => 30, 'max_digits' => 13),
                'specialty' => array('label' => 'Specialty', 'type' => 'text', 'required' => true, 'max' => 120),
            ),
        ),
        'customers' => array(
            'label' => 'Customers',
            'singular' => 'customer',
            'table' => 'customers',
            'id' => 'customer_id',
            'list_columns' => array('full_name', 'phone', 'bust_cm', 'waist_cm', 'hip_cm'),
            'fields' => array(
                'full_name' => array('label' => 'Full name', 'type' => 'text', 'required' => true, 'max' => 120),
                'phone' => array('label' => 'Phone', 'type' => 'tel', 'required' => true, 'max' => 30, 'max_digits' => 13),
                'bust_cm' => array('label' => 'Bust (cm)', 'type' => 'number', 'required' => false, 'min' => 1, 'max' => 300, 'step' => '0.1'),
                'waist_cm' => array('label' => 'Waist (cm)', 'type' => 'number', 'required' => false, 'min' => 1, 'max' => 300, 'step' => '0.1'),
                'hip_cm' => array('label' => 'Hip (cm)', 'type' => 'number', 'required' => false, 'min' => 1, 'max' => 300, 'step' => '0.1'),
                'shoulder_cm' => array('label' => 'Shoulder (cm)', 'type' => 'number', 'required' => false, 'min' => 1, 'max' => 300, 'step' => '0.1'),
                'sleeve_length_cm' => array('label' => 'Sleeve length (cm)', 'type' => 'number', 'required' => false, 'min' => 1, 'max' => 300, 'step' => '0.1'),
                'garment_length_cm' => array('label' => 'Garment length (cm)', 'type' => 'number', 'required' => false, 'min' => 1, 'max' => 300, 'step' => '0.1'),
                'fitting_notes' => array('label' => 'Fitting notes', 'type' => 'textarea', 'required' => false, 'max' => 2000),
            ),
        ),
        'orders' => array(
            'label' => 'Orders',
            'singular' => 'order',
            'table' => 'orders',
            'id' => 'order_id',
            'list_columns' => array('garment_type', 'customer_name', 'tailor_name', 'amount', 'due_date', 'status'),
            'fields' => array(
                'customer_id' => array('label' => 'Customer', 'type' => 'relation', 'required' => true, 'entity' => 'customers'),
                'tailor_id' => array('label' => 'Tailor', 'type' => 'relation', 'required' => true, 'entity' => 'tailors'),
                'garment_type' => array('label' => 'Garment', 'type' => 'text', 'required' => true, 'max' => 120),
                'amount' => array('label' => 'Amount', 'type' => 'number', 'required' => true, 'min' => 0.01, 'max' => 99999999.99, 'step' => '0.01'),
                'due_date' => array('label' => 'Due date', 'type' => 'date', 'required' => true),
                'status' => array('label' => 'Status', 'type' => 'select', 'required' => true, 'options' => array(
                    'received' => 'Received',
                    'in_progress' => 'In progress',
                    'ready' => 'Ready for fitting',
                    'delivered' => 'Delivered',
                    'cancelled' => 'Cancelled',
                )),
            ),
        ),
    );
}

function entity_definition($entity)
{
    $definitions = entity_definitions();
    return isset($definitions[$entity]) ? $definitions[$entity] : null;
}
