<div id="cart-sidebar"
    class="fixed inset-y-0 right-0 w-80 bg-white dark:bg-gray-900 shadow-2xl z-50 flex flex-col transform translate-x-full 
           transition-transform duration-300 ease-in-out rounded-l-2xl border-l dark:border-gray-700">
    <div class="flex items-center justify-between p-4 bg-gradient-to-r from-green-600 to-green-500 text-white rounded-tl-2xl">
        <h2 class="text-lg font-bold flex items-center gap-2">
            <ion-icon name="cart-outline" class="text-2xl"></ion-icon>
            Keranjang Belanja
        </h2>
        <button onclick="toggleCart()" class="hover:bg-green-700/30 p-2 rounded-full transition">
            <ion-icon name="close-outline" class="text-2xl"></ion-icon>
        </button>
    </div>
    <div id="cart-items" class="flex-1 overflow-y-auto p-4 space-y-2 text-sm">
        <div class="text-center text-gray-400 dark:text-gray-500">
            <ion-icon name="cart-outline" class="text-5xl mb-2"></ion-icon>
            <p>Keranjang masih kosong</p>
        </div>
    </div>
    <div class="border-t dark:border-gray-700 p-4 bg-gray-50 dark:bg-gray-800 rounded-bl-2xl">
        <div class="flex justify-between items-center mb-4">
            <span class="text-gray-600 dark:text-gray-300 font-semibold">Total</span>
            <span id="cart-total" class="text-xl font-bold text-green-700 dark:text-green-400">Rp 0</span>
        </div>
        <button type="button" id="pay-button"
            class="w-full bg-gradient-to-r from-green-600 to-green-500 hover:from-green-700 hover:to-green-600 
                   text-white py-3 rounded-xl text-lg font-bold shadow-lg flex items-center justify-center gap-2 transition">
            <ion-icon name="card-outline" class="text-2xl"></ion-icon>
            Pembayaran
        </button>
    </div>
</div>
