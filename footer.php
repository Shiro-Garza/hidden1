<footer>
    <p>© 2025 Detachment 842 | University of Texas at San Antonio</p>
</footer>

<script>
    const POC_PAGE_PROTECTED = <?php echo defined('POC_GUARD_ACTIVE') ? 'true' : 'false'; ?>;

    (function() {
        const urlParams = new URLSearchParams(window.location.search);
        let token = urlParams.get('poc_token');

        // 1. Sync URL token to sessionStorage if present
        if (token) {
            sessionStorage.setItem('poc_tab_token', token);
        } else {
            token = sessionStorage.getItem('poc_tab_token');
        }

        // 2. Set up cross-tab synchronization channel
        const hasBroadcastChannel = typeof BroadcastChannel !== 'undefined';
        let authChannel = null;

        if (hasBroadcastChannel) {
            authChannel = new BroadcastChannel('poc_auth_channel');

            // Respond to other tabs requesting an active token
            authChannel.onmessage = (event) => {
                if (event.data && event.data.type === 'REQUEST_TOKEN' && token) {
                    authChannel.postMessage({ type: 'PROVIDE_TOKEN', token: token });
                }
            };
        }

        // Function to initialize link listeners and page exit handlers
        function initTabAuth(activeToken) {
            let isNavigatingInternally = false;

            // Attach token to all internal links dynamically
            document.querySelectorAll('a[href]').forEach(link => {
                const href = link.getAttribute('href');
                if (href && !href.startsWith('#') && !href.startsWith('javascript:') && !href.startsWith('http://') && !href.startsWith('https://')) {
                    try {
                        const url = new URL(link.href);
                        url.searchParams.set('poc_token', activeToken);
                        link.setAttribute('href', url.pathname + url.search + url.hash);

                        link.addEventListener('click', () => {
                            isNavigatingInternally = true;
                        });
                    } catch (e) {
                        // Ignore invalid URL formats
                    }
                }
            });

            // Flag form submissions as internal navigation
            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', () => {
                    isNavigatingInternally = true;
                });
            });

            // Handle token revocation on tab close (ignoring internal clicks)
            window.addEventListener('pagehide', (e) => {
                if (isNavigatingInternally || (e && e.persisted)) {
                    return;
                }

                if (activeToken) {
                    const data = new FormData();
                    data.append('revoke_token', activeToken);
                    navigator.sendBeacon('poc_logout.php', data);
                }
            });
        }

        // 3. Execution flow: token exists vs token missing
        if (token) {
            document.addEventListener('DOMContentLoaded', () => initTabAuth(token));
        } else if (POC_PAGE_PROTECTED && !window.location.pathname.includes('poc_login.php')) {
            // Only force the login redirect on pages actually guarded by poc_guard.php
            let tokenReceived = false;

            // If no token exists in this tab, query existing tabs across the browser
            if (hasBroadcastChannel && authChannel) {
                authChannel.addEventListener('message', (event) => {
                    if (event.data && event.data.type === 'PROVIDE_TOKEN' && event.data.token) {
                        tokenReceived = true;
                        token = event.data.token;
                        sessionStorage.setItem('poc_tab_token', token);

                        // Refresh page with token in URL parameter to satisfy PHP poc_guard.php
                        const currentUrl = new URL(window.location.href);
                        currentUrl.searchParams.set('poc_token', token);
                        window.location.href = currentUrl.toString();
                    }
                });

                authChannel.postMessage({ type: 'REQUEST_TOKEN' });
            }

            // Wait 250ms for open tabs to respond before assuming unauthenticated
            setTimeout(() => {
                if (!tokenReceived && !sessionStorage.getItem('poc_tab_token')) {
                    window.location.href = 'poc_login.php';
                }
            }, 250);
        }
    })();
</script>

</body>
</html>