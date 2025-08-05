<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Storefront</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-4">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold mb-6 text-center">Welcome to Our Store</h1>
        <div id="product-list" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6"></div>
    </div>

    <script>
        fetch('/api/product-list')
            .then(response => response.json())
            .then(products => {
                const container = document.getElementById('product-list');
                products.forEach(product => {
                    const card = document.createElement('div');
                    card.className = 'bg-white shadow-md rounded p-4';
                    card.innerHTML = `
                        <h2 class="font-bold text-lg">${product.name}</h2>
                        <p class="text-sm mb-2">${product.description}</p>
                        <p class="text-green-600 font-bold">$${product.price}</p>
                        <p class="text-sm">Stock: ${product.qty}</p>
                    `;
                    container.appendChild(card);
                });
            });
    </script>
</body>
</html>
