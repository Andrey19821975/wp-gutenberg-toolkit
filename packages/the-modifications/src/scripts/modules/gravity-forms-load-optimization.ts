let isStarted = false;
let isInitiated = false;
let onClickElement: HTMLElement | null = null;
let reCaptchaIntervalId: number;

const selector = '.gform_wrapper';
const forms = document.querySelectorAll< HTMLFormElement >( selector );
const template: HTMLTemplateElement = document.querySelector(
	'#theme-gf-scripts-template'
) as HTMLTemplateElement;
const inlineScripts =
	template.content.querySelectorAll< HTMLScriptElement >(
		'script:not([src])'
	);

inlineScripts.forEach( ( inlineScript ) => {
	inlineScript.src = URL.createObjectURL(
		new Blob( [ inlineScript.innerHTML ], {
			type: 'text/javascript',
		} )
	);
	inlineScript.innerHTML = '';
} );

const templateScripts = template.content.querySelectorAll( 'script' );
templateScripts.forEach( ( templateScript ) => {
	templateScript.async = false;
	templateScript.defer = true;
} );

function triggerClick() {
	if (
		document.querySelector( '.ginput_recaptcha' ) &&
		( ! window.grecaptcha || ! window.grecaptcha.render )
	) {
		return;
	}

	if (
		! document.querySelector( '.ginput_recaptcha.gform-initialized' ) ||
		! window.jQuery
	) {
		return;
	}

	clearInterval( reCaptchaIntervalId );
	if ( onClickElement ) {
		onClickElement.click();
	}
}

function formInitComplete( form: HTMLFormElement ) {
	const dataOnClickElements = form.querySelectorAll< HTMLElement >(
		'[data-original-onclick]'
	);
	dataOnClickElements.forEach( ( dataOnClickElement ) => {
		const onclick = dataOnClickElement.getAttribute(
			'data-original-onclick'
		);
		dataOnClickElement.removeAttribute( 'data-original-onclick' );
		dataOnClickElement.setAttribute( 'onclick', onclick as string );
		dataOnClickElement.removeEventListener( 'pointerdown', initButton );
	} );

	const dataTypeElements = form.querySelectorAll( '[data-original-type]' );
	dataTypeElements.forEach( ( dataTypeElement ) => {
		const type = dataTypeElement.getAttribute( 'data-original-type' );
		dataTypeElement.removeAttribute( 'data-original-type' );
		dataTypeElement.setAttribute( 'type', type as string );
	} );
}

function scriptsInit( event: Event | null = null ) {
	if ( isInitiated ) {
		return;
	}

	if ( event && 'submit' === event.type ) {
		event.preventDefault();
		event.stopImmediatePropagation();
	}

	if ( isStarted ) {
		return;
	}

	isStarted = true;

	forms.forEach( ( form ) => {
		form.removeEventListener( 'pointermove', scriptsInit );
		form.removeEventListener( 'pointerdown', scriptsInit );
		form.removeEventListener( 'focusin', scriptsInit );
		form.removeEventListener( 'submit', scriptsInit );
	} );

	document.addEventListener(
		'gform_main_scripts_loaded',
		( gformMainScriptsLoadedEvent ) => {
			gformMainScriptsLoadedEvent.stopImmediatePropagation();
			isInitiated = true;
			forms.forEach( formInitComplete );
		},
		{ once: true, capture: true }
	);

	document.addEventListener( 'gform_the_scripts_loaded', () => {
		gform.tools.trigger( 'gform_main_scripts_loaded' );

		if ( onClickElement ) {
			reCaptchaIntervalId = window.setInterval( triggerClick, 100 );
		}
	} );

	document.body.append( ...templateScripts );
}

function initButton( event: PointerEvent ) {
	if ( ! isInitiated ) {
		scriptsInit();
		event.preventDefault();
		event.stopImmediatePropagation();
		onClickElement = event.target as HTMLElement;
	}
}

function initForm( form: HTMLFormElement ) {
	if ( 'none' === form.style.display ) {
		form.style.display = '';

		let intersectionObserverInit = false;
		const observer = new IntersectionObserver(
			( [ entry ] ) => {
				if ( intersectionObserverInit || entry.intersectionRatio > 0 ) {
					scriptsInit();
				} else {
					intersectionObserverInit = true;
				}
			},
			{
				rootMargin: '200px 0px 200px 0px',
				threshold: [ 0.01 ],
			}
		);

		observer.observe( form );
	}
	form.addEventListener( 'pointermove', scriptsInit, {
		once: true,
	} );
	form.addEventListener( 'pointerdown', scriptsInit, {
		once: true,
	} );
	form.addEventListener( 'focusin', scriptsInit, {
		once: true,
	} );
	form.addEventListener( 'submit', scriptsInit, {
		once: true,
	} );

	const dataOnClickElements = form.querySelectorAll< HTMLElement >(
		'[data-original-onclick],[data-on-replaced-data-original-onclick]'
	);
	dataOnClickElements.forEach( ( dataOnClickElement ) => {
		dataOnClickElement.addEventListener( 'pointerdown', initButton, {
			capture: true,
			once: true,
		} );
	} );
}

forms.forEach( initForm );

const observer = new MutationObserver( observerCallback );

function observerCallback( records: MutationRecord[] ) {
	for ( const record of records ) {
		if ( record.type === 'childList' ) {
			record.addedNodes.forEach( ( addedNode ) => {
				if ( addedNode instanceof HTMLElement ) {
					if ( addedNode.matches( selector ) ) {
						initForm( addedNode as HTMLFormElement );
					} else {
						const newForms =
							addedNode.querySelectorAll< HTMLFormElement >(
								selector
							);
						if ( newForms.length ) {
							newForms.forEach( ( form ) => {
								initForm( form );
								formInitComplete( form );
							} );
						}
					}
				}
			} );
		}
	}
}

observer.observe( document.documentElement, {
	subtree: true,
	childList: true,
} );
