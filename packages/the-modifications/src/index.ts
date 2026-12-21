type FontData = [ string, string, FontFaceDescriptors ];

declare global {
	let theModifications: {
		isChangePostTitle: boolean;
		isLocal: boolean;
		isMaxWidthEnabled: boolean;
		isMinWidthEnabled: boolean;
		isImageOptimisationsEnabled: boolean;
		isUnregisterBlockStylesEnabled: boolean;
		isGravityFormsDisableCss: boolean;
		isContentVisibilityEnabled: boolean;
		isCriticalCssEnabled: boolean;
		isPreloadFontsEnabled: boolean;
		isSetMinimumVersion3ForAllBlocks: boolean;
		isAddLinkToCoverEnabled: boolean;
		isAddCustomAspectRatioToCoverEnabled: boolean;
		preloadFonts: FontData[];
	};
}

if ( theModifications.isUnregisterBlockStylesEnabled ) {
	// @ts-ignore
	import( './styles/change-post-title.scss' );
}
// `webpackMode: "eager"` keeps the scripts in the main bundle. They add block attributes with the
// `blocks.registerBlockType` filter, which must be added BEFORE the editor registers the blocks.
// As separate chunks they sometimes arrived too late, and the editor dropped the attributes
// (for example the link of the cover block disappeared after saving).
if ( theModifications.isMaxWidthEnabled ) {
	import( './scripts/max-width-setting' );
}
if ( theModifications.isMinWidthEnabled ) {
	import( './scripts/min-width-setting' );
}
if ( theModifications.isImageOptimisationsEnabled ) {
	import( /* webpackMode: "eager" */ './scripts/image-optimisations' );
}
if ( theModifications.isUnregisterBlockStylesEnabled ) {
	import( './scripts/unregistered-block-styles' );
}
if ( theModifications.isGravityFormsDisableCss ) {
	// @ts-ignore
	import( './styles/gravity-forms-disable-css.scss' );
}
if ( theModifications.isContentVisibilityEnabled ) {
	import( './scripts/content-visibility' );
}
if ( theModifications.isCriticalCssEnabled ) {
	import( './scripts/critical-css' );
}
if ( theModifications.isPreloadFontsEnabled ) {
	import( './scripts/preload-fonts' );
}
if ( theModifications.isSetMinimumVersion3ForAllBlocks ) {
	import( './scripts/set-minimum-version-3-for-all-blocks' );
}
if ( theModifications.isAddLinkToCoverEnabled ) {
	import( /* webpackMode: "eager" */ './scripts/add-link-to-cover' );
}
if ( theModifications.isAddCustomAspectRatioToCoverEnabled ) {
	import(
		/* webpackMode: "eager" */ './scripts/add-custom-aspect-ratio-to-cover'
	);
}

export {};
