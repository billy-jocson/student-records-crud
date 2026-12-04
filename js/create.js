document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('studentForm');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const payload = {
            name: form.querySelector('[name="name"]').value.trim(),
            course: form.querySelector('[name="course"]').value.trim(),
            year_level: Number(form.querySelector('[name="year_level"]').value),
        };

        if (!payload.name || !payload.course || payload.year_level < 1 || payload.year_level > 5) {
            alert('Please enter a valid name, course, and year level (1-5).');
            return;
        }

        try {
            const response = await fetch('api/create.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload),
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                alert(result.message || 'Failed to add student.');
                return;
            }

            form.reset();
            if (typeof loadStudents === 'function') {
                loadStudents();
            }
        } catch (err) {
            console.error('Create request failed:', err);
            alert('Network error while creating student record.');
        }
    });
});