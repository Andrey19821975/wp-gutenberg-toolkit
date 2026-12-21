/**
 * Types dependencies
 */
import { ColorGroups, SchemeColorKey, SchemeColors } from '../../types/state';

export const SCHEME_COLOR_GROUPS: ColorGroups< SchemeColorKey > = {
	root: {
		title: 'Схема',
		description: `Наследуется от логических цветов. И скорее всего не нужно менять, нам это нужно для технических целей и для наглядности.`,
		colors: [
			'background',
			'text',
			'accentAndInteractivityElement',
			'accentAndInteractivityElementHover',
			'accentAndInteractivityElementContrast',
			'accentAndInteractivityElementContrastHover',
		],
	},
	elements: {
		title: 'Элементы',
		description:
			'Цвета для конкретных элементов. В большей степени желательно придумать такие цвета по умолчанию, чтобы мы меняли только логические цвета, и от них наследовались все элементы.',
		colors: [],
		subGroups: [
			{
				title: 'Разное',
				colors: [
					'listMarker',
					'linkInText',
					'linkInTextHover',
					'accordionHeadingHover',
					'accordionHeadingActive',
					'navigationText',
					'navigationTextHover',
					'breadcrumbsText',
					'breadcrumbsLastText',
				],
			},
			{
				title: 'Кнопки',
				colors: [],
				subGroups: [
					{
						title: 'Accent 1',
						colors: [
							'buttonAccent1Background',
							'buttonAccent1Text',
							'buttonAccent1Border',
							'buttonAccent1BackgroundHover',
							'buttonAccent1TextHover',
							'buttonAccent1BorderHover',
						],
					},
					{
						title: 'Accent 2',
						colors: [
							'buttonAccent2Background',
							'buttonAccent2Text',
							'buttonAccent2Border',
							'buttonAccent2BackgroundHover',
							'buttonAccent2TextHover',
							'buttonAccent2BorderHover',
						],
					},
					{
						title: 'Accent 3',
						colors: [
							'buttonAccent3Background',
							'buttonAccent3Text',
							'buttonAccent3Border',
							'buttonAccent3BackgroundHover',
							'buttonAccent3TextHover',
							'buttonAccent3BorderHover',
						],
					},
					{
						title: 'Accent 4',
						colors: [
							'buttonAccent4Background',
							'buttonAccent4Text',
							'buttonAccent4Border',
							'buttonAccent4BackgroundHover',
							'buttonAccent4TextHover',
							'buttonAccent4BorderHover',
						],
					},
					{
						title: 'Accent 5',
						colors: [
							'buttonAccent5Background',
							'buttonAccent5Text',
							'buttonAccent5Border',
							'buttonAccent5BackgroundHover',
							'buttonAccent5TextHover',
							'buttonAccent5BorderHover',
						],
					},
					{
						title: 'Accent 6',
						colors: [
							'buttonAccent6Background',
							'buttonAccent6Text',
							'buttonAccent6Border',
							'buttonAccent6BackgroundHover',
							'buttonAccent6TextHover',
							'buttonAccent6BorderHover',
						],
					},
					{
						title: 'Outline',
						colors: [
							'buttonOutlineBackground',
							'buttonOutlineText',
							'buttonOutlineBorder',
							'buttonOutlineBackgroundHover',
							'buttonOutlineTextHover',
							'buttonOutlineBorderHover',
						],
					},
					{
						title: 'Anchor',
						colors: [
							'buttonAnchorBackground',
							'buttonAnchorText',
							'buttonAnchorBorder',
							'buttonAnchorBackgroundHover',
							'buttonAnchorTextHover',
							'buttonAnchorBorderHover',
						],
					},
					{
						title: 'Link',
						colors: [ 'buttonLinkText', 'buttonLinkTextHover' ],
					},
				],
			},
			{
				title: 'Слайдер',
				colors: [],
				subGroups: [
					{
						title: 'Точки',
						colors: [
							'sliderDotBackground',
							'sliderDotBorder',
							'sliderDotBackgroundHover',
							'sliderDotBorderHover',
							'sliderDotBackgroundActive',
							'sliderDotBorderActive',
						],
					},
					{
						title: 'Точки Внутри Слайда',
						colors: [
							'sliderDotInsideBackground',
							'sliderDotInsideBorder',
							'sliderDotInsideBackgroundHover',
							'sliderDotInsideBorderHover',
							'sliderDotInsideBackgroundActive',
							'sliderDotInsideBorderActive',
						],
					},
					{
						title: 'Кнопки обычные',
						colors: [
							'sliderButtonBackground',
							'sliderButtonText',
							'sliderButtonBorder',
							'sliderButtonBackgroundHover',
							'sliderButtonTextHover',
							'sliderButtonBorderHover',
						],
					},
					{
						title: 'Кнопки прозрачные',
						colors: [
							'sliderButtonOutlineBackground',
							'sliderButtonOutlineText',
							'sliderButtonOutlineBorder',
							'sliderButtonOutlineBackgroundHover',
							'sliderButtonOutlineTextHover',
							'sliderButtonOutlineBorderHover',
						],
					},
				],
			},
			{
				title: 'Формы',
				colors: [],
				subGroups: [
					{
						title: 'Поля Текстовые',
						colors: [
							'formFieldBackground',
							'formFieldText',
							'formFieldBorder',
						],
					},
					{
						title: 'Радио кнопка',
						colors: [
							'formRadioButtonBackground',
							'formRadioButtonText',
							'formRadioButtonBorder',
						],
					},
					{
						title: 'Чекбокс',
						colors: [
							'formCheckboxBackground',
							'formCheckboxText',
							'formCheckboxBorder',
						],
					},
					{
						title: 'Загрузка файлов (Upload)',
						colors: [
							'formUploadBackground',
							'formUploadText',
							'formUploadBorder',
							'formUploadBackgroundHover',
							'formUploadTextHover',
							'formUploadBorderHover',
						],
					},
					{
						title: 'Кнопка отправки',
						colors: [
							'formSubmitButtonBackground',
							'formSubmitButtonText',
							'formSubmitButtonBorder',
							'formSubmitButtonBackgroundHover',
							'formSubmitButtonTextHover',
							'formSubmitButtonBorderHover',
							'formSubmitButtonOutlineBackground',
							'formSubmitButtonOutlineText',
							'formSubmitButtonOutlineBorder',
							'formSubmitButtonOutlineBackgroundHover',
							'formSubmitButtonOutlineTextHover',
							'formSubmitButtonOutlineBorderHover',
						],
					},
					{
						title: 'Другое',
						colors: [ 'formErrorText' ],
					},
				],
			},
			{
				title: 'Посты',
				subGroups: [
					{
						title: 'Термины поста',
						colors: [
							'postTermLinkBackground',
							'postTermLinkText',
							'postTermLinkBorder',
							'postTermLinkBackgroundHover',
							'postTermLinkTextHover',
							'postTermLinkBorderHover',
						],
					},
					{
						title: 'Кнопка читать больше',
						colors: [
							'postReadLinkText',
							'postReadLinkTextHover',
							'postBackLinkText',
							'postBackLinkTextHover',
						],
					},
					{
						title: 'Список таксономий',
						colors: [
							'taxonomyListItemBackground',
							'taxonomyListItemText',
							'taxonomyListItemBorder',
							'taxonomyListItemBackgroundHover',
							'taxonomyListItemTextHover',
							'taxonomyListItemBorderHover',
						],
					},
					{
						title: 'Постраничность',
						colors: [
							'paginationNumberBackground',
							'paginationNumberText',
							'paginationNumberBorder',
							'paginationNumberBackgroundHover',
							'paginationNumberTextHover',
							'paginationNumberBorderHover',
							'paginationNumberBackgroundActive',
							'paginationNumberTextActive',
							'paginationNumberBorderActive',
							'paginationLinkText',
							'paginationLinkTextHover',
						],
					},
				],
				colors: [],
			},
		],
	},
	hasColor: {
		title: 'Элементы с цветом',
		description: `Наследуется от логических цветов, но некоторые цвета переопределены чтобы быть видными в текущей схеме. Ну например Accent 1 должен поменять свой цвет в схеме Accent 1`,
		colors: [
			'{paletteKey}Background',
			'{paletteKey}Text',
			'{paletteKey}Border',
			'{paletteKey}BackgroundHover',
			'{paletteKey}TextHover',
			'{paletteKey}BorderHover',
			'{paletteKey}Contrast',
			'{paletteKey}ContrastHover',
		],
	},
};

