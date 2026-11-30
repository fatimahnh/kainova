
@extends('layouts.frontend')

@section('title', 'KAINOVA - Product')

@section('content')

<x-page-hero
    tone="emerald"
    eyebrow="KAINOVA • Student Products"
    title="Product"
    desc="Jelajahi berbagai produk hasil karya siswa Teknik Pembuatan Kain. Temukan beragam produk kreatif dengan desain, bahan, dan karakteristik yang berbeda.">

    <form method="GET" action="{{ route('produk') }}" class="mt-7 flex max-w-md gap-2">
        @if ($eco == '1')
            <input type="hidden" name="eco" value="1">
        @endif

        <div class="relative flex-1">
            <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-stone-400 text-xs"></i>
            <input
                type="text"
                name="q"
                value="{{ $q }}"
                placeholder="Cari produk..."
                class="w-full rounded-xl border border-emerald-200 bg-white pl-10 pr-4 py-3 text-xs text-stone-800 focus:outline-none focus:ring-2 focus:ring-emerald-400">
        </div>

        <button type="submit"
            class="px-6 py-3 bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold rounded-xl shadow-lg transition">
            Cari
        </button>
    </form>
</x-page-hero>


{{-- ================= FILTER PRODUK ================= --}}
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-wrap items-center justify-between gap-4 mb-8">

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('produk') }}"
                    class="px-5 py-2.5 rounded-full text-xs font-bold transition
                    {{ $eco != '1' ? 'bg-orange-500 text-white' : 'bg-stone-100 text-stone-600 hover:bg-orange-100' }}">
                    Semua Produk
                </a>

                <a href="{{ route('produk', ['eco' => 1]) }}"
                    class="px-5 py-2.5 rounded-full text-xs font-bold transition
                    {{ $eco == '1' ? 'bg-emerald-600 text-white' : 'bg-stone-100 text-stone-600 hover:bg-emerald-100' }}">
                    <i class="fa-solid fa-leaf mr-1"></i>
                    Eco Product
                </a>
            </div>

            <p class="text-xs text-stone-500">
                {{ $eco == '1' ? 'Menampilkan produk Eco' : 'Menampilkan semua produk' }}
                @if ($q !== '')
                    dengan pencarian "{{ $q }}"
                @endif
            </p>
        </div>


        {{-- ================= DAFTAR PRODUK ================= --}}
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">

            @forelse ($produk as $item)

                <x-product-card
                    :item="$item"
                    :eco="(bool) $item->is_eco" />

            @empty

                <div class="col-span-full text-center py-16">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-emerald-50 text-emerald-300 grid place-items-center text-2xl">
                        <i class="fa-solid fa-box-open"></i>
                    </div>

                    <p class="text-stone-500 font-medium text-sm">
                        @if ($q !== '')
                            Tidak ada produk yang cocok dengan pencarian.
                        @elseif ($eco == '1')
                            Belum ada produk Eco.
                        @else
                            Belum ada produk yang tersedia.
                        @endif
                    </p>
                </div>

            @endforelse

        </div>

        {{-- PAGINATION --}}
        @if ($produk->hasPages())
            <div>
                {{ $produk->links() }}
            </div>
        @endif

    </div>
</section>


{{-- =====================================================
     AI ASSISTANT KAINOVA
===================================================== --}}

