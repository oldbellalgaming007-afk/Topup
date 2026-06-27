    </main>
    
    <!-- Bottom Navigation (Mobile) -->
    <nav class="fixed bottom-0 w-full z-40 glass-card md:hidden rounded-t-2xl border-t border-white/10">
        <div class="flex justify-around items-center h-16">
            <a href="index.php" class="flex flex-col items-center gap-1 text-primary w-1/5">
                <i class="fas fa-home text-xl"></i>
                <span class="text-[10px] font-medium">Home</span>
            </a>
            <a href="addmoney.php" class="flex flex-col items-center gap-1 text-gray-400 hover:text-primary transition-colors w-1/5">
                <i class="fas fa-wallet text-xl"></i>
                <span class="text-[10px] font-medium">Add Money</span>
            </a>
            <a href="order.php" class="flex flex-col items-center gap-1 text-gray-400 hover:text-primary transition-colors w-1/5 relative">
                <i class="fas fa-box text-xl"></i>
                <span class="text-[10px] font-medium">Orders</span>
            </a>
            <a href="mycode.php" class="flex flex-col items-center gap-1 text-gray-400 hover:text-primary transition-colors w-1/5">
                <i class="fas fa-ticket-alt text-xl"></i>
                <span class="text-[10px] font-medium">My Codes</span>
            </a>
            <a href="profile.php" class="flex flex-col items-center gap-1 text-gray-400 hover:text-primary transition-colors w-1/5">
                <i class="fas fa-user text-xl"></i>
                <span class="text-[10px] font-medium">Profile</span>
            </a>
        </div>
    </nav>
    
    <!-- Global JS -->
    <script>
        // Security protections
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.addEventListener('selectstart', e => e.preventDefault());
        document.addEventListener('dragstart', e => { if(e.target.nodeName === 'IMG') e.preventDefault(); });
        document.addEventListener('keydown', e => { 
            if([123,73,74,85,83,116].includes(e.keyCode) && (e.ctrlKey || e.keyCode===123)) {
                e.preventDefault();
            }
        });
        console.log("%cStop!", "color: red; font-family: sans-serif; font-size: 4.5em; font-weight: bolder; text-shadow: #000 1px 1px;");
        console.log("%cThis is a browser feature intended for developers.", "color: gray; font-family: sans-serif; font-size: 1.5em;");

        // Theme Toggle
        const themeToggleBtn = document.getElementById('themeToggle');
        const htmlElement = document.documentElement;
        
        // Check local storage for theme
        if (localStorage.getItem('theme') === 'light') {
            htmlElement.classList.remove('dark');
            if(themeToggleBtn) themeToggleBtn.innerHTML = '<i class="fas fa-moon"></i>';
        } else {
            htmlElement.classList.add('dark');
            if(themeToggleBtn) themeToggleBtn.innerHTML = '<i class="fas fa-sun text-accent"></i>';
        }

        if(themeToggleBtn) {
            themeToggleBtn.addEventListener('click', () => {
                if (htmlElement.classList.contains('dark')) {
                    htmlElement.classList.remove('dark');
                    localStorage.setItem('theme', 'light');
                    themeToggleBtn.innerHTML = '<i class="fas fa-moon"></i>';
                } else {
                    htmlElement.classList.add('dark');
                    localStorage.setItem('theme', 'dark');
                    themeToggleBtn.innerHTML = '<i class="fas fa-sun text-accent"></i>';
                }
            });
        }
        
        // Modal System
        window.showModal = function(title, message, type = 'info') {
            const icons = {
                'success': '<i class="fas fa-check-circle text-green-500 text-4xl animate-bounce"></i>',
                'error': '<i class="fas fa-times-circle text-red-500 text-4xl animate-pulse"></i>',
                'info': '<i class="fas fa-info-circle text-blue-500 text-4xl animate-spin"></i>'
            };
            
            const modalHtml = `
                <div id="globalModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm opacity-0 transition-opacity duration-300">
                    <div class="glass-card w-[90%] max-w-sm rounded-2xl p-6 transform scale-90 transition-transform duration-300 relative">
                        <button onclick="closeModal()" class="absolute top-4 right-4 text-gray-500 hover:text-white"><i class="fas fa-times"></i></button>
                        <div class="text-center">
                            <div class="mb-4">${icons[type] || icons['info']}</div>
                            <h3 class="text-xl font-bold mb-2">${title}</h3>
                            <p class="text-sm text-gray-400 mb-6">${message}</p>
                            <button onclick="closeModal()" class="w-full py-2 bg-primary hover:bg-primaryHover text-white rounded-lg font-medium transition-all">OK</button>
                        </div>
                    </div>
                </div>
            `;
            
            document.body.insertAdjacentHTML('beforeend', modalHtml);
            const modal = document.getElementById('globalModal');
            
            // Trigger animation
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modal.querySelector('.glass-card').classList.remove('scale-90');
                modal.querySelector('.glass-card').classList.add('scale-100');
            }, 10);
        };
        
        window.closeModal = function() {
            const modal = document.getElementById('globalModal');
            if (modal) {
                modal.classList.add('opacity-0');
                modal.querySelector('.glass-card').classList.remove('scale-100');
                modal.querySelector('.glass-card').classList.add('scale-90');
                setTimeout(() => modal.remove(), 300);
            }
        };
    </script>
</body>
</html>
