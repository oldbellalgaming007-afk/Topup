        </div> <!-- End of relative z-10 -->
    </main> <!-- End of mainContent -->
    
</div> <!-- End of flex-1 flex flex-col -->

<!-- Mobile overlay -->
<div id="sidebarOverlay" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 hidden md:hidden transition-opacity opacity-0" onclick="toggleSidebar()"></div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        
        if (sidebar.classList.contains('open')) {
            sidebar.classList.remove('open');
            overlay.classList.replace('opacity-100', 'opacity-0');
            setTimeout(() => overlay.classList.add('hidden'), 300);
        } else {
            sidebar.classList.add('open');
            overlay.classList.remove('hidden');
            // Small delay to allow display:block to apply before opacity transition
            setTimeout(() => overlay.classList.replace('opacity-0', 'opacity-100'), 10);
        }
    }
    
    // Global Toast Notification System for Admin
    window.showToast = function(message, type = 'success') {
        const colors = {
            'success': 'bg-green-500', 'error': 'bg-red-500', 'info': 'bg-blue-500', 'warning': 'bg-amber-500'
        };
        const icons = {
            'success': 'fa-check', 'error': 'fa-times', 'info': 'fa-info', 'warning': 'fa-exclamation-triangle'
        };
        
        const toastId = 'toast-' + Date.now();
        const html = `
            <div id="${toastId}" class="fixed bottom-4 right-4 z-50 flex items-center gap-3 px-4 py-3 rounded-lg shadow-xl text-white transform translate-y-20 opacity-0 transition-all duration-300 ${colors[type]}">
                <i class="fas ${icons[type]}"></i>
                <span class="text-sm font-medium">${message}</span>
            </div>
        `;
        
        document.body.insertAdjacentHTML('beforeend', html);
        const toast = document.getElementById(toastId);
        
        setTimeout(() => {
            toast.classList.remove('translate-y-20', 'opacity-0');
        }, 10);
        
        setTimeout(() => {
            toast.classList.add('translate-y-20', 'opacity-0');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    };
    
    // Simple AJAX form submitter helper
    window.submitAjaxForm = async function(e, url, successCallback = null) {
        e.preventDefault();
        const form = e.target;
        const btn = form.querySelector('button[type="submit"]');
        const originalHtml = btn.innerHTML;
        
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
        btn.disabled = true;
        
        try {
            const res = await fetch(url, { method: 'POST', body: new FormData(form) });
            const data = await res.json();
            
            showToast(data.message, data.success ? 'success' : 'error');
            
            if (data.success) {
                if (successCallback) successCallback(data);
                else form.reset();
            }
        } catch (err) {
            showToast('Network error occurred.', 'error');
        } finally {
            btn.innerHTML = originalHtml;
            btn.disabled = false;
        }
    };
</script>
</body>
</html>
