<?php return [
	// a graphic above the texts (Content tab: graphic)
	'files/pwGraphic' => __DIR__ . '/../blueprints/graphic.yml',

	'blocks/pwhero' => pwBlueprint::main('pwhero', function ($cfg) {
		$defaults   = $cfg['defaults'];
		$effectsVis = $cfg['effects'];

		// Effects Tab (conditional fields for blur + overlay)
		$effectsFields = ['headlineEffects' => ['extends' => 'pagewizard/headlines/effects']];
		if (!empty($effectsVis['blur'])) {
			$effectsFields['blurImage'] = ['extends' => 'pagewizard/fields/blur', 'when' => ['backgroundType' => 'image']];
			$effectsFields['blurVideo'] = ['extends' => 'pagewizard/fields/blur', 'when' => ['backgroundType' => 'video']];
		}
		if (!empty($effectsVis['overlay'])) {
			$effectsFields['overlayType']              = ['extends' => 'pagewizard/fields/overlay-type'];
			// the strength: a range with a square in the variant's overlay colour
			$strength = ['type' => 'pwoverlay', 'block' => 'pwhero', 'swatch' => 'overlay', 'color' => 'overlayColor'];
			$effectsFields['overlayIntensity']         = ['extends' => 'pagewizard/fields/overlay-intensity',  'when' => ['overlayType' => 'solid']] + $strength;
			$effectsFields['overlayGradientIntensity'] = ['extends' => 'pagewizard/fields/overlay-intensity',  'when' => ['overlayType' => 'gradient']] + $strength;
			// the gradient's width (left/right) or height (top/bottom), 10–100 %
			$effectsFields['overlayWidth']             = ['extends' => 'pagewizard/fields/overlay-width',      'when' => ['overlayType' => 'gradient']];
			// (the former steps – small, medium … –, kept for heroes from before
			// without a width: the frontend reads them as 25, 50, 75, 100 %)
			$effectsFields['overlaySize']              = ['type' => 'hidden'];
			$effectsFields['overlayPosition']          = ['extends' => 'pagewizard/fields/overlay-position',   'when' => ['overlayType' => 'gradient']];
		}

		// custom variant: the overlay's own colour, next to the text and
		// background colour (a new block starts with the background colour's
		// default)
		$overlayColor = empty($effectsVis['overlay']) ? [] : [
			'overlayColor' => [
				'extends' => 'pagewizard/fields/background-color',
				'label'   => 'kirbyblock-hero.overlay-color',
				'help'    => 'kirbyblock-hero.overlay-color.help',
				'when'    => ['theme' => 'custom'],
			],
			// (the row's rest empty: the background type starts its own row)
			'overlayColorGap' => ['type' => 'gap', 'width' => '2/3', 'when' => ['theme' => 'custom']],
		];

		return [
			'name'          => 'kirbyblock-hero.name',
			'icon'          => 'star',
			// a graphic above the texts (logo, seal …), its size, alignment and
			// space below – switched on, the fields appear (off: kept, not shown)
			'contentFields' => [
				'graphicShow' => [
					'label'     => 'kirbyblock-hero.graphic-show',
					'type'      => 'toggle',
					'default'   => false,
					'help'      => 'kirbyblock-hero.graphic-show.help',
					'translate' => false,
				],
				'graphic' => [
					'when'      => ['graphicShow' => true],
					'label'     => 'kirbyblock-hero.graphic',
					'type'      => 'files',
					'multiple'  => false,
					'layout'    => 'list',
					'uploads'   => 'pwGraphic',
					'query'     => 'page.images.template("pwGraphic")',
					'empty'     => 'kirbyblock-hero.graphic.empty',
					'help'      => 'kirbyblock-hero.graphic.help',
					'translate' => false,
				],
				'graphicSize' => [
					'when'      => ['graphicShow' => true],
					'label'     => 'kirbyblock-hero.graphic-size',
					'type'      => 'range',
					'min'       => 4,
					'max'       => 40,
					'step'      => 0.5,
					'default'   => 18,
					'after'     => 'rem',
					'width'     => '1/3',
					'help'      => 'kirbyblock-hero.graphic-size.help',
					'translate' => false,
				],
				'graphicAlign' => [
					'when'      => ['graphicShow' => true],
					'label'     => 'kirbyblock-hero.graphic-align',
					'type'      => 'pwchoice',
					'default'   => 'left',
					'required'  => true,
					'reset'     => false,
					'width'     => '1/3',
					'translate' => false,
					'options'   => [
						['value' => 'left',   'text' => ['*' => 'pw.option.left'],   'icon' => 'text-left'],
						['value' => 'center', 'text' => ['*' => 'pw.option.center'], 'icon' => 'text-center'],
						['value' => 'right',  'text' => ['*' => 'pw.option.right'],  'icon' => 'text-right'],
					],
				],
				'graphicSpacing' => [
					'when'      => ['graphicShow' => true],
					'label'     => 'kirbyblock-hero.graphic-spacing',
					'type'      => 'range',
					'min'       => 0,
					'max'       => 6,
					'step'      => 0.1,
					'default'   => 1.5,
					'after'     => 'rem',
					'width'     => '1/3',
					'translate' => false,
				],
			] + pwBlueprint::stdContent($cfg, ['tagline', 'heading', 'editor', 'buttons']),
			'layoutExtras'  => [
				'headlineContentposition' => ['extends' => 'pagewizard/headlines/contentposition'],
				'positionHorizontal' => [
					'extends' => 'pagewizard/fields/position-horizontal',
					'default' => $defaults['position-horizontal']
				],
				'positionVertical' => [
					'extends' => 'pagewizard/fields/position-vertical',
					'default' => $defaults['position-vertical']
				],
			],
			'styleExtras' => $overlayColor + [
				'backgroundType' => [
					'extends' => 'pagewizard/fields/background-type',
					'default' => $defaults['background-type']
				],
				'height' => [
					'extends' => 'pagewizard/fields/height',
					'default' => $defaults['height']
				],
				'image' => [
					'extends' => 'pagewizard/fields/image',
					'uploads' => 'pwBackgroundimage',
					'query'   => 'page.images.template("pwBackgroundimage")',
					'when'    => ['backgroundType' => 'image']
				],
				'video' => [
					'extends' => 'pagewizard/fields/video',
					'width'   => '1/1',
					'uploads' => 'pwVideo',
					'query'   => 'page.videos.template("pwVideo")',
					'when'    => ['backgroundType' => 'video']
				],
			],
			'extraTabs' => [
				'effects' => [
					'label'  => 'pw.tab.effects',
					'fields' => $effectsFields,
				],
			],
		];
	}),
];
