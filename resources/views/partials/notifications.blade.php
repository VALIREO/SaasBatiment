<!-- Custom Toast Notifications & Confirm Modal -->
<style>
    /* Toast Container */
    #toast-container {
        position: fixed; bottom: 2rem; right: 2rem;
        z-index: 9999; display: flex; flex-direction: column; gap: 0.75rem;
    }

    .toast {
        min-width: 300px; padding: 1rem 1.5rem;
        background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 12px;
        color: white; font-weight: 500; display: flex; align-items: center; gap: 0.75rem;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);
        transform: translateX(120%); transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .toast.active { transform: translateX(0); }

    .toast-icon { width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; }
    .toast-success .toast-icon { background: #10b981; }
    .toast-error .toast-icon { background: #ef4444; }
    .toast-info .toast-icon { background: #3b82f6; }

    /* Custom Confirm Modal */
    #confirm-modal-overlay {
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0, 0, 0, 0.6); backdrop-filter: blur(4px);
        display: none; align-items: center; justify-content: center; z-index: 10000;
        opacity: 0; transition: opacity 0.3s;
    }
    #confirm-modal-overlay.active { display: flex; opacity: 1; }

    .confirm-modal {
        background: #0f172a; border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px; width: 100%; max-width: 400px; padding: 2rem;
        transform: scale(0.9); transition: transform 0.3s;
        box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
    }
    #confirm-modal-overlay.active .confirm-modal { transform: scale(1); }

    .confirm-title { font-size: 1.25rem; font-weight: 600; margin-bottom: 1rem; color: white; }
    .confirm-text { color: #94a3b8; margin-bottom: 2rem; line-height: 1.5; }
    .confirm-footer { display: flex; justify-content: flex-end; gap: 1rem; }
    
    .btn-confirm-yes { background: #ef4444; color: white; border: none; padding: 0.6rem 1.2rem; border-radius: 8px; cursor: pointer; font-weight: 500; }
    .btn-confirm-no { background: rgba(255,255,255,0.1); color: white; border: none; padding: 0.6rem 1.2rem; border-radius: 8px; cursor: pointer; }
</style>

<div id="toast-container"></div>

<div id="confirm-modal-overlay">
    <div class="confirm-modal">
        <div class="confirm-title" id="confirm-title">Are you sure?</div>
        <div class="confirm-text" id="confirm-text">This action cannot be undone.</div>
        <div class="confirm-footer">
            <button class="btn-confirm-no" id="btn-confirm-no">Cancel</button>
            <button class="btn-confirm-yes" id="btn-confirm-yes">Confirm</button>
        </div>
    </div>
</div>

<script>
    window.showToast = function(message, type = 'success') {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        
        const icon = type === 'success' ? '✓' : (type === 'error' ? '!' : 'i');
        
        toast.innerHTML = `
            <div class="toast-icon">${icon}</div>
            <div class="toast-message">${message}</div>
        `;
        
        container.appendChild(toast);
        
        // Force reflow
        toast.offsetHeight;
        toast.classList.add('active');
        
        setTimeout(() => {
            toast.classList.remove('active');
            setTimeout(() => toast.remove(), 500);
        }, 4000);
    };

    window.showConfirm = function(options = {}) {
        const overlay = document.getElementById('confirm-modal-overlay');
        const titleEl = document.getElementById('confirm-title');
        const textEl = document.getElementById('confirm-text');
        const yesBtn = document.getElementById('btn-confirm-yes');
        const noBtn = document.getElementById('btn-confirm-no');

        titleEl.innerText = options.title || 'Are you sure?';
        textEl.innerText = options.text || 'This action cannot be undone.';
        yesBtn.innerText = options.yesText || 'Confirm';
        yesBtn.style.backgroundColor = options.danger ? '#ef4444' : '#3b82f6';

        overlay.classList.add('active');

        return new Promise((resolve) => {
            const handleYes = () => {
                cleanup();
                resolve(true);
            };
            const handleNo = () => {
                cleanup();
                resolve(false);
            };
            const cleanup = () => {
                overlay.classList.remove('active');
                yesBtn.removeEventListener('click', handleYes);
                noBtn.removeEventListener('click', handleNo);
            };

            yesBtn.addEventListener('click', handleYes);
            noBtn.addEventListener('click', handleNo);
        });
    };
</script>
