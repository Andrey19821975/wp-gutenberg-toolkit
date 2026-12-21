/**
 * Types dependencies
 */
import type { PaletteState } from '../../types/state';

export const DEFAULT_PALETTE: PaletteState = {
	'accent-1': {
		name: 'Accent 1',
		slug: 'accent-1',
		color: undefined,
		description: `Основная яркая краска сайта. Такой цвет часто называют
			Primary. Он будет использован для выделения, элементов, ссылок,
			кнопок, маркеров...`,
		isRequired: false,
	},
	'accent-2': {
		name: 'Accent 2',
		slug: 'accent-2',
		color: undefined,
		description: `Любой дополнительный яркий цвет, используется как цвет
		 	наведения для Accent 1`,
		isRequired: false,
	},
	'accent-3': {
		name: 'Accent 3',
		slug: 'accent-3',
		color: undefined,
		description: `Любой дополнительный яркий цвет.`,
		isRequired: false,
	},
	'accent-4': {
		name: 'Accent 4',
		slug: 'accent-4',
		color: undefined,
		description: `Любой дополнительный яркий цвет, используется как цвет наведения для Accent 3`,
		isRequired: false,
	},
	'accent-5': {
		name: 'Accent 5',
		slug: 'accent-5',
		color: undefined,
		description: `Любой дополнительный яркий цвет.`,
		isRequired: false,
	},
	'accent-6': {
		name: 'Accent 6',
		slug: 'accent-6',
		color: undefined,
		description: `Любой дополнительный яркий цвет, используется как цвет наведения для Accent 5`,
		isRequired: false,
	},
	contrast: {
		name: 'Contrast - Text Color',
		slug: 'contrast',
		color: '#000000',
		description: `
			Цвет основного текста, и также будет использован там где нужен
			контраст для Main Background. И это всегда контрастный белому цвет,
			если вы не делаете тёмную тему. В тёмной теме это светлый цвет.`,
		isRequired: true,
	},
	base: {
		name: 'Base - Main Background',
		slug: 'base', // Тут у нас не base-1, так как в 25 теме без 1...
		color: '#FFFFFF',
		description: `
			Цвет основного фона, и также будет использован там где нужен
			контраст для Text Color. И во многих других местах где нужен белый
			цвет. Так что можно рассматривать этот цвет как белый, если вы не
			делаете  тёмную тему. В тёмной теме это тёмный цвет.`,
		isRequired: true,
	},
	'base-2': {
		name: 'Base 2 - Second Background',
		slug: 'base-2',
		color: undefined,
		description: `
			Как правило это светлый фоновый цвет. Так же этот цвет может быть
			использован для фона всей страницы, если она не белая.`,
		isRequired: false,
	},
	'base-3': {
		name: 'Base 3 - Third Background',
		slug: 'base-3',
		color: undefined,
		description: `Любой дополнительный цвет для фона секций.`,
		isRequired: false,
	},
	'base-4': {
		name: 'Base 4 - Fourth  Background',
		slug: 'base-4',
		color: undefined,
		description: `Любой дополнительный цвет для фона секций.`,
		isRequired: false,
	},
};
