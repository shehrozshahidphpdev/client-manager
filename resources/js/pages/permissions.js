
        document.querySelector('.filter-form').style.display = 'none';
        document.querySelector('.filter-btn').addEventListener('click', function(e) {
            e.preventDefault();
            const filterForm = document.querySelector('.filter-form');
            const btnText = document.querySelector('.filter-btn-text');
            if (filterForm.style.display === 'none' || filterForm.style.display === '') {
                filterForm.style.display = 'block';
                btnText.textContent = "Close";
            } else {
                filterForm.style.display = 'none';
                btnText.textContent = 'Filter';
            }
        });



        document.querySelector('.reset').addEventListener('click', function(e) {
            e.preventDefault();
            const form = document.getElementById('filter-form');
            const filterForm = document.querySelector('.filter-form');
            const btnText = document.querySelector('.filter-btn-text');
            form.reset();
            filterForm.style.display = 'none';
            btnText.textContent = 'Filter';
            window.location = '{{ route('permissions.index') }}';
        });

        window.addEventListener('DOMContentLoaded', function(e) {
            e.preventDefault();
            const params = new URLSearchParams(window.location.search);
            const form = document.querySelector('.filter-form');
            const btn = document.querySelector('.filter-btn-text');
            if (params.has('name')) {
                form.style.display = 'block';
                btn.textContent = 'Close';
            }
        });

        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', () => {
                if (confirm("Are You Sure You want To Delete The Permission")) {
                    const id = button.getAttribute('data-id');
                    const csrf = button.getAttribute('data-csrf');
                    const route = button.getAttribute('data-route');
                    const trRow = document.getElementById(`row-${id}`);
                    const successDiv = document.getElementById(`successMessage`);
                    const errorDiv = document.getElementById(`errorMessage`);

                    fetch(route, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': csrf,
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                            },
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.status) {
                                if (trRow) trRow.remove();
                                if (successDiv) {
                                    successDiv.textContent = data.success ||
                                        'Permission deleted successfully.';
                                    successDiv.style.display = 'block';
                                    setTimeout(() => {
                                        successDiv.style.display = 'none';
                                    }, 5000);
                                }
                            } else {
                                if (errorDiv) {
                                    errorDiv.textContent = data.error || 'Something went wrong.';
                                    errorDiv.style.display = 'block';
                                    setTimeout(() => {
                                        errorDiv.style.display = 'none';
                                    }, 5000);
                                }
                            }
                        })
                        .catch(err => {
                            console.error(err);
                            if (errorDiv) {
                                errorDiv.textContent = 'An error occurred.';
                                errorDiv.style.display = 'block';
                                setTimeout(() => {
                                    errorDiv.style.display = 'none';
                                }, 5000);
                            }
                        });
                }
            });
        });
