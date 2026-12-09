<?php

class ApiController
{
    private $records;

    public function __construct($records)
    {
        $this->records = $records;
    }

    public function search()
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');

        $entity = isset($_GET['entity']) && is_string($_GET['entity']) ? $_GET['entity'] : '';
        $search = isset($_GET['search']) && is_string($_GET['search']) ? trim($_GET['search']) : '';
        if (!entity_definition($entity) || strlen($search) > 100) {
            http_response_code(400);
            echo json_encode(array('message' => 'Choose a valid record type and a search of 100 characters or fewer.'));
            return;
        }

        $data = $this->records->listRecords($entity, $search);
        echo json_encode(array(
            'data' => $data,
            'meta' => array('count' => count($data)),
        ));
    }
}
