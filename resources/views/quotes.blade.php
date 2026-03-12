<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quotes - Invoice SaaS</title>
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
        body { background-color: var(--bg-color); color: var(--text-main); display: flex; min-height: 100vh; }
        body::before {
            content: ''; position: fixed; top: -200px; left: -200px; width: 600px; height: 600px;
            border-radius: 50%; filter: blur(140px); z-index: -1; background: rgba(59, 130, 246, 0.15);
        }

        /* Sidebar */
        .sidebar {
            width: 260px; background: var(--surface-color); border-right: 1px solid var(--glass-border);
            backdrop-filter: blur(24px); padding: 1.5rem; display: flex; flex-direction: column;
            position: fixed; height: 100vh; left: 0; top: 0; z-index: 50;
        }
        .logo {
            font-size: 1.5rem; font-weight: 700; background: var(--accent-gradient);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            text-decoration: none; display: flex; align-items: center; gap: 0.5rem; margin-bottom: 3rem;
        }
        .nav-item {
            padding: 0.8rem 1rem; border-radius: 8px; color: var(--text-muted); text-decoration: none;
            display: flex; align-items: center; gap: 0.75rem; transition: all 0.3s; margin-bottom: 0.5rem; font-weight: 500;
        }
        .nav-item.active, .nav-item:hover { background: rgba(59, 130, 246, 0.1); color: var(--text-main); }
        .nav-item.active { border-left: 3px solid var(--accent-primary); border-radius: 0 8px 8px 0; }

        .main-content { margin-left: 260px; flex: 1; padding: 2rem 3rem; }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem; }

        .btn-primary {
            background: var(--accent-gradient); color: white; border: none; padding: 0.75rem 1.5rem;
            border-radius: 8px; font-weight: 500; cursor: pointer; box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
            transition: all 0.3s; display: inline-flex; align-items: center; gap: 0.5rem;
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(59, 130, 246, 0.5); }

        .table-container {
            background: var(--surface-color); border: 1px solid var(--glass-border);
            border-radius: 12px; backdrop-filter: blur(12px); padding: 1.5rem;
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 1rem; border-bottom: 1px solid var(--glass-border); }
        th { color: var(--text-muted); font-weight: 500; font-size: 0.9rem; }

        .badge {
            padding: 0.25rem 0.75rem; border-radius: 99px; font-size: 0.75rem; font-weight: 600;
        }
        .badge-draft { background: rgba(148, 163, 184, 0.1); color: #94a3b8; }
        .badge-sent { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
        .badge-accepted { background: rgba(16, 185, 129, 0.1); color: #10b981; }

        /* Modal */
        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6);
            backdrop-filter: blur(4px); display: none; align-items: center; justify-content: center; z-index: 1000;
        }
        .modal-overlay.active { display: flex; }
        .modal {
            background: #0f172a; border: 1px solid var(--glass-border); border-radius: 16px;
            width: 100%; max-width: 800px; padding: 2rem; max-height: 90vh; overflow-y: auto;
        }
        .form-group { margin-bottom: 1.25rem; }
        .form-label { display: block; margin-bottom: 0.5rem; font-size: 0.9rem; color: #cbd5e1; }
        .form-control {
            width: 100%; padding: 0.75rem 1rem; background: var(--input-bg);
            border: 1px solid var(--glass-border); border-radius: 8px; color: white; outline: none;
        }
        .item-row { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr auto; gap: 1rem; margin-bottom: 1rem; align-items: end; }
        .modal-footer { display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2rem; border-top: 1px solid var(--glass-border); padding-top: 1.5rem; }
    </style>
</head>
<body>
    @include('partials.notifications')
    <aside class="sidebar">
        <a href="/" class="logo">InvoiceSaaS</a>
        <nav>
            <a href="{{ route('dashboard') }}" class="nav-item">Dashboard</a>
            <a href="{{ route('clients') }}" class="nav-item">Clients</a>
            <a href="{{ route('invoices') }}" class="nav-item">Invoices</a>
            <a href="{{ route('payments') }}" class="nav-item">Payments</a>
            <a href="{{ route('products') }}" class="nav-item">Products</a>
            <a href="{{ route('quotes') }}" class="nav-item active">Quotes</a>
            <a href="{{ route('taxes') }}" class="nav-item">Taxes</a>
            <a href="{{ route('units') }}" class="nav-item">Units</a>
            <a href="{{ route('settings') }}" class="nav-item">Settings</a>
        </nav>
    </aside>

    <main class="main-content">
        <header>
            <div>
                <h1>Quotes (Devis)</h1>
                <p style="color: var(--text-muted);">Manage your estimation and sales pipeline.</p>
            </div>
            <button class="btn-primary" onclick="openModal()">Create New Quote</button>
        </header>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Quote #</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="quotesTable"></tbody>
            </table>
        </div>
    </main>

    <div class="modal-overlay" id="quoteModal">
        <div class="modal">
            <h2 style="margin-bottom: 1.5rem;">Create New Quote</h2>
            <form id="quoteForm" onsubmit="saveQuote(event)">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div class="form-group">
                        <label class="form-label">Client</label>
                        <select id="quoteClient" class="form-control" required></select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Issue Date</label>
                        <input type="date" id="quoteDate" class="form-control" required>
                    </div>
                </div>

                <div style="margin-top: 1.5rem;">
                    <h3 style="font-size: 1rem; margin-bottom: 1rem; color: #cbd5e1;">Items</h3>
                    <div id="itemsContainer"></div>
                    <button type="button" class="btn-primary" style="background: rgba(59, 130, 246, 0.1); color: #3b82f6; width: 100%; margin-top: 0.5rem;" onclick="addItem()">+ Add Item</button>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-primary" style="background: rgba(255,255,255,0.1); color: white;" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn-primary" id="saveBtn">Save Quote</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let clients = [];

        function getHeaders() {
            const token = localStorage.getItem('auth_token');
            return { 'Authorization': `Bearer ${token}`, 'Content-Type': 'application/json', 'Accept': 'application/json' };
        }

        async function fetchInitialData() {
            const res = await fetch('/api/clients', { headers: getHeaders() });
            const data = await res.json();
            clients = data.data;
            const select = document.getElementById('quoteClient');
            select.innerHTML = clients.map(c => `<option value="${c.id}">${c.name}</option>`).join('');
            fetchQuotes();
        }

        async function fetchQuotes() {
            const res = await fetch('/api/quotes', { headers: getHeaders() });
            const data = await res.json();
            const tbody = document.getElementById('quotesTable');
            tbody.innerHTML = '';
            
            data.data.forEach(q => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td style="font-weight: 500;">${q.quote_number}</td>
                    <td>${q.client.name}</td>
                    <td>${q.issue_date}</td>
                    <td style="font-weight: 600;">$${parseFloat(q.total).toFixed(2)}</td>
                    <td><span class="badge badge-${q.status}">${q.status.toUpperCase()}</span></td>
                    <td>
                        <button onclick="deleteQuote(${q.id})" style="background: none; border: none; color: #ef4444; cursor: pointer;">Delete</button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }

        function addItem() {
            const container = document.getElementById('itemsContainer');
            const div = document.createElement('div');
            div.className = 'item-row';
            div.innerHTML = `
                <input type="text" class="form-control item-desc" placeholder="Description" required>
                <input type="number" class="form-control item-qty" placeholder="Qty" value="1" required>
                <input type="number" class="form-control item-price" placeholder="Price" step="0.01" required>
                <button type="button" onclick="this.parentElement.remove()" style="background: none; border: none; color: #ef4444; font-size: 1.2rem; cursor: pointer;">&times;</button>
            `;
            container.appendChild(div);
        }

        function openModal() {
            document.getElementById('quoteForm').reset();
            document.getElementById('quoteDate').valueAsDate = new Date();
            document.getElementById('itemsContainer').innerHTML = '';
            addItem();
            document.getElementById('quoteModal').classList.add('active');
        }

        function closeModal() { document.getElementById('quoteModal').classList.remove('active'); }

        async function saveQuote(e) {
            e.preventDefault();
            const items = Array.from(document.querySelectorAll('.item-row')).map(row => ({
                description: row.querySelector('.item-desc').value,
                quantity: row.querySelector('.item-qty').value,
                unit_price: row.querySelector('.item-price').value
            }));

            const payload = {
                client_id: document.getElementById('quoteClient').value,
                currency_id: 1, // Defaulting to 1 for now
                issue_date: document.getElementById('quoteDate').value,
                items: items
            };

            const res = await fetch('/api/quotes', { 
                method: 'POST', 
                headers: getHeaders(), 
                body: JSON.stringify(payload) 
            });
            
            if(res.ok) {
                closeModal();
                fetchQuotes();
                showToast('Quote created successfully');
            } else {
                showToast('Failed to save quote', 'error');
            }
        }

        async function deleteQuote(id) {
            if(await showConfirm({ title: 'Delete Quote', text: 'Remove this quote forever?' })) {
                const res = await fetch(`/api/quotes/${id}`, { method: 'DELETE', headers: getHeaders() });
                if(res.ok) {
                    fetchQuotes();
                    showToast('Quote deleted');
                }
            }
        }

        document.addEventListener('DOMContentLoaded', fetchInitialData);
    </script>
</body>
</html>