<div id="ai-widget" class="fixed bottom-5 right-5 z-[100]">

    {{-- TOMBOL BUKA CHAT --}}
    <button
        type="button"
        id="ai-toggle"
        class="flex items-center gap-3 bg-emerald-700 hover:bg-emerald-800 text-white px-5 py-4 rounded-full shadow-2xl transition hover:-translate-y-1">

        <span class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center">
            <i class="fa-solid fa-robot text-xl"></i>
        </span>

        <span class="text-left">
            <span class="block text-sm font-extrabold">AI KAINOVA</span>
            <span class="block text-[10px] text-emerald-100">Asisten produk kami</span>
        </span>

        <i class="fa-solid fa-chevron-up ml-2 text-xs"></i>
    </button>


    {{-- PANEL CHAT --}}
    <div
        id="ai-panel"
        class="hidden absolute bottom-20 right-0 w-[calc(100vw-40px)] sm:w-[380px] bg-white rounded-3xl shadow-2xl border border-stone-200 overflow-hidden">

        {{-- HEADER --}}
        <div class="bg-gradient-to-r from-emerald-800 to-emerald-600 px-5 py-5 text-white">

            <div class="flex items-center justify-between">

                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl bg-white/20 flex items-center justify-center">
                        <i class="fa-solid fa-robot text-xl"></i>
                    </div>

                    <div>
                        <h3 class="font-extrabold text-sm">AI Assistant KAINOVA</h3>
                        <p class="text-[10px] text-emerald-100">
                            <span class="inline-block w-2 h-2 bg-green-300 rounded-full mr-1"></span>
                            Siap membantu kamu
                        </p>
                    </div>
                </div>

                <button type="button" id="ai-close"
                    class="w-8 h-8 rounded-full hover:bg-white/20 transition">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <p class="text-[11px] text-emerald-50 mt-4 leading-relaxed">
                Halo! Aku asisten virtual KAINOVA. Tanyakan informasi produk, bahan, warna, dan detail lainnya.
            </p>
        </div>


        {{-- FORM IDENTITAS PENGUNJUNG --}}
        <div id="ai-register" class="p-5">

            <div class="mb-4">
                <h4 class="font-extrabold text-stone-800 text-sm">
                    Sebelum memulai percakapan
                </h4>
                <p class="text-xs text-stone-500 mt-1">
                    Silakan isi identitas terlebih dahulu.
                </p>
            </div>

            <form id="ai-register-form" class="space-y-3">

                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1.5">
                        Nama lengkap
                    </label>

                    <input
                        type="text"
                        id="ai-name"
                        maxlength="100"
                        required
                        placeholder="Masukkan nama kamu"
                        class="w-full rounded-xl border border-stone-200 px-4 py-3 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1.5">
                        Nomor telepon
                    </label>

                    <input
                        type="tel"
                        id="ai-phone"
                        maxlength="30"
                        required
                        placeholder="Contoh: 081234567890"
                        class="w-full rounded-xl border border-stone-200 px-4 py-3 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <p class="text-[10px] text-stone-400 leading-relaxed">
                    Data nama dan nomor telepon digunakan untuk mencatat riwayat percakapan AI.
                </p>

                <button
                    type="submit"
                    class="w-full bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl py-3 text-xs font-bold transition">
                    Mulai Percakapan
                    <i class="fa-solid fa-arrow-right ml-1"></i>
                </button>

                <p id="ai-register-error" class="hidden text-xs text-red-500"></p>

            </form>
        </div>


        {{-- AREA CHAT --}}
        <div id="ai-chat" class="hidden">

            <div
                id="ai-messages"
                class="h-[300px] overflow-y-auto p-4 space-y-4 bg-stone-50">

                <div class="flex justify-start">
                    <div class="max-w-[85%] bg-white border border-stone-200 rounded-2xl rounded-tl-sm px-4 py-3 shadow-sm">
                        <p class="text-xs text-stone-700 leading-relaxed">
                            Halo! Selamat datang di KAINOVA. Ada produk yang ingin kamu ketahui?
                        </p>
                    </div>
                </div>

            </div>


            {{-- FORM KIRIM PESAN --}}
            <form id="ai-chat-form" class="p-3 border-t border-stone-100 bg-white">

                <div class="flex items-center gap-2">

                    <input
                        type="text"
                        id="ai-message"
                        maxlength="500"
                        required
                        placeholder="Tulis pertanyaan kamu..."
                        class="flex-1 min-w-0 rounded-full bg-stone-100 px-4 py-3 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500">

                    <button
                        type="submit"
                        id="ai-send"
                        class="w-11 h-11 flex-shrink-0 rounded-full bg-emerald-700 hover:bg-emerald-800 text-white flex items-center justify-center transition">
                        <i class="fa-solid fa-paper-plane text-sm"></i>
                    </button>

                </div>

                <p class="text-[9px] text-stone-400 mt-2 text-center">
                    AI KAINOVA dapat memberikan jawaban berdasarkan katalog produk yang tersedia.
                </p>

            </form>
        </div>

    </div>
</div>


