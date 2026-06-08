// app.js - Main orchestrator
document.addEventListener('DOMContentLoaded', () => {
    console.log('App started');
    
    const container = document.getElementById('relatorio');
    
    if (!container) {
        console.error('Element #relatorio not found');
        return;
    }
    
    async function loadAndDisplayCustomers() {
        // Show loading
        container.innerHTML = ReportRenderer.renderLoading();
        
        try {
            // Fetch data from API
            const response = await CustomersAPI.getCustomers();
            
            if (response.success) {
                // Render table with data
                const summary = ReportRenderer.renderSummary(response.total, response.filters);
                const table = ReportRenderer.renderTable(response.data);
                container.innerHTML = summary + table;
            } else {
                container.innerHTML = ReportRenderer.renderError(response.error || 'Unknown error');
            }
        } catch (error) {
            console.error('Load failed:', error);
            container.innerHTML = ReportRenderer.renderError(error.message);
        }
    }
    
    // Initial load
    loadAndDisplayCustomers();
});