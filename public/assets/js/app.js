const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

function formatPrice(amount) {
    return new Intl.NumberFormat('fr-TN', {
        minimumFractionDigits: 3,
        maximumFractionDigits: 3
    }).format(amount) + ' TND';
}

function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, (character) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[character]);
}

async function updateBasket(method, data) {
    const response = await fetch('api/cart', {
        method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': csrfToken
        },
        body: JSON.stringify(data)
    });
    const result = await response.json();

    if (!response.ok) {
        throw new Error(result.error || 'The basket could not be updated.');
    }

    return result.data;
}

function showBasketError(error) {
    showBasketMessage(error.message, 'error');
}

const basketToast = document.querySelector('#basket-toast');
const basketToastMessage = document.querySelector('#basket-toast-message');
const basketToastIcon = document.querySelector('#basket-toast-icon');
const basketToastLink = document.querySelector('.basket-toast-link');
let basketToastTimer;

function showBasketMessage(message, type) {
    basketToastMessage.textContent = message;
    basketToastIcon.textContent = type === 'error' ? '!' : '✓';
    basketToastLink.hidden = type === 'error';
    basketToast.classList.toggle('is-error', type === 'error');
    basketToast.setAttribute('role', type === 'error' ? 'alert' : 'status');
    basketToast.setAttribute('aria-live', type === 'error' ? 'assertive' : 'polite');
    basketToast.hidden = false;
    window.clearTimeout(basketToastTimer);
    basketToastTimer = window.setTimeout(() => {
        basketToast.hidden = true;
    }, 4000);
}

function showBasketConfirmation(productName) {
    showBasketMessage(`${productName} added to your basket.`, 'success');
}

const searchForm = document.querySelector('[data-product-search]');
const productGrid = document.querySelector('#product-grid');

if (searchForm && productGrid) {
    let searchTimer;
    let currentPage = 1;
    const productsPerPage = 4;
    const pagination = document.querySelector('#product-pagination');
    const productCount = document.querySelector('#product-count');
    const productRange = document.querySelector('#product-range');

    function renderProduct(product) {
        const photo = product.image_url
            ? `<img src="${escapeHtml(product.image_url)}" alt="${escapeHtml(product.name)}" loading="lazy">`
            : '<span class="image-placeholder">S.</span>';
        const badge = Number(product.promotion_percentage) > 0
            ? `<span class="product-badge">${Number(product.promotion_percentage)}% off</span>`
            : '';
        const addButton = Number(product.stock) > 0
            ? `<button class="add-button" type="button" data-add-to-cart="${Number(product.id)}" data-product-name="${escapeHtml(product.name)}" aria-label="Add ${escapeHtml(product.name)} to basket">+</button>`
            : '<span class="stock-note">Sold out</span>';
        const price = Number(product.promotion_percentage) > 0
            ? `<strong>${formatPrice(Number(product.sale_price))}</strong><del>${formatPrice(Number(product.price))}</del>`
            : `<strong>${formatPrice(Number(product.price))}</strong>`;

        return `<article class="product-card">
            <a class="product-photo" href="index.php?page=product&id=${Number(product.id)}">${badge}${photo}<span class="photo-arrow" aria-hidden="true">↗</span></a>
            <div class="product-info">
                <span class="product-category">${escapeHtml(product.category_name)}</span>
                <a class="product-name" href="index.php?page=product&id=${Number(product.id)}">${escapeHtml(product.name)}</a>
                <div class="product-bottom"><span class="product-prices">${price}</span>${addButton}</div>
            </div>
        </article>`;
    }

    function renderPagination(total, page) {
        const totalPages = Math.ceil(total / productsPerPage);
        pagination.innerHTML = '';
        productRange.textContent = total
            ? `Showing ${(page - 1) * productsPerPage + 1}-${Math.min(page * productsPerPage, total)} of ${total}`
            : 'No products to show';

        if (totalPages <= 1) return;

        let buttons = `<button type="button" data-page="${page - 1}" ${page === 1 ? 'disabled' : ''}>Previous</button>`;
        for (let pageNumber = 1; pageNumber <= totalPages; pageNumber += 1) {
            buttons += `<button type="button" data-page="${pageNumber}" ${pageNumber === page ? 'aria-current="page"' : ''}>${pageNumber}</button>`;
        }
        buttons += `<button type="button" data-page="${page + 1}" ${page === totalPages ? 'disabled' : ''}>Next</button>`;
        pagination.innerHTML = buttons;
    }

    async function searchProducts(page = 1) {
        const formData = new FormData(searchForm);
        const parameters = new URLSearchParams();
        if (formData.get('q')) parameters.set('q', formData.get('q'));
        if (formData.get('category')) parameters.set('category', formData.get('category'));
        if (formData.get('promotions')) parameters.set('promotions', '1');

        const minimum = formData.get('min_price');
        const maximum = formData.get('max_price');
        const minimumPrice = minimum === '' ? null : Number(minimum);
        const maximumPrice = maximum === '' ? null : Number(maximum);

        if ((minimumPrice !== null && (!Number.isFinite(minimumPrice) || minimumPrice < 0))
            || (maximumPrice !== null && (!Number.isFinite(maximumPrice) || maximumPrice < 0))) {
            showBasketError(new Error('Enter a valid non-negative price.'));
            return;
        }

        if (minimumPrice !== null && maximumPrice !== null && minimumPrice > maximumPrice) {
            showBasketError(new Error('Minimum price must not be higher than maximum price.'));
            return;
        }

        try {
            const response = await fetch(`api/products?${parameters.toString()}`);
            if (!response.ok) throw new Error('Products could not be loaded.');
            const result = await response.json();

            let products = result.data.filter((product) => {
                const price = Number(product.sale_price);
                return (minimumPrice === null || price >= minimumPrice)
                    && (maximumPrice === null || price <= maximumPrice);
            });
            const sort = formData.get('sort');
            if (sort === 'price-low') products.sort((first, second) => Number(first.sale_price) - Number(second.sale_price));
            if (sort === 'price-high') products.sort((first, second) => Number(second.sale_price) - Number(first.sale_price));
            if (sort === 'name') products.sort((first, second) => first.name.localeCompare(second.name));

            const total = products.length;
            const totalPages = Math.max(1, Math.ceil(total / productsPerPage));
            currentPage = Math.min(page, totalPages);
            const firstProduct = (currentPage - 1) * productsPerPage;
            const pageProducts = products.slice(firstProduct, firstProduct + productsPerPage);

            productGrid.innerHTML = pageProducts.length
                ? pageProducts.map(renderProduct).join('')
                : '<p class="empty-note">No products match just yet. Try another search.</p>';
            productCount.textContent = `${total} picks to explore`;
            renderPagination(total, currentPage);
            bindAddButtons();
        } catch (error) {
            productGrid.innerHTML = '<p class="empty-note">The catalogue could not be refreshed. Please try again.</p>';
        }
    }

    pagination.addEventListener('click', (event) => {
        const button = event.target.closest('[data-page]');
        if (button && !button.disabled) searchProducts(Number(button.dataset.page));
    });

    searchForm.addEventListener('submit', (event) => {
        event.preventDefault();
        searchProducts(1);
    });
    searchForm.querySelector('input[type="search"]').addEventListener('input', () => {
        window.clearTimeout(searchTimer);
        searchTimer = window.setTimeout(() => searchProducts(1), 250);
    });
    searchForm.addEventListener('change', (event) => {
        if (event.target.name !== 'q') searchProducts(1);
    });
    searchProducts(1);
}