{{-- ================= SCRIPT AI ================= --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const toggle = document.getElementById('ai-toggle');
    const panel = document.getElementById('ai-panel');
    const close = document.getElementById('ai-close');

    const register = document.getElementById('ai-register');
    const registerForm = document.getElementById('ai-register-form');
    const registerError = document.getElementById('ai-register-error');

    const chat = document.getElementById('ai-chat');
    const chatForm = document.getElementById('ai-chat-form');
    const messages = document.getElementById('ai-messages');

    const nameInput = document.getElementById('ai-name');
    const phoneInput = document.getElementById('ai-phone');
    const messageInput = document.getElementById('ai-message');
    const sendButton = document.getElementById('ai-send');

    let guestName = '';
    let guestPhone = '';
    let sending = false;

    const sendUrl = @json(route('chatbot.send'));
    const csrfToken = @json(csrf_token());


    // BUKA DAN TUTUP PANEL
    toggle.addEventListener('click', function () {
        panel.classList.toggle('hidden');
    });

    close.addEventListener('click', function () {
        panel.classList.add('hidden');
    });


    // TAMPILKAN PESAN
    function addMessage(text, type) {

        const wrapper = document.createElement('div');
        wrapper.className = type === 'user'
            ? 'flex justify-end'
            : 'flex justify-start';

        const bubble = document.createElement('div');

        bubble.className = type === 'user'
            ? 'max-w-[85%] bg-emerald-700 text-white rounded-2xl rounded-tr-sm px-4 py-3 shadow-sm'
            : 'max-w-[85%] bg-white border border-stone-200 text-stone-700 rounded-2xl rounded-tl-sm px-4 py-3 shadow-sm';

        const paragraph = document.createElement('p');
        paragraph.className = 'text-xs leading-relaxed whitespace-pre-wrap';
        paragraph.textContent = text;

        bubble.appendChild(paragraph);
        wrapper.appendChild(bubble);
        messages.appendChild(wrapper);

        messages.scrollTop = messages.scrollHeight;
    }


    // FORM IDENTITAS
    registerForm.addEventListener('submit', function (e) {

        e.preventDefault();

        guestName = nameInput.value.trim();
        guestPhone = phoneInput.value.trim();

        registerError.classList.add('hidden');

        if (!guestName || !guestPhone) {
            registerError.textContent = 'Nama dan nomor telepon wajib diisi.';
            registerError.classList.remove('hidden');
            return;
        }

        if (!/^[0-9+\-\s()]{8,30}$/.test(guestPhone)) {
            registerError.textContent = 'Format nomor telepon tidak valid.';
            registerError.classList.remove('hidden');
            return;
        }

        register.classList.add('hidden');
        chat.classList.remove('hidden');

        messageInput.focus();
    });


    // FORM KIRIM PESAN KE GEMINI
    chatForm.addEventListener('submit', async function (e) {

        e.preventDefault();

        if (sending) return;

        const message = messageInput.value.trim();

        if (!message) return;

        sending = true;
        sendButton.disabled = true;
        sendButton.classList.add('opacity-50');

        addMessage(message, 'user');

        messageInput.value = '';

        const loadingId = document.createElement('div');
        loadingId.className = 'flex justify-start';
        loadingId.innerHTML = `
            <div class="bg-white border border-stone-200 rounded-2xl px-4 py-3 text-xs text-stone-400">
                <i class="fa-solid fa-circle-notch fa-spin mr-2"></i>
                AI sedang mengetik...
            </div>
        `;

        messages.appendChild(loadingId);
        messages.scrollTop = messages.scrollHeight;

        try {

            const response = await fetch(sendUrl, {
                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },

                body: JSON.stringify({
                    message: message,
                    guest_name: guestName,
                    guest_phone: guestPhone
                })
            });

            const result = await response.json();

            loadingId.remove();

            if (!response.ok || result.status !== 'success') {
                throw new Error(result.error || 'Terjadi kesalahan saat menghubungi AI.');
            }

            addMessage(result.reply, 'bot');

        } catch (error) {

            loadingId.remove();

            addMessage(
                error.message || 'Maaf, AI sedang mengalami gangguan. Silakan coba lagi.',
                'bot'
            );

        } finally {

            sending = false;
            sendButton.disabled = false;
            sendButton.classList.remove('opacity-50');
            messageInput.focus();

        }

    });

});
</script>

@endsection
