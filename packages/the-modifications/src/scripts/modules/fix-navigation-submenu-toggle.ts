/**
 * Override the default WordPress navigation overlay behavior (mobile menu):
 * submenus inside the open overlay start collapsed and toggle open/closed by
 * tapping their toggle button.
 *
 * Core's default keeps every submenu expanded whenever the overlay is open
 * (`isSubmenuOpen` returns true because `overlayOpenedBy` is set). This
 * module deliberately only touches toggles that live inside an open
 * responsive container.
 *
 * Two navigation markups have to be covered:
 *
 * 1. Custom overlay. The mobile menu is a separate template part rendered
 *    into `.wp-block-navigation__overlay-container`, while the desktop menu
 *    (including mega-menus) stays in
 *    `.wp-block-navigation__responsive-container-content`, so only the
 *    overlay container is ours there.
 * 2. Legacy. No custom overlay at all: one and the same list feeds the
 *    desktop menu and the mobile modal (a single block with `overlayMenu`
 *    "mobile", or two blocks where the mobile one is `overlayMenu` "always"
 *    and the desktop one is "never"). The overlay container does not exist in
 *    this case, the open mobile menu is signalled only by `.is-menu-open` on
 *    the responsive container, and the markers are the one and the same
 *    toggle elements the desktop menu uses — so the whole content area is in
 *    scope, but only while the container is open.
 *
 * Closed responsive containers, desktop menus and desktop-only navigation
 * blocks (e.g. `overlayMenu: "never"`) are never matched, so core's keyboard
 * navigation, focus management, and `aria-expanded` bindings stay completely
 * untouched there.
 *
 * @package the-modifications
 */

const RESPONSIVE_SELECTOR =
	'.wp-block-navigation__responsive-container';
const CONTENT_SELECTOR =
	'.wp-block-navigation__responsive-container-content';
const OVERLAY_SELECTOR = '.wp-block-navigation__overlay-container';
const TOGGLE_SELECTOR = '.wp-block-navigation-submenu__toggle';
const ITEM_SELECTOR = '.wp-block-navigation-item.has-child';
const OPEN_CLASS = 'the-modifications-submenu-open';

/**
 * The responsive container is open when it has `.is-menu-open`.
 */
function isMenuOpen( container: Element ): boolean {
	return container.classList.contains( 'is-menu-open' );
}

/**
 * Find the toggle's parent navigation item.
 */
function getItem( toggle: HTMLElement ): HTMLElement | null {
	return toggle.closest< HTMLElement >( ITEM_SELECTOR );
}

/**
 * Resolve the element holding the mobile menu content of a responsive
 * container: the custom overlay template part when the navigation block uses
 * one, the shared content area on legacy markup otherwise.
 */
function getMenuScope( container: Element ): Element | null {
	return (
		container.querySelector( OVERLAY_SELECTOR ) ??
		container.querySelector( CONTENT_SELECTOR )
	);
}

/**
 * Whether the node belongs to a mobile menu that is currently open. Only such
 * nodes are ours; anything else (closed overlays, desktop menus, desktop-only
 * navigation blocks) falls through to core.
 */
function isInOpenMenu( node: Element ): boolean {
	const container = node.closest( RESPONSIVE_SELECTOR );

	if ( ! container || ! isMenuOpen( container ) ) {
		return false;
	}

	const scope = getMenuScope( container );

	return scope ? scope.contains( node ) : false;
}

/**
 * Sync the toggle's `aria-expanded` with our source of truth (OPEN_CLASS on
 * the parent item). Core may overwrite `aria-expanded` via `data-wp-bind`
 * while the overlay is open, so the MutationObserver in `watchToggle` calls
 * this back.
 */
function correctToggleState( toggle: HTMLElement ): void {
	const item = getItem( toggle );

	if ( ! item ) {
		return;
	}

	const correctValue = item.classList.contains( OPEN_CLASS )
		? 'true'
		: 'false';

	if ( toggle.getAttribute( 'aria-expanded' ) !== correctValue ) {
		toggle.setAttribute( 'aria-expanded', correctValue );
	}
}

/**
 * Start guarding a single toggle and return an observer that can be
 * disconnected later.
 */
function watchToggle( toggle: HTMLElement ): MutationObserver {
	correctToggleState( toggle );

	const observer = new MutationObserver( () =>
		correctToggleState( toggle )
	);

	observer.observe( toggle, {
		attributes: true,
		attributeFilter: [ 'aria-expanded' ],
	} );

	return observer;
}

