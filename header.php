<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Laxmi_Constructions
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Julius+Sans+One&display=swap" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Archivo:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Archivo:ital,wght@0,100..900;1,100..900&family=Titillium+Web:ital,wght@0,200;0,300;0,400;0,600;0,700;0,900;1,200;1,300;1,400;1,600;1,700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
	<link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet" />
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="fixed scroll-animation left-0 w-full z-[999999999999] bg-white shadow">
    <div class="container mx-auto">
		<div class="site-navigation">
			<div class="header-logo">
				<?php echo get_custom_logo(); ?>
			</div>
			<nav>
				<?php
				wp_nav_menu(array(
					'theme_location' => 'menu-1', // Adjust this to your registered menu location
					'menu_class'     => 'nav-menu', // Add a custom class for styling                
				));
				?>
			</nav>
			<div class="flex items-center gap-5">
				<div id="search_icon" class="search nav-right cursor-pointer">
					<svg   xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width=".7" stroke="currentColor" class="size-5"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
				</div>
				<div class="w-[1px] h-[25px] nav-right bg-gray-400 sm:block"></div>
				<div class="sm:flex gap-3 items-center nav-right">

					<svg  xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width=".7" stroke="currentColor" class="size-5">
						<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
					</svg>
					<a class="menu-text-anim uppercase archivo-800 text-[12px]" href="">Get in Touch</a>
				</div>
				<div id="ladder" class="ladder  cursor-pointer">
					<div class="bar"></div>
					<div class="bar"></div>
				</div>
			</div>
		</div>
    </div>
	<div class="bg-white shadow absolute hidden top-[100%] w-full left-0 py-10 border-t border-gray-300" id="search_block">
		<div class="relative cursor-pointer right-0 close" >
			<div class="close-btn absolute right-10 -translate-y-[25%] top-1/2 ">
				<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width=".4" stroke="currentColor" class="size-14">
					<path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
				</svg>
			</div>
		</div>
		<form action="<?php echo esc_url(home_url('/')); ?>" method="get" class="flex justify-center w-full">			
			<input type="text" name="s" placeholder="Search for projects, people or topics" class="w-1/3 py-4 px-4 text-sm outline-0 border border-gray-200 titillium-300 tracking-wid ">			
			<button type="submit" class="px-8 py-2 text-white bg-black">
				<svg   xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width=".7" stroke="currentColor" class="size-5"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
			</button>
		</form>
	</div>
</header>

	

	