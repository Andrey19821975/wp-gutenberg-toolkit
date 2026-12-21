export interface VideoPopupContext {
	iframe?: HTMLIFrameElement;
	video?: HTMLVideoElement;
	link: HTMLLinkElement;
	dialog: HTMLDialogElement;
	wrapper: HTMLDivElement;
	isOpen: boolean;
	isFirstWatch: boolean;
	videoUrl: string;
}

export type InitialVideoPopupContext = {
	[ K in keyof VideoPopupContext ]: VideoPopupContext[ K ] | null;
};

export interface ProviderConfig {
	pattern: string;
	video_url: string | { [ key: string ]: string };
}

export interface Config {
	site: string;
	providers: Record< string, ProviderConfig >;
}
