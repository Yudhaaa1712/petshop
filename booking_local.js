class BookingManager {
    constructor() {
        this.bookingsKey = 'bookings';
        this.bookings = [];
        this.currentEditId = null;
        this.init();
    }

    init() {
        this.bindEvents();
        this.loadBookings();
        this.setMinDate();
    }

    bindEvents() {
        const bookingForm = document.getElementById('bookingForm');
        if (bookingForm) bookingForm.addEventListener('submit', (e) => this.handleFormSubmit(e));

        const searchInput = document.getElementById('searchBooking');
        if (searchInput) searchInput.addEventListener('input', (e) => this.handleSearch(e));

        const refreshBtn = document.getElementById('refreshList');
        if (refreshBtn) refreshBtn.addEventListener('click', () => this.renderBookings());

        const resetBtn = document.querySelector('button[type="reset"]');
        if (resetBtn) resetBtn.addEventListener('click', () => this.resetForm());
    }

    setMinDate() {
        const dateInput = document.getElementById('bookingDate');
        if (dateInput) {
            const today = new Date();
            const yyyy = today.getFullYear();
            const mm = String(today.getMonth() + 1).padStart(2, '0');
            const dd = String(today.getDate()).padStart(2, '0');
            dateInput.min = `${yyyy}-${mm}-${dd}`; // HTML date input expects YYYY-MM-DD
        }
    }

    loadBookings() {
        try {
            this.showLoading();
            const json = localStorage.getItem(this.bookingsKey);
            this.bookings = json ? JSON.parse(json) : [];
            // sort newest first
            this.bookings.sort((a, b) => new Date(b.booking_date + ' ' + (b.booking_time || '00:00')) - new Date(a.booking_date + ' ' + (a.booking_time || '00:00')));
            this.renderBookings();
        } catch (error) {
            this.showError('Gagal memuat data booking dari browser');
            console.error(error);
        }
    }

    saveBookings() {
        localStorage.setItem(this.bookingsKey, JSON.stringify(this.bookings));
    }

    handleFormSubmit(e) {
        e.preventDefault();
        const formData = new FormData(e.target);
        const data = Object.fromEntries(formData.entries());

        // Validate required fields
        const required = ['owner_name','owner_phone','pet_name','pet_type','service','booking_date','booking_time'];
        for (const key of required) {
            if (!data[key] || String(data[key]).trim() === '') {
                this.showError('Semua field wajib diisi!');
                return;
            }
        }

        // Validate minimal 1 hour from now
        const bookingDateTime = new Date(`${data.booking_date} ${data.booking_time}`);
        const minDateTime = new Date(Date.now() + 60 * 60 * 1000);
        if (bookingDateTime < minDateTime) {
            this.showError('Booking minimal 1 jam dari sekarang!');
            return;
        }

        if (this.currentEditId) {
            // Update
            const idx = this.bookings.findIndex(b => b.id === this.currentEditId);
            if (idx !== -1) {
                const existing = this.bookings[idx];
                this.bookings[idx] = {
                    ...existing,
                    ...data,
                    id: existing.id,
                    created_at: existing.created_at,
                    updated_at: new Date().toISOString().slice(0, 19).replace('T', ' ')
                };
                this.showSuccess('Booking berhasil diupdate!');
            }
        } else {
            // Create
            const newBooking = {
                ...data,
                id: `booking_${Math.random().toString(36).slice(2)}`,
                created_at: new Date().toISOString().slice(0, 19).replace('T', ' '),
                updated_at: new Date().toISOString().slice(0, 19).replace('T', ' '),
                status: 'pending'
            };
            this.bookings.push(newBooking);
            this.showSuccess('Booking berhasil dibuat!');
        }

        this.saveBookings();
        this.resetForm();
        this.renderBookings();
    }

    deleteBooking(id) {
        if (!confirm('Apakah Anda yakin ingin menghapus booking ini?')) return;
        this.bookings = this.bookings.filter(b => b.id !== id);
        this.saveBookings();
        this.showSuccess('Booking berhasil dihapus!');
        this.renderBookings();
    }

    handleSearch(e) {
        const query = e.target.value.trim().toLowerCase();
        const listContainer = document.getElementById('bookingList');
        if (!listContainer) return;
        const filtered = this.bookings.filter(b =>
            (b.owner_name || '').toLowerCase().includes(query) ||
            (b.pet_name || '').toLowerCase().includes(query) ||
            (b.service || '').toLowerCase().includes(query) ||
            (b.pet_type || '').toLowerCase().includes(query) ||
            (b.booking_date || '').includes(query)
        );
        const html = filtered.length ? filtered.map(b => this.createBookingHTML(b)).join('') : `
            <div class="empty-state">
                <i class="fas fa-search" style="font-size: 48px; margin-bottom: 16px; color: var(--gray-400);"></i>
                <p>Tidak ada hasil</p>
            </div>`;
        listContainer.innerHTML = html;
    }

    editBooking(id) {
        const booking = this.bookings.find(b => b.id === id);
        if (!booking) return;
        document.getElementById('ownerName').value = booking.owner_name || '';
        document.getElementById('ownerPhone').value = booking.owner_phone || '';
        document.getElementById('ownerEmail').value = booking.owner_email || '';
        document.getElementById('petName').value = booking.pet_name || '';
        document.getElementById('petType').value = booking.pet_type || '';
        document.getElementById('petBreed').value = booking.pet_breed || '';
        document.getElementById('service').value = booking.service || '';
        document.getElementById('bookingDate').value = booking.booking_date || '';
        document.getElementById('bookingTime').value = booking.booking_time || '';
        document.getElementById('notes').value = booking.notes || '';
        const submitBtn = document.querySelector('#bookingForm button[type="submit"]');
        if (submitBtn) submitBtn.innerHTML = '<i class="fas fa-save"></i> Update Booking';
        this.currentEditId = id;
        document.querySelector('.booking-form-container')?.scrollIntoView({ behavior: 'smooth' });
    }

    resetForm() {
        const form = document.getElementById('bookingForm');
        if (form) {
            form.reset();
            this.currentEditId = null;
            const submitBtn = document.querySelector('#bookingForm button[type="submit"]');
            if (submitBtn) submitBtn.innerHTML = '<i class="fas fa-calendar-check"></i> Booking Sekarang';
        }
    }

    renderBookings() {
        const listContainer = document.getElementById('bookingList');
        if (!listContainer) return;
        if (this.bookings.length === 0) {
            listContainer.innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-calendar-times" style="font-size: 48px; margin-bottom: 16px; color: var(--gray-400);"></i>
                    <p>Belum ada booking</p>
                </div>`;
            return;
        }
        const html = this.bookings.map(b => this.createBookingHTML(b)).join('');
        listContainer.innerHTML = html;
    }

    createBookingHTML(booking) {
        const statusColors = { pending: '#f59e0b', confirmed: '#10b981', completed: '#6366f1', cancelled: '#ef4444' };
        const statusText = { pending: 'Menunggu', confirmed: 'Dikonfirmasi', completed: 'Selesai', cancelled: 'Dibatalkan' };
        const serviceIcons = { checkup: 'fa-stethoscope', vaksin: 'fa-syringe', grooming: 'fa-cut', operasi: 'fa-procedures', rawat_inap: 'fa-bed', konsultasi: 'fa-comments', lainnya: 'fa-paw' };
        const petTypeIcons = { kucing: 'fa-cat', anjing: 'fa-dog', burung: 'fa-dove', kelinci: 'fa-otter', lainnya: 'fa-paw' };
        const statusColor = statusColors[booking.status] || '#f59e0b';
        const iconClass = serviceIcons[booking.service] || 'fa-paw';
        const petIconClass = petTypeIcons[booking.pet_type] || 'fa-paw';
        return `
            <div class="booking-item" data-id="${booking.id}">
                <div class="booking-header">
                    <div class="booking-info">
                        <h4><i class="fas ${petIconClass}"></i> ${booking.pet_name}</h4>
                        <div class="booking-meta">
                            <span><i class="fas fa-user"></i>${booking.owner_name}</span>
                            <span><i class="fas fa-phone"></i>${booking.owner_phone}</span>
                            <span><i class="fas ${iconClass.replace('fa-','')}"></i>${this.formatService(booking.service)}</span>
                            <span><i class="fas fa-calendar"></i>${this.formatDate(booking.booking_date)}</span>
                            <span><i class="fas fa-clock"></i>${booking.booking_time}</span>
                        </div>
                    </div>
                    <div class="booking-status">
                        <span style="background: ${statusColor}20; color: ${statusColor}; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                            ${statusText[booking.status] || booking.status}
                        </span>
                    </div>
                </div>
                ${booking.notes ? `
                    <div style="margin: 12px 0; padding: 8px; background: rgba(255,255,255,0.05); border-radius: 8px; font-size: 13px; color: var(--gray-600);">
                        <i class="fas fa-sticky-note" style="color: var(--primary); margin-right: 4px;"></i>
                        ${booking.notes}
                    </div>` : ''}
                <div class="booking-actions">
                    <button onclick="bookingManager.editBooking('${booking.id}')" class="btn-edit" title="Edit"><i class="fas fa-edit"></i></button>
                    <button onclick="bookingManager.deleteBooking('${booking.id}')" class="btn-delete delete" title="Hapus"><i class="fas fa-trash"></i></button>
                </div>
            </div>`;
    }

    formatService(service) {
        const serviceNames = { checkup: 'Checkup Rutin', vaksin: 'Vaksinasi', grooming: 'Grooming', operasi: 'Operasi', rawat_inap: 'Rawat Inap', konsultasi: 'Konsultasi', lainnya: 'Lainnya' };
        return serviceNames[service] || service;
    }

    formatDate(dateString) {
        const options = { day: 'numeric', month: 'long', year: 'numeric' };
        return new Date(dateString).toLocaleDateString('id-ID', options);
    }

    showLoading() {
        const listContainer = document.getElementById('bookingList');
        if (listContainer) listContainer.innerHTML = '<div class="loading">Memuat data booking...</div>';
    }

    showSuccess(message) { this.showNotification(message, 'success'); }
    showError(message) { this.showNotification(message, 'error'); }

    showNotification(message, type = 'info') {
        const existing = document.querySelector('.booking-notification');
        if (existing) existing.remove();
        const notification = document.createElement('div');
        notification.className = `booking-notification ${type}`;
        notification.innerHTML = `
            <div style="background: ${type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#3b82f6'}; color: white; padding: 16px 20px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); position: fixed; top: 20px; right: 20px; z-index: 10000; max-width: 300px; animation: slideInRight 0.3s ease;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
                    <span>${message}</span>
                </div>
            </div>`;
        document.body.appendChild(notification);
        setTimeout(() => notification.remove(), 5000);
    }
}

document.addEventListener('DOMContentLoaded', () => { window.bookingManager = new BookingManager(); });
