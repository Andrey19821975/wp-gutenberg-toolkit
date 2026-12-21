export function camelToKebab( colorKey: string ): string {
	return colorKey
		.replace( /([a-z])([A-Z])/g, '$1-$2' ) // camelCase → camel-Case
		.replace( /([a-zA-Z])(\d)/g, '$1-$2' ) // color2hex → color-2hex
		.replace( /(\d)([a-zA-Z])/g, '$1-$2' ) // 2hex → 2-hex
		.toLowerCase();
}
