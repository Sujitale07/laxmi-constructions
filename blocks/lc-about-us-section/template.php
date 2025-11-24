<div class="py-24">
    <div class="container mx-auto">
        <div class="grid md:grid-cols-3 md:gap-24 gap-10">

        <?php
            if(have_rows('mission_vision_values')){            
                while(have_rows('mission_vision_values')){
                    the_row();
                    ?>
                    <div>
                        <h6 class="titillium-300 text-md text-gray-600"><?php the_sub_field('title'); ?></h6>
                        <h3 class="titillium-400 mt-5 text-2xl text-left"><?php the_sub_field('description') ?></h3>
                    </div>
                    <?php
                }
            }

        ?>                        
        </div>
    </div>
</div>