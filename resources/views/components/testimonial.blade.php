<section id="testimonial" class="border-b-4 border-black px-6 py-20 bg-black text-yellow-400">
    <div class="max-w-6xl mx-auto">
        <div class="mb-12">
            <span class="bg-yellow-400 text-black border-2 border-yellow-400 font-bold uppercase text-xs px-3 py-1 tracking-widest">Testimonial</span>
            <h2 class="text-5xl font-extrabold uppercase mt-3 tracking-tight">Kata Mereka 💬</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @php
                $testimonials = [
                    ['name' => 'Andi R.', 'role' => 'PC Gamer', 'emoji' => '🧑', 'text' => 'Beli Elden Ring di sini, key langsung masuk email dalam 10 detik. Gila cepet banget! Recommended abis.'],
                    ['name' => 'Sinta D.', 'role' => 'PS5 Player', 'emoji' => '👩', 'text' => 'Udah langganan dari 2022, nggak pernah kecewa. Harganya lebih murah dari toko lain, originalnya terjamin.'],
                    ['name' => 'Budi K.', 'role' => 'Casual Gamer', 'emoji' => '🧔', 'text' => 'Tampilannya enak, gampang dicari gamenya. CS-nya juga fast response. 10/10 lah pokoknya!'],
                    ['name' => 'Maya L.', 'role' => 'Streamer', 'emoji' => '👱‍♀️', 'text' => 'Koleksi gamenya lengkap banget, dari indie sampe AAA ada semua. Jadi langganan tetap sekarang.'],
                    ['name' => 'Rizky F.', 'role' => 'Xbox Gamer', 'emoji' => '🧑‍🦱', 'text' => 'Proses belinya super mudah, nggak ribet. Langsung bisa main tanpa nunggu lama. Top!'],
                    ['name' => 'Dinda P.', 'role' => 'Nintendo Fan', 'emoji' => '👧', 'text' => 'Yang paling suka tuh harga promonya sering banget. Bisa hemat banyak kalau rajin pantengin.'],
                ];
            @endphp

            @foreach($testimonials as $t)
                <div class="border-3 border-yellow-400 p-6" style="border: 3px solid #facc15; box-shadow: 5px 5px 0px #facc15;">
                    <p class="text-sm font-medium text-yellow-200 mb-6 leading-relaxed">
                        "{{ $t['text'] }}"
                    </p>
                    <div class="flex items-center gap-3">
                        <div class="text-3xl">{{ $t['emoji'] }}</div>
                        <div>
                            <p class="font-extrabold uppercase text-yellow-400">{{ $t['name'] }}</p>
                            <p class="text-xs text-yellow-600 uppercase tracking-wide">{{ $t['role'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>