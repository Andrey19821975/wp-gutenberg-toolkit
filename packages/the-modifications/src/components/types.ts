export interface Modules extends Record< string, 'yes' | 'no' > {}

export interface Settings {
	the_modifications: {
		modules: Modules;
	};
}
