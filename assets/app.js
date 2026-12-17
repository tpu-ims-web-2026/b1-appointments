document.addEventListener('DOMContentLoaded', () => {
    const notes = document.getElementById('notes');
    const counter = document.getElementById('char-count');
    if (notes && counter) {
        const updateCount = () => {
            counter.textContent = `${notes.value.length} / 500 characters`;
        };
        notes.addEventListener('input', updateCount);
        updateCount();
    }

    const bookForm = document.getElementById('book-form');
    if (bookForm) {
        bookForm.addEventListener('submit', (e) => {
            const dateInput = document.getElementById('appointment_date');
            const errBox = document.getElementById('client-error');
            if (errBox) errBox.style.display = 'none';

            if (dateInput && dateInput.value) {
                const selected = new Date(dateInput.value + 'T00:00:00');
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                if (selected < today) {
                    e.preventDefault();
                    if (errBox) {
                        errBox.textContent = 'Please select today or a future date.';
                        errBox.style.display = 'block';
                    }
                }
            }
        });
    }
});