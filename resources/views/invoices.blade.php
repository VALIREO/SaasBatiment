<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoices - Invoice SaaS</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-color: #0b0f19;
            --surface-color: rgba(15, 23, 42, 0.6);
            --text-main: #ffffff;
            --text-muted: #94a3b8;
            --accent-primary: #3b82f6;
            --accent-secondary: #8b5cf6;
            --accent-gradient: linear-gradient(135deg, var(--accent-primary) 0%, var(--accent-secondary) 100%);
            --glass-border: rgba(255, 255, 255, 0.08);
            --input-bg: rgba(15, 23, 42, 0.6);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Outfit', sans-serif; }

        body {
            background-color: var(--bg-color); color: var(--text-main);
            display: flex; min-height: 100vh;
        }

        body::before {
            content: ''; position: fixed; top: -200px; left: -200px; width: 600px; height: 600px;
            border-radius: 50%; filter: blur(140px); z-index: -1;
            background: rgba(59, 130, 246, 0.15);
        }

        /* Sidebar */
        .sidebar {
            width: 260px; background: var(--surface-color); border-right: 1px solid var(--glass-border);
            backdrop-filter: blur(24px); padding: 1.5rem; display: flex; flex-direction: column;
            position: fixed; height: 100vh; left: 0; top: 0; z-index: 50;
        }

        .logo {
            font-size: 1.5rem; font-weight: 700;
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            text-decoration: none; display: flex; align-items: center; gap: 0.5rem; margin-bottom: 3rem;
        }

        .nav-item {
            padding: 0.8rem 1rem; border-radius: 8px; color: var(--text-muted); text-decoration: none;
            display: flex; align-items: center; gap: 0.75rem; transition: all 0.3s; margin-bottom: 0.5rem; font-weight: 500;
        }

        .nav-item.active, .nav-item:hover { background: rgba(59, 130, 246, 0.1); color: var(--text-main); }
        .nav-item.active { border-left: 3px solid var(--accent-primary); border-radius: 0 8px 8px 0; }

        /* Main Content */
        .main-content { margin-left: 260px; flex: 1; padding: 2rem 3rem; }

        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem; }

        .btn-primary {
            background: var(--accent-gradient); color: white; border: none; padding: 0.75rem 1.5rem;
            border-radius: 8px; font-weight: 500; cursor: pointer; box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
            transition: all 0.3s; display: inline-flex; align-items: center; gap: 0.5rem;
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(59, 130, 246, 0.5); }

        .btn-secondary {
            background: transparent; color: var(--text-main); border: 1px solid var(--glass-border); padding: 0.75rem 1.5rem;
            border-radius: 8px; font-weight: 500; cursor: pointer; transition: all 0.3s;
        }
        .btn-secondary:hover { background: rgba(255,255,255,0.05); }

        .btn-danger {
            background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239,68,68,0.2);
            padding: 0.4rem 0.8rem; border-radius: 6px; cursor: pointer; transition: all 0.3s;
        }
        
        .btn-success {
            background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2);
            padding: 0.4rem 0.8rem; border-radius: 6px; cursor: pointer; transition: all 0.3s;
        }

        .btn-view {
            background: rgba(255, 255, 255, 0.1); color: white; border: 1px solid var(--glass-border);
            padding: 0.4rem 0.8rem; border-radius: 6px; cursor: pointer; transition: all 0.3s;
        }

        .filters-row { display: flex; gap: 1rem; margin-bottom: 1.5rem; }
        
        .search-bar, .filter-select {
            padding: 0.75rem 1rem; background: var(--input-bg); border: 1px solid var(--glass-border);
            border-radius: 8px; color: white; outline: none; transition: border-color 0.3s;
        }
        .search-bar { flex: 1; max-width: 300px; }
        .filter-select { width: 150px; }

        .table-container {
            background: var(--surface-color); border: 1px solid var(--glass-border);
            border-radius: 12px; backdrop-filter: blur(12px); padding: 1.5rem; overflow-x: auto;
        }

        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 1rem; border-bottom: 1px solid var(--glass-border); }
        th { color: var(--text-muted); font-weight: 500; font-size: 0.9rem; }

        .status-badge { padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.8rem; font-weight: 500; }
        .status-badge.draft { background: rgba(148, 163, 184, 0.1); color: #cbd5e1; border: 1px solid rgba(148,163,184,0.2); }
        .status-badge.sent { background: rgba(59, 130, 246, 0.1); color: #93c5fd; border: 1px solid rgba(59,130,246,0.2); }
        .status-badge.paid { background: rgba(34, 197, 94, 0.1); color: #4ade80; border: 1px solid rgba(34,197,94,0.2); }
        .status-badge.cancelled { background: rgba(239, 68, 68, 0.1); color: #fca5a5; border: 1px solid rgba(239,68,68,0.2); }

        .actions { display: flex; gap: 0.5rem; }

        /* Modal Styles */
        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.6); backdrop-filter: blur(4px); display: flex; align-items: center; justify-content: center;
            z-index: 100; opacity: 0; pointer-events: none; transition: opacity 0.3s;
        }
        .modal-overlay.active { opacity: 1; pointer-events: all; }
        .modal {
            background: #0f172a; border: 1px solid var(--glass-border); border-radius: 16px; 
            width: 100%; max-width: 800px; max-height: 90vh; overflow-y: auto; padding: 2rem; transform: translateY(20px); transition: transform 0.3s;
        }
        .modal-overlay.active .modal { transform: translateY(0); }
        
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .modal-title { font-size: 1.5rem; font-weight: 600; }
        .close-btn { background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 1.5rem; }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-bottom: 2rem;}
        .form-group.full { grid-column: 1 / -1; }
        .form-label { display: block; margin-bottom: 0.5rem; font-size: 0.9rem; color: #cbd5e1; font-weight: 500; }
        .form-control {
            width: 100%; padding: 0.75rem 1rem; background: var(--input-bg); border: 1px solid var(--glass-border); 
            border-radius: 8px; color: white; outline: none; transition: border-color 0.3s;
        }
        
        .items-table { width: 100%; margin-bottom: 1.5rem; }
        .items-table th { padding: 0.5rem; border: none; border-bottom: 1px solid var(--glass-border); }
        .items-table td { padding: 0.5rem; border: none; }
        .items-table input { width: 100%; padding: 0.5rem; background: var(--input-bg); border: 1px solid var(--glass-border); border-radius: 4px; color: white; }

        .modal-footer { display: flex; justify-content: flex-end; gap: 1rem; border-top: 1px solid var(--glass-border); padding-top: 1.5rem; }
        .empty-state { text-align: center; padding: 3rem 1rem; color: var(--text-muted); }
        .loading-spinner { display: none; border: 3px solid rgba(255,255,255,0.1); border-top: 3px solid var(--accent-primary); border-radius: 50%; width: 24px; height: 24px; animation: spin 1s linear infinite; margin: 2rem auto; }
        @keyframes spin { 100% { transform: rotate(360deg); } }
    </style>
</head>
<body>
    @include('partials.notifications')
    <aside class="sidebar">
        <a href="/" class="logo">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: #3b82f6;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            InvoiceSaaS
        </a>

        <nav>
            <a href="{{ route('dashboard') }}" class="nav-item">Dashboard</a>
            <a href="{{ route('clients') }}" class="nav-item">Clients</a>
            <a href="{{ route('invoices') }}" class="nav-item active">Invoices</a>
            <a href="{{ route('payments') }}" class="nav-item">Payments</a>
            <a href="{{ route('products') }}" class="nav-item">Products</a>
            <a href="{{ route('quotes') }}" class="nav-item">Quotes</a>
            <a href="{{ route('taxes') }}" class="nav-item">Taxes</a>
            <a href="{{ route('units') }}" class="nav-item">Units</a>
            <a href="{{ route('settings') }}" class="nav-item">Settings</a>
        </nav>
        
        <div style="margin-top: auto;">
            <a href="#" class="nav-item" onclick="logout()" style="color: #ef4444;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                Sign Out
            </a>
        </div>
    </aside>

    <main class="main-content">
        <header>
            <div>
                <h1 style="margin-bottom: 0.25rem; font-size: 1.75rem;">Invoices</h1>
                <p style="color: var(--text-muted); font-size: 0.95rem;">Manage and create invoices.</p>
            </div>
            <div style="display: flex; gap: 0.75rem; align-items: center;">
                <button class="btn-secondary" onclick="exportInvoices()" style="display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; padding: 0.6rem 1.2rem;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    Export CSV
                </button>
                <button class="btn-primary" onclick="openInvoiceModal()">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    Create Invoice
                </button>
            </div>
        </header>

        <div class="filters-row">
            <input type="text" id="searchInput" class="search-bar" placeholder="Search by invoice number..." onkeyup="debounceFetch()">
            <select id="statusFilter" class="filter-select" onchange="fetchInvoices()">
                <option value="">All Statuses</option>
                <option value="draft">Draft</option>
                <option value="sent">Sent</option>
                <option value="paid">Paid</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>

        <div class="table-container">
            <div id="loading" class="loading-spinner"></div>
            
            <table id="dataTable">
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Client</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="dataTableBody"></tbody>
            </table>
            
            <div id="emptyState" class="empty-state" style="display: none;">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" style="margin-bottom: 1rem; opacity: 0.5;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                <h3>No invoices found</h3>
                <p>Create your first invoice to bill your clients.</p>
            </div>
        </div>
    </main>

    <!-- Create Invoice Modal (Simplified for Demo) -->
    <div class="modal-overlay" id="invoiceModal">
        <div class="modal">
            <div class="modal-header">
                <h2 class="modal-title">Create Invoice</h2>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            <form id="invoiceForm" onsubmit="saveInvoice(event)">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Client</label>
                        <select id="invClient" class="form-control" required></select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Currency</label>
                        <select id="invCurrency" class="form-control" required>
                            <option value="1">USD ($)</option>
                            <option value="2">EUR (€)</option>
                            <option value="3">MAD (DH)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Issue Date</label>
                        <input type="date" id="invIssueDate" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Due Date</label>
                        <input type="date" id="invDueDate" class="form-control">
                    </div>
                </div>

                <h3 style="margin-bottom: 1rem;">Items</h3>
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th style="width: 100px;">Qty</th>
                            <th style="width: 150px;">Price</th>
                            <th style="width: 50px;"></th>
                        </tr>
                    </thead>
                    <tbody id="invoiceItems">
                        <tr>
                            <td><input type="text" class="item-desc" required></td>
                            <td><input type="number" class="item-qty" value="1" min="0.001" step="0.001" required></td>
                            <td><input type="number" class="item-price" min="0" step="0.01" required></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
                <button type="button" class="btn-secondary" style="margin-bottom: 2rem;" onclick="addItemRow()">+ Add Item</button>

                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn-primary" id="saveBtn">Save Invoice</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let searchTimeout;
        function getHeaders() {
            const token = localStorage.getItem('auth_token');
            if(!token) window.location.href = '/login';
            return { 'Authorization': `Bearer ${token}`, 'Content-Type': 'application/json', 'Accept': 'application/json' };
        }

        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('invIssueDate').valueAsDate = new Date();
            fetchInvoices();
        });

        function debounceFetch() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(fetchInvoices, 500);
        }

        async function fetchInvoices() {
            const search = document.getElementById('searchInput').value;
            const status = document.getElementById('statusFilter').value;
            
            document.getElementById('dataTableBody').innerHTML = '';
            document.getElementById('dataTable').style.display = 'none';
            document.getElementById('emptyState').style.display = 'none';
            document.getElementById('loading').style.display = 'block';

            try {
                let url = '/api/invoices?';
                if (search) url += `search=${encodeURIComponent(search)}&`;
                if (status) url += `status=${status}&`;

                const res = await fetch(url, { headers: getHeaders() });
                if(res.status === 401) return window.location.href = '/login';
                const data = await res.json();
                
                document.getElementById('loading').style.display = 'none';

                if(data.data && data.data.length > 0) {
                    document.getElementById('dataTable').style.display = 'table';
                    data.data.forEach(inv => {
                        const tr = document.createElement('tr');
                        const clientName = inv.client ? inv.client.name : 'Unknown Client';
                        
                        let actions = `<a href="/invoices/${inv.id}/print" target="_blank" class="btn-view" style="text-decoration: none;">View</a>`;
                        
                        if(inv.status === 'draft') {
                            actions += ` <button class="btn-success" onclick="markSent(${inv.id})">Send</button>`;
                            actions += ` <button class="btn-danger" onclick="deleteInv(${inv.id})">Delete</button>`;
                        }

                        tr.innerHTML = `
                            <td style="font-weight: 500; color: var(--accent-primary);">${inv.invoice_number}</td>
                            <td>${clientName}</td>
                            <td>${inv.issue_date}</td>
                            <td style="color: var(--text-muted);">${inv.due_date || '-'}</td>
                            <td style="font-weight: 500;">${inv.total}</td>
                            <td><span class="status-badge ${inv.status}">${inv.status.toUpperCase()}</span></td>
                            <td class="actions">${actions}</td>
                        `;
                        document.getElementById('dataTableBody').appendChild(tr);
                    });
                } else {
                    document.getElementById('emptyState').style.display = 'block';
                }
            } catch(e) {
                document.getElementById('loading').style.display = 'none';
                console.error(e);
            }
        }

        async function populateClients() {
            try {
                const res = await fetch('/api/clients?per_page=100', { headers: getHeaders() });
                const data = await res.json();
                const select = document.getElementById('invClient');
                select.innerHTML = '<option value="">Select a Client...</option>';
                data.data.forEach(c => select.innerHTML += `<option value="${c.id}">${c.name}</option>`);
            } catch(e) { console.error('Failed to fetch clients'); }
        }

        function openInvoiceModal() {
            populateClients();
            document.getElementById('invoiceForm').reset();
            document.getElementById('invIssueDate').valueAsDate = new Date();
            document.getElementById('invoiceItems').innerHTML = `
                <tr>
                    <td><input type="text" class="item-desc" required></td>
                    <td><input type="number" class="item-qty" value="1" min="0.001" step="0.001" required></td>
                    <td><input type="number" class="item-price" min="0" step="0.01" required></td>
                    <td></td>
                </tr>`;
            document.getElementById('invoiceModal').classList.add('active');
        }

        function closeModal() { document.getElementById('invoiceModal').classList.remove('active'); }

        function addItemRow() {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><input type="text" class="item-desc" required></td>
                <td><input type="number" class="item-qty" value="1" min="0.001" step="0.001" required></td>
                <td><input type="number" class="item-price" min="0" step="0.01" required></td>
                <td><button type="button" class="btn-danger" onclick="this.closest('tr').remove()">X</button></td>
            `;
            document.getElementById('invoiceItems').appendChild(tr);
        }

        async function saveInvoice(e) {
            e.preventDefault();
            const btn = document.getElementById('saveBtn');
            btn.innerHTML = 'Saving...'; btn.disabled = true;

            const items = [];
            document.querySelectorAll('#invoiceItems tr').forEach(row => {
                items.push({
                    description: row.querySelector('.item-desc').value,
                    quantity: parseFloat(row.querySelector('.item-qty').value),
                    unit_price: parseFloat(row.querySelector('.item-price').value),
                });
            });

            const payload = {
                client_id: document.getElementById('invClient').value,
                currency_id: document.getElementById('invCurrency').value,
                issue_date: document.getElementById('invIssueDate').value,
                due_date: document.getElementById('invDueDate').value || null,
                items: items
            };

            try {
                const res = await fetch('/api/invoices', { method: 'POST', headers: getHeaders(), body: JSON.stringify(payload) });
                if (res.ok) { 
                    closeModal(); 
                    fetchInvoices(); 
                    showToast('Invoice created successfully');
                } 
                else { 
                    const err = await res.json(); 
                    showToast(err.message || 'Error saving invoice', 'error'); 
                }
            } catch(err) { showToast('Error processing request.', 'error'); }
            finally { btn.innerHTML = 'Save Invoice'; btn.disabled = false; }
        }

        async function deleteInv(id) {
            const confirmed = await showConfirm({
                title: 'Delete Invoice',
                text: 'Are you sure you want to delete this invoice? This action cannot be undone.',
                yesText: 'Delete',
                danger: true
            });
            
            if(confirmed) {
                const res = await fetch(`/api/invoices/${id}`, { method: 'DELETE', headers: getHeaders() });
                if(res.ok) {
                    fetchInvoices();
                    showToast('Invoice deleted successfully');
                } else {
                    showToast('Failed to delete invoice', 'error');
                }
            }
        }
        
        async function markSent(id) {
             const res = await fetch(`/api/invoices/${id}`, { 
                 method: 'PUT', headers: getHeaders(), body: JSON.stringify({status: 'sent'}) 
             });
             if(res.ok) {
                 fetchInvoices();
                 showToast('Invoice marked as sent');
             } else {
                 showToast('Failed to mark as sent', 'error');
             }
        }

        async function logout() {
            localStorage.removeItem('auth_token');
            window.location.href = '/';
        }

        async function exportInvoices() {
            const token = localStorage.getItem('auth_token');
            const status = document.getElementById('statusFilter')?.value || '';
            let url = '/api/reports/invoices/export';
            if (status) url += `?status=${status}`;

            try {
                const res = await fetch(url, {
                    headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'text/csv' }
                });
                if (!res.ok) { showToast('Export failed. Try again.', 'error'); return; }
                const blob = await res.blob();
                const a = document.createElement('a');
                a.href = URL.createObjectURL(blob);
                a.download = `invoices_${new Date().toISOString().slice(0,10)}.csv`;
                a.click();
                URL.revokeObjectURL(a.href);
                showToast('Export started!');
            } catch(e) { showToast('Export error.', 'error'); }
        }
    </script>
</body>
</html>
