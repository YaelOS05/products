const btn = document.getElementById("submit") as HTMLButtonElement;

btn.addEventListener("click", async () => {
    const product = (document.getElementById("product") as HTMLInputElement).value;
    const price = (document.getElementById("price") as HTMLInputElement).value;
    const stock = (document.getElementById("stock") as HTMLInputElement).value;
    const provider = (document.getElementById("provider") as HTMLInputElement).value;

    await fetch("/src/save.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({ product, price, stock, provider })
    });

    getProducts();
});

async function getProducts() {
    const res = await fetch("/src/list.php");
    const data = await res.json();

    list.innerHTML = "";

    data.forEach((product: any) => {
        list.innerHTML +=`
        <li>
            ${product.product} - 
            ${product.stock} - 
            <button class="delete-btn" data-id="${product.id}">
                <i class=" fa-solid fa-trash fa-lg text-danger ml-2"></i>
            </button> 
        </li>

    `;
    });
}

const list = document.getElementById("list")!;

list.addEventListener("click", async (e) => {
    const target = e.target as HTMLElement;

    const button = target.closest(".delete-btn") as HTMLElement | null;

    if (!button) return;

    const id = button.getAttribute("data-id");
    if (!id) return;

    if (confirm("¿Eliminar producto?")) {
        await fetch("/src/delete.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id })
        });

        await getProducts();
    }
});

getProducts();