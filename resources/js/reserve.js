document.addEventListener('DOMContentLoaded', function() {

    // 日付ごとの販売パンデータ（仮）
    const productData = {
        "2025-10-05": [
            { name: "カンパーニュ", price: 480 },
            { name: "全粒粉食パン", price: 380 }
        ],
        "2025-10-06": [
            { name: "バゲット", price: 320 }
        ],
        "2025-10-07": [
            { name: "くるみパン", price: 420 },
            { name: "ライ麦パン", price: 450 }
        ]
    };

    const dateInput    = document.getElementById('date');
    const productSelect = document.getElementById('product');
    const priceInput   = document.getElementById('price');

    if (!dateInput || !productSelect || !priceInput) return;

    dateInput.addEventListener('change', function() {
        const selectedDate = this.value;

        // 初期化
        productSelect.innerHTML = '<option value="">商品を選択</option>';
        priceInput.value = '';

        if (productData[selectedDate]) {
            productData[selectedDate].forEach(item => {
                const option = document.createElement('option');
                option.value = item.name;
                option.textContent = `${item.name}（${item.price}円）`;
                option.dataset.price = item.price;
                productSelect.appendChild(option);
            });
        }
    });

    // 商品選択時に価格を自動セット
    productSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        priceInput.value = selectedOption.dataset.price || '';
    });
});
