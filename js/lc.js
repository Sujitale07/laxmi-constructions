function navbar_menu(){

    let menu = document.querySelector('.nav-menu');

    ladder.addEventListener('click', (e)=>{
        ladder.classList.toggle('open');
        menu.classList.toggle('open');
    })

    const search_icon = document.getElementById('search_icon');
    const search_block = document.getElementById('search_block');
    const closeBTN = search_block.querySelector('.close');

    search_icon.addEventListener('click', ()=>{
        search_block.classList.remove('hidden');
    })

    closeBTN.addEventListener('click', ()=>{
        search_block.classList.add('hidden');
    })

}

try {
    navbar_menu()
} catch (error) {
    
}

function isWindowMobile() {
    // Check based on window width (common breakpoint for mobile screens)
    const isMobileByWidth = window.innerWidth <= 768;

    // Optional: You can also check based on user agent for a more robust detection
    const isMobileByUserAgent = /Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);

    // Return true if either condition matches
    return isMobileByWidth;
}


function hero_text_animation(wordsArray) {
    let currentIndex = 0;
    let parentDIV = document.querySelector('.animated-text');

    let isMobile = isWindowMobile();

    // Function to animate the word change
    function animateWordChange() {
        let currentWord = wordsArray[currentIndex];
        let nextWord = wordsArray[(currentIndex + 1) % wordsArray.length]; // Get the next word in the array

        let maxLength = Math.max(currentWord.length, nextWord.length); // Ensure we account for the longest word

        let currentLetters = currentWord.split('');
        let nextLetters = nextWord.split('');
        
        let wordAnimation = [];
        parentDIV.innerHTML = ""; // Clear the current word from the display

        // Create spans for the longest word's length
        for (let i = 0; i < maxLength; i++) {
            let span = document.createElement('span');
            span.id = `letter${i}`;
            span.classList.add('titillium-700');

            // Add lowercase class to all letters except the first one
            if (i > 0) {
                span.classList.add('lowercase');
            }

            // If there is a letter in the current word at this index, use it, otherwise leave it empty
            span.textContent = currentLetters[i] || '';
            parentDIV.appendChild(span);
            wordAnimation.push(span);
        }

        // Animate each letter with a bubble effect
        wordAnimation.forEach((letter, index) => {
            gsap.to(letter, {
                transform: 'scale(1.5)',          // Increase the letter size for the bubble effect
                duration: 0.05,                   // Duration for the growing effect
                delay: 0.05 * index,              // Delay for staggered effect                
                fontSize: isMobile ? '3.5rem' : '4rem',
                ease: "power1.out",
                onComplete: () => {
                    // Change to the next word's corresponding letter at the peak
                    letter.textContent = nextLetters[index] || ''; 

                    // Animate the letter shrinking back down after the change
                    gsap.to(letter, {
                        transform: 'scale(1)',       // Shrink back to normal size
                        duration: 0.05,                   // Duration for the growing effect
                        fontSize:  isMobile ?  '4.5rem' : '6rem',
                        opacity: 1,
                        ease: "power1.in",
                    });
                }
            });
        });

        // Move to the next word in the array after the animation is complete
        currentIndex = (currentIndex + 1) % wordsArray.length;
        setTimeout(animateWordChange, 4000); // Wait for 4 seconds before starting the next word change
    }

    animateWordChange(); // Start the animation loop
}

function word_letter(){
    let arr = [];
    const words = document.querySelector('.words').children;

    console.log(words);

    // Convert HTMLCollection to an array
    Array.from(words).forEach(word => {
        arr.push(word.textContent);
    });;

    console.log(arr)
    
    hero_text_animation(arr);
}

try {    
    word_letter()
} catch (error) {
    console.log(`Error in wordanimaton`)
}


function product_slider(){
    var swiper = new Swiper(".mySwiper", {
        spaceBetween: 30,    
        loop: true,
        breakpoints: { // Corrected from breakPoints to breakpoints
            768: {
                slidesPerView: 3 // Corrected from slidesPerview to slidesPerView
            }
        },    
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        navigation: {
            nextEl: ".project-button-next",
            prevEl: ".project-button-prev",
        },
    });
}

function lenis_init(){
    const lenis = new Lenis()
    
    lenis.on('scroll', (e) => {      
    })
    
    function raf(time) {
      lenis.raf(time)
      requestAnimationFrame(raf)
    }
    
    requestAnimationFrame(raf)
}

function fadeInShow(){
      // Register the ScrollTrigger plugin
      gsap.registerPlugin(ScrollTrigger);

      // Select the element to animate
      const element = document.querySelector('.fade-in-scroll-animation');
  
      // Set initial opacity to 0
      gsap.set(element, { opacity: 0 });
  
      // Create the ScrollTrigger animation
      gsap.to(element, {
          opacity: 1,
          duration: 1, // Animation duration
          scrollTrigger: {
              trigger: element, // Element to trigger the animation
              start: 'top bottom', // Start when the top of the element hits the bottom of the viewport
              end: 'bottom top', // End when the bottom of the element hits the top of the viewport
              toggleActions: 'play none none reverse', // Play the animation on enter and reverse on exit                            
          }
      });
}


try {    
    fadeInShow();
} catch (error) {
    console.log(`Error in Fade Animation`)
}
  // Call the function to apply the animation




try {
    product_slider()
} catch (error) {
    console.log(`Error in slider`)
}

try {
    lenis_init()
} catch (error) {
    console.log(`Error in slider`)
}

function header_animation() {
    let lastScrollTop = 0; // Variable to keep track of the last scroll position

    window.addEventListener('scroll', function() {
        const currentScrollTop = window.scrollY || document.documentElement.scrollTop; // Get current scroll position

        // Determine scroll direction
        const isScrollingDown = currentScrollTop > lastScrollTop;
        let header = document.querySelector('header');
        // Output the result as per your requirement        
        if(isScrollingDown){
            
            header.classList.add('-translate-y-full')
        }else{                        
            header.classList.remove('-translate-y-full')
        }
        

        // Update last scroll position
        lastScrollTop = currentScrollTop <= 0 ? 0 : currentScrollTop; // For Mobile or negative scrolling
    });
}

// Call the function to start detecting scroll direction
try {
    header_animation()    
} catch (error) {   
    console.log(`Error in header animation`)
}