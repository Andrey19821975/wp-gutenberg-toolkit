export interface PaletteColorSetting {
	name: string;
	slug: string;
	color: string | undefined;
	description?: string;
	isRequired: boolean;
}

export interface ColorSetting {
	name: string;
	slug: string;
	color: string;
}

export interface PaletteState {
	contrast: PaletteColorSetting;
	base: PaletteColorSetting;
	'base-2': PaletteColorSetting;
	'base-3': PaletteColorSetting;
	'base-4': PaletteColorSetting;
	'accent-1': PaletteColorSetting;
	'accent-2': PaletteColorSetting;
	'accent-3': PaletteColorSetting;
	'accent-4': PaletteColorSetting;
	'accent-5': PaletteColorSetting;
	'accent-6': PaletteColorSetting;
}

export interface ColorSubGroup {
	title: string;
	colors: SchemeColorKey[];
	subGroups?: ColorSubGroup[];
}

export interface ColorGroup< T > {
	title: string;
	description: string;
	colors: T[] | string[];
	subGroups?: ColorSubGroup[];
}

export type ColorGroups< T > = Record< string, ColorGroup< T > >;

export interface ColorsState {
	rootBackground: ColorSetting;
	rootText: ColorSetting;
	rootAccentAndInteractivityElement: ColorSetting;
	rootAccentAndInteractivityElementHover: ColorSetting;
	rootAccentAndInteractivityElementContrast: ColorSetting;
	rootAccentAndInteractivityElementContrastHover: ColorSetting;

	section1Background: ColorSetting;
	section1Text: ColorSetting;
	section1AccentAndInteractivityElement: ColorSetting;
	section1AccentAndInteractivityElementHover: ColorSetting;
	section1AccentAndInteractivityElementContrast: ColorSetting;
	section1AccentAndInteractivityElementContrastHover: ColorSetting;

	section2Background: ColorSetting;
	section2Text: ColorSetting;
	section2AccentAndInteractivityElement: ColorSetting;
	section2AccentAndInteractivityElementHover: ColorSetting;
	section2AccentAndInteractivityElementContrast: ColorSetting;
	section2AccentAndInteractivityElementContrastHover: ColorSetting;

	section3Background: ColorSetting;
	section3Text: ColorSetting;
	section3AccentAndInteractivityElement: ColorSetting;
	section3AccentAndInteractivityElementHover: ColorSetting;
	section3AccentAndInteractivityElementContrast: ColorSetting;
	section3AccentAndInteractivityElementContrastHover: ColorSetting;

	section4Background: ColorSetting;
	section4Text: ColorSetting;
	section4AccentAndInteractivityElement: ColorSetting;
	section4AccentAndInteractivityElementHover: ColorSetting;
	section4AccentAndInteractivityElementContrast: ColorSetting;
	section4AccentAndInteractivityElementContrastHover: ColorSetting;

	section5Background: ColorSetting;
	section5Text: ColorSetting;
	section5AccentAndInteractivityElement: ColorSetting;
	section5AccentAndInteractivityElementHover: ColorSetting;
	section5AccentAndInteractivityElementContrast: ColorSetting;
	section5AccentAndInteractivityElementContrastHover: ColorSetting;

	section6Background: ColorSetting;
	section6Text: ColorSetting;
	section6AccentAndInteractivityElement: ColorSetting;
	section6AccentAndInteractivityElementHover: ColorSetting;
	section6AccentAndInteractivityElementContrast: ColorSetting;
	section6AccentAndInteractivityElementContrastHover: ColorSetting;

	section7Background: ColorSetting;
	section7Text: ColorSetting;
	section7AccentAndInteractivityElement: ColorSetting;
	section7AccentAndInteractivityElementHover: ColorSetting;
	section7AccentAndInteractivityElementContrast: ColorSetting;
	section7AccentAndInteractivityElementContrastHover: ColorSetting;

	section8Background: ColorSetting;
	section8Text: ColorSetting;
	section8AccentAndInteractivityElement: ColorSetting;
	section8AccentAndInteractivityElementHover: ColorSetting;
	section8AccentAndInteractivityElementContrast: ColorSetting;
	section8AccentAndInteractivityElementContrastHover: ColorSetting;

