/**
 * Compare Pet Health V2 — Frontend Application
 *
 * Pure vanilla JS (no jQuery). Handles:
 *   - Client-side filtering of comparison table rows
 *   - "Load more" pagination
 *   - Modal open / close / keyboard trap
 *   - Analytics event hooks (Google Analytics 4 ready)
 *
 * Architecture: Simple state machine pattern.
 *   state    = current filter selections
 *   render() = reconciles DOM to state
 *
 * For larger datasets (100+ products):
 *   Replace the embedded JSON approach with an AJAX fetch to
 *   cphData.ajaxUrl?action=cph_get_products and render rows dynamically.
 *
 * @package ComparePetHealthV2
 */

( function () {
	'use strict';

	// =========================================================================
	// INIT
	// =========================================================================
	document.addEventListener( 'DOMContentLoaded', function () {
		const wrapper = document.getElementById( 'cph-compare-wrapper' );
		if ( ! wrapper ) return;

		// Read product data from embedded JSON script tag.
		const dataEl   = document.getElementById( 'cph-products-data' );
		const products = dataEl ? JSON.parse( dataEl.textContent ) : [];

		if ( products.length === 0 ) return;

		const app = new CphApp( products );
		app.init();
	} );

	// =========================================================================
	// APP CLASS
	// =========================================================================
	class CphApp {

		constructor ( products ) {
			this.products     = products;
			this.initialCount = 10; // Matches PHP $initial_count

			// Filter state — empty string means "all".
			this.state = {
				pet_age:      '',
				excess:       '',
				benefit_limit: '',
				vet_cost:     '',
			};

			// Track whether Load More has been clicked.
			this.allVisible = false;
		}

		init () {
			this.cacheElements();
			this.bindFilters();
			this.bindLoadMore();
			this.bindModal();
			this.updateResultsCount();
		}

		// -----------------------------------------------------------------------
		// Cache DOM references
		// -----------------------------------------------------------------------
		cacheElements () {
			this.tableBody       = document.getElementById( 'cph-table-body' );
			this.allRows         = Array.from( this.tableBody.querySelectorAll( '.cph-row' ) );
			this.resultsCount    = document.getElementById( 'cph-results-count' );
			this.noResults       = document.getElementById( 'cph-no-results' );
			this.clearBtn        = document.getElementById( 'cph-clear-filters' );
			this.clearBtnEmpty   = document.getElementById( 'cph-clear-filters-empty' );
			this.loadMoreWrap    = document.getElementById( 'cph-load-more-wrap' );
			this.loadMoreBtn     = document.getElementById( 'cph-load-more' );
			this.filters         = Array.from( document.querySelectorAll( '.cph-select[data-filter]' ) );
			this.modalOverlay    = document.getElementById( 'cph-modal-overlay' );
			this.modalInner      = document.getElementById( 'cph-modal-inner' );
			this.modalClose      = document.getElementById( 'cph-modal-close' );
		}

		// -----------------------------------------------------------------------
		// Filter binding
		// -----------------------------------------------------------------------
		bindFilters () {
			this.filters.forEach( select => {
				select.addEventListener( 'change', () => {
					const key = select.dataset.filter;
					this.state[ key ] = select.value;

					// Visual active state.
					select.classList.toggle( 'is-active', select.value !== '' );

					this.applyFilters();
					this.trackFilterChange( key, select.value );
				} );
			} );

			// Clear buttons.
			[ this.clearBtn, this.clearBtnEmpty ].forEach( btn => {
				if ( btn ) {
					btn.addEventListener( 'click', () => this.clearFilters() );
				}
			} );
		}

		// -----------------------------------------------------------------------
		// Apply filters to rows
		// -----------------------------------------------------------------------
		applyFilters () {
			let visibleCount = 0;
			const hasFilters = Object.values( this.state ).some( v => v !== '' );

			this.allRows.forEach( row => {
				const matches = this.rowMatchesFilters( row );

				if ( matches ) {
					row.classList.remove( 'cph-row--filtered-out' );

					// Respect the "initial count" hidden state only if no filters applied.
					if ( ! hasFilters && ! this.allVisible ) {
						const index = this.allRows.indexOf( row );
						if ( index >= this.initialCount ) {
							row.classList.add( 'cph-row--hidden-initial' );
						} else {
							row.classList.remove( 'cph-row--hidden-initial' );
						}
					} else {
						row.classList.remove( 'cph-row--hidden-initial' );
					}

					if ( ! row.classList.contains( 'cph-row--hidden-initial' ) ) {
						visibleCount++;
					}
				} else {
					row.classList.add( 'cph-row--filtered-out' );
				}
			} );

			// Total visible (including hidden-initial when filters active).
			const totalMatching = this.allRows.filter(
				r => ! r.classList.contains( 'cph-row--filtered-out' )
			).length;

			// Update UI.
			this.updateResultsCount( hasFilters ? totalMatching : null );
			this.noResults.style.display = totalMatching === 0 ? 'block' : 'none';
			if ( this.clearBtn ) {
				this.clearBtn.style.display = hasFilters ? 'inline' : 'none';
			}

			// Hide "Load More" when filters are active (show all matches).
			if ( this.loadMoreWrap ) {
				this.loadMoreWrap.style.display = hasFilters ? 'none' : '';
			}
		}

		// -----------------------------------------------------------------------
		// Row filter matching logic
		// -----------------------------------------------------------------------
		rowMatchesFilters ( row ) {
			// --- Pet Age ---
			if ( this.state.pet_age !== '' ) {
				const minWeeks = parseInt( row.dataset.ageMinWeeks ) || 0;
				const maxYears = parseInt( row.dataset.ageMaxYears ) || 0;

				const bracket = this.state.pet_age; // e.g. "0-4"
				const [ bracketMin, bracketMax ] = bracket.split( '-' ).map( Number );

				// Convert bracket min to weeks for comparison.
				const bracketMinWeeks = bracketMin * 52;

				// Product must cover at least some of this age bracket.
				if ( bracketMinWeeks < minWeeks ) return false;
				if ( maxYears > 0 && bracketMax > maxYears ) return false;
			}

			// --- Excess ---
			if ( this.state.excess !== '' ) {
				const excessValues = ( row.dataset.excessValues || '' )
					.split( ',' )
					.map( v => parseInt( v.trim() ) )
					.filter( v => ! isNaN( v ) );

				const selectedExcess = parseInt( this.state.excess );
				if ( ! excessValues.includes( selectedExcess ) ) return false;
			}

			// --- Annual Benefit Limit ---
			if ( this.state.benefit_limit !== '' ) {
				const ablMax  = parseFloat( row.dataset.ablMax ) || 0;
				const ablType = row.dataset.ablType;

				switch ( this.state.benefit_limit ) {
					case 'lt10':
						if ( ablType === 'no_limit' ) return false;
						if ( ablMax >= 10000 ) return false;
						break;
					case '10-20':
						if ( ablType === 'no_limit' ) return false;
						if ( ablMax < 10000 || ablMax >= 20000 ) return false;
						break;
					case '20-35':
						if ( ablType === 'no_limit' ) return false;
						if ( ablMax < 20000 || ablMax > 35000 ) return false;
						break;
					case 'no':
						if ( ablType !== 'no_limit' ) return false;
						break;
				}
			}

			// --- % Vet Cost Reimbursed ---
			if ( this.state.vet_cost !== '' ) {
				const vcrMax     = parseFloat( row.dataset.vcrMax ) || 0;
				const selectedVcr = parseFloat( this.state.vet_cost );
				if ( vcrMax < selectedVcr ) return false;
			}

			return true;
		}

		// -----------------------------------------------------------------------
		// Clear all filters
		// -----------------------------------------------------------------------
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

		// -----------------------------------------------------------------------
		// Update results count text
		// -----------------------------------------------------------------------
		updateResultsCount ( count ) {
			if ( ! this.resultsCount ) return;

			const total = count !== null && count !== undefined
				? count
				: this.allRows.length;

			this.resultsCount.innerHTML =
				`Showing <strong>${ total }</strong> product${ total === 1 ? '' : 's' }`;
		}

		// -----------------------------------------------------------------------
		// Load More
		// -----------------------------------------------------------------------
		bindLoadMore () {
			if ( ! this.loadMoreBtn ) return;

			this.loadMoreBtn.addEventListener( 'click', () => {
				this.allRows.forEach( row => {
					row.classList.remove( 'cph-row--hidden-initial' );
				} );
				this.allVisible = true;

				if ( this.loadMoreWrap ) {
					this.loadMoreWrap.style.display = 'none';
				}

				this.updateResultsCount( this.allRows.length );
				this.trackEvent( 'cph_load_more_clicked' );
			} );
		}

		// -----------------------------------------------------------------------
		// Modal
		// -----------------------------------------------------------------------
		bindModal () {
			if ( ! this.modalOverlay ) return;

			// Open on "View More" click.
			this.tableBody.addEventListener( 'click', e => {
				const btn = e.target.closest( '.cph-view-more' );
				if ( ! btn ) return;

				const productId = parseInt( btn.dataset.productId );
				const product   = this.products.find( p => p.id === productId );
				if ( ! product ) return;

				this.openModal( product );
				this.trackEvent( 'cph_view_more_clicked', { product_name: product.title } );
			} );

			// Close.
			this.modalClose.addEventListener( 'click', () => this.closeModal() );
			this.modalOverlay.addEventListener( 'click', e => {
				if ( e.target === this.modalOverlay ) this.closeModal();
			} );

			// Keyboard.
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

			// Focus the close button for accessibility.
			setTimeout( () => {
				if ( this.modalClose ) this.modalClose.focus();
			}, 100 );

			// Wire up modal CTA clicks.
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
					${ boolRow( 'Dental Illness',                    p.has_dental ) }
					${ boolRow( 'Alternative / Specialised Therapies', p.has_alt_therapies ) }
					${ boolRow( 'Multi-pet Discount',                 p.has_multi_pet ) }
					${ boolRow( 'Routine Care',                       p.has_routine_care ) }
					${ boolRow( 'Non-Insurance Benefit',              p.has_non_insurance ) }
					${ boolRow( 'Sub-limits Apply',                   p.has_sublimits ) }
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

		// -----------------------------------------------------------------------
		// Analytics (GA4 compatible)
		// -----------------------------------------------------------------------
		trackFilterChange ( filterName, value ) {
			this.trackEvent( 'cph_filter_applied', {
				filter_name:  filterName,
				filter_value: value || 'cleared',
			} );
		}

		trackEvent ( eventName, params = {} ) {
			// Google Analytics 4.
			if ( typeof gtag === 'function' ) {
				gtag( 'event', eventName, params );
			}

			// Google Tag Manager dataLayer.
			if ( Array.isArray( window.dataLayer ) ) {
				window.dataLayer.push( { event: eventName, ...params } );
			}

			// Debug.
			if ( window.cphData && window.location.search.includes( 'cph_debug=1' ) ) {
				console.log( '[CPH Analytics]', eventName, params );
			}
		}
	}

} )();
