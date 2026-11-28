/**
 * Front end: the "Load more" button of the [eeat_pt_items] shortcode.
 * Reads the next page from the REST route GET /wp-json/eeat_pt/v1/items
 * (src/Rest.php) and appends its rendered HTML.
 *
 * eeat_ptData (itemsUrl, i18n) comes from src/Frontend/Frontend.php.
 */
/* global eeat_ptData */
( function () {
	document.addEventListener( 'click', function ( event ) {
		const button = event.target.closest( '.eeat-pt-items__more' );
		if ( ! button ) {
			return;
		}

		const list = button
			.closest( '.eeat-pt-items' )
			.querySelector( '.eeat-pt-items__list' );
		const page = parseInt( button.dataset.page, 10 ) + 1;
		const label = button.textContent;

		const url = new URL( eeat_ptData.itemsUrl );
		url.searchParams.set( 'page', page );
		url.searchParams.set( 'per_page', button.dataset.perPage );

		button.disabled = true;
		button.textContent = eeat_ptData.i18n.loading;

		// A public route: no nonce, so it keeps working on cached pages.
		fetch( url, { credentials: 'omit' } )
			.then( ( response ) =>
				response.json().then( ( data ) => {
					if ( ! response.ok ) {
						throw new Error( data && data.message );
					}
					return data;
				} )
			)
			.then( ( data ) => {
				list.insertAdjacentHTML( 'beforeend', data.html );
				button.dataset.page = page;
				if ( ! data.has_more ) {
					button.remove();
				}
			} )
			.catch( ( error ) => {
				// eslint-disable-next-line no-alert
				window.alert( error.message || eeat_ptData.i18n.error );
			} )
			.finally( () => {
				button.disabled = false;
				button.textContent = label;
			} );
	} );
} )();