	section9Background: ColorSetting;
	section9Text: ColorSetting;
	section9AccentAndInteractivityElement: ColorSetting;
	section9AccentAndInteractivityElementHover: ColorSetting;
	section9AccentAndInteractivityElementContrast: ColorSetting;
	section9AccentAndInteractivityElementContrastHover: ColorSetting;

	section10Background: ColorSetting;
	section10Text: ColorSetting;
	section10AccentAndInteractivityElement: ColorSetting;
	section10AccentAndInteractivityElementHover: ColorSetting;
	section10AccentAndInteractivityElementContrast: ColorSetting;
	section10AccentAndInteractivityElementContrastHover: ColorSetting;

	section11Background: ColorSetting;
	section11Text: ColorSetting;
	section11AccentAndInteractivityElement: ColorSetting;
	section11AccentAndInteractivityElementHover: ColorSetting;
	section11AccentAndInteractivityElementContrast: ColorSetting;
	section11AccentAndInteractivityElementContrastHover: ColorSetting;

	contrastBackground: ColorSetting;
	contrastText: ColorSetting;
	contrastBorder: ColorSetting;
	contrastBackgroundHover: ColorSetting;
	contrastTextHover: ColorSetting;
	contrastBorderHover: ColorSetting;
	contrastContrast: ColorSetting;
	contrastContrastHover: ColorSetting;

	baseBackground: ColorSetting;
	baseText: ColorSetting;
	baseBorder: ColorSetting;
	baseBackgroundHover: ColorSetting;
	baseTextHover: ColorSetting;
	baseBorderHover: ColorSetting;
	baseContrast: ColorSetting;
	baseContrastHover: ColorSetting;

	base2Background: ColorSetting;
	base2Text: ColorSetting;
	base2Border: ColorSetting;
	base2BackgroundHover: ColorSetting;
	base2TextHover: ColorSetting;
	base2BorderHover: ColorSetting;
	base2Contrast: ColorSetting;
	base2ContrastHover: ColorSetting;

	base3Background: ColorSetting;
	base3Text: ColorSetting;
	base3Border: ColorSetting;
	base3BackgroundHover: ColorSetting;
	base3TextHover: ColorSetting;
	base3BorderHover: ColorSetting;
	base3Contrast: ColorSetting;
	base3ContrastHover: ColorSetting;

	base4Background: ColorSetting;
	base4Text: ColorSetting;
	base4Border: ColorSetting;
	base4BackgroundHover: ColorSetting;
	base4TextHover: ColorSetting;
	base4BorderHover: ColorSetting;
	base4Contrast: ColorSetting;
	base4ContrastHover: ColorSetting;

	accent1Text: ColorSetting;
	accent1Background: ColorSetting;
	accent1Border: ColorSetting;
	accent1TextHover: ColorSetting;
	accent1BackgroundHover: ColorSetting;
	accent1BorderHover: ColorSetting;
	accent1Contrast: ColorSetting;
	accent1ContrastHover: ColorSetting;

	accent2Text: ColorSetting;
	accent2Background: ColorSetting;
	accent2Border: ColorSetting;
	accent2TextHover: ColorSetting;
	accent2BackgroundHover: ColorSetting;
	accent2BorderHover: ColorSetting;
	accent2Contrast: ColorSetting;
	accent2ContrastHover: ColorSetting;

	accent3Text: ColorSetting;
	accent3Background: ColorSetting;
	accent3Border: ColorSetting;
	accent3TextHover: ColorSetting;
	accent3BackgroundHover: ColorSetting;
	accent3BorderHover: ColorSetting;
	accent3Contrast: ColorSetting;
	accent3ContrastHover: ColorSetting;

	accent4Text: ColorSetting;
	accent4Background: ColorSetting;
	accent4Border: ColorSetting;
	accent4TextHover: ColorSetting;
	accent4BackgroundHover: ColorSetting;
	accent4BorderHover: ColorSetting;
	accent4Contrast: ColorSetting;
	accent4ContrastHover: ColorSetting;

	accent5Text: ColorSetting;
	accent5Background: ColorSetting;
	accent5Border: ColorSetting;
	accent5TextHover: ColorSetting;
	accent5BackgroundHover: ColorSetting;
	accent5BorderHover: ColorSetting;
	accent5Contrast: ColorSetting;
	accent5ContrastHover: ColorSetting;

