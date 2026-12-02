const customerDashboard = document.querySelector('[data-tracking-url]');

if (customerDashboard) {
  const trackingUrl = customerDashboard.dataset.trackingUrl;
  let isPolling = false;

  const updateTrackers = (orders) => {
    orders.forEach((order) => {
      const trackers = customerDashboard.querySelectorAll(`[data-delivery-tracker][data-order-id="${order.id}"]`);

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

      const returnMethod = order.return_method;
      const returnLabel = customerDashboard.querySelector(`[data-return-label="${order.id}"]`);
      const returnProgress = customerDashboard.querySelector(`[data-order-return="${order.id}"]`);
      const trackingRow = customerDashboard.querySelector(`[data-order-tracking-row="${order.id}"]`);
      const statusBadge = customerDashboard.querySelector(`[data-order-status="${order.id}"]`);
      const deliveryTracker = customerDashboard.querySelector(`[data-return-delivery="${order.id}"]`);
      const pickupNotice = customerDashboard.querySelector(`[data-return-pickup-message="${order.id}"]`);
      const waitingNotice = customerDashboard.querySelector(`[data-return-waiting-message="${order.id}"]`);

      if (returnLabel) {
        returnLabel.textContent = returnMethod === 'courier_delivery'
          ? 'Diantar kurir'
          : returnMethod === 'customer_pickup'
            ? 'Saya jemput sendiri'
            : order.status === 'finished'
              ? 'Menunggu pilihan admin'
              : 'Belum dipilih';
      }

      if (returnProgress) returnProgress.hidden = order.status !== 'finished';
      if (deliveryTracker) deliveryTracker.hidden = returnMethod !== 'courier_delivery';
      if (pickupNotice) pickupNotice.hidden = returnMethod !== 'customer_pickup';
      if (waitingNotice) waitingNotice.hidden = returnMethod !== null;
      if (trackingRow) {
        trackingRow.hidden = order.pickup_method !== 'courier_pickup' && order.status !== 'finished';
      }

      if (statusBadge) {
        statusBadge.classList.remove('order-status-pending', 'order-status-processing', 'order-status-finished');
        statusBadge.classList.add(`order-status-${order.status}`);
        statusBadge.textContent = order.status === 'pending'
          ? 'Pending'
          : order.status === 'processing'
            ? 'On Process'
            : 'Finish';
      }
    });
  };

  const refreshTracking = async () => {
    if (isPolling) return;
    isPolling = true;

    try {
      const response = await fetch(trackingUrl, {
        headers: { Accept: 'application/json' },
        cache: 'no-store',
        credentials: 'same-origin',
      });

      if (!response.ok) {
        throw new Error(`Tracking request failed with status ${response.status}.`);
      }

      const payload = await response.json();

      if (!Array.isArray(payload.trackedOrders)) {
        throw new Error('Tracking response had an unexpected format.');
      }

      updateTrackers(payload.trackedOrders);
    } catch (error) {
      console.error('Unable to refresh laundry delivery tracking.', error);
    } finally {
      isPolling = false;
    }
  };

  window.setInterval(refreshTracking, 10000);
}
