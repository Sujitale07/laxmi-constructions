<div class="py-24">
    <div class="container mx-auto">
        <div class="md:flex justify-between items-center gap-20">
            <div class="md:w-1/3 relative">
                <div class="f-image w-full relative flex justify-end">
                    <img src="<?php the_field("image_one") ?>" class="max-h-[400px] aspect-[9/14]" alt="">                    
                    <img src="<?php the_field('second_image') ?>" class="max-h-[300px] aspect-square absolute md:-bottom-14 md:right-28 bottom-0 left-0" alt="">                
                </div>
            </div>
            <div class="md:w-1/3 md:mt-0 mt-10">
                <h6 class="flex items-center fade-in-scroll-animation titilium gap-2 titillium-400 text-lg"> <?php the_field('label') ?> <span
                class="bg-blue-700 w-[25px] h-[1px]"></span></h6>
                <h3 class="titillium-400 mt-5 md:w-[80%] leading-[1.5] fade-in-scroll-animation md:text-6xl text-4xl"><?php the_field("title")?></h3>
                <p class="mt-5 titillium-400 leading-[1.8] text-sm"><?php the_field('description') ?></p>
                <button class="py-2 px-10 hover:border bg-black text-white hover:bg-transparent  hover:text-black border-2 border-black mt-8"><a class=" menu-text-anim" href="<?php the_field('link') ?>">Learn More</a></button>
            </div>
            <div>

            </div>
        </div>
    </div>
</div>