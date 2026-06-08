// customersAPI.js - Responsible for backend communication only
const CustomersAPI = {
    baseUrl: '/api/clientes.php',
    
    async getCustomers(filters = {}) {
        const params = {
            action: 'report',
            ...filters
        };
        
        // Remove empty filters
        Object.keys(params).forEach(key => {
            if (params[key] === null || params[key] === undefined || params[key] === '') {
                delete params[key];
            }
        });
        
        const queryString = new URLSearchParams(params).toString();
        const url = `${this.baseUrl}?${queryString}`;
        
        console.log('Fetching:', url);
        
        try {
            const response = await fetch(url);
            
            if (!response.ok) {
                throw new Error(`HTTP error: ${response.status}`);
            }
            
            const data = await response.json();
            
            if (data.success === false) {
                throw new Error(data.error || 'Unknown API error');
            }
            
            return data;
        } catch (error) {
            console.error('CustomersAPI error:', error);
            throw error;
        }
    }
};