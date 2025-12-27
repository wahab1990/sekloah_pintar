{{-- FLOATING CART --}}
@php($count = cartCount())

@if($count > 0)
<a href="{{ route('member.cart') }}"
   class="fixed z-50
          flex items-center justify-center
          w-14 h-14 rounded-full

          {{-- POSISI --}}
          bottom-24 right-4        {{-- MOBILE --}}
          md:bottom-8 md:right-8   {{-- DESKTOP --}}

          bg-gradient-to-br from-indigo-600 to-purple-600
          text-white
          shadow-xl shadow-indigo-600/40
          hover:scale-110 transition-all duration-200">

    {{-- ICON --}}
    <ion-icon name="cart-outline" class="text-2xl"></ion-icon>

    {{-- BADGE --}}
    <span
        class="absolute -top-1 -right-1
               min-w-[20px] h-5 px-1
               text-[11px] font-semibold
               bg-rose-600 text-white
               rounded-full
               flex items-center justify-center
               ring-2 ring-white dark:ring-slate-900">
        {{ $count }}
    </span>
</a>
@endif
