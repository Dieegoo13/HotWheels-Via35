        const track = document.querySelector('.carrossel-track');
        const slides = Array.from(track.children);
        const nextButton = document.querySelector('.direita');
        const prevButton = document.querySelector('.esquerda');
        let currentIndex = 0;
        const intervalTime = 4000; 
        let autoPlay;

        function showSlide(index) {
            track.style.transform = `translateX(-${index * 100}%)`;
        }

        function nextSlide() {
            currentIndex = (currentIndex + 1) % slides.length;
            showSlide(currentIndex);
        }

        function prevSlide() {
            currentIndex = (currentIndex - 1 + slides.length) % slides.length;
            showSlide(currentIndex);
        }

        // Setas manuais
        nextButton.addEventListener('click', () => {
            nextSlide();
            resetAutoPlay();
        });

        prevButton.addEventListener('click', () => {
            prevSlide();
            resetAutoPlay();
        });

        // Função autoplay
        function startAutoPlay() {
            autoPlay = setInterval(nextSlide, intervalTime);
        }

        function resetAutoPlay() {
            clearInterval(autoPlay);
            startAutoPlay();
        }

        // Inicia autoplay ao carregar
        startAutoPlay();