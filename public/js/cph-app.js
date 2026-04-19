( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		const wrapper = document.getElementById( 'cph-compare-wrapper' );
		if ( ! wrapper ) return;

		// All product data is embedded in the page as a JSON script tag.
		// This avoids a round trip to the server on first load.
		const dataEl   = document.getElementById( 'cph-products-data' );
		const products = dataEl ? JSON.parse( dataEl.textContent ) : [];

		if ( products.length === 0 ) return;

		const app = new CphApp( products );
		app.init();
	} );


	class CphApp {

		constructor ( products ) {
			this.products     = products;
			this.initialCount = 10; 

			this.state = {
				pet_age:       '',
				excess:        '',
				benefit_limit: '',
				vet_cost:      '',
			};

			this.allVisible = false;
		}

		init () {
			this.cacheElements();
			this.bindFilters();
			this.bindLoadMore();
			this.bindModal();
			this.updateResultsCount();
		}

		cacheElements () {
			this.tableBody     = document.getElementById( 'cph-table-body' );
			this.allRows       = Array.from( this.tableBody.querySelectorAll( '.cph-row' ) );
			this.resultsCount  = document.getElementById( 'cph-results-count' );
			this.noResults     = document.getElementById( 'cph-no-results' );
			this.clearBtn      = document.getElementById( 'cph-clear-filters' );
			this.clearBtnEmpty = document.getElementById( 'cph-clear-filters-empty' );
			this.loadMoreWrap  = document.getElementById( 'cph-load-more-wrap' );
			this.loadMoreBtn   = document.getElementById( 'cph-load-more' );
			this.filters       = Array.from( document.querySelectorAll( '.cph-select[data-filter]' ) );
			this.modalOverlay  = document.getElementById( 'cph-modal-overlay' );
			this.modalInner    = document.getElementById( 'cph-modal-inner' );
			this.modalClose    = document.getElementById( 'cph-modal-close' );
		}


		// Filtering

		bindFilters () {
			this.filters.forEach( select => {
				select.addEventListener( 'change', () => {
					const key = select.dataset.filter;
					this.state[ key ] = select.value;

					// Visual cue that this dropdown has an active selection.
					select.classList.toggle( 'is-active', select.value !== '' );

					this.applyFilters();
					this.trackFilterChange( key, select.value );
				} );
			} );

			[ this.clearBtn, this.clearBtnEmpty ].forEach( btn => {
				if ( btn ) {
					btn.addEventListener( 'click', () => this.clearFilters() );
				}
			} );
		}

		applyFilters () {
			const hasFilters = Object.values( this.state ).some( v => v !== '' );

			this.allRows.forEach( row => {
				const matches = this.rowMatchesFilters( row );

				if ( matches ) {
					row.classList.remove( 'cph-row--filtered-out' );

					// When no filters are active, re-apply the initial count limit.
					// When filters are active, show all matching rows at once.
					if ( ! hasFilters && ! this.allVisible ) {
						const index = this.allRows.indexOf( row );
						row.classList.toggle( 'cph-row--hidden-initial', index >= this.initialCount );
					} else {
						row.classList.remove( 'cph-row--hidden-initial' );
					}
				} else {
					row.classList.add( 'cph-row--filtered-out' );
				}
			} );

			const totalMatching = this.allRows.filter(
				r => ! r.classList.contains( 'cph-row--filtered-out' )
			).length;

			this.updateResultsCount( hasFilters ? totalMatching : null );
			this.noResults.style.display = totalMatching === 0 ? 'block' : 'none';

			if ( this.clearBtn ) {
				this.clearBtn.style.display = hasFilters ? 'inline' : 'none';
			}

			// When filters are active, hide the "load more" button because we're
			// already showing all matching results.
			if ( this.loadMoreWrap ) {
				this.loadMoreWrap.style.display = hasFilters ? 'none' : '';
			}
		}

		rowMatchesFilters ( row ) {

			// Pet age check
			if ( this.state.pet_age !== '' ) {
				const minWeeks = parseInt( row.dataset.ageMinWeeks ) || 0;
				const maxYears = parseInt( row.dataset.ageMaxYears ) || 0;

				const [ bracketMin, bracketMax ] = this.state.pet_age.split( '-' ).map( Number );
				const bracketMinWeeks = bracketMin * 52;

				if ( bracketMinWeeks < minWeeks ) return false;
				if ( maxYears > 0 && bracketMax > maxYears ) return false;
			}

			// Excess check 
			if ( this.state.excess !== '' ) {
				const excessValues = ( row.dataset.excessValues || '' )
					.split( ',' )
					.map( v => parseInt( v.trim() ) )
					.filter( v => ! isNaN( v ) );

				if ( ! excessValues.includes( parseInt( this.state.excess ) ) ) return false;
			}

			// Benefit limit check
			if ( this.state.benefit_limit !== '' ) {
				const ablMax  = parseFloat( row.dataset.ablMax ) || 0;
				const ablType = row.dataset.ablType;

				switch ( this.state.benefit_limit ) {
					case 'lt10':
						if ( ablType === 'no_limit' || ablMax >= 10000 ) return false;
						break;
					case '10-20':
						if ( ablType === 'no_limit' || ablMax < 10000 || ablMax >= 20000 ) return false;
						break;
					case '20-35':
						if ( ablType === 'no_limit' || ablMax < 20000 || ablMax > 35000 ) return false;
						break;
					case 'no':
						if ( ablType !== 'no_limit' ) return false;
						break;
				}
			}

			// Vet cost check
			if ( this.state.vet_cost !== '' ) {
				const vcrMax = parseFloat( row.dataset.vcrMax ) || 0;
				if ( vcrMax < parseFloat( this.state.vet_cost ) ) return false;
			}

			return true;
		}

		clearFilters () {
			this.state = { pet_age: '', excess: '', benefit_limit: '', vet_cost: '' };

			this.filters.forEach( select => {
				select.value = '';
				select.classList.remove( 'is-active' );
			} );

			this.allVisible = false;
			this.applyFilters();
			this.trackEvent( 'cph_filters_cleared' );
		}

		updateResultsCount ( count ) {
			if ( ! this.resultsCount ) return;

			const total = count !== null && count !== undefined
				? count
				: this.allRows.length;

			this.resultsCount.innerHTML =
				`Showing <strong>${ total }</strong> product${ total === 1 ? '' : 's' }`;
		}


		// Load More
		bindLoadMore () {
			if ( ! this.loadMoreBtn ) return;

			this.loadMoreBtn.addEventListener( 'click', () => {
				// Show every row and hide the button.
				this.allRows.forEach( row => row.classList.remove( 'cph-row--hidden-initial' ) );
				this.allVisible = true;

				if ( this.loadMoreWrap ) {
					this.loadMoreWrap.style.display = 'none';
				}

				this.updateResultsCount( this.allRows.length );
				this.trackEvent( 'cph_load_more_clicked' );
			} );
		}


		// Modal
		bindModal () {
			if ( ! this.modalOverlay ) return;

			this.tableBody.addEventListener( 'click', e => {
				const btn = e.target.closest( '.cph-view-more' );
				if ( ! btn ) return;

				const productId = parseInt( btn.dataset.productId );
				const product   = this.products.find( p => p.id === productId );
				if ( ! product ) return;

				this.openModal( product );
				this.trackEvent( 'cph_view_more_clicked', { product_name: product.title } );
			} );

			this.modalClose.addEventListener( 'click', () => this.closeModal() );

			this.modalOverlay.addEventListener( 'click', e => {
				if ( e.target === this.modalOverlay ) this.closeModal();
			} );

			document.addEventListener( 'keydown', e => {
				if ( e.key === 'Escape' && this.modalOverlay.classList.contains( 'is-open' ) ) {
					this.closeModal();
				}
			} );
		}

		openModal ( product ) {
			this.modalInner.innerHTML = this.buildModalHTML( product );
			this.modalOverlay.setAttribute( 'aria-hidden', 'false' );
			this.modalOverlay.classList.add( 'is-open' );
			document.body.style.overflow = 'hidden'; 

			setTimeout( () => {
				if ( this.modalClose ) this.modalClose.focus();
			}, 100 );
			const quoteBtn = this.modalInner.querySelector( '.cph-modal-quote-btn' );
			if ( quoteBtn ) {
				quoteBtn.addEventListener( 'click', () => {
					this.trackEvent( 'cph_get_quote_clicked', { product_name: product.title, source: 'modal' } );
				} );
			}
		}

		closeModal () {
			this.modalOverlay.classList.remove( 'is-open' );
			this.modalOverlay.setAttribute( 'aria-hidden', 'true' );
			document.body.style.overflow = '';
		}

		buildModalHTML ( p ) {
			const boolRow = ( label, val ) => `
				<div class="cph-modal__row">
					<span class="cph-modal__row-label">${ label }</span>
					<span class="cph-modal__row-value ${ val ? 'is-yes' : 'is-no' }">
						<span class="cph-modal__check cph-modal__check--${ val ? 'yes' : 'no' }" aria-hidden="true">
							${ val ? '✓' : '✕' }
						</span>
						${ val ? 'Yes' : 'No' }
					</span>
				</div>`;

			const dataRow = ( label, value ) => `
				<div class="cph-modal__row">
					<span class="cph-modal__row-label">${ label }</span>
					<span class="cph-modal__row-value">${ value }</span>
				</div>`;

			const logoHTML = p.brand_logo_url
				? `<img src="${ p.brand_logo_url }" alt="${ p.brand_logo_alt }" class="cph-modal__logo">`
				: `<span class="cph-modal__logo-fallback">${ p.brand_name }</span>`;

			const offerHTML = p.modal_offer_text
				? `<div class="cph-modal__offer">🎉 ${ p.modal_offer_text }</div>`
				: '';

			const descHTML = p.modal_description
				? `<p class="cph-modal__description">${ p.modal_description }</p>`
				: '';

			const pdsLink = p.learn_more_url
				? `<a href="${ p.learn_more_url }" class="cph-btn cph-btn--outline" target="_blank" rel="noopener">View PDS</a>`
				: '';

			return `
				${ logoHTML }
				${ offerHTML }
				<h2 class="cph-modal__product-name" id="cph-modal-title">${ p.title }</h2>
				<span class="cph-modal__product-type">${ p.coverage_label }</span>

				<div class="cph-modal__details">
					${ dataRow( 'Pet Age', p.age_display ) }
					${ dataRow( 'Annual Benefit Limit', p.abl_display ) }
					${ dataRow( 'Excess Options', p.excess_display ) }
					${ dataRow( 'Excess Type', p.excess_type ) }
					${ dataRow( '% of Vet Cost Reimbursed', p.vcr_display ) }
					${ boolRow( 'Dental Illness',                     p.has_dental ) }
					${ boolRow( 'Alternative / Specialised Therapies', p.has_alt_therapies ) }
					${ boolRow( 'Multi-pet Discount',                  p.has_multi_pet ) }
					${ boolRow( 'Routine Care',                        p.has_routine_care ) }
					${ boolRow( 'Non-Insurance Benefit',               p.has_non_insurance ) }
					${ boolRow( 'Sub-limits Apply',                    p.has_sublimits ) }
					${ p.has_sublimits && p.sublimits_detail
						? `<div class="cph-modal__row">
							<span class="cph-modal__row-label" style="color:var(--cph-grey-500);font-size:.8rem">${ p.sublimits_detail }</span>
						   </div>`
						: '' }
				</div>

				${ descHTML }

				<div class="cph-modal__actions">
					<a
						href="${ p.quote_url }"
						class="cph-btn cph-btn--primary cph-modal-quote-btn"
						target="_blank"
						rel="noopener noreferrer"
					>Get a Quote</a>
					${ pdsLink }
				</div>`;
		}


		trackFilterChange ( filterName, value ) {
			this.trackEvent( 'cph_filter_applied', {
				filter_name:  filterName,
				filter_value: value || 'cleared',
			} );
		}

		trackEvent ( eventName, params = {} ) {
			if ( typeof gtag === 'function' ) {
				gtag( 'event', eventName, params );
			}

			if ( Array.isArray( window.dataLayer ) ) {
				window.dataLayer.push( { event: eventName, ...params } );
			}

			if ( window.location.search.includes( 'cph_debug=1' ) ) {
				console.log( '[CPH Analytics]', eventName, params );
			}
		}
	}

} )();
