/* Contrôles de quantité partagés : préserver les limites natives WooCommerce. */
document.addEventListener('click', (event) => {
	const button = event.target.closest('.bbq-cart__minus, .bbq-cart__plus, .bbq-quantity__minus, .bbq-quantity__plus');
	if (!button) return;
	const input = button.closest('.quantity')?.querySelector('input.qty');
	if (!input || input.disabled || input.readOnly || input.type === 'hidden') return;
	const isCart = button.classList.contains('bbq-cart__minus') || button.classList.contains('bbq-cart__plus');
	const minimum = input.min === '' ? (isCart ? 0 : 1) : Number(input.min);
	const maximum = input.max === '' ? Infinity : Number(input.max);
	const step = Number(input.step) > 0 ? Number(input.step) : 1;
	const current = Number.isFinite(input.valueAsNumber) ? input.valueAsNumber : minimum;
	const direction = button.classList.contains('bbq-cart__plus') || button.classList.contains('bbq-quantity__plus') ? 1 : -1;
	const next = Math.min(maximum, Math.max(minimum, current + direction * step));
	input.value = String(Number(next.toFixed(8)));
	input.dispatchEvent(new Event('input', { bubbles: true }));
	input.dispatchEvent(new Event('change', { bubbles: true }));
});
