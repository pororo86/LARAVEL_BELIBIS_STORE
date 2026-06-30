{{-- resources/views/layouts/navigation.blade.php --}}
<nav x-data="{ open:false, masterOpen:false }" class="bg-white border-b border-gray-200">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<div class="flex justify-between h-16">
<div class="flex items-center space-x-8">
<a href="{{ route('dashboard') }}"><x-application-logo class="block h-9 w-auto fill-current text-gray-800"/></a>
<x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">Dua Belibis Store</x-nav-link>
<div class="relative" @click.away="masterOpen=false">
<button @click="masterOpen=!masterOpen" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">Master Data</button>
<div x-show="masterOpen" class="absolute mt-2 w-52 bg-white rounded-lg shadow border z-50">
<a href="{{ route('product.index') }}" class="block px-4 py-2 hover:bg-gray-100">Data Product</a>
<a href="{{ route('product.create') }}" class="block px-4 py-2 hover:bg-gray-100">Tambah Product</a>
<a href="{{ route('product.cetakPdf') }}" class="block px-4 py-2 hover:bg-gray-100">Cetak PDF</a>
</div></div></div>
<div class="flex items-center">
<x-dropdown align="right" width="56">
<x-slot name="trigger">
<button class="inline-flex items-center gap-2">
<img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=2563eb&color=fff" class="w-9 h-9 rounded-full">
<span>{{ Auth::user()->name }}</span>
</button>
</x-slot>
<x-slot name="content">
<x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>
<form method="POST" action="{{ route('logout') }}">@csrf
<x-dropdown-link :href="route('logout')" onclick="event.preventDefault();this.closest('form').submit();">Logout</x-dropdown-link>
</form>
</x-slot>
</x-dropdown>
</div></div></div></nav>