	accent6Text: ColorSetting;
	accent6Background: ColorSetting;
	accent6Border: ColorSetting;
	accent6TextHover: ColorSetting;
	accent6BackgroundHover: ColorSetting;
	accent6BorderHover: ColorSetting;
	accent6Contrast: ColorSetting;
	accent6ContrastHover: ColorSetting;
}

export interface SchemeColors {
	background: ColorSetting;
	text: ColorSetting;
	accentAndInteractivityElement: ColorSetting;
	accentAndInteractivityElementHover: ColorSetting;
	accentAndInteractivityElementContrast: ColorSetting;
	accentAndInteractivityElementContrastHover: ColorSetting;

	contrastBackground: ColorSetting;
	contrastText: ColorSetting;
	contrastBorder: ColorSetting;
	contrastBackgroundHover: ColorSetting;
	contrastTextHover: ColorSetting;
	contrastBorderHover: ColorSetting;
	contrastContrast: ColorSetting;
	contrastContrastHover: ColorSetting;

	baseBackground: ColorSetting;
	baseText: ColorSetting;
	baseBorder: ColorSetting;
	baseBackgroundHover: ColorSetting;
	baseTextHover: ColorSetting;
	baseBorderHover: ColorSetting;
	baseContrast: ColorSetting;
	baseContrastHover: ColorSetting;

	base2Background: ColorSetting;
	base2Text: ColorSetting;
	base2Border: ColorSetting;
	base2BackgroundHover: ColorSetting;
	base2TextHover: ColorSetting;
	base2BorderHover: ColorSetting;
	base2Contrast: ColorSetting;
	base2ContrastHover: ColorSetting;

	base3Background: ColorSetting;
	base3Text: ColorSetting;
	base3Border: ColorSetting;
	base3BackgroundHover: ColorSetting;
	base3TextHover: ColorSetting;
	base3BorderHover: ColorSetting;
	base3Contrast: ColorSetting;
	base3ContrastHover: ColorSetting;

	base4Background: ColorSetting;
	base4Text: ColorSetting;
	base4Border: ColorSetting;
	base4BackgroundHover: ColorSetting;
	base4TextHover: ColorSetting;
	base4BorderHover: ColorSetting;
	base4Contrast: ColorSetting;
	base4ContrastHover: ColorSetting;

	accent1Background: ColorSetting;
	accent1Text: ColorSetting;
	accent1Border: ColorSetting;
	accent1BackgroundHover: ColorSetting;
	accent1TextHover: ColorSetting;
	accent1BorderHover: ColorSetting;
	accent1Contrast: ColorSetting;
	accent1ContrastHover: ColorSetting;

	accent2Background: ColorSetting;
	accent2Text: ColorSetting;
	accent2Border: ColorSetting;
	accent2BackgroundHover: ColorSetting;
	accent2TextHover: ColorSetting;
	accent2BorderHover: ColorSetting;
	accent2Contrast: ColorSetting;
	accent2ContrastHover: ColorSetting;

	accent3Background: ColorSetting;
	accent3Text: ColorSetting;
	accent3Border: ColorSetting;
	accent3BackgroundHover: ColorSetting;
	accent3TextHover: ColorSetting;
	accent3BorderHover: ColorSetting;
	accent3Contrast: ColorSetting;
	accent3ContrastHover: ColorSetting;

	accent4Background: ColorSetting;
	accent4Text: ColorSetting;
	accent4Border: ColorSetting;
	accent4BackgroundHover: ColorSetting;
	accent4TextHover: ColorSetting;
	accent4BorderHover: ColorSetting;
	accent4Contrast: ColorSetting;
	accent4ContrastHover: ColorSetting;

	accent5Background: ColorSetting;
	accent5Text: ColorSetting;
	accent5Border: ColorSetting;
	accent5TextHover: ColorSetting;
	accent5BorderHover: ColorSetting;
	accent5BackgroundHover: ColorSetting;
	accent5Contrast: ColorSetting;
	accent5ContrastHover: ColorSetting;

	accent6Background: ColorSetting;
	accent6Text: ColorSetting;
	accent6Border: ColorSetting;
	accent6BackgroundHover: ColorSetting;
	accent6TextHover: ColorSetting;
	accent6BorderHover: ColorSetting;
	accent6Contrast: ColorSetting;
	accent6ContrastHover: ColorSetting;

