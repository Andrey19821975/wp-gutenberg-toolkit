interface GForm {
	domLoaded: boolean;
	scriptsLoaded: boolean;
	initializeOnLoaded( fn: Function ): void;
	addAction(
		action: string,
		callable: Function,
		priority?: number,
		tag?: string
	): void;
	addFilter(
		action: string,
		callable: Function,
		priority?: number,
		tag?: string
	): void;
	doAction( action: string, ...args: any[] ): void;
	applyFilters( action: string, ...args: any[] ): any;
	removeAction( action: string, tag: string ): void;
	removeFilter( action: string, priority: number, tag: string ): void;
	addHook(
		hookType: string,
		action: string,
		callable: Function,
		priority?: number,
		tag?: string
	): void;
	doHook( hookType: string, action: string, args: any[] ): void;
	removeHook(
		hookType: string,
		action: string,
		priority?: number,
		tag?: string
	): void;
	tools: {
		trigger: ( action: string, ...args: any[] ) => void;
	};
}

declare var gform: GForm;