function bindAddButtons() {
    document.querySelectorAll('[data-add-to-cart]').forEach((button) => {
        if (button.dataset.bound) return;
        button.dataset.bound = 'true';
        button.addEventListener('click', async () => {
            const quantityInput = document.getElementById(button.dataset.quantityInput);
            const quantity = quantityInput ? Number(quantityInput.value) : 1;
            const originalText = button.textContent;
            button.disabled = true;
            try {
                const basket = await updateBasket('POST', {
                    product_id: Number(button.dataset.addToCart),
                    quantity
                });
                document.querySelector('#basket-count').textContent = basket.count;
                button.textContent = button.classList.contains('add-button') ? '✓' : 'Added ✓';
                button.classList.add('is-added');
                showBasketConfirmation(button.dataset.productName);
                window.setTimeout(() => {
                    button.textContent = originalText;
                    button.classList.remove('is-added');
                    button.disabled = false;
                }, 1200);
            } catch (error) {
                button.disabled = false;
                showBasketError(error);
            }
        });
    });
}

bindAddButtons();

const cartPage = document.querySelector('[data-cart-page]');

if (cartPage) {
    async function saveCartChange(item, productId, method, quantity, previousQuantity) {
        try {
            const basket = await updateBasket(method, {
                product_id: productId,
                quantity
            });

            if (!basket.items.length) {
                window.location.reload();
                return;
            }

            document.querySelector('#basket-count').textContent = basket.count;
            document.querySelector('#cart-total').textContent = formatPrice(basket.total);
            const updatedItem = basket.items.find((entry) => entry.id === productId);

            if (method === 'DELETE') {
                item.remove();
            } else if (updatedItem) {
                const input = item.querySelector('.cart-quantity-input');
                input.value = updatedItem.quantity;
                input.dataset.currentQuantity = updatedItem.quantity;
                item.querySelector('.cart-line-total').textContent = formatPrice(updatedItem.line_total);
            }
        } catch (error) {
            const input = item.querySelector('.cart-quantity-input');
            if (input) input.value = previousQuantity;
            showBasketError(error);
        }
    }

    cartPage.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-cart-action]');
        if (!button) return;

        const item = button.closest('[data-cart-item]');
        const input = item.querySelector('.cart-quantity-input');
        const currentQuantity = Number(input.value);
        const action = button.dataset.cartAction;
        const method = action === 'remove' || (action === 'decrease' && currentQuantity === 1)
            ? 'DELETE'
            : 'PATCH';
        const quantity = action === 'increase' ? currentQuantity + 1 : currentQuantity - 1;
        const productId = Number(button.dataset.productId);

        saveCartChange(item, productId, method, quantity, currentQuantity);
    });

    cartPage.addEventListener('change', (event) => {
        const input = event.target.closest('.cart-quantity-input');
        if (!input) return;

        const quantity = Number(input.value);
        const previousQuantity = Number(input.dataset.currentQuantity);
        const maximum = Number(input.max);
        if (!Number.isInteger(quantity) || quantity < 1 || quantity > maximum) {
            input.value = previousQuantity;
            showBasketError(new Error(`Enter a whole number between 1 and ${maximum}.`));
            return;
        }

        saveCartChange(input.closest('[data-cart-item]'), Number(input.closest('[data-cart-item]').dataset.cartItem), 'PATCH', quantity, previousQuantity);
    });
}
