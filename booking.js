class BookingManager {
    constructor() {
        this.apiEndpoint = 'booking_api.php';
        this.bookings = [];
        this.currentEditId = null;
        this.init();
    }

    init() {
        this.bindEvents();
        this.loadBookings();
        this.setMinDateTime();
    }

    bindEvents() {
        // Form submission
        const bookingForm = document.getElementById('bookingForm');
        if (bookingForm) {
            bookingForm.addEventListener('submit', (e) => this.handleFormSubmit(e));
        }

        // Search functionality
        const searchInput = document.getElementById('searchBooking');
        if (searchInput) {
            searchInput.addEventListener('input', (e) => this.handleSearch(e));
        }

        // Refresh button
        const refreshBtn = document.getElementById('refreshList');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', () => this.loadBookings());
        }

        // Form reset
        const resetBtn = document.querySelector('button[type="reset"]');
        if (resetBtn) {
            resetBtn.addEventListener('click', () => this.resetForm());
        }
    }

    setMinDateTime() {
        const dateInput = document.getElementById('bookingDate');
        if (dateInput) {
            const now = new Date();
            const minDate = now.toISOString().slice(0, 16);
            dateInput.min = minDate;
        }
    }

    async loadBookings() {
        try {
            this.showLoading();
            const response = await fetch(this.apiEndpoint);
            const result = await response.json();

            if (result.success) {
                this.bookings = result.data;
                this.renderBookings();
            } else {
                this.showError('Gagal memuat data booking');
            }
        } catch (error) {
            this.showError('Terjadi kesalahan saat memuat data');
            console.error('Error:', error);
        }
    }

    async handleFormSubmit(e) {
        e.preventDefault();

        const formData = new FormData(e.target);
        const data = Object.fromEntries(formData.entries());

        try {
            const url = this.currentEditId ?
                `${this.apiEndpoint}?id=${this.currentEditId}` :
                this.apiEndpoint;

            const method = this.currentEditId ? 'PUT' : 'POST';

            const response = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (result.success) {
                this.showSuccess(this.currentEditId ?
                    'Booking berhasil diupdate!' :
                    'Booking berhasil dibuat!');

                this.resetForm();
                this.loadBookings();
            } else {
                this.showError(result.message || 'Gagal menyimpan booking');
            }
        } catch (error) {
            this.showError('Terjadi kesalahan saat menyimpan data');
            console.error('Error:', error);
        }
    }

    async deleteBooking(id) {
        if (!confirm('Apakah Anda yakin ingin menghapus booking ini?')) {
            return;
        }

        try {
            const response = await fetch(`${this.apiEndpoint}?id=${id}`, {
                method: 'DELETE'
            });

            const result = await response.json();

            if (result.success) {
                this.showSuccess('Booking berhasil dihapus!');
                this.loadBookings();
            } else {
                this.showError(result.message || 'Gagal menghapus booking');
            }
        } catch (error) {
            this.showError('Terjadi kesalahan saat menghapus data');
            console.error('Error:', error);
        }
    }

    async handleSearch(e) {
        const query = e.target.value.trim();

        try {
            let url = this.apiEndpoint;
            if (query) {
                url += `?action=search&q=${encodeURIComponent(query)}`;
            }

            const response = await fetch(url);
            const result = await response.json();

            if (result.success) {
                this.bookings = result.data;
                this.renderBookings();
            }
        } catch (error) {
            console.error('Search error:', error);
        }
    }

    editBooking(id) {
        const booking = this.bookings.find(b => b.id === id);
        if (!booking) return;

        // Populate form with booking data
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

        // Update button text
        const submitBtn = document.querySelector('#bookingForm button[type="submit"]');
        if (submitBtn) {
            submitBtn.innerHTML = '<i class="fas fa-save"></i> Update Booking';
        }

        this.currentEditId = id;

        // Scroll to form
        document.querySelector('.booking-form-container').scrollIntoView({
            behavior: 'smooth'
        });
    }

    resetForm() {
        const form = document.getElementById('bookingForm');
        if (form) {
            form.reset();
            this.currentEditId = null;

            // Reset button text
            const submitBtn = document.querySelector('#bookingForm button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="fas fa-calendar-check"></i> Booking Sekarang';
            }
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
                </div>
            `;
            return;
        }

        // Sort bookings by date and time
        const sortedBookings = [...this.bookings].sort((a, b) => {
            const dateA = new Date(a.booking_date + ' ' + a.booking_time);
            const dateB = new Date(b.booking_date + ' ' + b.booking_time);
            return dateB - dateA;
        });

        const html = sortedBookings.map(booking => this.createBookingHTML(booking)).join('');
        listContainer.innerHTML = html;
    }

    createBookingHTML(booking) {
        const statusColors = {
            'pending': '#f59e0b',
            'confirmed': '#10b981',
            'completed': '#6366f1',
            'cancelled': '#ef4444'
        };

        const statusText = {
            'pending': 'Menunggu',
            'confirmed': 'Dikonfirmasi',
            'completed': 'Selesai',
            'cancelled': 'Dibatalkan'
        };

        const serviceIcons = {
            'checkup': 'fa-stethoscope',
            'vaksinasi': 'fa-syringe',
            'grooming': 'fa-cut',
            'operasi': 'fa-procedures',
            'rawat_inap': 'fa-bed',
            'konsultasi': 'fa-comments',
            'lainnya': 'fa-paw'
        };

        const petTypeIcons = {
            'kucing': 'fa-cat',
            'anjing': 'fa-dog',
            'burung': 'fa-dove',
            'kelinci': 'fa-otter',
            'lainnya': 'fa-paw'
        };

        const statusColor = statusColors[booking.status] || '#f59e0b';
        const iconClass = serviceIcons[booking.service] || 'fa-paw';
        const petIconClass = petTypeIcons[booking.pet_type] || 'fa-paw';

        return `
            <div class="booking-item" data-id="${booking.id}">
                <div class="booking-header">
                    <div class="booking-info">
                        <h4>
                            <i class="fas ${petIconClass}"></i>
                            ${booking.pet_name}
                        </h4>
                        <div class="booking-meta">
                            <span>
                                <i class="fas fa-user"></i>
                                ${booking.owner_name}
                            </span>
                            <span>
                                <i class="fas fa-phone"></i>
                                ${booking.owner_phone}
                            </span>
                            <span>
                                <i class="fas fa-${iconClass.replace('fa-', '')}"></i>
                                ${this.formatService(booking.service)}
                            </span>
                            <span>
                                <i class="fas fa-calendar"></i>
                                ${this.formatDate(booking.booking_date)}
                            </span>
                            <span>
                                <i class="fas fa-clock"></i>
                                ${booking.booking_time}
                            </span>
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
                    </div>
                ` : ''}

                <div class="booking-actions">
                    <button onclick="bookingManager.editBooking('${booking.id}')" class="btn-edit" title="Edit">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button onclick="bookingManager.deleteBooking('${booking.id}')" class="btn-delete delete" title="Hapus">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
    }

    formatService(service) {
        const serviceNames = {
            'checkup': 'Checkup Rutin',
            'vaksinasi': 'Vaksinasi',
            'grooming': 'Grooming',
            'operasi': 'Operasi',
            'rawat_inap': 'Rawat Inap',
            'konsultasi': 'Konsultasi',
            'lainnya': 'Lainnya'
        };
        return serviceNames[service] || service;
    }

    formatDate(dateString) {
        const options = { day: 'numeric', month: 'long', year: 'numeric' };
        return new Date(dateString).toLocaleDateString('id-ID', options);
    }

    showLoading() {
        const listContainer = document.getElementById('bookingList');
        if (listContainer) {
            listContainer.innerHTML = '<div class="loading">Memuat data booking...</div>';
        }
    }

    showSuccess(message) {
        this.showNotification(message, 'success');
    }

    showError(message) {
        this.showNotification(message, 'error');
    }

    showNotification(message, type = 'info') {
        // Remove existing notifications
        const existing = document.querySelector('.booking-notification');
        if (existing) {
            existing.remove();
        }

        const notification = document.createElement('div');
        notification.className = `booking-notification ${type}`;
        notification.innerHTML = `
            <div style="background: ${type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#3b82f6'}; color: white; padding: 16px 20px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); position: fixed; top: 20px; right: 20px; z-index: 10000; max-width: 300px; animation: slideInRight 0.3s ease;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
                    <span>${message}</span>
                </div>
            </div>
        `;

        document.body.appendChild(notification);

        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 5000);
    }
}

// Initialize booking manager when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.bookingManager = new BookingManager();
});