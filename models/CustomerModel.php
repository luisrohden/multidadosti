<?php
class CustomerModel {
    private $customers;
    
    public function __construct() {
        // Load customer data from the data file
        $this->customers = require __DIR__ . '/../data/clientes.php';
    }
    
    /**
     * Get all customers
     * @return array
     */
    public function getAll($sort = 'nome', $order = 'asc') {
        $result = $this->customers;
        return $this->sortCustomers($result, $sort, $order);
    }

    /**
     * Sort customers by specified field
     * @param array $customers
     * @param string $sort - field to sort by
     * @param string $order - 'asc' or 'desc'
     * @return array
     */
    private function sortCustomers($customers, $sort = 'nome', $order = 'asc') {
        usort($customers, function($a, $b) use ($sort, $order) {
            // Handle different field names (português/inglês)
            $field = $this->getFieldName($sort);
            
            if (!isset($a[$field]) || !isset($b[$field])) {
                return 0;
            }
            
            // Case-insensitive comparison for string fields
            if (is_string($a[$field])) {
                $compare = strcmp(
                    strtolower($a[$field]), 
                    strtolower($b[$field])
                );
            } else {
                $compare = $a[$field] <=> $b[$field];
            }
            
            return $order === 'asc' ? $compare : -$compare;
        });
        
        return $customers;
    }
    
    /**
     * Filter customers by city (case-insensitive, partial match)
     * @param string $city
     * @return array
     */
    public function filterByCity($city) {
        if (empty($city)) {
            return $this->customers;
        }
        
        return array_filter($this->customers, function($customer) use ($city) {
            return stripos($customer['cidade'], $city) !== false;
        });
    }
    
    /**
     * Filter customers by DDD (first 2 digits of phone number)
     * @param string $ddd
     * @return array
     */
    public function filterByDDD($ddd) {
        if (empty($ddd)) {
            return $this->customers;
        }
        
        return array_filter($this->customers, function($customer) use ($ddd) {
            // Phone format: 11987654321 (DDD is first 2 digits)
            return substr($customer['telefone'], 0, 2) == $ddd;
        });
    }
    
    /**
     * Filter customers by name (case-insensitive, partial match)
     * @param string $name
     * @return array
     */
    public function filterByName($name) {
        if (empty($name)) {
            return $this->customers;
        }
        
        return array_filter($this->customers, function($customer) use ($name) {
            return stripos($customer['nome'], $name) !== false;
        });
    }
    
    /**
     * Get customers with multiple filters applied
     * @param array $filters - Available keys: city, ddd, name
     * @return array
     */
    public function getFiltered($filters = []) {
        $result = $this->customers;
        
        // Apply city filter
        if (!empty($filters['city'])) {
            $result = $this->filterByCity($filters['city']);
        }
        
        // Apply DDD filter
        if (!empty($filters['ddd'])) {
            $result = $this->filterByDDD($filters['ddd']);
        }
        
        // Apply name filter
        if (!empty($filters['name'])) {
            $result = $this->filterByName($filters['name']);
        }
        
        // Re-index array to remove gaps from array_filter
        return array_values($result);
    }
    
    /**
     * Find a customer by ID
     * @param int $id
     * @return array|null
     */
    public function findById($id) {
        foreach ($this->customers as $customer) {
            if ($customer['id'] == $id) {
                return $customer;
            }
        }
        return null;
    }
    
    /**
     * Get unique cities from all customers
     * @return array
     */
    public function getUniqueCities() {
        $cities = array_column($this->customers, 'cidade');
        return array_values(array_unique($cities));
    }
    
    /**
     * Get customer count by city
     * @return array
     */
    public function getCountByCity() {
        $counts = [];
        foreach ($this->customers as $customer) {
            $city = $customer['cidade'];
            if (!isset($counts[$city])) {
                $counts[$city] = 0;
            }
            $counts[$city]++;
        }
        return $counts;
    }
}