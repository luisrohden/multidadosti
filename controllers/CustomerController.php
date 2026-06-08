<?php
require_once __DIR__ . '/../models/CustomerModel.php';

class CustomerController {
    private $model;
    
    public function __construct() {
        $this->model = new CustomerModel();
    }
    
    /**
     * Handles the incoming request and delegates to appropriate method
     * @param array $params - GET parameters
     */
    public function handleRequest($params) {
        $action = $params['action'] ?? '';
        
        // Validate action - must be 'report'
        if ($action !== 'report') {
            $this->sendError('Invalid action. Use action=report', 400);
            return;
        }
        
        // Extract filters from request (supports both English and Portuguese param names)
        $filters = [
            'city' => $params['city'] ?? $params['cidade'] ?? null,
            'ddd' => $params['ddd'] ?? null,
            'name' => $params['name'] ?? $params['nome'] ?? null
        ];
        
        // Generate the report
        $this->getReport($filters);
    }
    
    /**
     * Generates the customer report
     * @param array $filters - Optional filters (city, ddd, name)
     */
    public function getReport($filters = []) {
        $customers = $this->model->getFiltered($filters);
        
        echo json_encode([
            'success' => true,
            'total' => count($customers),
            'filters' => array_filter($filters),
            'data' => $customers
        ]);
    }
    
    /**
     * Sends an error response as JSON
     * @param string $message - Error message
     * @param int $code - HTTP status code
     */
    private function sendError($message, $code = 400) {
        http_response_code($code);
        echo json_encode([
            'success' => false,
            'error' => $message
        ]);
    }
}