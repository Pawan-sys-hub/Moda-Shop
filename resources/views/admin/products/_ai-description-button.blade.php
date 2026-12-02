{{--
    "✨ Generate with AI" button for the product description.
    Included in admin/products/create.blade.php AND edit.blade.php (written once, used twice).
    It reads the name, category and price from the SAME form, asks the server for a
    description, and puts it in the textarea. Nothing is saved until the admin clicks Save.
--}}
<button type="button" id="aiDescBtn" class="btn btn-sm btn-outline-dark">
    ✨ Generate with AI
</button>

@push('scripts')
<script>
(function () {
    const btn  = document.getElementById('aiDescBtn');
    const form = btn.closest('form');
    const field = name => form.querySelector(`[name="${name}"]`);
    const msg  = document.getElementById('aiDescMsg');

    function showMessage(text, isError) {
        msg.textContent = text;
        msg.className = 'small d-block mt-1 ' + (isError ? 'text-danger' : 'text-success');
    }

    btn.addEventListener('click', async () => {
        const name       = field('name').value.trim();
        const categoryId = field('category_id').value;
        const price      = field('price').value;
        const textarea   = field('description');

        // The AI needs these 3 details first
        if (!name || !categoryId || !price) {
            showMessage('Please fill in Product Name, Category and Price first.', true);
            return;
        }

        // Don't overwrite the admin's own text by accident
        if (textarea.value.trim() && !confirm('Replace the current description with an AI-written one?')) {
            return;
        }

        btn.disabled = true;
        btn.textContent = '✨ Writing…';
        showMessage('', false);

        try {
            const res = await fetch('{{ route('admin.products.generateDescription') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ name: name, category_id: categoryId, price: price }),
            });

            const data = await res.json();

            if (!res.ok) {
                showMessage(data.message || 'Something went wrong. Please try again.', true);
                return;
            }

            textarea.value = data.description; // .value = plain text, safe from XSS
            showMessage('Done! Please read and edit it before saving.', false);
        } catch (err) {
            showMessage('Network error. Please try again.', true);
        } finally {
            btn.disabled = false;
            btn.textContent = '✨ Generate with AI';
        }
    });
})();
</script>
@endpush
