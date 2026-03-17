fetch('../backend/products.php')
.then(res => res.json())
.then(products => {

    const container = document.getElementById('products');

    products.forEach(p => {

        const div = document.createElement('div');
        div.classList.add('product');

        div.innerHTML = `
            <img src="../img/${p.image}" alt="${p.name}" width="150">
            <h3>${p.name}</h3>
            <p>Catégorie: ${p.category}</p>
            <p>Prix: ${p.price} FCFA</p>
            <button onclick="buy(${p.id}, ${p.price})">Acheter</button>
        `;

        container.appendChild(div);

    });

});

function buy(productId, price){

    const usd = (price / 600).toFixed(2);

    fetch('../backend/order.php', {

        method: 'POST',
        headers: {'Content-Type':'application/json'},
        body: JSON.stringify({amount: usd})

    })
    .then(res => res.json())
    .then(data => {

        const approveUrl = data.links.find(link => link.rel === 'approve').href;

        window.location.href = approveUrl;

    });

}