function changeSimpleScheme( sectionIndex: number ) {
	return Object.fromEntries(
		Object.entries( DEFAULT_ROOT_SCHEME ).map( ( [ key, value ] ) => {
			let color = value.color.replace(
				'--root-',
				`--section-${ sectionIndex }-`
			);

			if ( 1 === sectionIndex ) {
				color = color
					.replace(
						/--base-(background|text|border)(-hover)?/,
						`--section-1-text`
					)
					.replace(
						/--base-contrast(-hover)?/,
						`--section-1-background`
					);
			} else {
				color = color
					.replace(
						new RegExp(
							`--base-${ sectionIndex }-(background|text|border)(-hover)?`
						),
						`--section-${ sectionIndex }-text`
					)
					.replace(
						new RegExp(
							`--base-${ sectionIndex }-contrast(-hover)?`
						),
						`--section-${ sectionIndex }-background`
					);
			}

			const newValue = {
				...value,
				color,
			};

			return [ key, newValue ];
		} )
	) as SchemeColors;
}

function changeReverseScheme() {
	const sectionIndex = 5;

	return Object.fromEntries(
		Object.entries( DEFAULT_ROOT_SCHEME ).map( ( [ key, value ] ) => {
			const newValue = {
				...value,
				color: value.color
					.replace( '--root-', `--section-${ sectionIndex }-` )
					.replace(
						'--wp--custom--color--contrast-background)',
						`--wp--custom--color--section-${ sectionIndex }-text)`
					)
					.replace(
						'--wp--custom--color--contrast-text)',
						`--wp--custom--color--section-${ sectionIndex }-text)`
					)
					.replace(
						'--wp--custom--color--contrast-border)',
						`--wp--custom--color--section-${ sectionIndex }-text)`
					)
					.replace(
						'--wp--custom--color--contrast-background-hover)',
						`--wp--custom--color--section-${ sectionIndex }-text)`
					)
					.replace(
						'--wp--custom--color--contrast-text-hover)',
						`--wp--custom--color--section-${ sectionIndex }-text)`
					)
					.replace(
						'--wp--custom--color--contrast-border-hover)',
						`--wp--custom--color--section-${ sectionIndex }-text)`
					)
					.replace(
						'--wp--custom--color--contrast-contrast)',
						`--wp--custom--color--section-${ sectionIndex }-background)`
					)
					.replace(
						'--wp--custom--color--contrast-contrast-hover)',
						`--wp--custom--color--section-${ sectionIndex }-background)`
					),
			};

			return [ key, newValue ];
		} )
	) as SchemeColors;
}

function changeAccentScheme( sectionIndex: number, accentIndex: number ) {
	return Object.fromEntries(
		Object.entries( DEFAULT_ROOT_SCHEME ).map( ( [ key, value ] ) => {
			let color = value.color
				.replace( '--root-', `--section-${ sectionIndex }-` )
				.replace(
					'--wp--custom--color--contrast-background)',
					`--wp--custom--color--section-${ sectionIndex }-text)`
				)
				.replace(
					'--wp--custom--color--contrast-text)',
					`--wp--custom--color--section-${ sectionIndex }-text)`
				)
				.replace(
					'--wp--custom--color--contrast-border)',
					`--wp--custom--color--section-${ sectionIndex }-text)`
				)
				.replace(
					'--wp--custom--color--contrast-background-hover)',
					`--wp--custom--color--section-${ sectionIndex }-text)`
				)
				.replace(
					'--wp--custom--color--contrast-text-hover)',
					`--wp--custom--color--section-${ sectionIndex }-text)`
				)
				.replace(
					'--wp--custom--color--contrast-border-hover)',
					`--wp--custom--color--section-${ sectionIndex }-text)`
				)
				.replace(
					`var(--wp--custom--color--accent-${ accentIndex }-background)`,
					`var(--wp--custom--color--section-${ sectionIndex }-accent-and-interactivity-element)`
				)
				.replace(
					`var(--wp--custom--color--accent-${ accentIndex }-text)`,
					`var(--wp--custom--color--section-${ sectionIndex }-accent-and-interactivity-element)`
				)
				.replace(
					`var(--wp--custom--color--accent-${ accentIndex }-border)`,
					`var(--wp--custom--color--section-${ sectionIndex }-accent-and-interactivity-element)`
				)
				.replace(
					`var(--wp--custom--color--accent-${ accentIndex }-background-hover)`,
					`var(--wp--custom--color--section-${ sectionIndex }-accent-and-interactivity-element-hover)`
				)
				.replace(
					`var(--wp--custom--color--accent-${ accentIndex }-text-hover)`,
					`var(--wp--custom--color--section-${ sectionIndex }-accent-and-interactivity-element-hover)`
				)
				.replace(
					`var(--wp--custom--color--accent-${ accentIndex }-border-hover)`,
					`var(--wp--custom--color--section-${ sectionIndex }-accent-and-interactivity-element-hover)`
				)
				.replace(
					`var(--wp--custom--color--accent-${ accentIndex }-contrast)`,
					`var(--wp--custom--color--section-${ sectionIndex }-accent-and-interactivity-element-contrast)`
				)
				.replace(
					`var(--wp--custom--color--accent-${ accentIndex }-contrast-hover))`,
					`var(--wp--custom--color--section-${ sectionIndex }-accent-and-interactivity-element-contrast-hover)`
				)
				.replace(
					`var(--wp--custom--color--button-outline-background-hover)`,
					`var(--wp--custom--color--section-${ sectionIndex }-accent-and-interactivity-element-hover)`
				)
				.replace(
					`var(--wp--custom--color--button-outline-text-hover)`,
					`var(--wp--custom--color--section-${ sectionIndex }-accent-and-interactivity-element-contrast-hover)`
				)
				.replace(
					`var(--wp--custom--color--button-outline-border-hover)`,
					`var(--wp--custom--color--section-${ sectionIndex }-accent-and-interactivity-element-hover)`
				)
				.replace(
					`var(--wp--custom--color--button-anchor-background-hover)`,
					`var(--wp--custom--color--section-${ sectionIndex }-accent-and-interactivity-element-hover)`
				)
				.replace(
					`var(--wp--custom--color--button-anchor-text-hover)`,
					`var(--wp--custom--color--section-${ sectionIndex }-accent-and-interactivity-element-contrast-hover)`
				)
				.replace(
					`var(--wp--custom--color--button-anchor-border-hover)`,
					`var(--wp--custom--color--section-${ sectionIndex }-accent-and-interactivity-element-hover)`
				);

			if ( accentIndex % 2 === 1 ) {
				const nextIndex = accentIndex + 1;
				color = color
					.replace(
						`var(--wp--custom--color--accent-${ nextIndex }-background-hover)`,
						`var(--wp--custom--color--section-${ sectionIndex }-accent-and-interactivity-element-hover)`
					)
					.replace(
						`var(--wp--custom--color--accent-${ nextIndex }-text-hover)`,
						`var(--wp--custom--color--section-${ sectionIndex }-accent-and-interactivity-element-hover)`
					)
					.replace(
						`var(--wp--custom--color--accent-${ nextIndex }-border-hover)`,
						`var(--wp--custom--color--section-${ sectionIndex }-accent-and-interactivity-element-hover)`
					)
					.replace(
						`var(--wp--custom--color--accent-${ nextIndex }-contrast-hover)`,
						`var(--wp--custom--color--section-${ sectionIndex }-accent-and-interactivity-element-contrast-hover)`
					);
			} else if ( accentIndex > 1 ) {
				const prevIndex = accentIndex - 1;
				color = color
					.replace(
						`var(--wp--custom--color--accent-${ prevIndex }-background-hover)`,
						`var(--wp--custom--color--section-${ sectionIndex }-accent-and-interactivity-element-hover)`
					)
					.replace(
						`var(--wp--custom--color--accent-${ prevIndex }-text-hover)`,
						`var(--wp--custom--color--section-${ sectionIndex }-accent-and-interactivity-element-hover)`
					)
					.replace(
						`var(--wp--custom--color--accent-${ prevIndex }-border-hover)`,
						`var(--wp--custom--color--section-${ sectionIndex }-accent-and-interactivity-element-hover)`
					)
					.replace(
						`var(--wp--custom--color--accent-${ prevIndex }-contrast-hover)`,
						`var(--wp--custom--color--section-${ sectionIndex }-accent-and-interactivity-element-contrast-hover)`
					);
			}

			const newValue = {
				...value,
				color,
			};

			return [ key, newValue ];
		} )
	) as SchemeColors;
}

