<div class="py-24">
    <div class="container mx-auto">
        <div class="md:w-[80%] mx-auto">
            <h6 class="flex items-center fade-in-scroll-animation titilium gap-2 titillium-400 text-lg"><?php the_field('label') ?> <span
                    class="bg-blue-700 w-[25px] h-[1px]"></span></h6>
            <h3 class="titillium-400 mt-5 md:w-[80%] leading-[1.5] fade-in-scroll-animation md:text-6xl text-4xl"><?php the_field('title') ?></h3>
            <p class="mt-10"><a href="" class="text-sm titillium-400 menu-text-anim">View All Projects</a></p>
        </div>
        <div class="swiper mt-10 mySwiper relative">
            <div class="swiper-wrapper">
                <?php
                $projects = get_field('projects');
                if ($projects) {
                    foreach ($projects as $project) {
                        // Replace this with your actual image URL field
                        $image = get_the_post_thumbnail_url($project->ID, 'medium_large'); // Use the correct size as needed
                        $project_title = get_the_title($project->ID);
                        $project_link = get_permalink($project->ID); // Get the project permalink

                        ?>
                        <div class="swiper-slide h-full project-card">
                            <div class="relative overflow-hidden">
                                <img src="<?php echo esc_url($image); ?>" title="<?php echo esc_attr($project_title); ?>"
                                     class="w-full aspect-[10/12] object-cover" alt="<?php echo esc_attr($project_title); ?>">
                                <div class="absolute bottom-0 right-0">
                                    <div class="">
                                        <div class="z-50 relative project-plus-icon cursor-pointer">
                                            <div class="bg-gray-100 p-3 relative z-50">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                     stroke-width="1.5" stroke="currentColor" class="size-8">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M12 4.5v15m7.5-7.5h-15" />
                                                </svg>
                                            </div>
                                            <div
                                                class="bg-gray-100 showcase-view-projects p-4 absolute z-10 top-1/2 -translate-y-1/2 w-[200%] text-sm inline-block z-1">
                                                <p class="titillium-300 hover:text-[blue]"><a href="<?php echo esc_url($project_link); ?>">View Project</a></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <p class="mt-3 text-sm text-gray-500 titillium-400">Projects</p>
                            <a href="<?php echo esc_url($project_link); ?>">
                                <h4 class="menu-text-anim hover:text-blue-900 cursor-pointer mt-3 text-2xl titillium-400"><?php echo esc_html($project_title); ?></h4>
                            </a>
                        </div>
                        <?php
                    }
                }
                ?>
            </div>
            <div class="fade-in-scroll-animation project-button-next absolute bg-gray-100 top-1/2 p-3 -translate-y-[70%] right-5 z-[999]">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width=".5"
                     stroke="currentColor" class="size-7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                </svg>
            </div>
            <div class="fade-in-scroll-animation project-button-prev project-button-next absolute bg-gray-100 top-1/2 p-3 -translate-y-[70%] left-5 z-[999]">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width=".5"
                     stroke="currentColor" class="size-7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 15.75 3 12m0 0 3.75-3.75M3 12h18" />
                </svg>
            </div>
        </div>
    </div>
</div>