	listMarker: ColorSetting;
	linkInText: ColorSetting;
	linkInTextHover: ColorSetting;
	accordionHeadingHover: ColorSetting;
	accordionHeadingActive: ColorSetting;
	buttonAccent1Background: ColorSetting;
	buttonAccent1Text: ColorSetting;
	buttonAccent1Border: ColorSetting;
	buttonAccent1BackgroundHover: ColorSetting;
	buttonAccent1TextHover: ColorSetting;
	buttonAccent1BorderHover: ColorSetting;
	buttonAccent2Background: ColorSetting;
	buttonAccent2Text: ColorSetting;
	buttonAccent2Border: ColorSetting;
	buttonAccent2BackgroundHover: ColorSetting;
	buttonAccent2TextHover: ColorSetting;
	buttonAccent2BorderHover: ColorSetting;
	buttonAccent3Background: ColorSetting;
	buttonAccent3Text: ColorSetting;
	buttonAccent3Border: ColorSetting;
	buttonAccent3BackgroundHover: ColorSetting;
	buttonAccent3TextHover: ColorSetting;
	buttonAccent3BorderHover: ColorSetting;
	buttonAccent4Background: ColorSetting;
	buttonAccent4Text: ColorSetting;
	buttonAccent4Border: ColorSetting;
	buttonAccent4BackgroundHover: ColorSetting;
	buttonAccent4TextHover: ColorSetting;
	buttonAccent4BorderHover: ColorSetting;
	buttonAccent5Background: ColorSetting;
	buttonAccent5Text: ColorSetting;
	buttonAccent5Border: ColorSetting;
	buttonAccent5BackgroundHover: ColorSetting;
	buttonAccent5TextHover: ColorSetting;
	buttonAccent5BorderHover: ColorSetting;
	buttonAccent6Background: ColorSetting;
	buttonAccent6Text: ColorSetting;
	buttonAccent6Border: ColorSetting;
	buttonAccent6BackgroundHover: ColorSetting;
	buttonAccent6TextHover: ColorSetting;
	buttonAccent6BorderHover: ColorSetting;
	buttonOutlineBackground: ColorSetting;
	buttonOutlineText: ColorSetting;
	buttonOutlineBorder: ColorSetting;
	buttonOutlineBackgroundHover: ColorSetting;
	buttonOutlineTextHover: ColorSetting;
	buttonOutlineBorderHover: ColorSetting;
	buttonAnchorBackground: ColorSetting;
	buttonAnchorText: ColorSetting;
	buttonAnchorBorder: ColorSetting;
	buttonAnchorBackgroundHover: ColorSetting;
	buttonAnchorTextHover: ColorSetting;
	buttonAnchorBorderHover: ColorSetting;
	buttonLinkText: ColorSetting;
	buttonLinkTextHover: ColorSetting;

	sliderDotBackground: ColorSetting;
	sliderDotBorder: ColorSetting;
	sliderDotBackgroundHover: ColorSetting;
	sliderDotBorderHover: ColorSetting;
	sliderDotBackgroundActive: ColorSetting;
	sliderDotBorderActive: ColorSetting;

	sliderDotInsideBackground: ColorSetting;
	sliderDotInsideBorder: ColorSetting;
	sliderDotInsideBackgroundHover: ColorSetting;
	sliderDotInsideBorderHover: ColorSetting;
	sliderDotInsideBackgroundActive: ColorSetting;
	sliderDotInsideBorderActive: ColorSetting;

	sliderButtonBackground: ColorSetting;
	sliderButtonText: ColorSetting;
	sliderButtonBorder: ColorSetting;
	sliderButtonBackgroundHover: ColorSetting;
	sliderButtonTextHover: ColorSetting;
	sliderButtonBorderHover: ColorSetting;

	sliderButtonOutlineBackground: ColorSetting;
	sliderButtonOutlineText: ColorSetting;
	sliderButtonOutlineBorder: ColorSetting;
	sliderButtonOutlineBackgroundHover: ColorSetting;
	sliderButtonOutlineTextHover: ColorSetting;
	sliderButtonOutlineBorderHover: ColorSetting;