export const DEFAULT_ROOT_SCHEME: SchemeColors = {
	background: {
		name: 'Background',
		slug: 'background',
		color: 'var(--wp--custom--color--root-background)',
	},
	text: {
		name: 'Text',
		slug: 'text',
		color: 'var(--wp--custom--color--root-text)',
	},
	accentAndInteractivityElement: {
		name: 'Accent And Interactivity Element',
		slug: 'accent-and-interactivity-element',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	accentAndInteractivityElementHover: {
		name: 'Accent And Interactivity Element Hover',
		slug: 'accent-and-interactivity-element-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element-hover)',
	},
	accentAndInteractivityElementContrast: {
		name: 'Accent And Interactivity Element Contrast',
		slug: 'accentAndInteractivityElementContrast',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element-contrast)',
	},
	accentAndInteractivityElementContrastHover: {
		name: 'Accent And Interactivity Element Contrast Hover',
		slug: 'accentAndInteractivityElementContrastHover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element-contrast-hover)',
	},

	contrastBackground: {
		name: 'Contrast Background',
		slug: 'contrast-background',
		color: 'var(--wp--custom--color--contrast-background)',
	},
	contrastText: {
		name: 'Contrast Text',
		slug: 'contrast-text',
		color: 'var(--wp--custom--color--contrast-text)',
	},
	contrastBorder: {
		name: 'Contrast Border',
		slug: 'contrast-border',
		color: 'var(--wp--custom--color--contrast-border)',
	},
	contrastBackgroundHover: {
		name: 'Contrast Background Hover',
		slug: 'contrast-background-hover',
		color: 'var(--wp--custom--color--contrast-background-hover)',
	},
	contrastTextHover: {
		name: 'Contrast Text Hover',
		slug: 'contrast-text-hover',
		color: 'var(--wp--custom--color--contrast-text-hover)',
	},
	contrastBorderHover: {
		name: 'Contrast Border Hover',
		slug: 'contrast-border-hover',
		color: 'var(--wp--custom--color--contrast-border-hover)',
	},

	contrastContrast: {
		name: 'Contrast Contrast',
		slug: 'contrast-contrast',
		color: 'var(--wp--custom--color--contrast-contrast)',
	},
	contrastContrastHover: {
		name: 'Contrast Contrast Hover',
		slug: 'contrast-contrast',
		color: 'var(--wp--custom--color--contrast-contrast-hover)',
	},

	baseBackground: {
		name: 'Base 1 Background',
		slug: 'base-background',
		color: 'var(--wp--custom--color--base-background)',
	},
	baseText: {
		name: 'Base 1 Text',
		slug: 'base-text',
		color: 'var(--wp--custom--color--base-text)',
	},
	baseBorder: {
		name: 'Base 1 Border',
		slug: 'base-border',
		color: 'var(--wp--custom--color--base-border)',
	},
	baseBackgroundHover: {
		name: 'Base 1 Background Hover',
		slug: 'base-background-hover',
		color: 'var(--wp--custom--color--base-background-hover)',
	},
	baseTextHover: {
		name: 'Base 1 Text Hover',
		slug: 'base-text-hover',
		color: 'var(--wp--custom--color--base-text-hover)',
	},
	baseBorderHover: {
		name: 'Base 1 Border Hover',
		slug: 'base-border-hover',
		color: 'var(--wp--custom--color--base-border-hover)',
	},
	baseContrast: {
		name: 'Base Contrast',
		slug: 'base-contrast',
		color: 'var(--wp--custom--color--base-contrast)',
	},
	baseContrastHover: {
		name: 'Base Contrast Hover',
		slug: 'base-contrast-hover',
		color: 'var(--wp--custom--color--base-contrast-hover)',
	},

	base2Background: {
		name: 'Base 2 Background',
		slug: 'base-2-background',
		color: 'var(--wp--custom--color--base-2-background)',
	},
	base2Text: {
		name: 'Base 2 Text',
		slug: 'base-2-text',
		color: 'var(--wp--custom--color--base-2-text)',
	},
	base2Border: {
		name: 'Base 2 Border',
		slug: 'base-2-border',
		color: 'var(--wp--custom--color--base-2-border)',
	},
	base2BackgroundHover: {
		name: 'Base 2 Background Hover',
		slug: 'base-2-background-hover',
		color: 'var(--wp--custom--color--base-2-background-hover)',
	},
	base2TextHover: {
		name: 'Base 2 Text Hover',
		slug: 'base-2-text-hover',
		color: 'var(--wp--custom--color--base-2-text-hover)',
	},
	base2BorderHover: {
		name: 'Base Border Hover',
		slug: 'base-2-border-hover',
		color: 'var(--wp--custom--color--base-2-border-hover)',
	},
	base2Contrast: {
		name: 'Base 2 Contrast',
		slug: 'base-2-contrast',
		color: 'var(--wp--custom--color--base-2-contrast)',
	},
	base2ContrastHover: {
		name: 'Base 2 Contrast Hover',
		slug: 'base-2-contrast-hover',
		color: 'var(--wp--custom--color--base-2-contrast-hover)',
	},

	base3Background: {
		name: 'Base 3 Background',
		slug: 'base-3-background',
		color: 'var(--wp--custom--color--base-3-background)',
	},
	base3Text: {
		name: 'Base 3 Text',
		slug: 'base-3-text',
		color: 'var(--wp--custom--color--base-3-text)',
	},
	base3Border: {
		name: 'Base 3 Border',
		slug: 'base-3-border',
		color: 'var(--wp--custom--color--base-3-border)',
	},
	base3BackgroundHover: {
		name: 'Base 3 Background Hover',
		slug: 'base-3-background-hover',
		color: 'var(--wp--custom--color--base-3-background-hover)',
	},
	base3TextHover: {
		name: 'Base 3 Text Hover',
		slug: 'base-3-text-hover',
		color: 'var(--wp--custom--color--base-3-text-hover)',
	},
	base3BorderHover: {
		name: 'Base 3 Border Hover',
		slug: 'base-3-border-hover',
		color: 'var(--wp--custom--color--base-3-border-hover)',
	},
	base3Contrast: {
		name: 'Base 3 Contrast',
		slug: 'base-3-contrast',
		color: 'var(--wp--custom--color--base-3-contrast)',
	},
	base3ContrastHover: {
		name: 'Base 3 Contrast Hover',
		slug: 'base-3-contrast-hover',
		color: 'var(--wp--custom--color--base-3-contrast-hover)',
	},

	base4Background: {
		name: 'Base 4 Background',
		slug: 'base-4-background',
		color: 'var(--wp--custom--color--base-4-background)',
	},
	base4Text: {
		name: 'Base 4 Text',
		slug: 'base-4-text',
		color: 'var(--wp--custom--color--base-4-text)',
	},
	base4Border: {
		name: 'Base 4 Border',
		slug: 'base-4-border',
		color: 'var(--wp--custom--color--base-4-border)',
	},
	base4BackgroundHover: {
		name: 'Base 4 Background Hover',
		slug: 'base-4-background-hover',
		color: 'var(--wp--custom--color--base-4-background-hover)',
	},
	base4TextHover: {
		name: 'Base 4 Text Hover',
		slug: 'base-4-text-hover',
		color: 'var(--wp--custom--color--base-4-text-hover)',
	},
	base4BorderHover: {
		name: 'Base 4 Border Hover',
		slug: 'base-4-border-hover',
		color: 'var(--wp--custom--color--base-4-border-hover)',
	},
	base4Contrast: {
		name: 'Base 4 Contrast',
		slug: 'base-4-contrast',
		color: 'var(--wp--custom--color--base-4-contrast)',
	},
	base4ContrastHover: {
		name: 'Base 4 Contrast Hover',
		slug: 'base-4-contrast-hover',
		color: 'var(--wp--custom--color--base-4-contrast-hover)',
	},

	accent1Background: {
		name: 'Accent 1 Background',
		slug: 'accent-1-background',
		color: 'var(--wp--custom--color--accent-1-background)',
	},
	accent1Text: {
		name: 'Accent 1 Text',
		slug: 'accent-1-text',
		color: 'var(--wp--custom--color--accent-1-text)',
	},
	accent1Border: {
		name: 'Accent 1 Border',
		slug: 'accent-1-border',
		color: 'var(--wp--custom--color--accent-1-border)',
	},
	accent1BackgroundHover: {
		name: 'Accent 1 Background Hover',
		slug: 'accent-1-background-hover',
		color: 'var(--wp--custom--color--accent-1-background-hover)',
	},
	accent1TextHover: {
		name: 'Accent 1 Text Hover',
		slug: 'accent-1-text-hover',
		color: 'var(--wp--custom--color--accent-1-text-hover)',
	},
	accent1BorderHover: {
		name: 'Accent 1 Border Hover',
		slug: 'accent-1-border-hover',
		color: 'var(--wp--custom--color--accent-1-border-hover)',
	},
	accent1Contrast: {
		name: 'Accent 1 Contrast',
		slug: 'accent1BorderHover',
		color: 'var(--wp--custom--color--accent-1-contrast)',
	},
	accent1ContrastHover: {
		name: 'Accent 1 Contrast Hover',
		slug: 'accent1BorderHover',
		color: 'var(--wp--custom--color--accent-1-contrast-hover)',
	},

	accent2Background: {
		name: 'Accent 2 Background',
		slug: 'accent-2-background',
		color: 'var(--wp--custom--color--accent-2-background)',
	},
	accent2Text: {
		name: 'Accent 2 Text',
		slug: 'accent-2-text',
		color: 'var(--wp--custom--color--accent-2-text)',
	},
	accent2Border: {
		name: 'Accent 2 Border',
		slug: 'accent-2-border',
		color: 'var(--wp--custom--color--accent-2-border)',
	},
	accent2BackgroundHover: {
		name: 'Accent 2 Background Hover',
		slug: 'accent-2-background-hover',
		color: 'var(--wp--custom--color--accent-2-background-hover)',
	},
	accent2TextHover: {
		name: 'Accent 2 Text Hover',
		slug: 'accent-2-text-hover',
		color: 'var(--wp--custom--color--accent-2-text-hover)',
	},
	accent2BorderHover: {
		name: 'Accent 2 Border Hover',
		slug: 'accent-2-border-hover',
		color: 'var(--wp--custom--color--accent-2-border-hover)',
	},
	accent2Contrast: {
		name: 'Accent 2 Contrast',
		slug: 'accent1BorderHover',
		color: 'var(--wp--custom--color--accent-2-contrast)',
	},
	accent2ContrastHover: {
		name: 'Accent 2 Contrast Hover',
		slug: 'accent1BorderHover',
		color: 'var(--wp--custom--color--accent-2-contrast-hover)',
	},

	accent3Background: {
		name: 'Accent 3 Background',
		slug: 'accent-3-background',
		color: 'var(--wp--custom--color--accent-3-background)',
	},
	accent3Text: {
		name: 'Accent 3 Text',
		slug: 'accent-3-text',
		color: 'var(--wp--custom--color--accent-3-text)',
	},
	accent3Border: {
		name: 'Accent 3 Border',
		slug: 'accent-3-border',
		color: 'var(--wp--custom--color--accent-3-border)',
	},
	accent3BackgroundHover: {
		name: 'Accent 3 Background Hover',
		slug: 'accent-3-background-hover',
		color: 'var(--wp--custom--color--accent-3-background-hover)',
	},
	accent3TextHover: {
		name: 'Accent 3 Text Hover',
		slug: 'accent-3-text-hover',
		color: 'var(--wp--custom--color--accent-3-text-hover)',
	},
	accent3BorderHover: {
		name: 'Accent 3 Border Hover',
		slug: 'accent-3-border-hover',
		color: 'var(--wp--custom--color--accent-3-border-hover)',
	},
	accent3Contrast: {
		name: 'Accent 3 Contrast',
		slug: 'accent1BorderHover',
		color: 'var(--wp--custom--color--accent-3-contrast)',
	},
	accent3ContrastHover: {
		name: 'Accent 3 Contrast Hover',
		slug: 'accent1BorderHover',
		color: 'var(--wp--custom--color--accent-3-contrast-hover)',
	},

	accent4Background: {
		name: 'Accent 4 Background',
		slug: 'accent-4-background',
		color: 'var(--wp--custom--color--accent-4-background)',
	},
	accent4Text: {
		name: 'Accent 4 Text',
		slug: 'accent-4-text',
		color: 'var(--wp--custom--color--accent-4-text)',
	},
	accent4Border: {
		name: 'Accent 4 Border',
		slug: 'accent-4-border',
		color: 'var(--wp--custom--color--accent-4-border)',
	},
	accent4BackgroundHover: {
		name: 'Accent 4 Background Hover',
		slug: 'accent-4-background-hover',
		color: 'var(--wp--custom--color--accent-4-background-hover)',
	},
	accent4TextHover: {
		name: 'Accent 4 Text Hover',
		slug: 'accent-4-text-hover',
		color: 'var(--wp--custom--color--accent-4-text-hover)',
	},
	accent4BorderHover: {
		name: 'Accent 4 Border Hover',
		slug: 'accent-4-border-hover',
		color: 'var(--wp--custom--color--accent-4-border-hover)',
	},
	accent4Contrast: {
		name: 'Accent 4 Contrast',
		slug: 'accent1BorderHover',
		color: 'var(--wp--custom--color--accent-4-contrast)',
	},
	accent4ContrastHover: {
		name: 'Accent 4 Contrast Hover',
		slug: 'accent1BorderHover',
		color: 'var(--wp--custom--color--accent-4-contrast-hover)',
	},

	accent5Background: {
		name: 'Accent 5 Background',
		slug: 'accent-5-background',
		color: 'var(--wp--custom--color--accent-5-background)',
	},
	accent5Text: {
		name: 'Accent 5 Text',
		slug: 'accent-5-text',
		color: 'var(--wp--custom--color--accent-5-text)',
	},
	accent5Border: {
		name: 'Accent 5 Border',
		slug: 'accent-5-border',
		color: 'var(--wp--custom--color--accent-5-border)',
	},
	accent5BackgroundHover: {
		name: 'Accent 5 Background Hover',
		slug: 'accent-5-background-hover',
		color: 'var(--wp--custom--color--accent-5-background-hover)',
	},
	accent5TextHover: {
		name: 'Accent 5 Text Hover',
		slug: 'accent-5-text-hover',
		color: 'var(--wp--custom--color--accent-5-text-hover)',
	},
	accent5BorderHover: {
		name: 'Accent 5 Border Hover',
		slug: 'accent-5-border-hover',
		color: 'var(--wp--custom--color--accent-5-border-hover)',
	},
	accent5Contrast: {
		name: 'Accent 5 Contrast',
		slug: 'accent-5-contrast',
		color: 'var(--wp--custom--color--accent-5-contrast)',
	},
	accent5ContrastHover: {
		name: 'Accent 5 Contrast Hover',
		slug: 'accent-5-contrast-hover',
		color: 'var(--wp--custom--color--accent-5-contrast-hover)',
	},

	accent6Background: {
		name: 'Accent 6 Background',
		slug: 'accent-6-background',
		color: 'var(--wp--custom--color--accent-6-background)',
	},
	accent6Text: {
		name: 'Accent 6 Text',
		slug: 'accent-6-text',
		color: 'var(--wp--custom--color--accent-6-text)',
	},
	accent6Border: {
		name: 'Accent 6 Border',
		slug: 'accent-6-border',
		color: 'var(--wp--custom--color--accent-6-border)',
	},
	accent6BackgroundHover: {
		name: 'Accent 6 Background Hover',
		slug: 'accent-6-background-hover',
		color: 'var(--wp--custom--color--accent-6-background-hover)',
	},
	accent6TextHover: {
		name: 'Accent 6 Text Hover',
		slug: 'accent-6-text-hover',
		color: 'var(--wp--custom--color--accent-6-text-hover)',
	},
	accent6BorderHover: {
		name: 'Accent 6 Border Hover',
		slug: 'accent-6-border-hover',
		color: 'var(--wp--custom--color--accent-6-border-hover)',
	},
	accent6Contrast: {
		name: 'Accent 6 Contrast',
		slug: 'accent-6-contrast',
		color: 'var(--wp--custom--color--accent-6-contrast)',
	},
	accent6ContrastHover: {
		name: 'Accent 6 Contrast Hover',
		slug: 'accent-6-contrast-hover',
		color: 'var(--wp--custom--color--accent-6-contrast-hover)',
	},

	listMarker: {
		name: 'List Marker',
		slug: 'list-marker',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	linkInText: {
		name: 'Link In Text',
		slug: 'link-in-text',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	linkInTextHover: {
		name: 'Link In Text Hover',
		slug: 'link-in-text-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element-hover)',
	},
	accordionHeadingHover: {
		name: 'Accordion Heading Hover',
		slug: 'accordion-heading-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	accordionHeadingActive: {
		name: 'Accordion Heading Active',
		slug: 'accordion-heading-active',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	buttonAccent1Background: {
		name: 'Button Accent 1 Background',
		slug: 'button-accent-1-background',
		color: 'var(--wp--custom--color--accent-1-background)',
	},
	buttonAccent1Text: {
		name: 'Button Accent 1 Text',
		slug: 'button-accent-1-text',
		color: 'var(--wp--custom--color--accent-1-contrast)',
	},
	buttonAccent1Border: {
		name: 'Button Accent 1 Border',
		slug: 'button-accent-1-border',
		color: 'var(--wp--custom--color--accent-1-border)',
	},
	buttonAccent1BackgroundHover: {
		name: 'Button Accent 1 Background Hover',
		slug: 'button-accent-1-background-hover',
		color: 'var(--wp--custom--color--accent-1-background-hover)',
	},
	buttonAccent1TextHover: {
		name: 'Button Accent 1 Text Hover',
		slug: 'button-accent-1-text-hover',
		color: 'var(--wp--custom--color--accent-1-contrast-hover)',
	},
	buttonAccent1BorderHover: {
		name: 'Button Accent 1 Border Hover',
		slug: 'button-accent-1-border-hover',
		color: 'var(--wp--custom--color--accent-1-border-hover)',
	},
	buttonAccent2Background: {
		name: 'Button Accent 2 Background',
		slug: 'button-accent-2-background',
		color: 'var(--wp--custom--color--accent-2-background)',
	},
	buttonAccent2Text: {
		name: 'Button Accent 2 Text',
		slug: 'button-accent-2-text',
		color: 'var(--wp--custom--color--accent-2-contrast)',
	},
	buttonAccent2Border: {
		name: 'Button Accent 2 Border',
		slug: 'button-accent-2-border',
		color: 'var(--wp--custom--color--accent-2-border)',
	},
	buttonAccent2BackgroundHover: {
		name: 'Button Accent 2 Background Hover',
		slug: 'button-accent-2-background-hover',
		color: 'var(--wp--custom--color--accent-2-background-hover)',
	},
	buttonAccent2TextHover: {
		name: 'Button Accent 2 Text Hover',
		slug: 'button-accent-2-text-hover',
		color: 'var(--wp--custom--color--accent-2-contrast-hover)',
	},
	buttonAccent2BorderHover: {
		name: 'Button Accent 2 Border Hover',
		slug: 'button-accent-2-border-hover',
		color: 'var(--wp--custom--color--accent-2-border-hover)',
	},
	buttonAccent3Background: {
		name: 'Button Accent 3 Background',
		slug: 'button-accent-3-background',
		color: 'var(--wp--custom--color--accent-3-background)',
	},
	buttonAccent3Text: {
		name: 'Button Accent 3 Text',
		slug: 'button-accent-3-text',
		color: 'var(--wp--custom--color--accent-3-contrast)',
	},
	buttonAccent3Border: {
		name: 'Button Accent 3 Border',
		slug: 'button-accent-3-border',
		color: 'var(--wp--custom--color--accent-3-border)',
	},
	buttonAccent3BackgroundHover: {
		name: 'Button Accent 3 Background Hover',
		slug: 'button-accent-3-background-hover',
		color: 'var(--wp--custom--color--accent-3-background-hover)',
	},
	buttonAccent3TextHover: {
		name: 'Button Accent 3 Text Hover',
		slug: 'button-accent-3-text-hover',
		color: 'var(--wp--custom--color--accent-3-contrast-hover)',
	},
	buttonAccent3BorderHover: {
		name: 'Button Accent 3 Border Hover',
		slug: 'button-accent-3-border-hover',
		color: 'var(--wp--custom--color--accent-3-border-hover)',
	},
	buttonAccent4Background: {
		name: 'Button Accent 4 Background',
		slug: 'button-accent-4-background',
		color: 'var(--wp--custom--color--accent-4-background)',
	},
	buttonAccent4Text: {
		name: 'Button Accent 4 Text',
		slug: 'button-accent-4-text',
		color: 'var(--wp--custom--color--accent-4-contrast)',
	},
	buttonAccent4Border: {
		name: 'Button Accent 4 Border',
		slug: 'button-accent-4-border',
		color: 'var(--wp--custom--color--accent-4-border)',
	},
	buttonAccent4BackgroundHover: {
		name: 'Button Accent 4 Background Hover',
		slug: 'button-accent-4-background-hover',
		color: 'var(--wp--custom--color--accent-4-background-hover)',
	},
	buttonAccent4TextHover: {
		name: 'Button Accent 4 Text Hover',
		slug: 'button-accent-4-text-hover',
		color: 'var(--wp--custom--color--accent-4-contrast-hover)',
	},
	buttonAccent4BorderHover: {
		name: 'Button Accent 4 Border Hover',
		slug: 'button-accent-4-border-hover',
		color: 'var(--wp--custom--color--accent-4-border-hover)',
	},
	buttonAccent5Background: {
		name: 'Button Accent 5 Background',
		slug: 'button-accent-5-background',
		color: 'var(--wp--custom--color--accent-5-background)',
	},
	buttonAccent5Text: {
		name: 'Button Accent 5 Text',
		slug: 'button-accent-5-text',
		color: 'var(--wp--custom--color--accent-5-contrast)',
	},
	buttonAccent5Border: {
		name: 'Button Accent 5 Border',
		slug: 'button-accent-5-border',
		color: 'var(--wp--custom--color--accent-5-border)',
	},
	buttonAccent5BackgroundHover: {
		name: 'Button Accent 5 Background Hover',
		slug: 'button-accent-5-background-hover',
		color: 'var(--wp--custom--color--accent-5-background-hover)',
	},
	buttonAccent5TextHover: {
		name: 'Button Accent 5 Text Hover',
		slug: 'button-accent-5-text-hover',
		color: 'var(--wp--custom--color--accent-5-contrast-hover)',
	},
	buttonAccent5BorderHover: {
		name: 'Button Accent 5 Border Hover',
		slug: 'button-accent-5-border-hover',
		color: 'var(--wp--custom--color--accent-5-border-hover)',
	},
	buttonAccent6Background: {
		name: 'Button Accent 6 Background',
		slug: 'button-accent-6-background',
		color: 'var(--wp--custom--color--accent-6-background)',
	},
	buttonAccent6Text: {
		name: 'Button Accent 6 Text',
		slug: 'button-accent-6-text',
		color: 'var(--wp--custom--color--accent-6-contrast)',
	},
	buttonAccent6Border: {
		name: 'Button Accent 6 Border',
		slug: 'button-accent-6-border',
		color: 'var(--wp--custom--color--accent-6-border)',
	},
	buttonAccent6BackgroundHover: {
		name: 'Button Accent 6 Background Hover',
		slug: 'button-accent-6-background-hover',
		color: 'var(--wp--custom--color--accent-6-background-hover)',
	},
	buttonAccent6TextHover: {
		name: 'Button Accent 6 Text Hover',
		slug: 'button-accent-6-text-hover',
		color: 'var(--wp--custom--color--accent-6-contrast-hover)',
	},
	buttonAccent6BorderHover: {
		name: 'Button Accent 6 Border Hover',
		slug: 'button-accent-6-border-hover',
		color: 'var(--wp--custom--color--accent-6-border-hover)',
	},
	buttonOutlineBackground: {
		name: 'Button Outline Background',
		slug: 'button-outline-background',
		color: 'transparent',
	},
	buttonOutlineText: {
		name: 'Button Outline Text',
		slug: 'button-outline-text',
		color: 'var(--wp--custom--color--root-text)',
	},
	buttonOutlineBorder: {
		name: 'Button Outline Border',
		slug: 'button-outline-border',
		color: 'var(--wp--custom--color--root-text)',
	},
	buttonOutlineBackgroundHover: {
		name: 'Button Outline Background Hover',
		slug: 'button-outline-background-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	buttonOutlineTextHover: {
		name: 'Button Outline Text Hover',
		slug: 'button-outline-text-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element-contrast)',
	},
	buttonOutlineBorderHover: {
		name: 'Button Outline Border Hover',
		slug: 'button-outline-border-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	buttonAnchorBackground: {
		name: 'Button Anchor Background',
		slug: 'button-anchor-background',
		color: 'var(--wp--custom--color--root-background)',
	},
	buttonAnchorText: {
		name: 'Button Anchor Text',
		slug: 'button-anchor-text',
		color: 'var(--wp--custom--color--root-text)',
	},
	buttonAnchorBorder: {
		name: 'Button Anchor Border',
		slug: 'button-anchor-border',
		color: 'var(--wp--custom--color--root-text)',
	},
	buttonAnchorBackgroundHover: {
		name: 'Button Anchor Background Hover',
		slug: 'button-anchor-background-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	buttonAnchorTextHover: {
		name: 'Button Anchor Text Hover',
		slug: 'button-anchor-text-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element-contrast)',
	},
	buttonAnchorBorderHover: {
		name: 'Button Anchor Border Hover',
		slug: 'button-anchor-border-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	buttonLinkText: {
		name: 'Button Link Text',
		slug: 'button-link-text',
		color: 'var(--wp--custom--color--root-text)',
	},
	buttonLinkTextHover: {
		name: 'Button Link Text Hover',
		slug: 'button-link-text-hover',
		color: 'var(--wp--custom--color--root-text)',
	},
	sliderDotBackground: {
		name: 'Slider Dot Background',
		slug: 'slider-dot-background',
		color: 'transparent',
	},
	sliderDotBorder: {
		name: 'Slider Dot Border',
		slug: 'slider-dot-border',
		color: 'var(--wp--custom--color--root-text)',
	},
	sliderDotBackgroundHover: {
		name: 'Slider Dot Background Hover',
		slug: 'slider-dot-background-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	sliderDotBorderHover: {
		name: 'Slider Dot Border Hover',
		slug: 'slider-dot-border-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	sliderDotBackgroundActive: {
		name: 'Slider Dot Background Active',
		slug: 'slider-dot-background-active',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	sliderDotBorderActive: {
		name: 'Slider Dot Border Active',
		slug: 'slider-dot-border-active',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	sliderDotInsideBackground: {
		name: 'Slider Dot Inside Background',
		slug: 'slider-dot-inside-background',
		color: 'transparent',
	},
	sliderDotInsideBorder: {
		name: 'Slider Dot Inside Border',
		slug: 'slider-dot-inside-border',
		color: '#ffffff',
	},
	sliderDotInsideBackgroundHover: {
		name: 'Slider Dot Inside Background Hover',
		slug: 'slider-dot-inside-background-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	sliderDotInsideBorderHover: {
		name: 'Slider Dot Inside Border Hover',
		slug: 'slider-dot-inside-border-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	sliderDotInsideBackgroundActive: {
		name: 'Slider Dot Inside Background Active',
		slug: 'slider-dot-inside-background-active',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	sliderDotInsideBorderActive: {
		name: 'Slider Dot Inside Border Active',
		slug: 'slider-dot-inside-border-active',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	sliderButtonBackground: {
		name: 'Slider Button Background',
		slug: 'slider-button-background',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	sliderButtonText: {
		name: 'Slider Button Text',
		slug: 'slider-button-text',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element-contrast)',
	},
	sliderButtonBorder: {
		name: 'Slider Button Border',
		slug: 'slider-button-border',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	sliderButtonBackgroundHover: {
		name: 'Slider Button Background Hover',
		slug: 'slider-button-background-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element-hover)',
	},
	sliderButtonTextHover: {
		name: 'Slider Button Text Hover',
		slug: 'slider-button-text-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element-contrast-hover)',
	},
	sliderButtonBorderHover: {
		name: 'Slider Button Border Hover',
		slug: 'slider-button-border-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element-hover)',
	},
	sliderButtonOutlineBackground: {
		name: 'Slider Button Outline Background',
		slug: 'slider-button-outline-background',
		color: 'transparent',
	},
	sliderButtonOutlineText: {
		name: 'Slider Button Outline Text',
		slug: 'slider-button-outline-text',
		color: 'var(--wp--custom--color--root-text)',
	},
	sliderButtonOutlineBorder: {
		name: 'Slider Button Outline Border',
		slug: 'slider-button-outline-border',
		color: 'var(--wp--custom--color--root-text)',
	},
	sliderButtonOutlineBackgroundHover: {
		name: 'Slider Button Outline Background Hover',
		slug: 'slider-button-outline-background-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	sliderButtonOutlineTextHover: {
		name: 'Slider Button Outline Text Hover',
		slug: 'slider-button-outline-text-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element-contrast)',
	},
	sliderButtonOutlineBorderHover: {
		name: 'Slider Button Outline Border Hover',
		slug: 'slider-button-outline-border-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	formSubmitButtonBackground: {
		name: 'Form Submit Button Background',
		slug: 'form-submit-button-background',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	formSubmitButtonText: {
		name: 'Form Submit Button Text',
		slug: 'form-submit-button-text',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element-contrast)',
	},
	formSubmitButtonBorder: {
		name: 'Form Submit Button Border',
		slug: 'form-submit-button-border',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	formSubmitButtonBackgroundHover: {
		name: 'Form Submit Button Background Hover',
		slug: 'form-submit-button-background-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element-hover)',
	},
	formSubmitButtonTextHover: {
		name: 'Form Submit Button Text Hover',
		slug: 'form-submit-button-text-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element-contrast-hover)',
	},
	formSubmitButtonBorderHover: {
		name: 'Form Submit Button Border Hover',
		slug: 'form-submit-button-border-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element-hover)',
	},
	formSubmitButtonOutlineBackground: {
		name: 'Form Submit Button Outline Background',
		slug: 'form-submit-button-outline-background',
		color: 'transparent',
	},
	formSubmitButtonOutlineText: {
		name: 'Form Submit Button Text',
		slug: 'form-submit-button-outline-text',
		color: 'var(--wp--custom--color--contrast-text)',
	},
	formSubmitButtonOutlineBorder: {
		name: 'Form Submit Button Outline Border',
		slug: 'form-submit-button-outline-border',
		color: 'var(--wp--custom--color--contrast-text)',
	},
	formSubmitButtonOutlineBackgroundHover: {
		name: 'Form Submit Button Outline Background Hover',
		slug: 'form-submit-button-outline-background-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	formSubmitButtonOutlineTextHover: {
		name: 'Form Submit Button Outline Text Hover',
		slug: 'form-submit-button-outline-text-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element-contrast)',
	},
	formSubmitButtonOutlineBorderHover: {
		name: 'Form Submit Button Outline Border Hover',
		slug: 'form-submit-button-outline-border-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	formRadioButtonBackground: {
		name: 'Form Radio Button Background',
		slug: 'form-radio-button-background',
		color: 'transparent',
	},
	formRadioButtonText: {
		name: 'Form Radio Button Text',
		slug: 'form-radio-button-text',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	formRadioButtonBorder: {
		name: 'Form Radio Button Border',
		slug: 'form-radio-button-border',
		color: 'var(--wp--custom--color--root-text)',
	},
	formCheckboxBackground: {
		name: 'Form Checkbox Background',
		slug: 'form-checkbox-background',
		color: 'transparent',
	},
	formCheckboxText: {
		name: 'Form Checkbox Text',
		slug: 'form-checkbox-text',
		color: 'var(--wp--custom--color--root-text)',
	},
	formCheckboxBorder: {
		name: 'Form Checkbox Border',
		slug: 'form-checkbox-border',
		color: 'var(--wp--custom--color--root-text)',
	},
	formUploadBackground: {
		name: 'Form Upload Background',
		slug: 'form-upload-background',
		color: 'transparent',
	},
	formUploadText: {
		name: 'Form Upload Text',
		slug: 'form-upload-text',
		color: 'var(--wp--custom--color--contrast-text)',
	},
	formUploadBorder: {
		name: 'Form Upload Border',
		slug: 'form-upload-border',
		color: 'var(--wp--custom--color--contrast-text)',
	},
	formUploadBackgroundHover: {
		name: 'Form Upload Background Hover',
		slug: 'form-upload-background-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	formUploadTextHover: {
		name: 'Form Upload Text Hover',
		slug: 'form-upload-text-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element-contrast)',
	},
	formUploadBorderHover: {
		name: 'Form Upload Border Hover',
		slug: 'form-upload-border-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	formErrorText: {
		name: 'Form Error Text',
		slug: 'form-error-text',
		color: 'red',
	},
	formFieldBackground: {
		name: 'Form Field Background',
		slug: 'form-field-background',
		color: '#fff',
	},
	formFieldText: {
		name: 'Form Field Text',
		slug: 'form-field-text',
		color: '#000',
	},
	formFieldBorder: {
		name: 'Form Field Border',
		slug: 'form-field-border',
		color: '#ccc',
	},
	postTermLinkBackground: {
		name: 'Post Term Link Background',
		slug: 'post-term-link-background',
		color: 'transparent',
	},
	postTermLinkText: {
		name: 'Post Term Link Text',
		slug: 'post-term-link-text',
		color: 'var(--wp--custom--color--root-text)',
	},
	postTermLinkBorder: {
		name: 'Post Term Link Border',
		slug: 'post-term-link-border',
		color: 'var(--wp--custom--color--root-text)',
	},
	postTermLinkBackgroundHover: {
		name: 'Post Term Link Background Hover',
		slug: 'post-term-link-background-hover',
		color: 'var(--wp--custom--color--root-background)',
	},
	postTermLinkTextHover: {
		name: 'Post Term Link Text Hover',
		slug: 'post-term-link-text-hover',
		color: 'var(--wp--custom--color--root-text)',
	},
	postTermLinkBorderHover: {
		name: 'Post Term Link Border Hover',
		slug: 'post-term-link-border-hover',
		color: 'var(--wp--custom--color--root-text)',
	},
	postReadLinkText: {
		name: 'Post Read Link Text',
		slug: 'post-read-link-text',
		color: 'var(--wp--custom--color--root-text)',
	},
	postReadLinkTextHover: {
		name: 'Post Read Link Text Hover',
		slug: 'post-read-link-text-hover',
		color: 'var(--wp--custom--color--root-text)',
	},
	postBackLinkText: {
		name: 'Post Back Link Text',
		slug: 'post-back-link-text',
		color: 'var(--wp--custom--color--root-text)',
	},
	postBackLinkTextHover: {
		name: 'Post Back Link Text Hover',
		slug: 'post-back-link-text-hover',
		color: 'var(--wp--custom--color--root-text)',
	},
	taxonomyListItemBackground: {
		name: 'Taxonomy List Item Background',
		slug: 'taxonomy-list-item-background',
		color: 'var(--wp--custom--color--root-background)',
	},
	taxonomyListItemText: {
		name: 'Taxonomy List Item Text',
		slug: 'taxonomy-list-item-text',
		color: 'var(--wp--custom--color--root-text)',
	},
	taxonomyListItemBorder: {
		name: 'Taxonomy List Item Border',
		slug: 'taxonomy-list-item-border',
		color: 'var(--wp--custom--color--root-text)',
	},
	taxonomyListItemBackgroundHover: {
		name: 'Taxonomy List Item Background Hover',
		slug: 'taxonomy-list-item-background-hover',
		color: 'var(--wp--custom--color--root-background)',
	},
	taxonomyListItemTextHover: {
		name: 'Taxonomy List Item Text Hover',
		slug: 'taxonomy-list-item-text-hover',
		color: 'var(--wp--custom--color--root-text)',
	},
	taxonomyListItemBorderHover: {
		name: 'Taxonomy List Item Border Hover',
		slug: 'taxonomy-list-item-border-hover',
		color: 'var(--wp--custom--color--root-text)',
	},
	paginationNumberBackground: {
		name: 'Pagination Number Background',
		slug: 'pagination-number-background',
		color: 'var(--wp--custom--color--root-background)',
	},
	paginationNumberText: {
		name: 'Pagination Number Text',
		slug: 'pagination-number-text',
		color: 'var(--wp--custom--color--root-text)',
	},
	paginationNumberBorder: {
		name: 'Pagination Number Border',
		slug: 'pagination-number-border',
		color: 'var(--wp--custom--color--root-text)',
	},
	paginationNumberBackgroundHover: {
		name: 'Pagination Number Background Hover',
		slug: 'pagination-number-background-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element-hover)',
	},
	paginationNumberTextHover: {
		name: 'Pagination Number Text Hover',
		slug: 'pagination-number-text-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element-contrast-hover)',
	},
	paginationNumberBorderHover: {
		name: 'Pagination Number Border Hover',
		slug: 'pagination-number-border-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element-hover)',
	},
	paginationNumberBackgroundActive: {
		name: 'Pagination Number Background Active',
		slug: 'pagination-number-background-active',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	paginationNumberTextActive: {
		name: 'Pagination Number Text Active',
		slug: 'pagination-number-text-active',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element-contrast)',
	},
	paginationNumberBorderActive: {
		name: 'Pagination Number Border Active',
		slug: 'pagination-number-border-active',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	paginationLinkText: {
		name: 'Pagination Link Text',
		slug: 'pagination-link-text',
		color: 'var(--wp--custom--color--root-text)',
	},
	paginationLinkTextHover: {
		name: 'Pagination Link Text Hover',
		slug: 'pagination-link-text-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	navigationText: {
		name: 'Navigation Text',
		slug: 'navigation-text',
		color: 'var(--wp--custom--color--root-text)',
	},
	navigationTextHover: {
		name: 'Navigation Text Hover',
		slug: 'navigation-text-hover',
		color: 'var(--wp--custom--color--root-accent-and-interactivity-element)',
	},
	breadcrumbsText: {
		name: 'Breadcrumbs Text',
		slug: 'breadcrumbs-text',
		color: 'var(--wp--custom--color--root-text)',
	},
	breadcrumbsLastText: {
		name: 'Breadcrumbs Last Text',
		slug: 'breadcrumbs-last-text',
		color: 'var(--wp--custom--color--root-text)',
	},
};
export const DEFAULT_STYLE_1_SCHEME = changeSimpleScheme( 1 );
export const DEFAULT_STYLE_2_SCHEME = changeSimpleScheme( 2 );
export const DEFAULT_STYLE_3_SCHEME = changeSimpleScheme( 3 );
export const DEFAULT_STYLE_4_SCHEME = changeSimpleScheme( 4 );
export const DEFAULT_REVERSE_SCHEME = changeReverseScheme();
export const DEFAULT_ACCENT_1_SCHEME = changeAccentScheme( 6, 1 );
export const DEFAULT_ACCENT_2_SCHEME = changeAccentScheme( 7, 2 );
export const DEFAULT_ACCENT_3_SCHEME = changeAccentScheme( 8, 3 );
export const DEFAULT_ACCENT_4_SCHEME = changeAccentScheme( 9, 4 );
export const DEFAULT_ACCENT_5_SCHEME = changeAccentScheme( 10, 5 );
export const DEFAULT_ACCENT_6_SCHEME = changeAccentScheme( 11, 6 );
