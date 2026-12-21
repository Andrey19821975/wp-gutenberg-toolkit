let stylesLoaded: boolean | Promise< any > = false;

export async function loadStyles() {
	if ( ! stylesLoaded ) {
		/* eslint import/no-unresolved: "off" */
		stylesLoaded = import(
			// @ts-ignore
			'!!style-loader!css-loader!sass-loader!../../../styles/video-popup.scss'
		);
	}

	return stylesLoaded;
}
