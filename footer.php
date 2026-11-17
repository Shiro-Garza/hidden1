<footer>
    <p>© 2025 Detachment 842 | University of Texas at San Antonio</p>
</footer>

<script>
    const POC_PAGE_PROTECTED = <?php echo defined('POC_GUARD_ACTIVE') ? 'true' : 'false'; ?>;
    const GMC_PAGE_PROTECTED = <?php echo defined('GMC_GUARD_ACTIVE') ? 'true' : 'false'; ?>;

    (function() {
        const urlParams = new URLSearchParams(window.location.search);
        
        // --- 1. POC Token Handling ---
        let pocToken = urlParams.get('poc_token');
        if (pocToken) {
            sessionStorage.setItem('poc_tab_token', pocToken);
        } else {
            pocToken = sessionStorage.getItem('poc_tab_token');
        }

        // --- 2. GMC Token Handling ---
        let gmcToken = urlParams.get('gmc_token');
        if (gmcToken) {
            sessionStorage.setItem('gmc_tab_token', gmcToken);
        } else {
            gmcToken = sessionStorage.getItem('gmc_tab_token');
        }

        const hasBroadcastChannel = typeof BroadcastChannel !== 'undefined';
        
        // --- 3. Broadcast Channels Setup ---
        let pocAuthChannel = null;
        let gmcAuthChannel = null;

        if (hasBroadcastChannel) {
            // POC Channel
            pocAuthChannel = new BroadcastChannel('poc_auth_channel');
            pocAuthChannel.onmessage = (event) => {
                if (event.data && event.data.type === 'REQUEST_TOKEN' && pocToken) {
                    pocAuthChannel.postMessage({ type: 'PROVIDE_TOKEN', token: pocToken });
                }
            };

            // GMC Channel
            gmcAuthChannel = new BroadcastChannel('gmc_auth_channel');
            gmcAuthChannel.onmessage = (event) => {
                if (event.data && event.data.type === 'REQUEST_TOKEN' && gmcToken) {
                    gmcAuthChannel.postMessage({ type: 'PROVIDE_TOKEN', token: gmcToken });
                }
            };
        }

        // --- 4. Initialization for Links, Forms, and Tab Exit ---
        function initTabAuth(activePocToken, activeGmcToken) {
            let isNavigatingInternally = false;

            // Attach both tokens dynamically to internal links
            document.querySelectorAll('a[href]').forEach(link => {
                const href = link.getAttribute('href');
                if (href && !href.startsWith('#') && !href.startsWith('javascript:') && !href.startsWith('http://') && !href.startsWith('https://')) {
                    try {
                        const url = new URL(link.href);
                        if (activePocToken) url.searchParams.set('poc_token', activePocToken);
                        if (activeGmcToken) url.searchParams.set('gmc_token', activeGmcToken);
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

                if (activePocToken) {
                    const pocData = new FormData();
                    pocData.append('revoke_token', activePocToken);
                    navigator.sendBeacon('poc_logout.php', pocData);
                }

                if (activeGmcToken) {
                    const gmcData = new FormData();
                    gmcData.append('revoke_token', activeGmcToken);
                    navigator.sendBeacon('gmc_logout.php', gmcData);
                }
            });
        }

        // If at least one token is present, initialize handlers
        if (pocToken || gmcToken) {
            document.addEventListener('DOMContentLoaded', () => initTabAuth(pocToken, gmcToken));
        }

        // --- 5. Guard Redirection Logic ---
        const isCurrentPagePocLogin = window.location.pathname.includes('poc_login.php');
        const isCurrentPageGmcLogin = window.location.pathname.includes('gmc_login.php');

        // Check POC Guard
        if (POC_PAGE_PROTECTED && !pocToken && !isCurrentPagePocLogin) {
            let pocReceived = false;
            if (hasBroadcastChannel && pocAuthChannel) {
                pocAuthChannel.addEventListener('message', (event) => {
                    if (event.data && event.data.type === 'PROVIDE_TOKEN' && event.data.token) {
                        pocReceived = true;
                        sessionStorage.setItem('poc_tab_token', event.data.token);
                        const currentUrl = new URL(window.location.href);
                        currentUrl.searchParams.set('poc_token', event.data.token);
                        window.location.href = currentUrl.toString();
                    }
                });
                pocAuthChannel.postMessage({ type: 'REQUEST_TOKEN' });
            }

            setTimeout(() => {
                if (!pocReceived && !sessionStorage.getItem('poc_tab_token')) {
                    window.location.href = 'poc_login.php';
                }
            }, 250);
        }

        // Check GMC Guard
        if (GMC_PAGE_PROTECTED && !gmcToken && !isCurrentPageGmcLogin) {
            let gmcReceived = false;
            if (hasBroadcastChannel && gmcAuthChannel) {
                gmcAuthChannel.addEventListener('message', (event) => {
                    if (event.data && event.data.type === 'PROVIDE_TOKEN' && event.data.token) {
                        gmcReceived = true;
                        sessionStorage.setItem('gmc_tab_token', event.data.token);
                        const currentUrl = new URL(window.location.href);
                        currentUrl.searchParams.set('gmc_token', event.data.token);
                        window.location.href = currentUrl.toString();
                    }
                });
                gmcAuthChannel.postMessage({ type: 'REQUEST_TOKEN' });
            }

            setTimeout(() => {
                if (!gmcReceived && !sessionStorage.getItem('gmc_tab_token')) {
                    window.location.href = 'gmc_login.php';
                }
            }, 250);
        }
    })();
</script>

</body>
</html>