<section class="bg-black py-24">
    <div class="container mx-auto text-white">
        <div class="grid md:grid-cols-2 gap-20">
            <div>
                <h6 class="flex items-center fade-in-scroll-animation titilium gap-2 titillium-400 text-lg">
                    <?php the_field('label'); ?> 
                    <span class="bg-blue-200 w-[55px] h-[1px]"></span>
                </h6>
                <h3 class="titillium-400 mt-5 leading-[1.5] fade-in-scroll-animation md:text-6xl text-4xl">
                    <?php the_field('title'); ?>
                </h3>
            </div>
            <div>
                <div class="">
                    <?php
                    $count = 1;
                    if(have_rows('services')){
                        while(have_rows('services')){
                            the_row();
                    ?>
                    <a href="" class="py-10 border-b border-gray-300 cursor-pointer services-list flex justify-between items-center">
                        <div class="flex items-center gap-5">
                            <span class="text-sm titillium-200">
                                <?php echo sprintf('%02d', $count); ?>
                            </span>
                            <h3 class="text-2xl menu-text-anim hover:text-blue-300 titillium-400">
                                <?php the_sub_field('service'); ?>
                            </h3>
                        </div>
                        <div>
                            <span class="services-fadeInEffect text-4xl">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" class="size-10">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                                </svg>
                            </span>
                        </div>
                    </a>
                    <?php   
                        $count++;                         
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>
