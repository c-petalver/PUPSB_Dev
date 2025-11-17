<div id="carouselExample" class="relative mt-0">
    <div class="relative overflow-hidden w-full">
        <div class="flex transition-transform duration-500 ease-in-out">
                    <div class="w-full flex-shrink-0 relative opacity-0 flex justify-center items-center">
                                        <div class="border-2 border-transparent max-w-2xl w-full">
                                            <img src="{{ asset('images/no.png') }}" class="w-full transform opacity-0 image-slide-1" alt="PUP Sto. Tomas">
                                        </div>
                        <div class="absolute bottom-5 left-5 text-white p-4 rounded"></div>
                    </div>
            <!-- Slide 1 -->
            {{-- <div class="w-full flex-shrink-0 relative opacity-0">
                <img src="{{ asset('images/1.png') }}" class="w-full transform opacity-0 image-slide-1" alt="PUP Sto. Tomas">
                <div class="absolute bottom-5 left-5 text-white p-4 rounded"></div>
            </div> --}}

            <!-- Slide 2 -->
            {{-- <div class="w-full flex-shrink-0 relative opacity-0">
                <img src="{{ asset('images/2.png') }}" class="w-full transform opacity-0 image-slide-2" alt="PUP Taguig">
                <div class="absolute bottom-5 left-5 text-white p-4 rounded"></div>
            </div> --}}

            <!-- Slide 3 -->
            {{-- <div class="w-full flex-shrink-0 relative opacity-0">
                <img src="{{ asset('images/3.png') }}" class="w-full transform opacity-0 image-slide-3" alt="PUP Taguig">
                <div class="absolute bottom-5 left-5 text-white p-4 rounded"></div>
            </div>
        </div> --}}

        <!-- Navigation Buttons -->
        {{-- <button class="absolute top-1/2 left-4 transform -translate-y-1/2 bg-gray-800 text-white px-4 py-2 rounded-full" onclick="prevSlide()">&#10094;</button>
        <button class="absolute top-1/2 right-4 transform -translate-y-1/2 bg-gray-800 text-white px-4 py-2 rounded-full" onclick="nextSlide()">&#10095;</button>
    </div> --}}
</div>

<script>
    let index = 0;
    const slides = document.querySelectorAll("#carouselExample .flex-shrink-0");
    const animations = ['animate-drop-down', 'animate-zoom-in', 'animate-fade-in'];

    function showSlide(i) {
        if (i >= slides.length) index = 0;
        if (i < 0) index = slides.length - 1;

        document.querySelector("#carouselExample .flex").style.transform = `translateX(-${index * 100}%)`;

        setTimeout(() => {
            slides.forEach((slide, idx) => {
                const img = slide.querySelector('img');
                img.classList.remove(...animations);

                if (idx === index) {
                    slide.classList.remove('opacity-0');
                    slide.classList.add('opacity-100');
                    img.classList.add(animations[index]);
                } else {
                    slide.classList.add('opacity-0');
                    slide.classList.remove('opacity-100');
                }
            });
        }, 200);
    }

    function nextSlide() {
        index++;
        showSlide(index);
    }

    function prevSlide() {
        index--;
        showSlide(index);
    }

    setInterval(nextSlide, 5000);
    showSlide(index);
</script>

<style>
    /* Animation Keyframes */
    @keyframes dropDown {
        0% { transform: translateY(-100%); opacity: 0; }
        100% { transform: translateY(0); opacity: 1; }
    }

    @keyframes zoomIn {
        0% { transform: scale(1.2); opacity: 0; }
        100% { transform: scale(1); opacity: 1; }
    }

    @keyframes fadeIn {
        0% { opacity: 0; }
        100% { opacity: 1; }
    }

    /* Animation Classes */
    .animate-drop-down {
        animation: dropDown 0.6s ease-out forwards;
    }

    .animate-zoom-in {
        animation: zoomIn 0.6s ease-out forwards;
    }

    .animate-fade-in {
        animation: fadeIn 0.6s ease-out forwards;
    }

    .opacity-0 {
        opacity: 0;
    }

    .opacity-100 {
        opacity: 1;
    }
</style>
