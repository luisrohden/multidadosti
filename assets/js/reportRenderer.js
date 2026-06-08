// reportRenderer.js - Responsible for HTML rendering only
const ReportRenderer = {
    renderLoading() {
        return '<div class="loading">Carregando clientes...</div>';
    },
    
    renderError(message) {
        return `<div class="error">❌ Error: ${message}</div>`;
    },
    
    renderEmpty() {
        return '<div class="empty">Nenhum cliente localizado</div>';
    },
    
    renderTable(customers) {
        if (!customers || customers.length === 0) {
            return this.renderEmpty();
        }
        
        let html = '<table class="report-table">';
        html += `
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Cidade</th>
                    <th>Telefone</th>
                </tr>
            </thead>
            <tbody>
        `;
        
        customers.forEach(customer => {
            html += `
                <tr>
                    <td>${customer.id}</td>
                    <td>${this.escapeHtml(customer.nome)}</td>
                    <td>${this.escapeHtml(customer.email)}</td>
                    <td>${this.escapeHtml(customer.cidade)}</td>
                    <td>${this.formatPhone(customer.telefone)}</td>
                </tr>
            `;
        });
        
        html += '</tbody></table>';
        return html;
    },
    
    formatPhone(phone) {
        if (phone && phone.length === 11) {
            return `(${phone.substr(0,2)}) ${phone.substr(2,5)}-${phone.substr(7,4)}`;
        }
        return phone;
    },
    
    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    },
    
    renderSummary(total, filters) {
        let filterText = '';
        if (filters && Object.keys(filters).length > 0) {
            filterText = ` | Filters: ${JSON.stringify(filters)}`;
        }
        return `<div class="summary">Clientes total: ${total}${filterText}</div>`;
    }
};