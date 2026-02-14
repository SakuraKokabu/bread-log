document.querySelectorAll('.product-option').forEach(option => {
    option.addEventListener('click', () => {
        // いったん全部外す
        document.querySelectorAll('.product-option')
            .forEach(o => o.classList.remove('selected'));

        // 押したやつに色付け
        option.classList.add('selected');

        // hidden に入れる
        document.getElementById('product-input').value = option.dataset.product;
        document.getElementById('price-input').value = option.dataset.price;
    });
});
