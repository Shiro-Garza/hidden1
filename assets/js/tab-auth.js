// assets/js/tab-auth.js
//
// Per-tab POC login handling (loaded by footer.php on every page).
//
//  1. Keeps this tab's poc_token (from the URL or sessionStorage).
//  2. Adds the token to internal page links so the next page knows you're logged in.
//  3. Asks other open tabs for a token if this protected page has none.
//  4. Revokes the token when the tab is closed.
//
// POC_PAGE_PROTECTED is defined by footer.php just before this file loads.

(function () {
    const urlParams = new URLSearchParams(window.location.search);

    // --- 1. Token handling ---
    let pocToken = urlParams.get('poc_token');
    if (pocToken) {
        sessionStorage.setItem('poc_tab_token', pocToken);
    } else {
        pocToken = sessionStorage.getItem('poc_tab_token');
    }

    const hasBroadcastChannel = typeof BroadcastChannel !== 'undefined';
    let pocAuthChannel = null;

    if (hasBroadcastChannel) {
        pocAuthChannel = new BroadcastChannel('poc_auth_channel');
        pocAuthChannel.onmessage = (event) => {
            if (event.data && event.data.type === 'REQUEST_TOKEN' && pocToken) {
                pocAuthChannel.postMessage({ type: 'PROVIDE_TOKEN', token: pocToken });
            }
        };
    }

    // --- 2 + 4. Links, forms and tab exit ---
    function initTabAuth(activeToken) {
        let isNavigatingInternally = false;

        document.querySelectorAll('a[href]').forEach(link => {
            const href = link.getAttribute('href');
            if (!href || href.startsWith('#') || href.startsWith('javascript:') ||
                href.startsWith('mailto:') || href.startsWith('tel:') ||
                href.startsWith('http://') || href.startsWith('https://')) {
                return;
            }
            try {
                const url = new URL(link.href);
                // Static files (images, css, js) never need the token
                if (url.pathname.indexOf('/assets/') !== -1) return;

                url.searchParams.set('poc_token', activeToken);
                link.setAttribute('href', url.pathname + url.search + url.hash);
                link.addEventListener('click', () => { isNavigatingInternally = true; });
            } catch (e) {
                // Ignore invalid URL formats
            }
        });

        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', () => { isNavigatingInternally = true; });
        });

        // Revoke the token when the tab closes (not when moving between our own pages)
        window.addEventListener('pagehide', (e) => {
            if (isNavigatingInternally || (e && e.persisted)) return;

            const data = new FormData();
            data.append('revoke_token', activeToken);
            navigator.sendBeacon('poc_logout.php', data);
        });
    }

    if (pocToken) {
        document.addEventListener('DOMContentLoaded', () => initTabAuth(pocToken));
    }

    // --- 3. Protected page with no token: borrow one from another tab, else go to login ---
    const isLoginPage = window.location.pathname.includes('poc_login.php');

    if (typeof POC_PAGE_PROTECTED !== 'undefined' && POC_PAGE_PROTECTED && !pocToken && !isLoginPage) {
        let received = false;

        if (hasBroadcastChannel && pocAuthChannel) {
            pocAuthChannel.addEventListener('message', (event) => {
                if (event.data && event.data.type === 'PROVIDE_TOKEN' && event.data.token) {
                    received = true;
                    sessionStorage.setItem('poc_tab_token', event.data.token);
                    const currentUrl = new URL(window.location.href);
                    currentUrl.searchParams.set('poc_token', event.data.token);
                    window.location.href = currentUrl.toString();
                }
            });
            pocAuthChannel.postMessage({ type: 'REQUEST_TOKEN' });
        }

        setTimeout(() => {
            if (!received && !sessionStorage.getItem('poc_tab_token')) {
                window.location.href = 'poc_login.php';
            }
        }, 250);
    }
})();
