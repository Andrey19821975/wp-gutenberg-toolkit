/**
 * Types dependencies
 */
import { ColorGroups, ColorKey, ColorsState } from '../../types/state';

export const COLOR_GROUPS: ColorGroups< ColorKey > = {
	root: {
		title: 'Схема по умолчанию',
		description: `Эти цвета применяются, если не применена цветовая схема, они применяются к телу страницы.
			То есть у нас есть цвет фона, и текста, думаю это понятно. И есть разные элементы которые выделяются, для них будет использован цвет Accent And Interactivity Element.
			Он может быть использован как фон кнопки, или цвет заголовка аккордеона, или выбранная радио кнопка, или цвет маркера у списка...
			И так далее, то есть все яркие элементы будто по умолчанию раскрашены в этот цвет. Потом можно переопределить конкретные элементы.
			Но в любом случае нам нужен цвет по умолчанию для этого.
			Также на таких элементах может быть текст, или иконка, и они должны контрастировать с этим выделением, для этого есть Accent And Interactivity Element Contrast.
			Например текст на кнопках.
			Потом на эти элементы, не на все но на некоторые можно наводить, и нам нужно как-то это отобразить, для этого у нас есть Accent And Interactivity Element Hover
			И соответственно раз меняется основной цвет, то нам нужно поменять и Accent And Interactivity Element Contrast Hover на контрастный к новому цвету.`,
		colors: [
			'rootBackground',
			'rootText',
			'rootAccentAndInteractivityElement',
			'rootAccentAndInteractivityElementHover',
			'rootAccentAndInteractivityElementContrast',
			'rootAccentAndInteractivityElementContrastHover',
		],
	},
	styles: {
		title: 'Цветовые Схемы',
		description:
			'Каждая цветовая схема переопределяет "Схему по умолчанию", ну или другую схему в которую будет вложена.',
		colors: [
			'{schemeKey}Background',
			'{schemeKey}Text',
			'{schemeKey}AccentAndInteractivityElement',
			'{schemeKey}AccentAndInteractivityElementHover',
			'{schemeKey}AccentAndInteractivityElementContrast',
			'{schemeKey}AccentAndInteractivityElementContrastHover',
		],
	},
	hasColor: {
		title: 'Элементы с цветом',
		description: `Цвета которые можно выбрать в редакторе. В том числе 6 кнопок Accent. Но эти же света используются для текста, фона, рамок.
			Кроме использования цветовых схем, нам нужно что-то иногда выделять, например текст в заголовке.
			Мы можем менять фон, текст и рамки и что важно кнопки.
			Как правило вам не нужно менять эти цвета. Но если нужно как-то особенно настроить кнопки, то это можно сделать тут. У нас есть 6 цветов кнопок.
			Accent Background - фон кнопки, Accent Contrast - текст кнопки, Accent Border - рамка кнопки, и соответственно Accent Background Hover, Accent Border Hover, Accent 1 Contrast Hover для наведения.
			И у нас остаётся Accent Text и Accent Text Hover, эти настройки не используются в кнопках, но они будут использованы при выделении текста.`,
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

export const DEFAULT_COLORS: ColorsState = {
	rootBackground: {
		name: 'Root Background',
		slug: 'rootBackground',
		color: 'var(--wp--preset--color--base)',
	},
	rootText: {
		name: 'Root Text',
		slug: 'rootText',
		color: 'var(--wp--preset--color--contrast)',
	},
	rootAccentAndInteractivityElement: {
		name: 'Root Accent And Interactivity Element',
		slug: 'rootAccentAndInteractivityElement',
		color: 'var(--wp--preset--color--accent-1)',
	},
	rootAccentAndInteractivityElementHover: {
		name: 'Root Accent And Interactivity Element Hover',
		slug: 'rootAccentAndInteractivityElementHover',
		color: 'var(--wp--preset--color--accent-2)',
	},
	rootAccentAndInteractivityElementContrast: {
		name: 'Root Accent And Interactivity Element Contrast',
		slug: 'rootAccentAndInteractivityElementContrast',
		color: 'var(--wp--preset--color--base)',
	},
	rootAccentAndInteractivityElementContrastHover: {
		name: 'Root Accent And Interactivity Element Contrast Hover',
		slug: 'rootAccentAndInteractivityElementContrastHover',
		color: 'var(--wp--preset--color--base)',
	},

	section1Background: {
		name: 'Style 1 Background',
		slug: 'section1Background',
		color: 'var(--wp--preset--color--base)',
	},
	section1Text: {
		name: 'Style 1 Text',
		slug: 'section1Text',
		color: 'var(--wp--preset--color--contrast)',
	},
	section1AccentAndInteractivityElement: {
		name: 'Style 1 Accent And Interactivity Element',
		slug: 'section1AccentAndInteractivityElement',
		color: 'var(--wp--preset--color--accent-1)',
	},
	section1AccentAndInteractivityElementHover: {
		name: 'Style 1 Accent And Interactivity Element Hover',
		slug: 'section1AccentAndInteractivityElementHover',
		color: 'var(--wp--preset--color--accent-2)',
	},
	section1AccentAndInteractivityElementContrast: {
		name: 'Style 1 Accent And Interactivity Element Contrast',
		slug: 'section1accentAndInteractivityElementContrast',
		color: 'var(--wp--preset--color--base)',
	},
	section1AccentAndInteractivityElementContrastHover: {
		name: 'Style 1 Accent And Interactivity Element Contrast Hover',
		slug: 'section1accentAndInteractivityElementContrastHover',
		color: 'var(--wp--preset--color--base)',
	},

	section2Background: {
		name: 'Style 2 Background',
		slug: 'section2Background',
		color: 'var(--wp--preset--color--base-2)',
	},
	section2Text: {
		name: 'Style 2 Text',
		slug: 'section2Text',
		color: 'var(--wp--preset--color--contrast)',
	},
	section2AccentAndInteractivityElement: {
		name: 'Style 2 Accent And Interactivity Element',
		slug: 'section2AccentAndInteractivityElement',
		color: 'var(--wp--preset--color--accent-1)',
	},
	section2AccentAndInteractivityElementHover: {
		name: 'Style 2 Accent And Interactivity Element Hover',
		slug: 'section2AccentAndInteractivityElementHover',
		color: 'var(--wp--preset--color--accent-2)',
	},
	section2AccentAndInteractivityElementContrast: {
		name: 'Style 2 Accent And Interactivity Element Contrast',
		slug: 'section2accentAndInteractivityElementContrast',
		color: 'var(--wp--preset--color--base)',
	},
	section2AccentAndInteractivityElementContrastHover: {
		name: 'Style 2 Accent And Interactivity Element Contrast Hover',
		slug: 'section2accentAndInteractivityElementContrastHover',
		color: 'var(--wp--preset--color--base)',
	},

	section3Background: {
		name: 'Style 3 Background',
		slug: 'section3Background',
		color: 'var(--wp--preset--color--base-3)',
	},
	section3Text: {
		name: 'Style 3 Text',
		slug: 'section3Text',
		color: 'var(--wp--preset--color--contrast)',
	},
	section3AccentAndInteractivityElement: {
		name: 'Style 3 Accent And Interactivity Element',
		slug: 'section3AccentAndInteractivityElement',
		color: 'var(--wp--preset--color--accent-1)',
	},
	section3AccentAndInteractivityElementHover: {
		name: 'Style 3 Accent And Interactivity Element Hover',
		slug: 'section3AccentAndInteractivityElementHover',
		color: 'var(--wp--preset--color--accent-2)',
	},
	section3AccentAndInteractivityElementContrast: {
		name: 'Style 3 Accent And Interactivity Element Contrast',
		slug: 'section3accentAndInteractivityElementContrast',
		color: 'var(--wp--preset--color--base)',
	},
	section3AccentAndInteractivityElementContrastHover: {
		name: 'Style 3 Accent And Interactivity Element Contrast Hover',
		slug: 'section3accentAndInteractivityElementContrastHover',
		color: 'var(--wp--preset--color--base)',
	},

	section4Background: {
		name: 'Style 4 Background',
		slug: 'section4Background',
		color: 'var(--wp--preset--color--base-4)',
	},
	section4Text: {
		name: 'Style 4 Text',
		slug: 'section4Text',
		color: 'var(--wp--preset--color--contrast)',
	},
	section4AccentAndInteractivityElement: {
		name: 'Style 4 Accent And Interactivity Element',
		slug: 'section4AccentAndInteractivityElement',
		color: 'var(--wp--preset--color--accent-1)',
	},
	section4AccentAndInteractivityElementHover: {
		name: 'Style 4 Accent And Interactivity Element Hover',
		slug: 'section4AccentAndInteractivityElementHover',
		color: 'var(--wp--preset--color--accent-2)',
	},
	section4AccentAndInteractivityElementContrast: {
		name: 'Style 4 Accent And Interactivity Element Contrast',
		slug: 'section4accentAndInteractivityElementContrast',
		color: 'var(--wp--preset--color--base)',
	},
	section4AccentAndInteractivityElementContrastHover: {
		name: 'Style 4 Accent And Interactivity Element Contrast Hover',
		slug: 'section4accentAndInteractivityElementContrastHover',
		color: 'var(--wp--preset--color--base)',
	},

	section5Background: {
		name: 'Style Revers Background',
		slug: 'section5Background',
		color: 'var(--wp--preset--color--contrast)',
	},
	section5Text: {
		name: 'Style Revers Text',
		slug: 'section5Text',
		color: 'var(--wp--preset--color--base)',
	},
	section5AccentAndInteractivityElement: {
		name: 'Style Revers Accent And Interactivity Element',
		slug: 'section5AccentAndInteractivityElement',
		color: 'var(--wp--preset--color--accent-1)',
	},
	section5AccentAndInteractivityElementHover: {
		name: 'Style Revers Accent And Interactivity Element Hover',
		slug: 'section5AccentAndInteractivityElementHover',
		color: 'var(--wp--preset--color--accent-2)',
	},
	section5AccentAndInteractivityElementContrast: {
		name: 'Style Revers Accent And Interactivity Element Contrast',
		slug: 'section5accentAndInteractivityElementContrast',
		color: 'var(--wp--preset--color--base)',
	},
	section5AccentAndInteractivityElementContrastHover: {
		name: 'Style Revers Accent And Interactivity Element Contrast Hover',
		slug: 'section5accentAndInteractivityElementContrastHover',
		color: 'var(--wp--preset--color--base)',
	},

	section6Background: {
		name: 'Style Accent 1 Background',
		slug: 'section6Background',
		color: 'var(--wp--preset--color--accent-1)',
	},
	section6Text: {
		name: 'Style Accent 1 Text',
		slug: 'section6Text',
		color: 'var(--wp--preset--color--base)',
	},
	section6AccentAndInteractivityElement: {
		name: 'Style Accent 1 Accent And Interactivity Element',
		slug: 'section6AccentAndInteractivityElement',
		color: 'var(--wp--preset--color--base)',
	},
	section6AccentAndInteractivityElementHover: {
		name: 'Style Accent 1 Accent And Interactivity Element Hover',
		slug: 'section6AccentAndInteractivityElementHover',
		color: 'var(--wp--preset--color--contrast)',
	},
	section6AccentAndInteractivityElementContrast: {
		name: 'Style Accent 1 Accent And Interactivity Element Contrast',
		slug: 'section6accentAndInteractivityElementContrast',
		color: 'var(--wp--preset--color--contrast)',
	},
	section6AccentAndInteractivityElementContrastHover: {
		name: 'Style Accent 1 Accent And Interactivity Element Contrast Hover',
		slug: 'section6accentAndInteractivityElementContrastHover',
		color: 'var(--wp--preset--color--base)',
	},

	section7Background: {
		name: 'Style Accent 2 Background',
		slug: 'section7Background',
		color: 'var(--wp--preset--color--accent-2)',
	},
	section7Text: {
		name: 'Style Accent 2 Text',
		slug: 'section7Text',
		color: 'var(--wp--preset--color--base)',
	},
	section7AccentAndInteractivityElement: {
		name: 'Style Accent 2 Accent And Interactivity Element',
		slug: 'section7AccentAndInteractivityElement',
		color: 'var(--wp--preset--color--base)',
	},
	section7AccentAndInteractivityElementHover: {
		name: 'Style Accent 2 Accent And Interactivity Element Hover',
		slug: 'section7AccentAndInteractivityElementHover',
		color: 'var(--wp--preset--color--contrast)',
	},
	section7AccentAndInteractivityElementContrast: {
		name: 'Style Accent 2 Accent And Interactivity Element Contrast',
		slug: 'section7accentAndInteractivityElementContrast',
		color: 'var(--wp--preset--color--contrast)',
	},
	section7AccentAndInteractivityElementContrastHover: {
		name: 'Style Accent 2 Accent And Interactivity Element Contrast Hover',
		slug: 'section7accentAndInteractivityElementContrastHover',
		color: 'var(--wp--preset--color--base)',
	},

	section8Background: {
		name: 'Style Accent 3 Background',
		slug: 'section8Background',
		color: 'var(--wp--preset--color--accent-3)',
	},
	section8Text: {
		name: 'Style Accent 3 Text',
		slug: 'section8Text',
		color: 'var(--wp--preset--color--base)',
	},
	section8AccentAndInteractivityElement: {
		name: 'Style Accent 3 Accent And Interactivity Element',
		slug: 'section8AccentAndInteractivityElement',
		color: 'var(--wp--preset--color--base)',
	},
	section8AccentAndInteractivityElementHover: {
		name: 'Style Accent 3 Accent And Interactivity Element Hover',
		slug: 'section8AccentAndInteractivityElementHover',
		color: 'var(--wp--preset--color--contrast)',
	},
	section8AccentAndInteractivityElementContrast: {
		name: 'Style Accent 3 Accent And Interactivity Element Contrast',
		slug: 'section8accentAndInteractivityElementContrast',
		color: 'var(--wp--preset--color--contrast)',
	},
	section8AccentAndInteractivityElementContrastHover: {
		name: 'Style Accent 3 Accent And Interactivity Element Contrast Hover',
		slug: 'section8accentAndInteractivityElementContrastHover',
		color: 'var(--wp--preset--color--base)',
	},

	section9Background: {
		name: 'Style Accent 4 Background',
		slug: 'section9Background',
		color: 'var(--wp--preset--color--accent-4)',
	},
	section9Text: {
		name: 'Style Accent 4 Text',
		slug: 'section9Text',
		color: 'var(--wp--preset--color--base)',
	},
	section9AccentAndInteractivityElement: {
		name: 'Style Accent 4 Accent And Interactivity Element',
		slug: 'section9AccentAndInteractivityElement',
		color: 'var(--wp--preset--color--base)',
	},
	section9AccentAndInteractivityElementHover: {
		name: 'Style Accent 4 Accent And Interactivity Element Hover',
		slug: 'section9AccentAndInteractivityElementHover',
		color: 'var(--wp--preset--color--contrast)',
	},
	section9AccentAndInteractivityElementContrast: {
		name: 'Style Accent 4 Accent And Interactivity Element Contrast',
		slug: 'section9accentAndInteractivityElementContrast',
		color: 'var(--wp--preset--color--contrast)',
	},
	section9AccentAndInteractivityElementContrastHover: {
		name: 'Style Accent 4 Accent And Interactivity Element Contrast Hover',
		slug: 'section9accentAndInteractivityElementContrastHover',
		color: 'var(--wp--preset--color--base)',
	},

	section10Background: {
		name: 'Style Accent 5 Background',
		slug: 'section10Background',
		color: 'var(--wp--preset--color--accent-5)',
	},
	section10Text: {
		name: 'Style Accent 5 Text',
		slug: 'section10Text',
		color: 'var(--wp--preset--color--base)',
	},
	section10AccentAndInteractivityElement: {
		name: 'Style Accent 5 Accent And Interactivity Element',
		slug: 'section10AccentAndInteractivityElement',
		color: 'var(--wp--preset--color--base)',
	},
	section10AccentAndInteractivityElementHover: {
		name: 'Style Accent 5 Accent And Interactivity Element Hover',
		slug: 'section10AccentAndInteractivityElementHover',
		color: 'var(--wp--preset--color--contrast)',
	},
	section10AccentAndInteractivityElementContrast: {
		name: 'Style Accent 5 Accent And Interactivity Element Contrast',
		slug: 'section10accentAndInteractivityElementContrast',
		color: 'var(--wp--preset--color--contrast)',
	},
	section10AccentAndInteractivityElementContrastHover: {
		name: 'Style Accent 5 Accent And Interactivity Element Contrast Hover',
		slug: 'section10accentAndInteractivityElementContrastHover',
		color: 'var(--wp--preset--color--base)',
	},

	section11Background: {
		name: 'Style Accent 6 Background',
		slug: 'section11Background',
		color: 'var(--wp--preset--color--accent-6)',
	},
	section11Text: {
		name: 'Style Accent 6 Text',
		slug: 'section11Text',
		color: 'var(--wp--preset--color--base)',
	},
	section11AccentAndInteractivityElement: {
		name: 'Style Accent 6 Accent And Interactivity Element',
		slug: 'section11AccentAndInteractivityElement',
		color: 'var(--wp--preset--color--base)',
	},
	section11AccentAndInteractivityElementHover: {
		name: 'Style Accent 6 Accent And Interactivity Element Hover',
		slug: 'section11AccentAndInteractivityElementHover',
		color: 'var(--wp--preset--color--contrast)',
	},
	section11AccentAndInteractivityElementContrast: {
		name: 'Style Accent 6 Accent And Interactivity Element Contrast',
		slug: 'section11accentAndInteractivityElementContrast',
		color: 'var(--wp--preset--color--contrast)',
	},
	section11AccentAndInteractivityElementContrastHover: {
		name: 'Style Accent 6 Accent And Interactivity Element Contrast Hover',
		slug: 'section11accentAndInteractivityElementContrastHover',
		color: 'var(--wp--preset--color--base)',
	},

	contrastBackground: {
		name: 'Contrast Background',
		slug: 'contrastBackground',
		color: 'var(--wp--preset--color--contrast)',
	},
	contrastText: {
		name: 'Contrast Text',
		slug: 'contrastText',
		color: 'var(--wp--preset--color--contrast)',
	},
	contrastBorder: {
		name: 'Contrast Border',
		slug: 'contrastBorder',
		color: 'var(--wp--preset--color--contrast)',
	},
	contrastBackgroundHover: {
		name: 'Contrast Background Hover',
		slug: 'contrastBackgroundHover',
		color: 'var(--wp--preset--color--contrast)',
	},
	contrastTextHover: {
		name: 'Contrast Text Hover',
		slug: 'contrastTextHover',
		color: 'var(--wp--preset--color--contrast)',
	},
	contrastBorderHover: {
		name: 'Contrast Border Hover',
		slug: 'contrastBorderHover',
		color: 'var(--wp--preset--color--contrast)',
	},
	contrastContrast: {
		name: 'Contrast Contrast',
		slug: 'contrastContrast',
		color: 'var(--wp--preset--color--base)',
	},
	contrastContrastHover: {
		name: 'Contrast Contrast Hover',
		slug: 'contrastContrastHover',
		color: 'var(--wp--preset--color--base)',
	},

	baseBackground: {
		name: 'Base Background',
		slug: 'baseBackground',
		color: 'var(--wp--preset--color--base)',
	},
	baseText: {
		name: 'Base Text',
		slug: 'baseText',
		color: 'var(--wp--preset--color--base)',
	},
	baseBorder: {
		name: 'Base Border',
		slug: 'baseBorder',
		color: 'var(--wp--preset--color--base)',
	},
	baseBackgroundHover: {
		name: 'Base Background Hover',
		slug: 'baseBackgroundHover',
		color: 'var(--wp--preset--color--base)',
	},
	baseTextHover: {
		name: 'Base Text Hover',
		slug: 'baseTextHover',
		color: 'var(--wp--preset--color--base)',
	},
	baseBorderHover: {
		name: 'Base Border Hover',
		slug: 'baseBorderHover',
		color: 'var(--wp--preset--color--base)',
	},
	baseContrast: {
		name: 'Base Contrast',
		slug: 'baseContrast',
		color: 'var(--wp--preset--color--contrast)',
	},
	baseContrastHover: {
		name: 'Base Contrast Hover',
		slug: 'baseContrastHover',
		color: 'var(--wp--preset--color--contrast)',
	},

	base2Background: {
		name: 'Base 2 Background',
		slug: 'base2Background',
		color: 'var(--wp--preset--color--base-2)',
	},
	base2Text: {
		name: 'Base 2 Text',
		slug: 'base2Text',
		color: 'var(--wp--preset--color--base-2)',
	},
	base2Border: {
		name: 'Base 2 Border',
		slug: 'base2Border',
		color: 'var(--wp--preset--color--base-2)',
	},
	base2BackgroundHover: {
		name: 'Base 2 Background Hover',
		slug: 'base2BackgroundHover',
		color: 'var(--wp--preset--color--base-2)',
	},
	base2TextHover: {
		name: 'Base 2 Text Hover',
		slug: 'base2TextHover',
		color: 'var(--wp--preset--color--base-2)',
	},
	base2BorderHover: {
		name: 'Base 2 Border Hover',
		slug: 'base2BorderHover',
		color: 'var(--wp--preset--color--base-2)',
	},
	base2Contrast: {
		name: 'Base 2 Contrast',
		slug: 'base2Contrast',
		color: 'var(--wp--preset--color--contrast)',
	},
	base2ContrastHover: {
		name: 'Base 2 Contrast Hover',
		slug: 'base2ContrastHover',
		color: 'var(--wp--preset--color--contrast)',
	},

	base3Background: {
		name: 'Base 3 Background',
		slug: 'base3Background',
		color: 'var(--wp--preset--color--base-3)',
	},
	base3Text: {
		name: 'Base 3 Text',
		slug: 'base3Text',
		color: 'var(--wp--preset--color--base-3)',
	},
	base3Border: {
		name: 'Base 3 Border',
		slug: 'base3Border',
		color: 'var(--wp--preset--color--base-3)',
	},
	base3BackgroundHover: {
		name: 'Base 3 Background Hover',
		slug: 'base3BackgroundHover',
		color: 'var(--wp--preset--color--base-3)',
	},
	base3TextHover: {
		name: 'Base 3 Text Hover',
		slug: 'base3TextHover',
		color: 'var(--wp--preset--color--base-3)',
	},
	base3BorderHover: {
		name: 'Base 3 Border Hover',
		slug: 'base3BorderHover',
		color: 'var(--wp--preset--color--base-3)',
	},
	base3Contrast: {
		name: 'Base 3 Contrast',
		slug: 'base3Contrast',
		color: 'var(--wp--preset--color--contrast)',
	},
	base3ContrastHover: {
		name: 'Base 3 Contrast Hover',
		slug: 'base3ContrastHover',
		color: 'var(--wp--preset--color--contrast)',
	},

	base4Background: {
		name: 'Base 4 Background',
		slug: 'base4Background',
		color: 'var(--wp--preset--color--base-4)',
	},
	base4Text: {
		name: 'Base 4 Text',
		slug: 'base4Text',
		color: 'var(--wp--preset--color--base-4)',
	},
	base4Border: {
		name: 'Base 4 Border',
		slug: 'base4Border',
		color: 'var(--wp--preset--color--base-4)',
	},
	base4BackgroundHover: {
		name: 'Base 4 Background Hover',
		slug: 'base4BackgroundHover',
		color: 'var(--wp--preset--color--base-4)',
	},
	base4TextHover: {
		name: 'Base 4 Text Hover',
		slug: 'base4TextHover',
		color: 'var(--wp--preset--color--base-4)',
	},
	base4BorderHover: {
		name: 'Base 4 Border Hover',
		slug: 'base4BorderHover',
		color: 'var(--wp--preset--color--base-4)',
	},
	base4Contrast: {
		name: 'Base 4 Contrast',
		slug: 'base4Contrast',
		color: 'var(--wp--preset--color--contrast)',
	},
	base4ContrastHover: {
		name: 'Base 4 Contrast Hover',
		slug: 'base4ContrastHover',
		color: 'var(--wp--preset--color--contrast)',
	},

	accent1Background: {
		name: 'Accent 1 Background',
		slug: 'accent1Background',
		color: 'var(--wp--preset--color--accent-1)',
	},
	accent1Text: {
		name: 'Accent 1 Text',
		slug: 'accent1Text',
		color: 'var(--wp--preset--color--accent-1)',
	},
	accent1Border: {
		name: 'Accent 1 Border',
		slug: 'accent1Border',
		color: 'var(--wp--preset--color--accent-1)',
	},
	accent1BackgroundHover: {
		name: 'Accent 1 Background Hover',
		slug: 'accent1BackgroundHover',
		color: 'var(--wp--preset--color--accent-2)',
	},
	accent1TextHover: {
		name: 'Accent 1 Text Hover',
		slug: 'accent1TextHover',
		color: 'var(--wp--preset--color--accent-2)',
	},
	accent1BorderHover: {
		name: 'Accent 1 Border Hover',
		slug: 'accent1BorderHover',
		color: 'var(--wp--preset--color--accent-2)',
	},
	accent1Contrast: {
		name: 'Accent 1 Contrast',
		slug: 'accent1Contrast',
		color: 'var(--wp--preset--color--base)',
	},
	accent1ContrastHover: {
		name: 'Accent 1 Contrast Hover',
		slug: 'accent1ContrastHover',
		color: 'var(--wp--preset--color--base)',
	},

	accent2Background: {
		name: 'Accent 2 Background',
		slug: 'accent2Background',
		color: 'var(--wp--preset--color--accent-2)',
	},
	accent2Text: {
		name: 'Accent 2 Text',
		slug: 'accent2Text',
		color: 'var(--wp--preset--color--accent-2)',
	},
	accent2Border: {
		name: 'Accent 2 Border',
		slug: 'accent2Border',
		color: 'var(--wp--preset--color--accent-2)',
	},
	accent2BackgroundHover: {
		name: 'Accent 2 Background Hover',
		slug: 'accent2BackgroundHover',
		color: 'var(--wp--preset--color--accent-1)',
	},
	accent2TextHover: {
		name: 'Accent 2 Text Hover',
		slug: 'accent2TextHover',
		color: 'var(--wp--preset--color--accent-1)',
	},
	accent2BorderHover: {
		name: 'Accent 2 Border Hover',
		slug: 'accent2BorderHover',
		color: 'var(--wp--preset--color--accent-1)',
	},
	accent2Contrast: {
		name: 'Accent 2 Contrast',
		slug: 'accent2Contrast',
		color: 'var(--wp--preset--color--base)',
	},
	accent2ContrastHover: {
		name: 'Accent 2 Contrast Hover',
		slug: 'accent2ContrastHover',
		color: 'var(--wp--preset--color--base)',
	},

	accent3Background: {
		name: 'Accent 3 Background',
		slug: 'accent3Background',
		color: 'var(--wp--preset--color--accent-3)',
	},
	accent3Text: {
		name: 'Accent 3 Text',
		slug: 'accent3Text',
		color: 'var(--wp--preset--color--accent-3)',
	},
	accent3Border: {
		name: 'Accent 3 Border',
		slug: 'accent3Border',
		color: 'var(--wp--preset--color--accent-3)',
	},
	accent3BackgroundHover: {
		name: 'Accent 3 Background Hover',
		slug: 'accent3BackgroundHover',
		color: 'var(--wp--preset--color--accent-4)',
	},
	accent3TextHover: {
		name: 'Accent 3 Text Hover',
		slug: 'accent3TextHover',
		color: 'var(--wp--preset--color--accent-4)',
	},
	accent3BorderHover: {
		name: 'Accent 3 Border Hover',
		slug: 'accent3BorderHover',
		color: 'var(--wp--preset--color--accent-4)',
	},
	accent3Contrast: {
		name: 'Accent 3 Contrast',
		slug: 'accent3Contrast',
		color: 'var(--wp--preset--color--base)',
	},
	accent3ContrastHover: {
		name: 'Accent 3 Contrast Hover',
		slug: 'accent3ContrastHover',
		color: 'var(--wp--preset--color--base)',
	},

	accent4Background: {
		name: 'Accent 4 Background',
		slug: 'accent4Background',
		color: 'var(--wp--preset--color--accent-4)',
	},
	accent4Text: {
		name: 'Accent 4 Text',
		slug: 'accent4Text',
		color: 'var(--wp--preset--color--accent-4)',
	},
	accent4Border: {
		name: 'Accent 4 Border',
		slug: 'accent4Border',
		color: 'var(--wp--preset--color--accent-4)',
	},
	accent4BackgroundHover: {
		name: 'Accent 4 Background Hover',
		slug: 'accent4BackgroundHover',
		color: 'var(--wp--preset--color--accent-3)',
	},
	accent4TextHover: {
		name: 'Accent 4 Text Hover',
		slug: 'accent4TextHover',
		color: 'var(--wp--preset--color--accent-3)',
	},
	accent4BorderHover: {
		name: 'Accent 4 Border Hover',
		slug: 'accent4BorderHover',
		color: 'var(--wp--preset--color--accent-3)',
	},
	accent4Contrast: {
		name: 'Accent 4 Contrast',
		slug: 'accent4Contrast',
		color: 'var(--wp--preset--color--base)',
	},
	accent4ContrastHover: {
		name: 'Accent 4 Contrast Hover',
		slug: 'accent4ContrastHover',
		color: 'var(--wp--preset--color--base)',
	},

	accent5Background: {
		name: 'Accent 5 Background',
		slug: 'accent5Background',
		color: 'var(--wp--preset--color--accent-5)',
	},
	accent5Text: {
		name: 'Accent 5 Text',
		slug: 'accent5Text',
		color: 'var(--wp--preset--color--accent-5)',
	},
	accent5Border: {
		name: 'Accent 5 Border',
		slug: 'accent5Border',
		color: 'var(--wp--preset--color--accent-5)',
	},
	accent5BackgroundHover: {
		name: 'Accent 5 Background Hover',
		slug: 'accent5BackgroundHover',
		color: 'var(--wp--preset--color--accent-6)',
	},
	accent5TextHover: {
		name: 'Accent 5 Text Hover',
		slug: 'accent5TextHover',
		color: 'var(--wp--preset--color--accent-6)',
	},
	accent5BorderHover: {
		name: 'Accent 5 Border Hover',
		slug: 'accent5BorderHover',
		color: 'var(--wp--preset--color--accent-6)',
	},
	accent5Contrast: {
		name: 'Accent 5 Contrast',
		slug: 'accent5Contrast',
		color: 'var(--wp--preset--color--base)',
	},
	accent5ContrastHover: {
		name: 'Accent 5 Contrast Hover',
		slug: 'accent5ContrastHover',
		color: 'var(--wp--preset--color--base)',
	},

	accent6Background: {
		name: 'Accent 6 Background',
		slug: 'accent6Background',
		color: 'var(--wp--preset--color--accent-6)',
	},
	accent6Text: {
		name: 'Accent 6 Text',
		slug: 'accent6Text',
		color: 'var(--wp--preset--color--accent-6)',
	},
	accent6Border: {
		name: 'Accent 6 Border',
		slug: 'accent6Border',
		color: 'var(--wp--preset--color--accent-6)',
	},
	accent6BackgroundHover: {
		name: 'Accent 6 Background Hover',
		slug: 'accent6BackgroundHover',
		color: 'var(--wp--preset--color--accent-5)',
	},
	accent6TextHover: {
		name: 'Accent 6 Text Hover',
		slug: 'accent6TextHover',
		color: 'var(--wp--preset--color--accent-5)',
	},
	accent6BorderHover: {
		name: 'Accent 6 Border Hover',
		slug: 'accent6BorderHover',
		color: 'var(--wp--preset--color--accent-5)',
	},
	accent6Contrast: {
		name: 'Accent 6 Contrast',
		slug: 'accent6Contrast',
		color: 'var(--wp--preset--color--base)',
	},
	accent6ContrastHover: {
		name: 'Accent 6 Contrast Hover',
		slug: 'accent6ContrastHover',
		color: 'var(--wp--preset--color--base)',
	},
};
