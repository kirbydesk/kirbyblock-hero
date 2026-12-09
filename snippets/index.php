<?php

// Config
$config   = pwConfig::load('pwhero');
$settings = $config['content'];

// Custom Background
pwSnippet::customCss($block);

// Hero-specific extra attributes for <section>: background-type, height,
// optional blur (only when image/video background + non-zero blur).
$backgroundType = $block->backgroundtype()->value();
$blur = ($backgroundType === 'image') ? intval($block->blurimage()->value())
      : (($backgroundType === 'video') ? intval($block->blurvideo()->value()) : 0);
$extraAttrs  = ' data-background-type="' . $backgroundType . '"';
$extraAttrs .= ' data-height="' . $block->height()->value() . '"';
if ($blur > 0) $extraAttrs .= ' data-blur style="--blur-amount:' . $blur . 'px"';

// Section
echo pwSnippet::sectionOpen('hero', $block, $settings, $extraAttrs);

// Background Image
if ($block->backgroundtype()->value() === 'image' && $block->image()->isNotEmpty()):
	$file = $block->image()->toFiles()->first();
	if ($file):
		$focus = $file->focus()->isNotEmpty() ? $file->focus()->value() : '50% 50%';
		$srcset = $file->srcset([480, 720, 960, 1280, 1920]);
		echo '<img data-field="background-image"';
		echo ' src="'.$file->thumb(['width' => 1920, 'quality' => 90, 'format' => 'webp'])->url().'"';
		echo ' srcset="'.$srcset.'"';
		echo ' sizes="100vw"';
		echo ' alt=""';
		echo ' role="presentation"';
		echo ' loading="eager"';
		echo ' style="object-position:'.$focus.'"';
		echo '>'."\n";
	endif;
endif;

// Background Video
if ($block->backgroundtype()->value() === 'video' && $block->video()->isNotEmpty()):
	$file = $block->video()->toFiles()->first();
	if ($file):
		echo '<video data-field="background-video" autoplay muted loop playsinline';
		echo ' src="'.$file->url().'"';
		echo '></video>'."\n";
	endif;
endif;

// Overlay
$overlayType = $block->overlaytype()->value();
// (custom variant: the block's own overlay colour, else the default's)
$overlayColor = (string) $block->overlaycolor()->value();
$overlayColor = $block->theme()->value() === 'custom' && preg_match('/^[#a-z0-9(),.%\s\/-]+$/i', $overlayColor)
	? ';--pw-hero-overlay:'.$overlayColor
	: '';
if ($overlayType === 'solid') {
	$intensity = intval($block->overlayintensity()->value()) / 100;
	echo '<div data-overlay="solid" style="--overlay-intensity:'.$intensity.$overlayColor.'"></div>'."\n";
} elseif ($overlayType === 'gradient') {
	$intensity = intval($block->overlaygradientintensity()->value()) / 100;
	// its width / height: the range, else the former steps
	$size = $block->overlaywidth()->isNotEmpty()
		? intval($block->overlaywidth()->value())
		: (['small' => 25, 'medium' => 50, 'large' => 75, 'xlarge' => 100][$block->overlaysize()->value()] ?? 50);
	echo '<div data-overlay="gradient"';
	echo ' data-overlay-position="'.$block->overlayposition()->value().'"';
	echo ' style="--overlay-intensity:'.$intensity.';--overlay-size:'.$size.'%'.$overlayColor.'"';
	echo '></div>'."\n";
}

// Grid open
echo pwSnippet::gridOpen($block);

// Content wrapper with positioning
echo '<div data-field="contents"';
echo ' data-h="'.$block->positionhorizontal()->value().'"';
echo ' data-v="'.$block->positionvertical()->value().'"';
echo '>'."\n";

// Graphic above the texts (logo, seal …): at most its size wide, narrower
// on small screens; alt text its title (empty: decoration); only switched on
$graphic = $block->graphicshow()->toBool() ? $block->graphic()->toFiles()->first() : null;
if ($graphic):
	$gSize    = min(40, max(4, (float) ($block->graphicsize()->isNotEmpty() ? $block->graphicsize()->value() : 18)));
	$gSpacing = min(6, max(0, (float) ($block->graphicspacing()->isNotEmpty() ? $block->graphicspacing()->value() : 1.5)));
	$gAlign   = in_array($block->graphicalign()->value(), ['left', 'center', 'right'], true) ? $block->graphicalign()->value() : 'left';
	$gAlt     = trim((string) $graphic->content()->get('imagetitle')->value());
	// a raster image: twice its largest width (sharp on retina), as WebP;
	// an SVG as it is
	$gSrc     = $graphic->extension() === 'svg' ? $graphic->url() : $graphic->thumb(['width' => (int) round($gSize * 16 * 2), 'format' => 'webp'])->url();
	echo '<img data-field="graphic" data-align="' . $gAlign . '"';
	echo ' src="' . htmlspecialchars($gSrc, ENT_QUOTES) . '"';
	echo ' alt="' . htmlspecialchars($gAlt, ENT_QUOTES) . '"';
	if ($graphic->width() > 0 && $graphic->height() > 0) echo ' width="' . $graphic->width() . '" height="' . $graphic->height() . '"';
	echo ' style="--graphic-size:' . $gSize . 'rem;--graphic-spacing:' . $gSpacing . 'rem"';
	echo ' loading="eager">' . "\n";
endif;

// Tagline
if (!empty($settings['tagline'])):
	snippet('tagline', ['content' => $block]);
endif;

// Heading
if (!empty($settings['heading'])):
	snippet('heading', ['content' => $block]);
endif;

// Editor
if (!empty($settings['editor'])):
	snippet('editor', ['content' => $block]);
endif;

// Buttons
if (!empty($settings['buttons'])):
	snippet('buttons', ['content' => $block]);
endif;

echo '</div>'."\n"; // End contents

// Close
echo pwSnippet::gridClose();
echo pwSnippet::sectionClose();
