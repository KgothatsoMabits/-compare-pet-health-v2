<?php
/**
 * ACF Field Group Registration
 *
 * Registers all field groups programmatically using acf_add_local_field_group().
 * This approach is ACF Free compatible and keeps field definitions version-controlled
 * inside the plugin rather than the database — making it portable across environments.
 *
 * Field Groups:
 *   1. Product Details      — core comparison table data
 *   2. Coverage Details     — additional info shown in the modal drawer
 *   3. Hero / Page Settings — hero banner configuration per-page
 *
 * @package ComparePetHealthV2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CPH_ACF_Fields {

	/**
	 * Entry point — hooked to 'acf/init'.
	 */
	public static function register(): void {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		self::register_product_details();
		self::register_coverage_details();
	}

	// =========================================================================
	// GROUP 1: Product Details
	// =========================================================================
	private static function register_product_details(): void {
		acf_add_local_field_group( [
			'key'                   => 'group_cph_product_details',
			'title'                 => 'Product Details',
			'fields'                => [

				// -----------------------------------------------------------------
				// Brand
				// -----------------------------------------------------------------
				[
					'key'           => 'field_cph_brand_name',
					'label'         => 'Brand Name',
					'name'          => 'cph_brand_name',
					'type'          => 'text',
					'instructions'  => 'The display name of the insurance brand (e.g. "Medibank").',
					'required'      => 1,
					'placeholder'   => 'e.g. Medibank',
				],
				[
					'key'           => 'field_cph_brand_logo',
					'label'         => 'Brand Logo',
					'name'          => 'cph_brand_logo',
					'type'          => 'image',
					'instructions'  => 'Upload the brand logo. Recommended: SVG or PNG, max 300×100px, transparent background.',
					'return_format' => 'array',
					'preview_size'  => 'medium',
					'library'       => 'all',
					'mime_types'    => 'jpg,jpeg,png,svg,webp',
				],

				// -----------------------------------------------------------------
				// Coverage Type (maps to cph_coverage taxonomy via ACF relationship)
				// -----------------------------------------------------------------
				[
					'key'           => 'field_cph_coverage_label',
					'label'         => 'Coverage Type Label',
					'name'          => 'cph_coverage_label',
					'type'          => 'select',
					'instructions'  => 'Coverage type displayed below the product name.',
					'choices'       => [
						'comprehensive'  => 'Comprehensive / Accident & Illness',
						'accident_only'  => 'Accident Only',
						'wellness'       => 'Wellness / Routine Care',
					],
					'default_value' => 'comprehensive',
					'allow_null'    => 0,
					'ui'            => 1,
				],

				// -----------------------------------------------------------------
				// Annual Benefit Limit
				// -----------------------------------------------------------------
				[
					'key'           => 'field_cph_tab_abl',
					'label'         => 'Annual Benefit Limit',
					'type'          => 'tab',
					'placement'     => 'left',
				],
				[
					'key'           => 'field_cph_abl_type',
					'label'         => 'Limit Type',
					'name'          => 'cph_abl_type',
					'type'          => 'radio',
					'instructions'  => 'Choose how the annual benefit limit is presented.',
					'choices'       => [
						'fixed'    => 'Fixed Amount (e.g. R20,000)',
						'options'  => 'Multiple Options (e.g. Option of R10,000 | R20,000)',
						'no_limit' => 'No Limit',
					],
					'default_value' => 'fixed',
					'layout'        => 'vertical',
				],
				[
					'key'               => 'field_cph_abl_fixed',
					'label'             => 'Fixed Amount (ZAR)',
					'name'              => 'cph_abl_fixed',
					'type'              => 'number',
					'instructions'      => 'Enter the amount in Rands, without currency symbol (e.g. 20000).',
					'prepend'           => 'R',
					'min'               => 0,
					'step'              => 500,
					'conditional_logic' => [
						[
							[
								'field'    => 'field_cph_abl_type',
								'operator' => '==',
								'value'    => 'fixed',
							],
						],
					],
				],
				[
					'key'               => 'field_cph_abl_options_text',
					'label'             => 'Options Text',
					'name'              => 'cph_abl_options_text',
					'type'              => 'text',
					'instructions'      => 'Separate values with | e.g. R7,500 | R12,500 | R24,000 | R35,000',
					'placeholder'       => 'R7,500 | R12,500 | R35,000',
					'conditional_logic' => [
						[
							[
								'field'    => 'field_cph_abl_type',
								'operator' => '==',
								'value'    => 'options',
							],
						],
					],
				],
				// Numeric max value for filtering (hidden from display, used by JS filter)
				[
					'key'               => 'field_cph_abl_max_value',
					'label'             => 'Filter Value (numeric max, ZAR)',
					'name'              => 'cph_abl_max_value',
					'type'              => 'number',
					'instructions'      => 'Used by the filter only. Enter the highest possible limit value for this product so filters work correctly.',
					'prepend'           => 'R',
					'conditional_logic' => [
						[
							[
								'field'    => 'field_cph_abl_type',
								'operator' => '!=',
								'value'    => 'no_limit',
							],
						],
					],
				],

				// -----------------------------------------------------------------
				// Excess
				// -----------------------------------------------------------------
				[
					'key'       => 'field_cph_tab_excess',
					'label'     => 'Excess',
					'type'      => 'tab',
					'placement' => 'left',
				],
				[
					'key'           => 'field_cph_excess_type',
					'label'         => 'Excess Type',
					'name'          => 'cph_excess_type',
					'type'          => 'select',
					'instructions'  => 'How the excess is applied.',
					'choices'       => [
						'annual'                 => 'Annual',
						'per_condition'          => 'Per Condition',
						'lifetime_per_condition' => 'Lifetime | Per Condition',
					],
					'default_value' => 'annual',
					'allow_null'    => 0,
					'ui'            => 1,
				],
				[
					'key'          => 'field_cph_excess_options',
					'label'        => 'Excess Options',
					'name'         => 'cph_excess_options',
					'type'         => 'text',
					'instructions' => 'Separate values with | e.g. R0 | R250 | R500. Include the currency symbol.',
					'placeholder'  => 'R0 | R250 | R500',
					'required'     => 1,
				],
				// Numeric values for filter (comma-separated raw numbers)
				[
					'key'          => 'field_cph_excess_filter_values',
					'label'        => 'Excess Filter Values (numeric, comma-separated)',
					'name'         => 'cph_excess_filter_values',
					'type'         => 'text',
					'instructions' => 'Enter the numeric excess amounts separated by commas, for filter matching. e.g. 0,250,500',
					'placeholder'  => '0,250,500',
				],

				// -----------------------------------------------------------------
				// Vet Cost Reimbursement
				// -----------------------------------------------------------------
				[
					'key'       => 'field_cph_tab_vcr',
					'label'     => '% Vet Cost',
					'type'      => 'tab',
					'placement' => 'left',
				],
				[
					'key'           => 'field_cph_vcr_type',
					'label'         => 'Reimbursement Type',
					'name'          => 'cph_vcr_type',
					'type'          => 'radio',
					'choices'       => [
						'fixed'   => 'Fixed Percentage',
						'options' => 'Multiple Options',
					],
					'default_value' => 'fixed',
					'layout'        => 'horizontal',
				],
				[
					'key'               => 'field_cph_vcr_fixed',
					'label'             => '% Reimbursed',
					'name'              => 'cph_vcr_fixed',
					'type'              => 'select',
					'choices'           => [
						'60'  => '60%',
						'65'  => '65%',
						'70'  => '70%',
						'80'  => '80%',
						'90'  => '90%',
						'100' => '100%',
					],
					'default_value'     => '80',
					'ui'                => 1,
					'conditional_logic' => [
						[ [ 'field' => 'field_cph_vcr_type', 'operator' => '==', 'value' => 'fixed' ] ],
					],
				],
				[
					'key'               => 'field_cph_vcr_options_text',
					'label'             => 'Options Text',
					'name'              => 'cph_vcr_options_text',
					'type'              => 'text',
					'instructions'      => 'e.g. Option of 70% | 80%',
					'placeholder'       => 'Option of 70% | 80%',
					'conditional_logic' => [
						[ [ 'field' => 'field_cph_vcr_type', 'operator' => '==', 'value' => 'options' ] ],
					],
				],
				// Max numeric value for filter
				[
					'key'          => 'field_cph_vcr_max_value',
					'label'        => 'Filter Value (numeric max %)',
					'name'         => 'cph_vcr_max_value',
					'type'         => 'number',
					'instructions' => 'The highest reimbursement % this product offers. Used by the filter.',
					'append'       => '%',
					'min'          => 0,
					'max'          => 100,
				],

				// -----------------------------------------------------------------
				// CTAs & Settings
				// -----------------------------------------------------------------
				[
					'key'       => 'field_cph_tab_settings',
					'label'     => 'Settings & CTAs',
					'type'      => 'tab',
					'placement' => 'left',
				],
				[
					'key'          => 'field_cph_quote_url',
					'label'        => 'Get a Quote URL',
					'name'         => 'cph_quote_url',
					'type'         => 'url',
					'instructions' => 'The external URL where users can get a quote for this product.',
					'required'     => 1,
					'placeholder'  => 'https://',
				],
				[
					'key'          => 'field_cph_learn_more_url',
					'label'        => 'PDS / Learn More URL',
					'name'         => 'cph_learn_more_url',
					'type'         => 'url',
					'instructions' => 'Link to the Product Disclosure Statement or full product page. Leave blank to use the modal only.',
					'placeholder'  => 'https://',
				],
				[
					'key'           => 'field_cph_is_featured',
					'label'         => 'Featured Product',
					'name'          => 'cph_is_featured',
					'type'          => 'true_false',
					'message'       => 'Highlight this product as featured',
					'instructions'  => 'Featured products display with a highlight border and are shown first.',
					'ui'            => 1,
					'default_value' => 0,
				],
				[
					'key'          => 'field_cph_sort_order',
					'label'        => 'Sort Order',
					'name'         => 'cph_sort_order',
					'type'         => 'number',
					'instructions' => 'Lower numbers display first. Default: 10.',
					'default_value' => 10,
					'min'          => 0,
					'step'         => 1,
				],
				[
					'key'          => 'field_cph_promo_text',
					'label'        => 'Promotional Badge Text',
					'name'         => 'cph_promo_text',
					'type'         => 'text',
					'instructions' => 'Short promo copy shown as a badge (e.g. "2 months FREE"). Leave blank to hide.',
					'placeholder'  => 'e.g. 2 months FREE',
				],
			],
			'location'  => [
				[ [ 'param' => 'post_type', 'operator' => '==', 'value' => CPH_CPT::POST_TYPE ] ],
			],
			'menu_order'         => 0,
			'position'           => 'normal',
			'style'              => 'default',
			'label_placement'    => 'top',
			'instruction_placement' => 'label',
		] );
	}

	// =========================================================================
	// GROUP 2: Coverage Details (Modal)
	// =========================================================================
	private static function register_coverage_details(): void {
		acf_add_local_field_group( [
			'key'   => 'group_cph_coverage_details',
			'title' => 'Coverage Details (shown in modal)',
			'fields' => [

				[
					'key'          => 'field_cph_pet_age_min_weeks',
					'label'        => 'Pet Age — Minimum (weeks)',
					'name'         => 'cph_pet_age_min_weeks',
					'type'         => 'number',
					'instructions' => 'Minimum age in weeks for new policyholders (e.g. 8 weeks). Used for the Pet Age filter.',
					'default_value' => 8,
					'min'          => 0,
					'append'       => 'weeks',
				],
				[
					'key'          => 'field_cph_pet_age_max_years',
					'label'        => 'Pet Age — Maximum (years)',
					'name'         => 'cph_pet_age_max_years',
					'type'         => 'number',
					'instructions' => 'Maximum age in years to take out a new policy. Enter 0 for no upper limit.',
					'default_value' => 0,
					'min'          => 0,
					'append'       => 'years (0 = no limit)',
				],

				// Feature toggles
				[
					'key'     => 'field_cph_has_dental',
					'label'   => 'Dental Illness Cover',
					'name'    => 'cph_has_dental',
					'type'    => 'true_false',
					'ui'      => 1,
					'message' => 'Included',
				],
				[
					'key'     => 'field_cph_has_alt_therapies',
					'label'   => 'Alternative / Specialised Therapies',
					'name'    => 'cph_has_alt_therapies',
					'type'    => 'true_false',
					'ui'      => 1,
					'message' => 'Included',
				],
				[
					'key'     => 'field_cph_has_multi_pet',
					'label'   => 'Multi-pet Discount',
					'name'    => 'cph_has_multi_pet',
					'type'    => 'true_false',
					'ui'      => 1,
					'message' => 'Available',
				],
				[
					'key'     => 'field_cph_has_routine_care',
					'label'   => 'Routine Care',
					'name'    => 'cph_has_routine_care',
					'type'    => 'true_false',
					'ui'      => 1,
					'message' => 'Included',
				],
				[
					'key'     => 'field_cph_has_non_insurance',
					'label'   => 'Non-Insurance Benefit',
					'name'    => 'cph_has_non_insurance',
					'type'    => 'true_false',
					'ui'      => 1,
					'message' => 'Included',
				],
				[
					'key'     => 'field_cph_has_sublimits',
					'label'   => 'Has Sub-limits',
					'name'    => 'cph_has_sublimits',
					'type'    => 'true_false',
					'ui'      => 1,
					'message' => 'Sub-limits apply',
				],
				[
					'key'               => 'field_cph_sublimits_detail',
					'label'             => 'Sub-limits Detail',
					'name'              => 'cph_sublimits_detail',
					'type'              => 'textarea',
					'instructions'      => 'Describe the sub-limits (e.g. "Dental illness sub-limit: R3,000 per year").',
					'rows'              => 3,
					'conditional_logic' => [
						[ [ 'field' => 'field_cph_has_sublimits', 'operator' => '==', 'value' => '1' ] ],
					],
				],

				// Full description for modal
				[
					'key'          => 'field_cph_modal_description',
					'label'        => 'Additional Product Description',
					'name'         => 'cph_modal_description',
					'type'         => 'textarea',
					'instructions' => 'Optional. Any additional product information displayed in the modal.',
					'rows'         => 4,
				],
				[
					'key'          => 'field_cph_modal_offer_text',
					'label'        => 'Special Offer Text (modal)',
					'name'         => 'cph_modal_offer_text',
					'type'         => 'text',
					'instructions' => 'e.g. "We\'ve fetched you an offer! Get 2 months free when you take out pet insurance."',
					'placeholder'  => 'Get 2 months free when you take out pet insurance',
				],
			],
			'location'  => [
				[ [ 'param' => 'post_type', 'operator' => '==', 'value' => CPH_CPT::POST_TYPE ] ],
			],
			'menu_order'            => 1,
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
		] );
	}
}
