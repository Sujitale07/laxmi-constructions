<div class="py-24 bg-white">
    <div class="container mx-auto">
        <h3 class="titillium-400 mt-5 md:w-[80%] leading-[1.5] fade-in-scroll-animation md:text-6xl text-4xl">Our Sector</h3>
        <div class="grid md:grid-cols-3 sm:grid-cols-2 grid-cols-1 mt-24 gap-10">
            <?php

            if(have_rows('sectors')){
                while (have_rows('sectors')) {
                    the_row();
                    ?>
                    <div>
                        <div class="text-6xl">                
                            <?php the_sub_field('icon')?>
                        </div>
                        <h3 class="text-2xl mt-5 titillium-400"><?php the_sub_field('title')?></h3>
                        <p class="text-sm titillium-400 tracking-wide my-5"><?php the_sub_field('description')?></p>

                        <div class="mt-5">
                            <a href="<?php the_sub_field('see_projects') ?>" class="text-[12px] bg-gray-100 px-2 py-1 capitalize inline-block">view projects</a>
                        </div>
                    </div>            
                    <?php   
                }
            }

            ?>
            
        </div>
    </div>
</div>