	formSubmitButtonBackground: ColorSetting;
	formSubmitButtonText: ColorSetting;
	formSubmitButtonBorder: ColorSetting;
	formSubmitButtonBackgroundHover: ColorSetting;
	formSubmitButtonTextHover: ColorSetting;
	formSubmitButtonBorderHover: ColorSetting;
	formSubmitButtonOutlineBackground: ColorSetting;
	formSubmitButtonOutlineText: ColorSetting;
	formSubmitButtonOutlineBorder: ColorSetting;
	formSubmitButtonOutlineBackgroundHover: ColorSetting;
	formSubmitButtonOutlineTextHover: ColorSetting;
	formSubmitButtonOutlineBorderHover: ColorSetting;
	formRadioButtonBackground: ColorSetting;
	formRadioButtonText: ColorSetting;
	formRadioButtonBorder: ColorSetting;
	formCheckboxBackground: ColorSetting;
	formCheckboxText: ColorSetting;
	formCheckboxBorder: ColorSetting;
	formUploadBackground: ColorSetting;
	formUploadText: ColorSetting;
	formUploadBorder: ColorSetting;
	formUploadBackgroundHover: ColorSetting;
	formUploadTextHover: ColorSetting;
	formUploadBorderHover: ColorSetting;
	formErrorText: ColorSetting;
	formFieldBackground: ColorSetting;
	formFieldText: ColorSetting;
	formFieldBorder: ColorSetting;
	postTermLinkBackground: ColorSetting;
	postTermLinkText: ColorSetting;
	postTermLinkBorder: ColorSetting;
	postTermLinkBackgroundHover: ColorSetting;
	postTermLinkTextHover: ColorSetting;
	postTermLinkBorderHover: ColorSetting;
	postReadLinkText: ColorSetting;
	postReadLinkTextHover: ColorSetting;
	postBackLinkText: ColorSetting;
	postBackLinkTextHover: ColorSetting;
	taxonomyListItemBackground: ColorSetting;
	taxonomyListItemText: ColorSetting;
	taxonomyListItemBorder: ColorSetting;
	taxonomyListItemBackgroundHover: ColorSetting;
	taxonomyListItemTextHover: ColorSetting;
	taxonomyListItemBorderHover: ColorSetting;
	paginationNumberBackground: ColorSetting;
	paginationNumberText: ColorSetting;
	paginationNumberBorder: ColorSetting;
	paginationNumberBackgroundHover: ColorSetting;
	paginationNumberTextHover: ColorSetting;
	paginationNumberBorderHover: ColorSetting;
	paginationNumberBackgroundActive: ColorSetting;
	paginationNumberTextActive: ColorSetting;
	paginationNumberBorderActive: ColorSetting;
	paginationLinkText: ColorSetting;
	paginationLinkTextHover: ColorSetting;
	navigationText: ColorSetting;
	navigationTextHover: ColorSetting;
	breadcrumbsText: ColorSetting;
	breadcrumbsLastText: ColorSetting;
}

export interface SchemeSetting {
	name: string;
	title: string;
	isEnabled: boolean;
	colors: SchemeColors;
}

export interface SchemesState {
	root: SchemeSetting; // Root (Default)
	section1: SchemeSetting; // Style 1
	section2: SchemeSetting; // Style 2
	section3: SchemeSetting; // Style 3
	section4: SchemeSetting; // Style 4
	section5: SchemeSetting; // Reverse
	section6: SchemeSetting; // Accent 1
	section7: SchemeSetting; // Accent 2
	section8: SchemeSetting; // Accent 3
	section9: SchemeSetting; // Accent 4
	section10: SchemeSetting; // Accent 5
	section11: SchemeSetting; // Accent 6
}

export interface ThemeState {
	hasChanges: boolean;
	palette: PaletteState;
	colors: ColorsState;
	schemes: SchemesState;
}

export interface ThemeServerState {
	blocks: Record< any, any >;
	palette: Record< PaletteColorKey, string >;
	colors: ColorsState;
	schemes: Record< string, SchemeColors >;
}

export type PaletteColorKey = keyof PaletteState;
export type ColorKey = keyof ColorsState;
export type SchemeKey = keyof SchemesState;
export type SchemeColorKey = keyof SchemeColors;
