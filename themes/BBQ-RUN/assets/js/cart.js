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
