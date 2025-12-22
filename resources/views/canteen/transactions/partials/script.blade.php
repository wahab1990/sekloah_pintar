{{-- === SCRIPT SECTION === --}}
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

<script>
let cart = [];
let cartOpen = false;

function toggleCart() {
    const sidebar = document.getElementById('cart-sidebar');
    sidebar.classList.toggle('translate-x-full');
    sidebar.classList.toggle('translate-x-0');
    cartOpen = !cartOpen;
}

// === Keranjang ===
document.querySelectorAll('.product-card').forEach(card => {
    card.addEventListener('click', function() {
        const id = this.dataset.id;
        const name = this.dataset.name;
        const price = parseInt(this.dataset.price);
        const image = this.dataset.image;
        const existing = cart.find(item => item.id == id);
        if (existing) existing.qty++;
        else cart.push({ id, name, price, qty: 1, image });
        renderCart();
    });
});

function renderCart() {
    const container = document.getElementById('cart-items');
    container.innerHTML = '';
    let total = 0, count = 0;

    if (cart.length === 0) {
        container.innerHTML = `<p class='text-gray-500'>Keranjang masih kosong.</p>`;
    } else {
        cart.forEach((item, index) => {
            const subtotal = item.price * item.qty;
            total += subtotal; count += item.qty;
            container.innerHTML += `
            <div class='flex items-center gap-2 border-b pb-2'>
                <img src='${item.image}' class='h-10 w-10 rounded object-cover'>
                <div class='flex-1'>
                    <p class='font-semibold'>${item.name}</p>
                    <p class='text-xs text-gray-500'>Rp ${item.price.toLocaleString()} x ${item.qty}</p>
                </div>
                <div class='flex items-center gap-1'>
                    <button onclick='updateQty(${index},-1)' class='px-2 rounded bg-gray-200 dark:bg-gray-700'>-</button>
                    <span>${item.qty}</span>
                    <button onclick='updateQty(${index},1)' class='px-2 rounded bg-gray-200 dark:bg-gray-700'>+</button>
                </div>
                <p class='font-bold'>Rp ${subtotal.toLocaleString()}</p>
                <button class='ml-2 text-red-500' onclick='removeItem(${index})'>✕</button>
            </div>`;
        });
    }

    document.getElementById('cart-total').innerText = "Rp " + total.toLocaleString();
    document.getElementById('cart-badge').innerText = count;
    document.getElementById('form-items').value = JSON.stringify(cart);
}
function updateQty(i,d){ cart[i].qty+=d; if(cart[i].qty<=0) cart.splice(i,1); renderCart(); }
function removeItem(i){ cart.splice(i,1); renderCart(); }

// === Modal Payment ===
document.getElementById('pay-button').addEventListener('click',()=>{
    if(cart.length===0)return alert("Keranjang kosong!");
    document.getElementById('payment-modal').classList.remove('hidden');
    document.getElementById('barcode-input').focus();
});
function closePayment(){
    document.getElementById('payment-modal').classList.add('hidden');
    document.getElementById('pin-section').classList.add('hidden');
    document.getElementById('next-pay').classList.remove('hidden');
    document.getElementById('submit-pay').classList.add('hidden');
    document.getElementById('pin-input').value='';
    document.getElementById('pin-error').classList.add('hidden');
}

// === Fetch Data Siswa ===
document.addEventListener("DOMContentLoaded", () => {
    const barcodeInput = document.getElementById("barcode-input");
    const nisError = document.getElementById("nis-error");
    const studentInfo = document.getElementById("student-info");

    barcodeInput.addEventListener("input", async function() {
        const nis = this.value.trim();
        if (!nis) return;
        try {
            const res = await fetch(`/api/student/nis/${nis}`, { headers: { "Accept": "application/json" }});
            const data = await res.json();
            if (res.ok && data.success) {
                const s = data;
                document.getElementById("student-info").classList.remove("hidden");
                document.getElementById("student-nama").textContent = s.nama;
                document.getElementById("student-kelas").textContent = s.kelas;
                document.getElementById("student-balance").textContent = "Rp "+Number(s.balance).toLocaleString("id-ID");
                document.getElementById("student-limit").textContent = "Rp "+Number(s.daily_limit).toLocaleString("id-ID");
                document.getElementById("student-today").textContent = "Rp "+Number(s.today_total).toLocaleString("id-ID");
                document.getElementById("form-student-id").value = s.id;
                if(s.today_total >= s.daily_limit && s.daily_limit>0){
                    document.getElementById("limit-warning").classList.remove("hidden");
                }else{
                    document.getElementById("limit-warning").classList.add("hidden");
                }
            } else {
                nisError.classList.remove("hidden");
            }
        } catch (err) { console.error(err); nisError.classList.remove("hidden"); }
    });
});

// === PIN Keypad ===
function pressKey(num){let pin=document.getElementById("pin-input");if(pin.value.length<6){pin.value+=num;document.getElementById("form-student-pin").value=pin.value;}}
function deleteKey(){let pin=document.getElementById("pin-input");pin.value=pin.value.slice(0,-1);document.getElementById("form-student-pin").value=pin.value;}
function clearPin(){document.getElementById("pin-input").value="";document.getElementById("form-student-pin").value="";}
</script>
