<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payments - Invoice SaaS</title>
    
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

        .table-container {
            background: var(--surface-color); border: 1px solid var(--glass-border);
            border-radius: 12px; backdrop-filter: blur(12px); padding: 1.5rem; overflow-x: auto;
        }

        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 1rem; border-bottom: 1px solid var(--glass-border); }
        th { color: var(--text-muted); font-weight: 500; font-size: 0.9rem; }

        /* Modal Styles */
        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.6); backdrop-filter: blur(4px); display: flex; align-items: center; justify-content: center;
            z-index: 100; opacity: 0; pointer-events: none; transition: opacity 0.3s;
        }
        .modal-overlay.active { opacity: 1; pointer-events: all; }
        
        .modal {
            background: #0f172a; border: 1px solid var(--glass-border); border-radius: 16px; 
            width: 100%; max-width: 500px; max-height: 90vh; overflow-y: auto; padding: 2rem; transform: translateY(20px); transition: transform 0.3s;
        }
        .modal-overlay.active .modal { transform: translateY(0); }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .modal-title { font-size: 1.5rem; font-weight: 600; }
        .close-btn { background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 1.5rem; }
        
        .form-group { margin-bottom: 1.25rem; }
        .form-label { display: block; margin-bottom: 0.5rem; font-size: 0.9rem; color: #cbd5e1; font-weight: 500; }
        .form-control {
            width: 100%; padding: 0.75rem 1rem; background: var(--input-bg); border: 1px solid var(--glass-border); 
            border-radius: 8px; color: white; outline: none; transition: border-color 0.3s;
        }
        .modal-footer { display: flex; justify-content: flex-end; gap: 1rem; border-top: 1px solid var(--glass-border); padding-top: 1.5rem; margin-top: 2rem;}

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
            <a href="{{ route('invoices') }}" class="nav-item">Invoices</a>
            <a href="{{ route('payments') }}" class="nav-item active">Payments</a>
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
                <h1 style="font-size: 1.8rem;">Payments Received</h1>
                <p style="color: var(--text-muted); font-size: 0.95rem;">Track transactions and settle invoices.</p>
            </div>
            <button class="btn-primary" onclick="openModal()">Record Payment</button>
        </header>

        <div class="table-container">
            <div id="loading" class="loading-spinner"></div>
            
            <table id="dataTable">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Invoice Ref</th>
                        <th>Payment Method</th>
                        <th>Reference</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody id="dataTableBody"></tbody>
            </table>
            
            <div id="emptyState" class="empty-state" style="display: none;">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" style="margin-bottom: 1rem; opacity: 0.5;"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
                <h3>No payments found</h3>
                <p>Record your first payment when a client settles their bill.</p>
            </div>
        </div>
    </main>

    <!-- Create Payment Modal -->
    <div class="modal-overlay" id="paymentModal">
        <div class="modal">
            <div class="modal-header">
                <h2 class="modal-title">Record Payment</h2>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            <form id="paymentForm" onsubmit="savePayment(event)">
                <div class="form-group">
                    <label class="form-label">Invoice</label>
                    <select id="payInvoice" class="form-control" required></select>
                </div>
                <div class="form-group">
                    <label class="form-label">Payment Date</label>
                    <input type="date" id="payDate" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Amount</label>
                    <input type="number" id="payAmount" class="form-control" min="0.01" step="0.01" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Payment Method</label>
                    <select id="payMethod" class="form-control" required>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="cash">Cash</option>
                        <option value="credit_card">Credit Card</option>
                        <option value="check">Check</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Transaction Reference</label>
                    <input type="text" id="payRef" class="form-control" placeholder="TXN-123456">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn-primary" id="saveBtn">Save Payment</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function getHeaders() {
            const token = localStorage.getItem('auth_token');
            if(!token) window.location.href = '/login';
            return { 'Authorization': `Bearer ${token}`, 'Content-Type': 'application/json', 'Accept': 'application/json' };
        }

        document.addEventListener('DOMContentLoaded', () => {
            fetchPayments();
        });

        async function fetchPayments() {
            document.getElementById('dataTableBody').innerHTML = '';
            document.getElementById('dataTable').style.display = 'none';
            document.getElementById('emptyState').style.display = 'none';
            document.getElementById('loading').style.display = 'block';

            try {
                const res = await fetch('/api/payments', { headers: getHeaders() });
                if(res.status === 401) return window.location.href = '/login';
                const data = await res.json();
                
                document.getElementById('loading').style.display = 'none';

                if(data.data && data.data.length > 0) {
                    document.getElementById('dataTable').style.display = 'table';
                    data.data.forEach(pay => {
                        const tr = document.createElement('tr');
                        const pMethod = pay.payment_method ? pay.payment_method.replace('_', ' ').toUpperCase() : 'N/A';
                        
                        tr.innerHTML = `
                            <td>${pay.payment_date}</td>
                            <td style="color: var(--accent-primary); font-weight: 500;">
                                ${pay.invoice ? pay.invoice.invoice_number : '-'}
                            </td>
                            <td>${pMethod}</td>
                            <td style="color: var(--text-muted);">${pay.reference || '-'}</td>
                            <td style="font-weight: 500;">${pay.amount}</td>
                        `;
                        document.getElementById('dataTableBody').appendChild(tr);
                    });
                } else {
                    document.getElementById('emptyState').style.display = 'block';
                }
            } catch(e) { console.error(e); }
        }

        async function openModal() {
            document.getElementById('paymentForm').reset();
            document.getElementById('payDate').valueAsDate = new Date();
            
            // Fetch pending/sent invoices
            try {
                const res = await fetch('/api/invoices?per_page=100', { headers: getHeaders() });
                const data = await res.json();
                const select = document.getElementById('payInvoice');
                select.innerHTML = '';
                
                const validInv = data.data.filter(i => i.status !== 'paid' && i.status !== 'cancelled');
                
                if(validInv.length === 0) {
                    select.innerHTML = '<option value="">No pending invoices available</option>';
                    document.getElementById('saveBtn').disabled = true;
                } else {
                    validInv.forEach(i => {
                        select.innerHTML += `<option value="${i.id}">${i.invoice_number} - Due: ${i.total}</option>`;
                    });
                    document.getElementById('saveBtn').disabled = false;
                }
            } catch(e) {}
            
            document.getElementById('paymentModal').classList.add('active');
        }

        function closeModal() { document.getElementById('paymentModal').classList.remove('active'); }

        async function savePayment(e) {
            e.preventDefault();
            const btn = document.getElementById('saveBtn');
            btn.innerHTML = 'Saving...'; btn.disabled = true;

            const payload = {
                invoice_id: document.getElementById('payInvoice').value,
                payment_date: document.getElementById('payDate').value,
                amount: document.getElementById('payAmount').value,
                payment_method: document.getElementById('payMethod').value,
                reference: document.getElementById('payRef').value || null
            };

            try {
                const res = await fetch('/api/payments', { method: 'POST', headers: getHeaders(), body: JSON.stringify(payload) });
                if (res.ok) { 
                    closeModal(); 
                    fetchPayments(); 
                    showToast('Payment recorded successfully');
                } 
                else { 
                    const err = await res.json(); 
                    showToast(err.message || 'Error processing payment', 'error'); 
                }
            } catch(err) { showToast('Error processing request.', 'error'); }
            finally { btn.innerHTML = 'Save Payment'; btn.disabled = false; }
        }

        function logout() {
            localStorage.removeItem('auth_token');
            window.location.href = '/';
        }
    </script>
</body>
</html>