/**
 * Collapse every submenu inside the given menu scope.
 */
function collapseAll( scope: Element ): void {
	scope
		.querySelectorAll< HTMLElement >( TOGGLE_SELECTOR )
		.forEach( ( toggle ) => {
			getItem( toggle )?.classList.remove( OPEN_CLASS );
			correctToggleState( toggle );
		} );
}

/**
 * Handle the open/closed toggling for a toggle inside an open menu.
 */
function toggleSubmenu( toggle: HTMLElement ): void {
	const item = getItem( toggle );

	if ( ! item ) {
		return;
	}

	item.classList.toggle( OPEN_CLASS );
	correctToggleState( toggle );
}

/**
 * Global capture-phase click handler. Only intercepts toggles inside an open
 * mobile menu; everything else falls through to core.
 */
function handleClick( event: MouseEvent ): void {
	const target = event.target;

	if ( ! ( target instanceof Element ) ) {
		return;
	}

	const toggle = target.closest< HTMLElement >( TOGGLE_SELECTOR );

	if ( ! toggle || ! isInOpenMenu( toggle ) ) {
		return;
	}

	event.stopImmediatePropagation();
	event.preventDefault();

	toggleSubmenu( toggle );
}

/**
 * Global capture-phase keydown handler. ESC inside an open menu collapses the
 * open submenu that contains the currently focused element and returns focus
 * to its toggle. If the focused element is not inside any open submenu, the
 * event falls through to core (closes the whole overlay).
 */
function handleKeydown( event: KeyboardEvent ): void {
	if ( event.key !== 'Escape' ) {
		return;
	}

	const target = event.target;

	if ( ! ( target instanceof Element ) ) {
		return;
	}

	if ( ! isInOpenMenu( target ) ) {
		return;
	}

	// Walk up from the focused element to find the nearest open submenu.
	const openItem = target.closest< HTMLElement >( `.${ OPEN_CLASS }` );

	if ( ! openItem ) {
		// Not inside any open submenu — let core handle ESC.
		return;
	}

	// Find its toggle button.
	const toggle = openItem.querySelector< HTMLElement >(
		TOGGLE_SELECTOR
	);

	event.stopPropagation();
	event.preventDefault();

	openItem.classList.remove( OPEN_CLASS );

	if ( toggle ) {
		toggle.setAttribute( 'aria-expanded', 'false' );
		toggle.focus();
	}
}

/**
 * Start guarding all toggles inside a menu scope.
 */
function startGuarding( scope: Element ): MutationObserver[] {
	collapseAll( scope );

	return Array.from(
		scope.querySelectorAll< HTMLElement >( TOGGLE_SELECTOR )
	).map( watchToggle );
}

/**
 * Detach guards, letting core take over again (e.g. overlay closed).
 */
function stopGuarding( guards: MutationObserver[] ): void {
	guards.forEach( ( guard ) => guard.disconnect() );
}

/**
 * Watch every responsive container for `.is-menu-open` transitions. While
 * open we collapse the submenus and guard their toggles; when closed we drop
 * our state and detach the guards so core behaves normally again.
 */
function init(): void {
	document.addEventListener( 'click', handleClick, true );
	document.addEventListener( 'keydown', handleKeydown, true );

	document
		.querySelectorAll< HTMLElement >( RESPONSIVE_SELECTOR )
		.forEach( ( container ) => {
			let guards: MutationObserver[] = [];

			const applyState = () => {
				const scope = getMenuScope( container );

				if ( ! scope ) {
					return;
				}

				if ( isMenuOpen( container ) ) {
					if ( guards.length === 0 ) {
						guards = startGuarding( scope );
					} else {
						collapseAll( scope );
					}
				} else {
					// Legacy markup shares the toggles with the desktop
					// menu, so no state of ours may survive the close.
					collapseAll( scope );
					stopGuarding( guards );
					guards = [];
				}
			};

			applyState();

			new MutationObserver( ( mutations ) => {
				for ( const mutation of mutations ) {
					if (
						mutation.type === 'attributes' &&
						mutation.attributeName === 'class'
					) {
						applyState();
					}
				}
			} ).observe( container, {
				attributes: true,
				attributeFilter: [ 'class' ],
			} );
		} );
}

if ( document.readyState === 'loading' ) {
	document.addEventListener( 'DOMContentLoaded', init );
} else {
	init();
}
