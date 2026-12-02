document.querySelectorAll('[data-service]').forEach((link) => {
  link.addEventListener('click', () => {
    const serviceSelect = document.querySelector('#service-type, #customer-booking-service');

    if (serviceSelect) {
      serviceSelect.value = link.dataset.service;
    }
  });
});

const bookingForm = document.querySelector('#booking-form');

if (bookingForm && bookingForm.hasAttribute('data-whatsapp')) {
  const formStatus = bookingForm.querySelector('[role="status"]');

  bookingForm.addEventListener('submit', (event) => {
    event.preventDefault();

    const whatsappNumber = bookingForm.dataset.whatsapp.replace(/\D/g, '');

    if (!whatsappNumber) {
      formStatus.textContent = 'Nomor WhatsApp WashUp belum diatur. Silakan hubungi pemilik laundry untuk memesan.';
      return;
    }

    const formData = new FormData(bookingForm);
    const message = [
      'Halo WashUp, saya ingin menjadwalkan penjemputan laundry.',
      `Nama: ${formData.get('nama')}`,
      `WhatsApp: ${formData.get('telepon')}`,
      `Alamat: ${formData.get('alamat')}`,
      `Layanan: ${formData.get('layanan')}`,
    ].join('\n');

    window.location.assign(`https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`);
  });
}
