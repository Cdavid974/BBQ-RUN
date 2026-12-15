/* Modifier une quantité sans dépasser les limites du produit. */
document.addEventListener('click', (event) => {
	const button = event.target.closest('.bbq-cart__minus, .bbq-cart__plus');
	if (!button) return;
	const input = button.closest('.quantity')?.querySelector('input.qty');
	if (!input || input.disabled || input.readOnly || input.type === 'hidden') return;
	const min = input.min === '' ? 0 : Number(input.min);
	const max = input.max === '' ? Infinity : Number(input.max);
	const step = Number(input.step) > 0 ? Number(input.step) : 1;
	const current = Number.isFinite(input.valueAsNumber) ? input.valueAsNumber : min;
	const direction = button.classList.contains('bbq-cart__plus') ? 1 : -1;
	input.value = String(Number(Math.min(max, Math.max(min, current + direction * step)).toFixed(8)));
	input.dispatchEvent(new Event('input', { bubbles: true }));
	input.dispatchEvent(new Event('change', { bubbles: true }));
});

/* Conserver les quantités modifiées lors de l’application d’un code promo. */
document.addEventListener('submit', (event) => {
	const form = event.target;
	if (!form.matches('.bbq-cart__coupon')) return;
	form.querySelectorAll('[data-bbq-cart-quantity]').forEach((input) => input.remove());
	document.querySelectorAll('#bbq-cart-form input.qty[name]').forEach((quantity) => {
		const copy = document.createElement('input');
		copy.type = 'hidden';
		copy.name = quantity.name;
		copy.value = quantity.value;
		copy.dataset.bbqCartQuantity = '';
		form.append(copy);
	});
});
