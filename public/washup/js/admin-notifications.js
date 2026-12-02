const adminDashboard = document.querySelector('.dashboard-content[data-notifications-url]');

if (adminDashboard) {
  const notificationsUrl = adminDashboard.dataset.notificationsUrl;
  const notificationRegion = document.querySelector('#admin-toast-region');
  let lastOrderId = Number(adminDashboard.dataset.lastOrderId || 0);
  let isPolling = false;

  const updatePendingCount = (count) => {
    const notice = document.querySelector('#pending-order-notice');
    const badge = document.querySelector('#pending-order-badge');
    const stat = document.querySelector('#pending-order-stat');
    const panelCount = document.querySelector('#pending-order-panel-count');

    if (notice) {
      notice.textContent = count > 0
        ? `Pesanan baru masuk. Ada ${count} pesanan menunggu untuk ditinjau.`
        : 'Tidak ada pesanan baru. Pesanan customer akan muncul di sini saat dikirim.';
    }

    if (badge) badge.textContent = `${count} baru`;
    if (stat) stat.textContent = String(count);
    if (panelCount) panelCount.textContent = String(count);
  };

  const showNewOrderNotification = (order) => {
    const toast = document.createElement('div');
    toast.className = 'admin-toast';
    toast.setAttribute('role', 'status');

    const message = document.createElement('p');
    message.textContent = `Pesanan baru dari ${order.customer_name}: ${order.service}.`;

    const refreshButton = document.createElement('button');
    refreshButton.type = 'button';
    refreshButton.textContent = 'Lihat pesanan';
    refreshButton.addEventListener('click', () => window.location.reload());

    toast.append(message, refreshButton);
    notificationRegion.append(toast);
    window.setTimeout(() => toast.remove(), 15000);
  };

  const updateDeliveryTracking = (orders) => {
    orders.forEach((order) => {
      const trackers = document.querySelectorAll(`[data-delivery-tracker][data-order-id="${order.id}"]`);

      trackers.forEach((tracker) => {
        const trackingState = tracker.dataset.journey === 'pickup' ? order.pickup : order;

        if (!trackingState) return;

        const progress = Math.max(0, Math.min(100, Number(trackingState.progress)));
        const marker = tracker.querySelector('[data-delivery-marker]');
        const routeProgress = tracker.querySelector('.delivery-route-progress');
        const route = tracker.querySelector('[data-route]');
        const routeOrigin = tracker.querySelector('[data-route-origin]');
        const routeDestination = tracker.querySelector('[data-route-destination]');
        const label = tracker.querySelector('[data-delivery-label]');
        const message = tracker.querySelector('[data-delivery-message]');
        const courierName = tracker.querySelector('[data-courier-name]');

        if (marker) marker.style.left = `${progress}%`;
        if (routeProgress) routeProgress.style.width = `${progress}%`;
        if (routeOrigin && trackingState.origin) routeOrigin.textContent = trackingState.origin;
        if (routeDestination && trackingState.destination) routeDestination.textContent = trackingState.destination;
        if (route && trackingState.origin && trackingState.destination) {
          route.setAttribute('aria-label', `Rute dari ${trackingState.origin} ke ${trackingState.destination}`);
        }
        if (label) label.textContent = trackingState.status_label;
        if (message) message.textContent = trackingState.status_message;
        if (courierName) courierName.textContent = trackingState.courier_name || 'Belum ditugaskan';
      });

      const pickupPendingNotice = document.querySelector(`[data-pickup-pending="${order.id}"]`);
      const pickupAcceptButton = document.querySelector(`[data-pickup-accept="${order.id}"]`);

      if (pickupPendingNotice) {
        pickupPendingNotice.hidden = false;
        pickupPendingNotice.textContent = order.pickup_status === 'returning'
          ? 'Pakaian dalam perjalanan menuju laundry'
          : order.pickup_status === 'received'
            ? 'Pakaian sudah tiba di laundry'
            : order.pickup_status === 'in_transit'
              ? 'Kurir sedang menuju alamat jemput'
              : 'Menunggu penjemputan kurir';
      }
      if (pickupAcceptButton) {
        pickupAcceptButton.disabled = order.pickup_status !== 'received';
        pickupAcceptButton.textContent = order.pickup_status === 'received'
          ? 'Terima'
          : 'Terima setelah tiba di laundry';
      }
    });
  };

  const checkForNewOrders = async () => {
    if (isPolling) return;

    isPolling = true;

    try {
      const response = await fetch(`${notificationsUrl}?after=${encodeURIComponent(lastOrderId)}`, {
        headers: { Accept: 'application/json' },
        cache: 'no-store',
        credentials: 'same-origin',
      });

      if (!response.ok) {
        throw new Error(`Notification request failed with status ${response.status}.`);
      }

      const payload = await response.json();

      if (
        !Number.isInteger(payload.pendingOrdersCount)
        || !Array.isArray(payload.newOrders)
        || !Array.isArray(payload.trackedOrders)
      ) {
        throw new Error('Notification response had an unexpected format.');
      }

      updatePendingCount(payload.pendingOrdersCount);
      updateDeliveryTracking(payload.trackedOrders);

      payload.newOrders.forEach((order) => {
        showNewOrderNotification(order);
        lastOrderId = Math.max(lastOrderId, Number(order.id));
      });
    } catch (error) {
      console.error('Unable to check for new laundry orders.', error);
    } finally {
      isPolling = false;
    }
  };

  window.setInterval(checkForNewOrders, 10000);
}
