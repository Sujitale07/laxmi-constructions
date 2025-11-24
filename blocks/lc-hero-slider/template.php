<?php

?>
<div class="h-[120vh] relative w-full bg-cover bg-no-repeat" style="background-image: url(<?php the_field('background_image') ?>)">
    <div class="container mx-auto  ">
        <div class="h-screen relative w-full top-0 left-0">
            <div class=" md:text-8xl text-7xl tracking-[0.5px] capitalize text-white absolute md:bottom-[210px] bottom-[190px] left-0 z-50">
                <div class="">
                    <h2 class="block titillium-700 leading-[1.3]"><?php the_field('first_letter') ?>. <?php the_field('second_letter') ?>.</h2>
                </div>
            </div>
            <div class=" md:text-9xl text-7xl tracking-[0.5px] capitalize text-white absolute  bottom-[100px]  left-0 z-50">
                <h2 class="block  animated-text">Affordably</h2>
            </div>
            <div class="absolute  bottom-[30px]  left-2 z-50">
                <button class="block  py-3 px-10  capitalize hover:bg-black hover:bg-black bg-white text-black hover:text-white"><a href="<?php the_field('cta_link') ?>" class="menu-text-anim after:bg-white text-sm"><?php the_field('cta_text') ?></a></button>
            </div>            

            <div class="words hidden">
                <?php 
                    if(have_rows('repeated_letter')){
                        while(have_rows('repeated_letter')){
                            the_row();
                            ?>
                                <span><?php the_sub_field('word') ?></span>
                            <?php 
                        }
                    }
                
                ?>                
            </div>

        </div>
    </div>
    <div class="bottom-0 titillium-200   text-3xl right-0 leading-relaxed md:absolute p-10 md:pl-20 bg-white z-50 md:w-1/3 w-full">
        <h3>Let's Work</h3>
        <div class="flex items-center  titillium-200 gap-2">
            <h3>Together</h3>
            <div class="w-[50px] bg-blue-600 h-[1px] inline-block"></div>
        </div>        
        <p><a href="<?php the_field('contact_us_link') ?>" class="titillium-400 menu-text-anim text-sm ml-1">Contact us</a></p>
        
    </div>
</div>