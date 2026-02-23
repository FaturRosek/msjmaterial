<script src="https://cdn.onesignal.com/sdks/web/v16/OneSignalSDK.page.js" defer></script>
<script>
    @auth

    window.OneSignalDeferred = window.OneSignalDeferred || [];

    // State management
    let oneSignalInitialized = false;
    let uiUpdateAttempts = 0;
    const MAX_UI_ATTEMPTS = 40;
    let initStartTime = Date.now();

    window.oneSignalLoadingComplete = false;

    // Function: Update subscription UI - SIMPLIFIED!
    function updateSubscriptionUI(isSubscribed, forceUpdate = false) {

        // PRIORITY: Update global state FIRST
        window.oneSignalSubscriptionState = isSubscribed;

        // Update icon badge (always visible in topnav)
        const statusBadgeIcon = document.getElementById('notification-status-badge');

        if (!statusBadgeIcon) {
            return;
        }

        window.oneSignalLoadingComplete = true;

        if (isSubscribed) {
            statusBadgeIcon.innerHTML = '<i class="fas fa-check"></i>';
            statusBadgeIcon.className = 'badge bg-success position-absolute top-0 start-100 translate-middle';
            statusBadgeIcon.style.fontSize = '0.65rem';
            statusBadgeIcon.style.padding = '0.25rem 0.4rem';
        } else {
            statusBadgeIcon.innerHTML = '<i class="fas fa-times"></i>';
            statusBadgeIcon.className = 'badge bg-secondary position-absolute top-0 start-100 translate-middle';
            statusBadgeIcon.style.fontSize = '0.65rem';
            statusBadgeIcon.style.padding = '0.25rem 0.4rem';
        }

        const subscribeBtn = document.getElementById('subscribe-notification-btn');
        const unsubscribeBtn = document.getElementById('unsubscribe-notification-btn');
        const textBadge = document.getElementById('notification-status-badge-text');

        if (subscribeBtn && unsubscribeBtn && textBadge) {
            if (isSubscribed) {
                subscribeBtn.style.display = 'none';
                unsubscribeBtn.style.display = 'block';
                textBadge.innerHTML = '<i class="fas fa-check-circle me-1"></i> Aktif';
                textBadge.className = 'badge bg-success';
            } else {
                subscribeBtn.style.display = 'block';
                unsubscribeBtn.style.display = 'none';
                textBadge.innerHTML = '<i class="fas fa-times-circle me-1"></i> Tidak Aktif';
                textBadge.className = 'badge bg-secondary';
            }
        }
    }

    function showErrorUI(errorMsg) {
        window.oneSignalLoadingComplete = true;
        window.oneSignalSubscriptionState = false;

        const statusBadgeIcon = document.getElementById('notification-status-badge');

        if (statusBadgeIcon) {
            statusBadgeIcon.innerHTML = '<i class="fas fa-exclamation-triangle"></i>';
            statusBadgeIcon.className = 'badge bg-danger position-absolute top-0 start-100 translate-middle';
            statusBadgeIcon.style.fontSize = '0.65rem';
            statusBadgeIcon.style.padding = '0.25rem 0.4rem';
        }
    }

    async function checkSubscriptionStatus() {

        if (!oneSignalInitialized) {

            const badgeIcon = document.getElementById('notification-status-badge');
            const badgeText = document.getElementById('notification-status-badge-text');

            if (badgeIcon || badgeText) {
                const elapsed = Math.floor((Date.now() - initStartTime) / 1000);
                const waitingHTML = `<i class="fas fa-hourglass-half fa-spin"></i> ${elapsed}s`;

                if (badgeIcon) {
                    badgeIcon.innerHTML = waitingHTML;
                    badgeIcon.className = 'badge bg-info position-absolute top-0 start-100 translate-middle';
                }
                if (badgeText) {
                    badgeText.innerHTML =
                        `<i class="fas fa-hourglass-half fa-spin me-1"></i> Menunggu... (${elapsed}s)`;
                    badgeText.className = 'badge bg-info';
                }
            }

            let retries = 0;
            const maxRetries = 40;

            const checkInterval = setInterval(function() {
                retries++;
                const elapsed = Math.floor((Date.now() - initStartTime) / 1000);

                const badgeIcon = document.getElementById('notification-status-badge');
                const badgeText = document.getElementById('notification-status-badge-text');

                if (badgeIcon || badgeText) {
                    const waitingHTML = `<i class="fas fa-hourglass-half fa-spin"></i> ${elapsed}s`;
                    if (badgeIcon) {
                        badgeIcon.innerHTML = waitingHTML;
                    }
                    if (badgeText) {
                        badgeText.innerHTML =
                            `<i class="fas fa-hourglass-half fa-spin me-1"></i> Menunggu... (${elapsed}s)`;
                    }
                }

                if (oneSignalInitialized) {
                    clearInterval(checkInterval);
                    checkSubscriptionStatus();
                } else if (retries >= maxRetries) {
                    clearInterval(checkInterval);
                    showErrorUI("Timeout - Server terlalu lambat");
                }
            }, 500);

            return;
        }

        try {
            await OneSignalDeferred.push(async function(OneSignal) {

                let retries = 0;
                let isSubscribed = false;
                let subscriptionReady = false;

                while (retries < 20 && !subscriptionReady) {
                    try {
                        const pushSub = OneSignal.User.PushSubscription;

                        if (pushSub && typeof pushSub.optedIn !== 'undefined') {
                            isSubscribed = pushSub.optedIn;
                            subscriptionReady = true;

                            // Log tambahan untuk debugging
                            if (isSubscribed) {
                                const playerId = await pushSub.id;
                            }

                            break;
                        } else {
                            throw new Error("PushSubscription not ready");
                        }
                    } catch (e) {
                        await new Promise(resolve => setTimeout(resolve, 500));
                        retries++;
                    }
                }

                if (!subscriptionReady) {
                    showErrorUI("Cannot check status");
                    return;
                }

                if (isSubscribed) {
                    try {
                        const userId = "{{ session('user')->id ?? (session('userid') ?? '') }}";
                        const username = "{{ session('user')->name ?? (session('username') ?? '') }}";
                        const userLevel =
                            "{{ session('user')->level ?? (session('userlevel') ?? '') }}";
                        const userNoHp = "{{ session('user')->no_hp ?? (session('usernohp') ?? '') }}";

                        // Prepare tags
                        const tags = {
                            'user_id': userId.toString(),
                            'username': username,
                            'user_level': userLevel,
                            'user_no_hp': userNoHp
                        };

                        // Add level-specific tag
                        if (userLevel === 'siswa') {
                            tags['is_siswa'] = 'true';
                        } else if (userLevel === 'pengajar') {
                            tags['is_pengajar'] = 'true';
                        }

                        // Set tags
                        await OneSignal.User.addTag("app", "msjmaterial");

                        // Save to database
                        const playerId = await OneSignal.User.PushSubscription.id;

                        await savePlayerIdToDatabase(playerId, userId);
                    } catch (tagError) {

                    }
                }

                updateSubscriptionUI(isSubscribed, true);
            });
        } catch (error) {
            showErrorUI("Error: " + error.message);
        }
    }

    // OneSignal Initialization (v16) - MINIMAL MODE
    OneSignalDeferred.push(async function(OneSignal) {

        try {
            await OneSignal.init({
                appId: "{{ config('services.onesignal.app_id') }}",

                // ⬇️ ini yang penting buat subfolder msjmaterial
                serviceWorkerPath: "/msjmaterial/OneSignalSDKWorker.js",
                serviceWorkerUpdaterPath: "/msjmaterial/OneSignalSDKUpdaterWorker.js",
                serviceWorkerParam: {
                    scope: "/msjmaterial/"
                },

                notifyButton: {
                    enable: false
                },
                // allowLocalhostAsSecureOrigin: true, // aktifkan cuma kalau localhost
            });

            oneSignalInitialized = true;
            checkSubscriptionStatus();
        } catch (error) {
            oneSignalInitialized = false;
            showErrorUI("Init failed: " + error.message);
        }
    });

    // Function: Subscribe to notifications
    async function subscribeToNotifications() {

        if (!oneSignalInitialized) {
            alert('OneSignal belum siap. Silakan tunggu sebentar dan coba lagi.');
            return;
        }

        try {
            const statusBadgeIcon = document.getElementById('notification-status-badge');
            const statusBadgeText = document.getElementById('notification-status-badge-text');

            if (statusBadgeIcon) {
                statusBadgeIcon.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                statusBadgeIcon.className = 'badge bg-warning position-absolute top-0 start-100 translate-middle';
                statusBadgeIcon.style.fontSize = '0.65rem';
                statusBadgeIcon.style.padding = '0.25rem 0.4rem';
            }
            if (statusBadgeText) {
                statusBadgeText.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
                statusBadgeText.className = 'badge bg-warning';
            }

            await OneSignalDeferred.push(async function(OneSignal) {

                // Request permission first using modern API
                const permission = await OneSignal.Notifications.requestPermission();

                if (permission) {

                    // If permission granted, opt-in
                    await OneSignal.User.PushSubscription.optIn();

                    // Set tags BEFORE saving to DB
                    const userId = "{{ session('user')->id ?? (session('userid') ?? '') }}";
                    const username = "{{ session('user')->name ?? (session('username') ?? '') }}";
                    const userLevel = "{{ session('user')->level ?? (session('userlevel') ?? '') }}";
                    const userNoHp = "{{ session('user')->no_hp ?? (session('usernohp') ?? '') }}";

                    // Prepare tags
                    const tags = {
                        'user_id': userId.toString(),
                        'username': username,
                        'user_level': userLevel,
                        'user_no_hp': userNoHp
                    };

                    // Add level-specific tag
                    if (userLevel === 'siswa') {
                        tags['is_siswa'] = 'true';
                    } else if (userLevel === 'pengajar') {
                        tags['is_pengajar'] = 'true';
                    }

                    // Set tags
                    await OneSignal.User.addTags(tags);

                    // Save to database
                    const playerId = await OneSignal.User.PushSubscription.id;

                    await savePlayerIdToDatabase(playerId, userId);

                    window.oneSignalSubscriptionState = true;

                    updateSubscriptionUI(true, true);

                } else {

                    // Permission denied
                    alert(
                        'Anda menolak notifikasi. Untuk mengaktifkan:\n\n' +
                        '1. Klik ikon gembok/info di address bar\n' +
                        '2. Izinkan notifikasi\n' +
                        '3. Klik tombol subscribe lagi'
                    );

                    // Reset UI
                    if (typeof window.oneSignalSubscriptionState !== 'undefined') {
                        updateSubscriptionUI(window.oneSignalSubscriptionState, true);
                    }
                }
            });
        } catch (error) {

            // Reset UI on error
            if (typeof window.oneSignalSubscriptionState !== 'undefined') {
                updateSubscriptionUI(window.oneSignalSubscriptionState, true);
            }
        }
    }

    // Function: Save Player ID to database
    async function savePlayerIdToDatabase(playerId, userId) {

        try {
            const response = await fetch("/api/user/save-player-id", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin',
                body: JSON.stringify({
                    player_id: playerId,
                    user_id: userId
                })
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.error || data.message || 'Failed to save');
            }

            return data;
        } catch (error) {
            throw error;
        }
    }

    // Function: Unsubscribe from notifications
    async function unsubscribeFromNotifications() {

        if (!oneSignalInitialized) {
            alert('OneSignal belum siap. Silakan tunggu sebentar dan coba lagi.');
            return;
        }

        try {
            const statusBadgeIcon = document.getElementById('notification-status-badge');
            const statusBadgeText = document.getElementById('notification-status-badge-text');

            if (statusBadgeIcon) {
                statusBadgeIcon.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                statusBadgeIcon.className = 'badge bg-warning position-absolute top-0 start-100 translate-middle';
                statusBadgeIcon.style.fontSize = '0.65rem';
                statusBadgeIcon.style.padding = '0.25rem 0.4rem';
            }
            if (statusBadgeText) {
                statusBadgeText.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
                statusBadgeText.className = 'badge bg-warning';
            }

            await OneSignalDeferred.push(async function(OneSignal) {
                await OneSignal.User.PushSubscription.optOut();

                const userId = "{{ session('user')->id ?? (session('userid') ?? '') }}";

                // IMPORTANT: Await the fetch
                const response = await fetch("/api/user/save-player-id", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        player_id: null,
                        user_id: userId
                    })
                });

                const data = await response.json();

                // Update global state
                window.oneSignalSubscriptionState = false;

                // Update UI
                updateSubscriptionUI(false, true);

            });
        } catch (error) {
            alert('Gagal berhenti berlangganan: ' + error.message);

            // Reset UI on error
            if (typeof window.oneSignalSubscriptionState !== 'undefined') {
                updateSubscriptionUI(window.oneSignalSubscriptionState, true);
            }
        }
    }

    // Expose functions to window
    window.subscribeToNotifications = subscribeToNotifications;
    window.unsubscribeFromNotifications = unsubscribeFromNotifications;
    window.checkOneSignalStatus = checkSubscriptionStatus;

    // Debug helper (improved)
    window.debugOneSignal = function() {

        if (oneSignalInitialized) {
            OneSignalDeferred.push(async function(OneSignal) {
                try {
                    const pushSub = OneSignal.User.PushSubscription;
                    const isSubscribed = pushSub ? pushSub.optedIn : null;
                    const playerId = pushSub ? await pushSub.id : null;
                    const permission = OneSignal.Notifications.permissionNative;

                } catch (e) {}
            });
        }
    };

    // Helper untuk manual sync
    window.forceSync = function() {
        const iconBadge = document.getElementById('notification-status-badge');
        if (iconBadge && typeof window.oneSignalSubscriptionState !== 'undefined') {
            updateSubscriptionUI(window.oneSignalSubscriptionState, true);
            iconBadge.setAttribute('data-subscribed', window.oneSignalSubscriptionState.toString());
        }
    };
    @endauth
</script>
